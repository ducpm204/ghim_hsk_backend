<?php

declare(strict_types=1);

namespace App\Domain\Quiz\Infrastructure;

use App\Domain\Quiz\Repository\QuizRepository;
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

        if (! $quiz || ($quiz->startsAt && now()->lt($quiz->startsAt)) || ($quiz->endsAt && now()->gt($quiz->endsAt))) {
            throw (new ModelNotFoundException)->setModel(Quiz::class, [$quizId]);
        }

        $userId = JWTAuth::user()->getKey();

        return Take::create([
            'userId' => $userId,
            'quizId' => $quiz->getKey(),
            'status' => 1,
            'score' => 0,
            'published' => false,
            'createdAt' => now(),
            'startedAt' => now(),
        ]);
    }

    public function submitTakeAnswer(int $takeId, int $questionId, int $answerId): TakeAnswer
    {
        $userId = JWTAuth::user()->getKey();

        return DB::transaction(function () use ($takeId, $questionId, $answerId, $userId): TakeAnswer {
            $take = Take::query()
                ->whereKey($takeId)
                ->where('userId', $userId)
                ->lockForUpdate()
                ->first();

            $question = QuizQuestion::query()
                ->whereKey($questionId)
                ->where('quizId', $take?->quizId)
                ->where('active', true)
                ->first();
            $answer = QuizAnswer::query()
                ->whereKey($answerId)
                ->where('questionId', $question?->getKey())
                ->where('active', true)
                ->first();

            if (! $take || $take->finishedAt || ! $question || ! $answer) {
                throw (new ModelNotFoundException)->setModel(Take::class, [$takeId]);
            }

            $takeAnswer = [
                'takeId' => $take->getKey(),
                'questionId' => $question->getKey(),
                'answerId' => $answer->getKey(),
                'active' => true,
                'createdAt' => now(),
                'updatedAt' => now(),
            ];

            TakeAnswer::query()->upsert(
                [$takeAnswer],
                ['takeId', 'questionId'],
                ['answerId', 'active', 'updatedAt'],
            );

            return TakeAnswer::query()
                ->where('takeId', $takeAnswer['takeId'])
                ->where('questionId', $takeAnswer['questionId'])
                ->firstOrFail();
        });
    }

    public function finishTake(int $takeId): Take
    {
        $userId = JWTAuth::user()->getKey();

        return DB::transaction(function () use ($takeId, $userId): Take {
            $take = Take::query()
                ->whereKey($takeId)
                ->where('userId', $userId)
                ->lockForUpdate()
                ->first();

            if (! $take || $take->finishedAt) {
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
            $take->finishedAt = now();
            $take->updatedAt = now();
            $take->save();

            return $take->refresh();
        });
    }
}