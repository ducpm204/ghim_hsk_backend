<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\TopicSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class AdminTopicTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->withoutVite();
    }

    private function topicData(): array
    {
        return ['name' => '旅行', 'slug' => 'travel', 'description' => 'Travel practice', 'active' => true, 'sort_order' => 2];
    }

    private function quizData(?int $topicId): array
    {
        return ['host_id' => User::factory()->create()->id, 'topic_id' => $topicId,
            'title' => 'Travel Chinese', 'slug' => 'travel-chinese', 'type' => 1,
            'published' => false, 'hsk_version' => '2.0', 'questions' => []];
    }

    private function apiQuizData(?int $topicId): array
    {
        return ['title' => 'Travel Chinese', 'topic_id' => $topicId, 'level' => 'HSK1', 'questions' => [
            ['content' => '你好 means?', 'answers' => [['content' => 'Hello'], ['content' => 'Bye']], 'correct_answer_index' => 0],
        ]];
    }

    public function test_guest_and_learner_cannot_manage_topics(): void
    {
        $topic = Topic::factory()->create();
        $this->get('/admin/topics')->assertRedirectContains('/admin/login');
        $this->get('/admin/topics/create')->assertRedirectContains('/admin/login');
        $this->get("/admin/topics/$topic->id")->assertRedirectContains('/admin/login');
        $this->actingAs(User::factory()->create(), 'web');
        $this->post('/admin/topics', $this->topicData())->assertRedirectContains('/admin/login');
        $this->put("/admin/topics/$topic->id", $this->topicData())->assertRedirectContains('/admin/login');
        $this->delete("/admin/topics/$topic->id")->assertRedirectContains('/admin/login');
        $this->assertModelExists($topic);
        $this->assertDatabaseCount('topics', 1);
    }

    public function test_topic_crud_uses_validation_and_records_admin_activity(): void
    {
        $this->loginAdmin();
        $data = $this->topicData();
        $this->get('/admin/topics?search=travel')->assertOk();
        $this->get('/admin/topics/create')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Topics/Create')->where('indexUrl', fn (string $url): bool => str_contains($url, 'search=travel')));
        $this->post('/admin/topics', $data + ['id' => 999])->assertSessionHasNoErrors()->assertRedirectToRoute('admin.topics.index');
        $topic = Topic::query()->sole();
        $this->assertDatabaseHas('topics', ['id' => $topic->id, 'name' => '旅行', 'active' => true, 'sort_order' => 2]);
        $this->get("/admin/topics/$topic->id")->assertInertia(fn (Assert $page) => $page->component('Admin/Topics/Show')->where('topic.quizzes_count', 0));
        $this->get("/admin/topics/$topic->id/edit")->assertInertia(fn (Assert $page) => $page->component('Admin/Topics/Edit')->where('topic.slug', 'travel'));
        $data['name'] = 'Updated travel';
        $data['active'] = false;
        $this->put("/admin/topics/$topic->id", $data)->assertSessionHasNoErrors()->assertRedirectToRoute('admin.topics.show', $topic);
        $this->assertDatabaseHas('topics', ['id' => $topic->id, 'name' => 'Updated travel', 'active' => false]);
        $this->delete("/admin/topics/$topic->id")->assertRedirectToRoute('admin.topics.index');
        $this->assertSoftDeleted($topic);
        foreach (['created', 'updated', 'deleted'] as $action) {
            $this->assertDatabaseHas('admin_activities', ['subject_type' => 'topic', 'subject_id' => $topic->id, 'action' => $action]);
        }
    }

    public function test_topic_list_filters_counts_and_orders_before_paginating(): void
    {
        $this->loginAdmin();
        $first = Topic::factory()->create(['name' => 'Travel A', 'slug' => 'travel-a', 'sort_order' => 0]);
        Topic::factory()->create(['name' => 'Travel B', 'slug' => 'travel-b', 'sort_order' => 1]);
        Topic::factory()->count(11)->create(['active' => false, 'sort_order' => 100]);
        Quiz::factory()->for($first)->create();
        $this->get('/admin/topics?search=Travel&active=1')->assertInertia(fn (Assert $page) => $page
            ->where('topics.total', 2)->where('topics.data.0.id', $first->id)->where('topics.data.0.quizzes_count', 1));
        $this->get('/admin/topics?active=0')->assertInertia(fn (Assert $page) => $page->where('topics.total', 11));
        $this->get('/admin/topics?per_page=10&page=2')->assertInertia(fn (Assert $page) => $page->has('topics.data', 3)->where('topics.current_page', 2));
        $this->get('/admin/topics?search=&active=&page=999')->assertInertia(fn (Assert $page) => $page->where('topics.current_page', 1));
        $this->get('/admin/topics?search=%25')->assertInertia(fn (Assert $page) => $page->where('topics.total', 0));
        $this->get("/admin/topics/$first->id")->assertInertia(fn (Assert $page) => $page->has('quizzes.data', 1));
    }

    public function test_invalid_topic_data_leaves_database_unchanged(): void
    {
        $this->loginAdmin();
        $topic = Topic::factory()->create(['slug' => 'taken']);
        $this->post('/admin/topics', [])->assertSessionHasErrors(['name', 'slug', 'active', 'sort_order']);
        foreach ([['name' => str_repeat('a', 101)], ['slug' => 'taken'], ['slug' => 'bad slug'], ['slug' => str_repeat('a', 101)],
            ['active' => 'bad'], ['sort_order' => -1], ['sort_order' => 65536], ['description' => str_repeat('a', 4001)]] as $invalid) {
            $this->post('/admin/topics', array_replace($this->topicData(), $invalid))->assertSessionHasErrors(array_keys($invalid));
        }
        $this->get('/admin/topics?search[]=x&active=bad&per_page=999&page=0')->assertSessionHasErrors(['search', 'active', 'per_page', 'page']);
        $this->put("/admin/topics/$topic->id", array_replace($this->topicData(), ['name' => '']))->assertSessionHasErrors('name');
        $this->assertDatabaseCount('topics', 1);
        $this->assertDatabaseCount('admin_activities', 0);
        $this->assertDatabaseHas('topics', ['id' => $topic->id, 'slug' => 'taken']);
    }

    public function test_admin_can_assign_filter_clear_and_retain_an_inactive_current_topic(): void
    {
        $this->loginAdmin();
        $current = Topic::factory()->create();
        $inactive = Topic::factory()->create(['active' => false]);
        $data = $this->quizData($current->id);
        $this->post('/admin/quizzes', $data)->assertSessionHasNoErrors();
        $quiz = Quiz::query()->sole();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'topic_id' => $current->id]);
        $this->get('/admin/quizzes?topic_id='.$current->id)->assertInertia(fn (Assert $page) => $page
            ->where('quizzes.total', 1)->where('quizzes.data.0.topic.name', $current->name));
        $this->get('/admin/quizzes?topic_id='.$inactive->id)->assertInertia(fn (Assert $page) => $page->where('quizzes.total', 0));
        $current->update(['active' => false]);
        $this->get('/admin/quizzes/create')->assertInertia(fn (Assert $page) => $page->has('topics', 0));
        $this->get("/admin/quizzes/$quiz->id/edit")->assertInertia(fn (Assert $page) => $page->has('topics', 1)->where('topics.0.id', $current->id));
        $this->put("/admin/quizzes/$quiz->id", $data)->assertSessionHasNoErrors();
        $this->put("/admin/quizzes/$quiz->id", array_replace($data, ['topic_id' => $inactive->id]))->assertSessionHasErrors('topic_id');
        $this->put("/admin/quizzes/$quiz->id", array_replace($data, ['topic_id' => 99999]))->assertSessionHasErrors('topic_id');
        $this->put("/admin/quizzes/$quiz->id", array_replace($data, ['topic_id' => null]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'topic_id' => null]);
        $data['slug'] = 'new-with-inactive-topic';
        $this->post('/admin/quizzes', $data)->assertSessionHasErrors('topic_id');
    }

    public function test_deleting_a_topic_keeps_quizzes_questions_and_attempts(): void
    {
        $this->loginAdmin();
        $topic = Topic::factory()->create();
        $quiz = Quiz::factory()->for($topic)->create();
        $question = $quiz->questions()->create(['content' => 'Question', 'type' => 'single_choice', 'active' => true, 'score' => 1]);
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed']);

        $this->delete("/admin/topics/$topic->id")->assertRedirectToRoute('admin.topics.index');

        $this->assertSoftDeleted($topic);
        $this->assertModelExists($quiz);
        $this->assertModelExists($question);
        $this->assertModelExists($take);
        $this->assertDatabaseHas('quiz', ['id' => $quiz->id, 'topic_id' => null]);
    }

    public function test_learner_api_creates_filters_and_returns_topics_without_hiding_inactive_assignments(): void
    {
        $topic = Topic::factory()->create(['name' => 'Travel', 'slug' => 'travel']);
        $other = Topic::factory()->create();
        $user = User::factory()->create();
        $this->withToken(JWTAuth::fromUser($user));
        $quiz = $this->postJson('/api/v1/quizzes', $this->apiQuizData($topic->id))->assertCreated()
            ->assertJsonPath('quiz.topic', ['id' => $topic->id, 'name' => 'Travel', 'slug' => 'travel'])->json('quiz');
        $this->postJson('/api/v1/quizzes', $this->apiQuizData(null))->assertCreated()->assertJsonPath('quiz.topic', null);
        $this->getJson('/api/v1/quizzes?topic_id='.$topic->id)->assertJsonCount(1, 'quizzes');
        $this->getJson('/api/v1/quizzes?topic_id='.$other->id)->assertJsonCount(0, 'quizzes');
        $this->getJson('/api/v1/quizzes?topic_id[]=1')->assertUnprocessable();
        $this->getJson('/api/v1/quizzes?topic_id=99999')->assertUnprocessable();
        $topic->update(['active' => false]);
        $this->getJson('/api/v1/quizzes?topic_id='.$topic->id)->assertJsonCount(1, 'quizzes');
        $this->postJson('/api/v1/quizzes', $this->apiQuizData($topic->id))->assertUnprocessable()->assertJsonValidationErrors('topic_id');
        $topic->delete();
        $this->getJson('/api/v1/quizzes/'.$quiz['id'])->assertJsonPath('quiz.topic', null);
    }

    public function test_topic_seeder_is_repeatable_and_keeps_admin_edits(): void
    {
        $this->seed(TopicSeeder::class);
        Topic::where('slug', 'travel')->update(['name' => 'Edited', 'active' => false]);
        $this->seed(TopicSeeder::class);
        $this->assertDatabaseCount('topics', 5);
        $this->assertDatabaseHas('topics', ['slug' => 'travel', 'name' => 'Edited', 'active' => false]);
    }

    public function test_missing_topic_returns_not_found(): void
    {
        $this->loginAdmin();
        $this->get('/admin/topics/99999')->assertNotFound();
        $this->get('/admin/topics/99999/edit')->assertNotFound();
        $this->put('/admin/topics/99999', $this->topicData())->assertNotFound();
        $this->delete('/admin/topics/99999')->assertNotFound();
    }
}
