<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Infrastructure;

use App\Components\CommonComponent;
use App\Domain\Quiz\Domain\Repository\QuizRepository;
use App\Enums\TakeStatus;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\Take;
use App\Models\TakeAnswer;
use App\Models\Topic;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class DbQuizInfrastructure implements QuizRepository
{
    public function listTopics(): Collection
    {
        return Topic::query()->where('active', true)->orderBy('sort_order')->orderBy('name')->orderBy('id')
            ->get(['id', 'name', 'slug']);
    }

    private function availableQuizzes(): Builder
    {
        return Quiz::query()->where('published', true)->whereNull('archived_at')
            ->whereDoesntHave('metas', fn (Builder $meta) => $meta->where('key', 'level')->where('content', 'HSK7-9'))
            ->where(fn (Builder $query) => $query->whereNull('host_id')
                ->orWhereHas('host', fn (Builder $host) => $host->whereNull('users.deleted_at')))
            ->where(fn (Builder|Relation $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder|Relation $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->whereHas('questions', fn (Builder|Relation $q) => $q->where('active', true))
            ->whereDoesntHave('questions', fn (Builder $q) => $q->where('active', true)->where(fn (Builder $invalid) => $invalid
                ->where('score', '<=', 0)
                ->orWhereHas('answers', fn (Builder $a) => $a->where('active', true), '<', 2)
                ->orWhereHas('answers', fn (Builder $a) => $a->where('active', true), '>', 4)
                ->orWhereHas('answers', fn (Builder $a) => $a->where('active', true)->where('correct', true), '!=', 1)));
    }

    public function listQuizzes(array $filters): LengthAwarePaginator
    {
        return $this->availableQuizzes()->with(['host:id,user_name', 'topic:id,name,slug', 'metas'])
            ->where(function (Builder $query) use ($filters): void {
                $version = $filters['hsk_version'] ?? '2.0';
                $query->whereHas('metas', fn (Builder $meta) => $meta->where('key', 'hsk_version')->where('content', $version));
                if ($version === '2.0') {
                    $query->orWhereDoesntHave('metas', fn (Builder $meta) => $meta->where('key', 'hsk_version'));
                }
            })
            ->withCount(['questions' => fn (Builder|Relation $q) => $q->where('active', true)])
            ->when(isset($filters['q']) && $filters['q'] !== '', fn (Builder $q) => $q->where(CommonComponent::escapeLikeSentence('title', $filters['q'])))
            ->when($filters['level'] ?? null, fn (Builder $q, string $level) => $q->whereHas('metas', fn (Builder $m) => $m->where('key', 'level')->where('content', $level)))
            ->when($filters['topic_id'] ?? null, fn (Builder $q, $topicId) => $q->where('topic_id', $topicId))
            ->when($filters['mine'] ?? false, fn (Builder|Relation $q) => $q->where('host_id', JWTAuth::user()->getKey()))
            ->when($filters['common'] ?? false, fn (Builder $q) => $q->whereNull('host_id'))
            ->orderByDesc('id')->paginate(20, ['*'], 'page', $filters['page'] ?? 1);
    }

    public function getQuiz(int $quizId): Quiz
    {
        return $this->availableQuizzes()->with([
            'host:id,user_name', 'topic:id,name,slug', 'metas',
            'questions' => fn (Builder|Relation $q) => $q->where('active', true)->orderBy('id'),
            'questions.answers' => fn (Builder|Relation $q) => $q->where('active', true)->orderBy('id'),
        ])->withCount(['questions' => fn (Builder|Relation $q) => $q->where('active', true)])->findOrFail($quizId);
    }

    public function createQuiz(array $data): Quiz
    {
        return DB::transaction(function () use ($data): Quiz {
            $quiz = Quiz::create([
                'host_id' => JWTAuth::user()->getKey(), 'title' => $data['title'],
                'topic_id' => $data['topic_id'] ?? null,
                'summary' => $data['summary'] ?? null, 'slug' => (string) Str::uuid(),
                'type' => 1, 'score' => count($data['questions']), 'published' => true, 'published_at' => now(),
            ]);
            if (isset($data['level'])) {
                $quiz->metas()->create(['key' => 'level', 'content' => $data['level']]);
            }
            foreach ($data['questions'] as $item) {
                $question = $quiz->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => $item['content']]);
                foreach ($item['answers'] as $index => $answer) {
                    $question->answers()->create([
                        'quiz_id' => $quiz->id, 'active' => true, 'content' => $answer['content'],
                        'correct' => $index === (int) $item['correct_answer_index'],
                    ]);
                }
            }

            return $this->getQuiz($quiz->id);
        });
    }

    private function takeRelations(): array
    {
        return [
            'quiz:id,title',
            'quiz.questions' => fn (Builder|Relation $q) => $q->withTrashed()->where('active', true)->orderBy('id'),
            'quiz.questions.answers' => fn (Builder|Relation $q) => $q->withTrashed()->where('active', true)->orderBy('id'),
            'answers' => fn (Builder|Relation $q) => $q->where('active', true),
        ];
    }

    public function listTakes(int $page): LengthAwarePaginator
    {
        return Take::query()->where('user_id', JWTAuth::user()->getKey())
            ->with($this->takeRelations())->orderByDesc('id')->paginate(20, ['*'], 'page', $page);
    }

    public function getTake(int $takeId): Take
    {
        return Take::query()->where('user_id', JWTAuth::user()->getKey())->with($this->takeRelations())->findOrFail($takeId);
    }

    public function startTake(int $quizId): Take
    {
        return DB::transaction(function () use ($quizId): Take {
            $quiz = $this->availableQuizzes()->whereKey($quizId)->lockForUpdate()->first();

            if (! $quiz || ($quiz->starts_at && now()->lt($quiz->starts_at)) || ($quiz->ends_at && now()->gt($quiz->ends_at))) {
                throw (new ModelNotFoundException)->setModel(Quiz::class, [$quizId]);
            }

            $userId = JWTAuth::user()->getKey();

            $take = new Take;
            $take->user_id = $userId;
            $take->quiz_id = $quiz->getKey();
            $take->status = TakeStatus::IN_PROGRESS;
            $take->score = 0;
            $take->published = false;
            $take->created_at = now();
            $take->started_at = now();
            $take->save();

            return $take;
        });
    }

    public function submitTakeAnswer(int $takeId, int $questionId, int $answerId): TakeAnswer
    {
        $userId = JWTAuth::user()->getKey();

        return DB::transaction(function () use ($takeId, $questionId, $answerId, $userId): TakeAnswer {
            $take = Take::query()
                ->whereKey($takeId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            $question = QuizQuestion::query()
                ->whereKey($questionId)
                ->where('quiz_id', $take?->quiz_id)
                ->where('active', true)
                ->first();
            $answer = QuizAnswer::query()
                ->whereKey($answerId)
                ->where('question_id', $question?->getKey())
                ->where('active', true)
                ->first();

            if (! $take || $take->finished_at || ! $question || ! $answer) {
                throw (new ModelNotFoundException)->setModel(Take::class, [$takeId]);
            }

            $takeAnswer = [
                'take_id' => $take->getKey(),
                'question_id' => $question->getKey(),
                'answer_id' => $answer->getKey(),
                'active' => true,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            TakeAnswer::query()->upsert(
                [$takeAnswer],
                ['take_id', 'question_id'],
                ['answer_id', 'active', 'deleted_at', 'updated_at'],
            );

            return TakeAnswer::query()
                ->where('take_id', $takeAnswer['take_id'])
                ->where('question_id', $takeAnswer['question_id'])
                ->firstOrFail();
        });
    }

    public function finishTake(int $takeId): Take
    {
        $userId = JWTAuth::user()->getKey();

        return DB::transaction(function () use ($takeId, $userId): Take {
            $take = Take::query()
                ->whereKey($takeId)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (! $take) {
                throw (new ModelNotFoundException)->setModel(Take::class, [$takeId]);
            }

            if ($take->finished_at) {
                return $take->load($this->takeRelations());
            }

            $take->load(['answers.answer', 'answers.question']);
            $score = $take->answers->sum(
                fn (TakeAnswer $takeAnswer): int => $takeAnswer->active && $takeAnswer->answer?->active && $takeAnswer->question?->active && $takeAnswer->answer?->correct
                    ? $takeAnswer->question?->score ?? 0
                    : 0
            );

            $take->status = TakeStatus::COMPLETED;
            $take->score = $score;
            $take->published = true;
            $take->finished_at = now();
            $take->updated_at = now();
            $take->save();

            return $take->load($this->takeRelations());
        });
    }
}
