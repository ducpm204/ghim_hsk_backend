<?php

namespace App\Repositories\Quiz;

use App\Components\CommonComponent;
use App\Models\AdminActivity;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuizRepository implements QuizInterface
{
    public function get(array $filters): LengthAwarePaginator
    {
        $query = Quiz::query()->select(['id', 'host_id', 'topic_id', 'title', 'slug', 'score', 'published', 'created_at', 'archived_at'])
            ->with(['host:id,user_name', 'topic:id,name,slug', 'metas'])->withCount(['questions', 'takes']);
        if (($filters['search'] ?? '') !== '') {
            $query->where(function (Builder $query) use ($filters): void {
                $query->where(CommonComponent::escapeLikeSentence('title', $filters['search']))
                    ->orWhere(CommonComponent::escapeLikeSentence('slug', $filters['search']))
                    ->orWhereHas('host', fn (Builder $host) => $host->where(CommonComponent::escapeLikeSentence('user_name', $filters['search'])));
            });
        }
        if (isset($filters['published']) && $filters['published'] !== '') {
            $query->where('published', $filters['published']);
        }
        $query->when(($filters['archived'] ?? '0') === '1', fn (Builder $query) => $query->whereNotNull('archived_at'), fn (Builder $query) => $query->whereNull('archived_at'));
        $query->when($filters['topic_id'] ?? null, fn (Builder $query, $topicId) => $query->where('topic_id', $topicId));
        foreach (['level', 'hsk_version'] as $key) {
            if (! empty($filters[$key])) {
                $query->where(function (Builder $query) use ($key, $filters): void {
                    $query->whereHas('metas', fn (Builder $meta) => $meta->where('key', $key)->where('content', $filters[$key]));
                    if ($key === 'hsk_version' && $filters[$key] === '2.0') {
                        $query->orWhereDoesntHave('metas', fn (Builder $meta) => $meta->where('key', $key));
                    }
                });
            }
        }
        $query->orderBy($filters['sort'], $filters['direction'])->orderByDesc('id');
        $quizzes = $query->paginate($filters['per_page'])->withQueryString();
        if ($quizzes->isEmpty() && $quizzes->total() > 0) {
            $quizzes = $query->paginate($filters['per_page'], ['*'], 'page', 1)->withQueryString();
        }

        return $quizzes;
    }

    public function create(array $data): Quiz
    {
        return $this->save(new Quiz, $data);
    }

    public function update(Quiz $quiz, array $data): void
    {
        $this->save($quiz, $data);
    }

    private function save(Quiz $quiz, array $data): Quiz
    {
        return DB::transaction(function () use ($quiz, $data): Quiz {
            $created = ! $quiz->exists;
            if (! $created) {
                $quiz = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            }
            $wasPublished = (bool) $quiz->published;
            $questions = $data['questions'] ?? null;
            if ($questions !== null && ! $created && $quiz->takes()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['questions' => __('admin::quiz.questions_locked')]);
            }
            $level = $data['level'] ?? null;
            $version = $data['hsk_version'];
            unset($data['questions'], $data['level'], $data['hsk_version'], $data['score']);
            $data['published_at'] = $data['published'] ? ($quiz->published_at ?? now()) : null;
            $quiz->fill($data)->save();
            if ($questions !== null) {
                $questionIds = [];
                foreach ($questions as $item) {
                    $question = empty($item['id']) ? $quiz->questions()->make() : $quiz->questions()->findOrFail($item['id']);
                    $question->fill(['type' => 'single_choice', 'content' => $item['content'], 'score' => $item['score'], 'active' => $item['active']])->save();
                    $questionIds[] = $question->id;
                    $answerIds = [];
                    foreach ($item['answers'] as $choice) {
                        $answer = empty($choice['id']) ? $question->answers()->make() : $question->answers()->findOrFail($choice['id']);
                        $answer->fill(['quiz_id' => $quiz->id, 'content' => $choice['content'], 'correct' => $choice['correct'], 'active' => true])->save();
                        $answerIds[] = $answer->id;
                    }
                    $question->answers()->whereNotIn('id', $answerIds)->delete();
                }
                $removedQuestionIds = $quiz->questions()->whereNotIn('id', $questionIds)->pluck('id');
                $quiz->answers()->whereIn('question_id', $removedQuestionIds)->delete();
                $quiz->questions()->whereIn('id', $removedQuestionIds)->delete();
            }
            $quiz->score = (int) $quiz->questions()->where('active', true)->sum('score');
            $quiz->save();
            foreach (['hsk_version' => $version, 'level' => $level] as $key => $content) {
                if ($content) {
                    $meta = $quiz->metas()->withTrashed()->firstOrNew(['key' => $key]);
                    $meta->content = $content;
                    $meta->deleted_at = null;
                    $meta->save();
                } else {
                    $quiz->metas()->where('key', $key)->delete();
                }
            }
            AdminActivity::record($created ? 'created' : 'updated', $quiz);
            if ((bool) $quiz->published !== $wasPublished) {
                AdminActivity::record($quiz->published ? 'published' : 'unpublished', $quiz);
            }

            return $quiz;
        });
    }

    public function archive(Quiz $quiz): void
    {
        DB::transaction(function () use ($quiz): void {
            $quiz = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            $quiz->update(['archived_at' => now(), 'published' => false]);
            AdminActivity::record('archived', $quiz);
        });
    }

    public function restore(Quiz $quiz): void
    {
        DB::transaction(function () use ($quiz): void {
            $quiz = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            $quiz->update(['archived_at' => null, 'published' => false]);
            AdminActivity::record('restored', $quiz);
        });
    }

    public function delete(Quiz $quiz): bool
    {
        return DB::transaction(function () use ($quiz): bool {
            $quiz = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            if ($quiz->takes()->withTrashed()->exists()) {
                $this->archive($quiz);

                return false;
            }
            AdminActivity::record('deleted', $quiz);
            $quiz->metas()->delete();
            $quiz->answers()->delete();
            $quiz->questions()->delete();
            $quiz->delete();

            return true;
        });
    }
}
