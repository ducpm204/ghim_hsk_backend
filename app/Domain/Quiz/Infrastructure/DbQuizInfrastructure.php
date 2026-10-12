<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Infrastructure;

use App\Domain\Quiz\Repository\QuizRepository;
use App\Enums\TakeStatus;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\Take;
use App\Models\TakeAnswer;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class DbQuizInfrastructure implements QuizRepository
{
    public function startTake(int $quizId): Take
    {
        $quiz = Quiz::query()->whereKey($quizId)->where('published', true)->first();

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
                'created_at' => now(),
                'updated_at' => now(),
            ];

            TakeAnswer::query()->upsert(
                [$takeAnswer],
                ['take_id', 'question_id'],
                ['answer_id', 'active', 'updated_at'],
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

            if (! $take || $take->finished_at) {
                throw (new ModelNotFoundException)->setModel(Take::class, [$takeId]);
            }

            $take->load(['answers.answer', 'answers.question']);
            $score = $take->answers->sum(
                fn (TakeAnswer $takeAnswer): int => $takeAnswer->answer?->correct
                    ? $takeAnswer->question?->score ?? 0
                    : 0
            );

            $take->status = 2;
            $take->score = $score;
            $take->published = true;
            $take->finished_at = now();
            $take->updated_at = now();
            $take->save();

            return $take->refresh();
        });
    }
}
