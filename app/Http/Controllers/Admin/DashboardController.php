<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\TakeStatus;
use App\Models\Quiz;
use App\Models\Take;
use App\Models\TakeAnswer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

final class DashboardController
{
    public function index(): Response
    {
        $users = User::query()->selectRaw('COUNT(*) AS total, SUM(CASE WHEN host = 1 THEN 1 ELSE 0 END) AS hosts')->first();
        $quizzes = Quiz::query()->selectRaw('COUNT(*) AS total,
            SUM(CASE WHEN archived_at IS NULL AND published = 1 THEN 1 ELSE 0 END) AS published_count,
            SUM(CASE WHEN archived_at IS NULL AND published = 0 THEN 1 ELSE 0 END) AS drafts,
            SUM(CASE WHEN archived_at IS NOT NULL THEN 1 ELSE 0 END) AS archived')->first();
        $takes = Take::query()->selectRaw('COUNT(*) AS total,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS completed,
            AVG(CASE WHEN status = ? THEN score ELSE NULL END) AS average_score', [TakeStatus::COMPLETED, TakeStatus::COMPLETED])->first();

        $start = now()->startOfMonth()->subMonths(5);
        $counts = [
            'users' => $this->dailyCounts(User::query(), 'registered_at', $start->toDateTimeString()),
            'quizzes' => $this->dailyCounts(Quiz::query(), 'created_at', $start->toDateTimeString()),
            'takes' => $this->dailyCounts(Take::query(), 'created_at', $start->toDateTimeString()),
            'completedTakes' => $this->dailyCounts(Take::query()->where('status', TakeStatus::COMPLETED), 'finished_at', $start->toDateTimeString()),
        ];
        $dailyTrend = collect(range(6, 0))->map(function (int $daysAgo) use ($counts): array {
            $date = now()->subDays($daysAgo)->toDateString();

            return ['date' => $date, ...array_map(fn (Collection $periods): int => (int) $periods->get($date, 0), $counts)];
        });
        $monthlyGrowth = collect(range(5, 0))->map(function (int $monthsAgo) use ($counts): array {
            $month = now()->startOfMonth()->subMonths($monthsAgo)->format('Y-m');

            return ['month' => $month, ...array_map(fn (Collection $periods): int => (int) $periods
                ->filter(fn (mixed $count, string $date): bool => str_starts_with($date, $month))->sum(), $counts)];
        });

        $missedQuestions = TakeAnswer::query()
            ->join('take', 'take.id', '=', 'take_answer.take_id')
            ->join('quiz_question', 'quiz_question.id', '=', 'take_answer.question_id')
            ->join('quiz_answer', 'quiz_answer.id', '=', 'take_answer.answer_id')
            ->join('quiz', 'quiz.id', '=', 'quiz_question.quiz_id')
            ->where('take.status', TakeStatus::COMPLETED)
            ->whereNull('take.deleted_at')->whereNull('quiz_question.deleted_at')
            ->whereNull('quiz_answer.deleted_at')->whereNull('quiz.deleted_at')
            ->where('take_answer.active', true)
            ->select(['quiz_question.id', 'quiz_question.quiz_id', 'quiz_question.content', 'quiz.title as quiz_title'])
            ->selectRaw('COUNT(*) AS attempts, SUM(CASE WHEN quiz_answer.correct = 0 THEN 1 ELSE 0 END) AS misses')
            ->groupBy('quiz_question.id', 'quiz_question.quiz_id', 'quiz_question.content', 'quiz.title')
            ->havingRaw('SUM(CASE WHEN quiz_answer.correct = 0 THEN 1 ELSE 0 END) > 0')
            ->orderByDesc('misses')->orderBy('quiz_question.id')->limit(5)->get()
            ->map(fn (TakeAnswer $question): array => [
                'id' => $question->id, 'quiz_id' => $question->quiz_id,
                'content' => $question->content, 'quiz_title' => $question->quiz_title,
                'attempts' => (int) $question->attempts, 'misses' => (int) $question->misses,
                'missRate' => round(100 * $question->misses / $question->attempts, 1),
            ]);

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => [
                'totalUsers' => (int) $users->total,
                'hostUsers' => (int) $users->hosts,
                'totalQuizzes' => (int) $quizzes->total,
                'publishedQuizzes' => (int) $quizzes->published_count,
                'draftQuizzes' => (int) $quizzes->drafts,
                'archivedQuizzes' => (int) $quizzes->archived,
                'totalTakes' => (int) $takes->total,
                'completedTakes' => (int) $takes->completed,
                'averageScore' => $takes->average_score === null ? null : round((float) $takes->average_score, 2),
            ],
            'recentUsers' => User::query()->orderByDesc('registered_at')->orderByDesc('id')->limit(5)
                ->get(['id', 'user_name', 'email', 'host', 'registered_at'])->map(fn (User $user): array => [
                    'id' => $user->id, 'user_name' => $user->user_name, 'email' => $user->email,
                    'host' => $user->host, 'registered_at' => $user->registered_at?->toIso8601String(),
                ]),
            'monthlyGrowth' => $monthlyGrowth,
            'dailyTrend' => $dailyTrend,
            'missedQuestions' => $missedQuestions,
        ]);
    }

    private function dailyCounts(Builder $query, string $column, string $start): Collection
    {
        return $query->where($column, '>=', $start)->where($column, '<=', now())
            ->selectRaw("SUBSTR($column, 1, 10) AS period, COUNT(*) AS total")
            ->groupBy('period')->pluck('total', 'period');
    }
}
