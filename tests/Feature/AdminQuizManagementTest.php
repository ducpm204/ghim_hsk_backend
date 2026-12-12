<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class AdminQuizManagementTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->withoutVite();
    }

    private function payload(): array
    {
        return [
            'host_id' => User::factory()->create()->id,
            'title' => 'Chinese practice', 'slug' => 'chinese-practice', 'type' => 1,
            'published' => true, 'level' => 'HSK2', 'hsk_version' => '2026',
            'starts_at' => null, 'ends_at' => null,
            'questions' => [
                ['content' => '你好?', 'active' => true, 'score' => 2, 'answers' => [
                    ['content' => 'Hello', 'correct' => true], ['content' => 'Bye', 'correct' => false],
                ]],
                ['content' => '谢谢?', 'active' => true, 'score' => 3, 'answers' => [
                    ['content' => 'Thanks', 'correct' => true], ['content' => 'Please', 'correct' => false],
                ]],
            ],
        ];
    }

    private function editableQuestions(Quiz $quiz): array
    {
        return $quiz->questions()->with('answers')->get()->map(fn ($question): array => [
            'id' => $question->id, 'content' => $question->content, 'active' => $question->active, 'score' => $question->score,
            'answers' => $question->answers->map(fn ($answer): array => $answer->only(['id', 'content', 'correct']))->all(),
        ])->all();
    }

    public function test_nested_quiz_is_created_with_metadata_derived_score_and_audit(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $data['score'] = 1000;

        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors()->assertRedirectToRoute('admin.quizzes.index');

        $quiz = Quiz::query()->sole();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'score' => 5, 'published' => true]);
        $this->assertDatabaseCount('quiz_question', 2);
        $this->assertDatabaseCount('quiz_answer', 4);
        $this->assertDatabaseHas('quiz_meta', ['quiz_id' => $quiz->id, 'key' => 'level', 'content' => 'HSK2']);
        $this->assertDatabaseHas('quiz_meta', ['quiz_id' => $quiz->id, 'key' => 'hsk_version', 'content' => '2026']);
        $this->assertDatabaseHas('admin_activities', ['subject_id' => $quiz->id, 'subject_type' => 'quiz', 'action' => 'created']);
        $this->get('/admin/quizzes?level=HSK2&hsk_version=2026')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 1));
        $this->get('/admin/quizzes?level=HSK1')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 0));
        $this->get('/admin/quizzes?hsk_version=2.0')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 0));
    }

    public function test_update_preserves_ids_removes_unused_questions_and_keeps_schedule_seconds(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $data['starts_at'] = '2026-11-01T08:00:59';
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $questions = $this->editableQuestions($quiz);
        $keptId = $questions[0]['id'];
        $answerId = $questions[0]['answers'][0]['id'];
        $removedId = $questions[1]['id'];
        $data['questions'] = [$questions[0]];
        $data['questions'][0]['content'] = 'Updated question';
        $data['questions'][0]['answers'][0]['content'] = 'Updated answer';
        $data['level'] = null;
        $data['published'] = false;

        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quiz_question', ['id' => $keptId, 'content' => 'Updated question']);
        $this->assertDatabaseHas('quiz_answer', ['id' => $answerId, 'content' => 'Updated answer']);
        $this->assertSoftDeleted('quiz_question', ['id' => $removedId]);
        $this->assertSame(2, $quiz->answers()->count());
        $this->assertDatabaseCount('quiz_answer', 4);
        $this->assertSoftDeleted('quiz_meta', ['quiz_id' => $quiz->id, 'key' => 'level']);
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'score' => 2, 'starts_at' => '2026-11-01 08:00:59']);
        $this->get("/admin/quizzes/$quiz->id/edit")->assertInertia(fn (Assert $page) => $page->where('quiz.starts_at', '2026-11-01T08:00:59'));
    }

    public function test_invalid_answers_or_empty_publication_create_no_partial_records(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $invalid = $data;
        $invalid['summary'] = ['invalid'];
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('summary');
        $invalid = $data;
        $invalid['questions'] = [];
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('published');
        $invalid = $data;
        $invalid['questions'][0]['answers'][1]['correct'] = true;
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('questions.0.answers');
        $invalid = $data;
        $invalid['questions'][0]['answers'][1]['content'] = '  Hello ';
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('questions.0.answers');
        $invalid = $data;
        $invalid['questions'][0]['answers'] = [['content' => 'Only', 'correct' => true]];
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('questions.0.answers');
        $invalid = $data;
        $invalid['questions'][0]['score'] = 32767;
        $this->post('/admin/quizzes', $invalid)->assertSessionHasErrors('questions');

        $this->assertDatabaseCount('quiz', 0);
        $this->assertDatabaseCount('quiz_question', 0);
        $this->assertDatabaseCount('admin_activities', 0);
    }

    public function test_foreign_question_and_answer_ids_are_rejected_without_changes(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $other = Quiz::factory()->create();
        $foreign = $other->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => 'Foreign']);
        $answer = $foreign->answers()->create(['quiz_id' => $other->id, 'content' => 'Foreign answer', 'active' => true, 'correct' => true]);
        $data['questions'] = $this->editableQuestions($quiz);
        $invalid = $data;
        $invalid['questions'][0]['id'] = $foreign->id;
        $this->put("/admin/quizzes/$quiz->id", $invalid)->assertSessionHasErrors('questions.0.id');
        $invalid = $data;
        $invalid['questions'][0]['answers'][0]['id'] = $answer->id;
        $this->put("/admin/quizzes/$quiz->id", $invalid)->assertSessionHasErrors('questions.0.answers.0.id');

        $this->assertDatabaseHas('quiz_answer', ['id' => $answer->id, 'content' => 'Foreign answer']);
        $this->assertDatabaseCount('admin_activities', 2);
    }

    public function test_attempts_lock_question_edits_but_allow_metadata_and_archive_restore(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'in_progress']);
        $data['questions'] = $this->editableQuestions($quiz);
        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasErrors('questions');
        unset($data['questions']);
        $data['title'] = 'Metadata updated';
        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasNoErrors();
        $this->get("/admin/quizzes/$quiz->id/edit")->assertInertia(fn (Assert $page) => $page->where('questionsLocked', true));
        $this->delete("/admin/quizzes/$quiz->id")->assertRedirectToRoute('admin.quizzes.index');
        $this->assertModelExists($quiz);
        $this->assertModelExists($take);
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'published' => false, 'score' => 5]);
        $this->get('/admin/quizzes?archived=1')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 1));
        $this->get('/admin/quizzes')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 0));
        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasErrors('published');
        $this->patch("/admin/quizzes/$quiz->id/restore")->assertRedirect();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'archived_at' => null, 'published' => false]);
        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('admin_activities', ['subject_id' => $quiz->id, 'action' => 'archived']);
        $this->assertDatabaseHas('admin_activities', ['subject_id' => $quiz->id, 'action' => 'restored']);
    }

    public function test_archived_quizzes_are_hidden_from_learner_api_and_history_is_retained(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $this->patch("/admin/quizzes/$quiz->id/archive")->assertRedirect();
        $this->withToken(JWTAuth::fromUser(User::findOrFail($data['host_id'])));

        $this->getJson('/api/v1/quizzes?hsk_version=2026')->assertJsonCount(0, 'quizzes');
        $this->getJson("/api/v1/quizzes/$quiz->id")->assertJsonPath('status_code', 404);
        $this->assertDatabaseCount('quiz_question', 2);
        $this->assertDatabaseCount('quiz_answer', 4);
    }

    public function test_soft_delete_without_attempts_retains_audit_record(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();

        $this->delete("/admin/quizzes/$quiz->id")->assertRedirectToRoute('admin.quizzes.index');

        $this->assertSoftDeleted($quiz);
        $this->assertSame(0, $quiz->questions()->count());
        $this->assertSame(0, $quiz->answers()->count());
        $this->assertDatabaseHas('admin_activities', ['subject_id' => $quiz->id, 'action' => 'deleted', 'description' => 'Chinese practice']);
        $this->get('/admin/activities?action=deleted&search=Chinese')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Activities/Index')->where('activities.total', 1)->missing('activities.data.0.admin.password'));
    }

    public function test_soft_deleting_users_keeps_their_quizzes_and_attempts(): void
    {
        $this->loginAdmin();
        $quiz = Quiz::factory()->create();
        $learner = User::factory()->create();
        $take = $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'completed']);

        $this->delete('/admin/users/'.$quiz->host_id)->assertSessionHas('success', 'users.deleteSuccess');
        $this->delete('/admin/users/'.$learner->id)->assertSessionHas('success', 'users.deleteSuccess');

        $this->assertModelExists($quiz);
        $this->assertSoftDeleted($learner);
        $this->assertSoftDeleted('users', ['id' => $quiz->host_id]);
        $this->assertModelExists($take);
    }

    public function test_admin_authentication_limits_requests_and_rejects_malformed_email(): void
    {
        $this->postJson('/admin/login', ['email' => ['invalid'], 'password' => 'password'])->assertUnprocessable();
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/admin/login', ['email' => 'limited@example.com', 'password' => 'password'])->assertRedirect()->assertSessionHasErrors('email');
        }
        $this->postJson('/admin/login', ['email' => 'limited@example.com', 'password' => 'password'])->assertTooManyRequests();
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->postJson('/admin/forgot-password', ['email' => 'bad'])->assertUnprocessable();
        }
        $this->postJson('/admin/forgot-password', ['email' => 'bad'])->assertTooManyRequests();
    }

    public function test_legacy_quiz_with_invalid_answers_and_attempts_can_be_unpublished(): void
    {
        $this->loginAdmin();
        $data = $this->payload();
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed']);
        $quiz->questions()->firstOrFail()->answers()->update(['correct' => true]);
        unset($data['questions']);
        $data['published'] = false;

        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'published' => false]);
    }
}
