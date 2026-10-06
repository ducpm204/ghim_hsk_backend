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
        $user = User::query()->where('user_name', 'admin')->firstOrFail();

        $quiz = Quiz::updateOrCreate(
            ['slug' => 'toeic-vocabulary-demo'],
            [
                'host_id' => $user->id,
                'title' => 'TOEIC Vocabulary Demo',
                'meta_title' => 'TOEIC Vocabulary Demo',
                'summary' => 'Demo quiz for learner API',
                'type' => 1,
                'score' => 10,
                'published' => true,
                'created_at' => now(),
                'published_at' => now(),
                'content' => 'Vocabulary practice',
            ]
        );

        $question = QuizQuestion::updateOrCreate(
            ['quiz_id' => $quiz->id, 'content' => 'What does "purchase" mean?'],
            [
                'type' => 'vocabulary',
                'active' => true,
                'level' => 1,
                'score' => 10,
                'created_at' => now(),
                'content' => 'What does "purchase" mean?',
            ]
        );

        QuizAnswer::updateOrCreate(
            ['quiz_id' => $quiz->id, 'question_id' => $question->id, 'content' => 'Mua hàng'],
            ['active' => true, 'correct' => true, 'created_at' => now(), 'content' => 'Mua hàng']
        );

        QuizAnswer::updateOrCreate(
            ['quiz_id' => $quiz->id, 'question_id' => $question->id, 'content' => 'Bán hàng'],
            ['active' => true, 'correct' => false, 'created_at' => now(), 'content' => 'Bán hàng']
        );
    }
}
