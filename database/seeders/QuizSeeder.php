<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->where('userName', 'admin')->firstOrFail();

        $quiz = Quiz::updateOrCreate(
            ['slug' => 'toeic-vocabulary-demo'],
            [
                'hostId' => $user->id,
                'title' => 'TOEIC Vocabulary Demo',
                'metaTitle' => 'TOEIC Vocabulary Demo',
                'summary' => 'Demo quiz for learner API',
                'type' => 1,
                'score' => 10,
                'published' => true,
                'createdAt' => now(),
                'publishedAt' => now(),
                'content' => 'Vocabulary practice',
            ]
        );

        $question = QuizQuestion::updateOrCreate(
            ['quizId' => $quiz->id, 'content' => 'What does "purchase" mean?'],
            [
                'type' => 'vocabulary',
                'active' => true,
                'level' => 1,
                'score' => 10,
                'createdAt' => now(),
                'content' => 'What does "purchase" mean?',
            ]
        );

        QuizAnswer::updateOrCreate(
            ['quizId' => $quiz->id, 'questionId' => $question->id, 'content' => 'Mua hàng'],
            ['active' => true, 'correct' => true, 'createdAt' => now(), 'content' => 'Mua hàng']
        );

        QuizAnswer::updateOrCreate(
            ['quizId' => $quiz->id, 'questionId' => $question->id, 'content' => 'Bán hàng'],
            ['active' => true, 'correct' => false, 'createdAt' => now(), 'content' => 'Bán hàng']
        );
    }
}
