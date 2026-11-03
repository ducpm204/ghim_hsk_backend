<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminQuizTest extends TestCase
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
            'title' => '中文 HSK', 'slug' => 'hsk-practice', 'meta_title' => 'HSK practice',
            'summary' => 'Practice Chinese', 'content' => 'Instructions',
            'type' => 1, 'published' => false, 'hsk_version' => '2.0', 'questions' => [],
            'starts_at' => '2026-11-01T08:00', 'ends_at' => '2026-11-02T09:00',
        ];
    }

    public function test_guests_and_learners_cannot_manage_quizzes(): void
    {
        $quiz = Quiz::factory()->create();
        foreach (['/admin/quizzes', '/admin/quizzes/create', "/admin/quizzes/$quiz->id", "/admin/quizzes/$quiz->id/edit"] as $url) {
            $this->get($url)->assertRedirectContains('/admin/login');
        }
        $this->actingAs(User::factory()->create(), 'web');
        $this->post('/admin/quizzes', [])->assertRedirectContains('/admin/login');
        $this->put("/admin/quizzes/$quiz->id", ['title' => 'Changed'])->assertRedirectContains('/admin/login');
        $this->delete("/admin/quizzes/$quiz->id")->assertRedirectContains('/admin/login');
        $this->assertModelExists($quiz);
        $this->assertDatabaseMissing('quiz', ['title' => 'Changed']);
    }

    public function test_admin_can_create_and_edit_a_common_quiz_without_a_host(): void
    {
        $this->loginAdmin();
        $payload = array_replace($this->payload(), ['host_id' => null]);

        $this->post('/admin/quizzes', $payload)->assertSessionHasNoErrors()->assertRedirectToRoute('admin.quizzes.index');
        $quiz = Quiz::query()->sole();
        $this->assertNull($quiz->host_id);
        $this->get('/admin/quizzes')->assertInertia(fn (Assert $page) => $page->where('quizzes.data.0.host', null));
        $this->get('/admin/quizzes/'.$quiz->id)->assertInertia(fn (Assert $page) => $page->where('quiz.host', null));
        $this->get('/admin/quizzes/'.$quiz->id.'/edit')->assertInertia(fn (Assert $page) => $page->where('quiz.host_id', null));
        $payload['title'] = 'Edited common quiz';
        $payload['host_id'] = '';
        $this->put('/admin/quizzes/'.$quiz->id, $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'host_id' => null, 'title' => 'Edited common quiz']);
        $payload['host_id'] = 999999;
        $this->put('/admin/quizzes/'.$quiz->id, $payload)->assertSessionHasErrors('host_id');
    }

    public function test_admin_can_list_filter_sort_and_paginate_quizzes(): void
    {
        $this->loginAdmin();
        $host = User::factory()->create(['user_name' => 'QuizHost']);
        $first = Quiz::factory()->for($host, 'host')->create(['title' => 'Alpha', 'published' => true]);
        Quiz::factory()->for($host, 'host')->create(['title' => 'Beta', 'published' => true]);
        Quiz::factory()->create(['title' => 'Draft', 'published' => false]);
        Quiz::factory()->count(10)->create();

        $this->get('/admin/quizzes?search=QuizHost&published=1&sort=title&direction=asc&per_page=10')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Quizzes/Index')->has('quizzes.data', 2)
            ->where('quizzes.data.0.id', $first->id)->where('quizzes.data.0.host.user_name', 'QuizHost')
            ->where('quizzes.data.0.questions_count', 0)->where('quizzes.total', 2));
        $this->get('/admin/quizzes?per_page=10&page=2')->assertInertia(fn (Assert $page) => $page
            ->has('quizzes.data', 3)->where('quizzes.current_page', 2));
        $this->get('/admin/quizzes?search=&published=&page=999')->assertInertia(fn (Assert $page) => $page
            ->where('quizzes.current_page', 1)->where('quizzes.total', 13));
        $this->get('/admin/quizzes?published=0')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 11));
        $this->get('/admin/quizzes?search=%25')->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 0));
    }

    public function test_invalid_list_parameters_are_rejected(): void
    {
        $this->loginAdmin();

        $this->get('/admin/quizzes?sort=password_hash&direction=invalid&per_page=999&page=0&published=bad&search[]=bad')
            ->assertSessionHasErrors(['sort', 'direction', 'per_page', 'page', 'published', 'search']);
    }

    public function test_admin_can_create_view_edit_and_update_quiz_without_losing_questions(): void
    {
        $this->loginAdmin();
        $this->freezeTime();
        $payload = $this->payload();
        $this->get('/admin/quizzes?search=HSK')->assertOk();
        $this->get('/admin/quizzes/create')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Quizzes/Create')->has('hosts', 1)->where('timezone', config('app.timezone'))
            ->where('indexUrl', fn (string $url): bool => str_contains($url, 'search=HSK')));

        $this->post('/admin/quizzes', $payload + ['created_at' => '2000-01-01', 'published_at' => '2000-01-01'])
            ->assertRedirectToRoute('admin.quizzes.index')->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'title' => '中文 HSK', 'published' => false, 'published_at' => null, 'score' => 0]);
        $question = $quiz->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => '你好?']);
        $correctAnswer = $question->answers()->create(['quiz_id' => $quiz->id, 'active' => true, 'correct' => true, 'content' => 'Hello']);
        $wrongAnswer = $question->answers()->create(['quiz_id' => $quiz->id, 'active' => true, 'correct' => false, 'content' => 'Bye']);
        $this->get("/admin/quizzes/$quiz->id")->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Quizzes/Show')->where('quiz.questions.0.answers.0.correct', true)->where('quiz.takes_count', 0));
        $this->get("/admin/quizzes/$quiz->id/edit")->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Quizzes/Edit')->where('quiz.starts_at', '2026-11-01T08:00:00'));
        $payload['questions'] = [[
            'id' => $question->id, 'content' => '你好?', 'active' => true, 'score' => 1,
            'answers' => [
                ['id' => $correctAnswer->id, 'content' => 'Hello', 'correct' => true],
                ['id' => $wrongAnswer->id, 'content' => 'Bye', 'correct' => false],
            ],
        ]];
        $payload['published'] = true;
        $payload['title'] = 'Updated';
        $this->put("/admin/quizzes/$quiz->id", $payload)->assertRedirectToRoute('admin.quizzes.show', $quiz)->assertSessionHasNoErrors();
        $publishedAt = $quiz->fresh()->published_at;
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'title' => 'Updated', 'published' => true, 'published_at' => now()->toDateTimeString(), 'score' => 1]);
        $this->assertDatabaseCount('quiz_question', 1);
        $this->assertDatabaseCount('quiz_answer', 2);
        $this->get("/admin/quizzes/$quiz->id")->assertInertia(fn (Assert $page) => $page->where('flash.success', 'quizzes.updateSuccess'));
        $this->travel(1)->hours();
        $this->put("/admin/quizzes/$quiz->id", $payload)->assertSessionHasNoErrors();
        $this->assertSame($publishedAt->toDateTimeString(), $quiz->fresh()->published_at->toDateTimeString());
        $payload['published'] = false;
        $payload['starts_at'] = '';
        $payload['ends_at'] = '';
        $this->put("/admin/quizzes/$quiz->id", $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'published' => false, 'published_at' => null, 'starts_at' => null, 'ends_at' => null]);
    }

    public function test_invalid_quiz_data_leaves_records_unchanged(): void
    {
        $this->loginAdmin();
        $payload = $this->payload();
        $existing = Quiz::factory()->create(['slug' => 'taken']);
        $this->post('/admin/quizzes', [])->assertSessionHasErrors(['host_id', 'title', 'slug', 'type', 'published', 'hsk_version', 'questions']);
        foreach ([
            ['host_id' => 99999], ['title' => str_repeat('a', 76)], ['meta_title' => str_repeat('a', 101)],
            ['slug' => 'taken'], ['slug' => 'bad slug'], ['slug' => str_repeat('a', 101)],
            ['summary' => str_repeat('😀', 70)], ['content' => str_repeat('a', 16001)],
            ['type' => -1], ['type' => 32768], ['published' => 'bad'],
            ['starts_at' => 'bad-date'], ['ends_at' => '2026-10-01T08:00'],
        ] as $invalid) {
            $this->post('/admin/quizzes', array_replace($payload, $invalid))->assertSessionHasErrors(array_keys($invalid));
        }
        $this->put("/admin/quizzes/$existing->id", array_replace($payload, ['host_id' => 99999]))->assertSessionHasErrors('host_id');
        $this->assertDatabaseCount('quiz', 1);
        $this->assertDatabaseHas('quiz', ['id' => $existing->id, 'slug' => 'taken']);
    }

    public function test_delete_archives_quiz_with_attempts_and_preserves_its_dependent_data(): void
    {
        $this->loginAdmin();
        $quiz = Quiz::factory()->create();
        $other = Quiz::factory()->create();
        $quiz->metas()->create(['key' => 'level', 'content' => 'HSK1']);
        $question = $quiz->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => '你好?']);
        $answer = $question->answers()->create(['quiz_id' => $quiz->id, 'active' => true, 'correct' => true, 'content' => 'Hello']);
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed', 'score' => 1, 'published' => true]);
        $take->answers()->create(['question_id' => $question->id, 'answer_id' => $answer->id, 'active' => true]);

        $this->delete("/admin/quizzes/$quiz->id")->assertRedirectToRoute('admin.quizzes.index');

        $this->assertModelExists($quiz);
        $this->assertModelExists($other);
        $this->assertNotNull($quiz->fresh()->archived_at);
        $this->assertFalse($quiz->fresh()->published);
        $this->assertDatabaseCount('quiz_meta', 1);
        $this->assertDatabaseCount('quiz_question', 1);
        $this->assertDatabaseCount('quiz_answer', 1);
        $this->assertDatabaseCount('take', 1);
        $this->assertDatabaseCount('take_answer', 1);
    }

    public function test_delete_soft_deletes_unused_quiz_and_its_dependent_data_only(): void
    {
        $this->loginAdmin();
        $quiz = Quiz::factory()->create();
        $other = Quiz::factory()->create();
        $quiz->metas()->create(['key' => 'level', 'content' => 'HSK1']);
        $question = $quiz->questions()->create(['type' => 'single_choice', 'active' => true, 'score' => 1, 'content' => '你好?']);
        $question->answers()->create(['quiz_id' => $quiz->id, 'active' => true, 'correct' => true, 'content' => 'Hello']);

        $this->delete("/admin/quizzes/$quiz->id")->assertRedirectToRoute('admin.quizzes.index');

        $this->assertSoftDeleted($quiz);
        $this->assertModelExists($other);
        $this->assertSoftDeleted('quiz_meta', ['quiz_id' => $quiz->id]);
        $this->assertSoftDeleted('quiz_question', ['quiz_id' => $quiz->id]);
        $this->assertSoftDeleted('quiz_answer', ['quiz_id' => $quiz->id]);
    }

    public function test_client_score_cannot_override_the_derived_quiz_total(): void
    {
        $this->loginAdmin();
        $payload = $this->payload();

        $this->post('/admin/quizzes', $payload + ['score' => -1])->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $this->put("/admin/quizzes/$quiz->id", $payload + ['score' => 32768])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'score' => 0]);
    }

    public function test_missing_quiz_returns_not_found(): void
    {
        $this->loginAdmin();

        $this->get('/admin/quizzes/999')->assertNotFound();
        $this->get('/admin/quizzes/999/edit')->assertNotFound();
        $this->put('/admin/quizzes/999', $this->payload())->assertNotFound();
        $this->delete('/admin/quizzes/999')->assertNotFound();
    }
}
