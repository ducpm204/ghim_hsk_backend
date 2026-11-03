<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizQuestion;
use App\Models\User;
use Database\Seeders\Hsk2026VocabularySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hsk2026VocabularySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_quizzes_need_no_user_and_reseeding_only_clears_legacy_ownership(): void
    {
        $this->seed(Hsk2026VocabularySeeder::class);

        $intro = Quiz::query()->where('slug', 'hsk2026-0-pinyin-001')->firstOrFail();
        $this->assertSame(25, $intro->questions()->count());
        $this->assertSame('HSK0', $intro->metas()->where('key', 'level')->value('content'));
        $this->assertSame(0, Quiz::query()->where('slug', 'like', 'hsk2026-7-9-pinyin-%')->count());

        $this->assertDatabaseCount('users', 0);
        $this->assertGreaterThan(0, Quiz::query()->count());
        $this->assertSame(0, Quiz::query()->whereNotNull('host_id')->count());
        $quiz = Quiz::query()->firstOrFail();
        $question = $quiz->questions()->firstOrFail();
        $answer = $question->answers()->where('correct', true)->firstOrFail();
        $counts = [Quiz::query()->count(), QuizQuestion::query()->count(), QuizAnswer::query()->count()];
        $user = User::factory()->create();
        $quiz->update(['host_id' => $user->id, 'title' => 'Admin edited title']);
        $take = $quiz->takes()->create(['user_id' => $user->id, 'status' => 'completed', 'score' => 1]);
        $takeAnswer = $take->answers()->create(['question_id' => $question->id, 'answer_id' => $answer->id, 'active' => true]);
        $userQuiz = Quiz::factory()->for($user, 'host')->create();

        $legacy = Quiz::factory()->create(['slug' => 'hsk2026-7-9-pinyin-001']);
        $legacyQuestion = $legacy->questions()->create(['content' => 'Legacy', 'type' => 'single_choice', 'active' => true, 'score' => 1]);
        $legacyTake = $legacy->takes()->create(['user_id' => $user->id, 'status' => 'completed', 'score' => 0]);
        $this->seed(Hsk2026VocabularySeeder::class);
        $this->assertNotNull($legacy->fresh()->archived_at);
        $this->assertModelExists($legacyQuestion);
        $this->assertModelExists($legacyTake);

        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'host_id' => null, 'title' => 'Admin edited title']);
        $this->assertDatabaseHas('quiz', ['id' => $userQuiz->id, 'host_id' => $user->id]);
        $this->assertDatabaseCount('quiz', $counts[0] + 2);
        $this->assertDatabaseCount('quiz_question', $counts[1] + 1);
        $this->assertDatabaseCount('quiz_answer', $counts[2]);
        $this->assertModelExists($question);
        $this->assertModelExists($answer);
        $this->assertModelExists($take);
        $this->assertModelExists($takeAnswer);

        $quiz->delete();
        $this->seed(Hsk2026VocabularySeeder::class);

        $this->assertSoftDeleted($quiz);
        $this->assertDatabaseCount('quiz', $counts[0] + 2);
        $this->assertDatabaseCount('quiz_question', $counts[1] + 1);
        $this->assertDatabaseCount('quiz_answer', $counts[2]);
    }
}
