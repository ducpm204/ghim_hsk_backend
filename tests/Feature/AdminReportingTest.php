<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\Topic;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminReportingTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): void
    {
        $this->withoutVite();
        $this->actingAs(Admin::factory()->create(), 'admin');
    }

    public function test_guests_cannot_view_dashboard_or_attempts(): void
    {
        $quiz = Quiz::factory()->create();
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed']);

        $this->get('/admin')->assertRedirectContains('/admin/login');
        $this->get('/admin/takes')->assertRedirectContains('/admin/login');
        $this->get('/admin/takes/'.$take->id)->assertRedirectContains('/admin/login');
    }

    public function test_empty_dashboard_has_zero_counts_and_no_invented_growth(): void
    {
        $this->loginAdmin();
        $this->travelTo(CarbonImmutable::parse('2026-10-27 12:00:00'));

        $this->get('/admin')->assertInertia(fn (Assert $page) => $page->component('Admin/Dashboard/Index')
            ->where('stats.totalUsers', 0)->where('stats.hostUsers', 0)
            ->where('stats.totalQuizzes', 0)->where('stats.publishedQuizzes', 0)->where('stats.draftQuizzes', 0)->where('stats.archivedQuizzes', 0)
            ->where('stats.totalTakes', 0)->where('stats.completedTakes', 0)->where('stats.averageScore', null)
            ->has('dailyTrend', 7)->where('dailyTrend.6.date', '2026-10-27')->where('dailyTrend.6.takes', 0)
            ->has('monthlyGrowth', 6)->where('monthlyGrowth.5.month', '2026-10')->where('monthlyGrowth.5.users', 0)
            ->has('recentUsers', 0)->has('missedQuestions', 0));
    }

    public function test_admin_pages_share_the_active_menu_for_their_route(): void
    {
        $this->loginAdmin();
        $topic = Topic::factory()->create();
        $quiz = Quiz::factory()->create();
        $menus = ['menuDashboardActive', 'menuUserActive', 'menuQuizActive', 'menuTopicActive', 'menuTakeActive', 'menuActivityActive'];
        $pages = [
            '/admin?period=daily' => 'menuDashboardActive',
            '/admin/users' => 'menuUserActive',
            '/admin/users/'.$quiz->host_id => 'menuUserActive',
            '/admin/quizzes' => 'menuQuizActive',
            '/admin/quizzes/'.$quiz->id => 'menuQuizActive',
            '/admin/topics' => 'menuTopicActive',
            '/admin/topics/'.$topic->id.'/edit' => 'menuTopicActive',
            '/admin/takes' => 'menuTakeActive',
            '/admin/activities' => 'menuActivityActive',
            '/admin/profile' => null,
        ];

        foreach ($pages as $url => $activeMenu) {
            $this->get($url)->assertInertia(function (Assert $page) use ($menus, $activeMenu): void {
                $page->where('isPageGuest', false);
                foreach ($menus as $menu) {
                    $page->where($menu, $menu === $activeMenu);
                }
            });
        }
    }

    public function test_admin_auth_pages_share_guest_state_without_an_active_menu(): void
    {
        $this->withoutVite();
        Admin::factory()->create([
            'reset_password_token' => 'example-token',
            'reset_password_token_expire' => now()->addHour(),
        ]);

        foreach (['/admin/login', '/admin/forgot-password', '/admin/reset-password/example-token'] as $url) {
            $this->get($url)->assertInertia(fn (Assert $page) => $page
                ->where('isPageGuest', true)->where('menuDashboardActive', false)
                ->where('menuUserActive', false)->where('menuQuizActive', false)
                ->where('menuTopicActive', false)->where('menuTakeActive', false)
                ->where('menuActivityActive', false));
        }
    }

    public function test_dashboard_uses_record_dates_and_completed_answers_for_statistics(): void
    {
        $this->loginAdmin();
        $this->travelTo(CarbonImmutable::parse('2026-10-27 12:00:00'));
        $host = User::factory()->create(['host' => true, 'registered_at' => now()]);
        $learner = User::factory()->create(['registered_at' => now()->subDay()]);
        User::factory()->create(['registered_at' => '2026-04-01 12:00:00']);
        $quiz = Quiz::factory()->for($host, 'host')->create(['title' => 'Published', 'published' => true, 'created_at' => now()]);
        Quiz::factory()->for($host, 'host')->create(['published' => false, 'created_at' => '2026-09-15 12:00:00']);
        $archived = Quiz::factory()->for($host, 'host')->create(['published' => true]);
        $archived->forceFill(['archived_at' => now()])->save();
        $question = $quiz->questions()->create(['type' => 'single_choice', 'score' => 1, 'active' => true, 'content' => '你好 means?']);
        $wrong = $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'Bye', 'active' => true, 'correct' => false]);
        $right = $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'Hello', 'active' => true, 'correct' => true]);
        $first = $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'completed', 'score' => 1, 'created_at' => now()->subDay(), 'finished_at' => now()]);
        $second = $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'completed', 'score' => 3, 'created_at' => '2026-09-15 12:00:00', 'finished_at' => '2026-09-15 12:10:00']);
        $pending = $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'in_progress', 'score' => 100]);
        $first->answers()->create(['question_id' => $question->id, 'answer_id' => $wrong->id, 'active' => true]);
        $second->answers()->create(['question_id' => $question->id, 'answer_id' => $right->id, 'active' => true]);
        $pending->answers()->create(['question_id' => $question->id, 'answer_id' => $wrong->id, 'active' => true]);

        $this->get('/admin')->assertInertia(fn (Assert $page) => $page
            ->where('stats.totalUsers', 3)->where('stats.hostUsers', 1)
            ->where('stats.totalQuizzes', 3)->where('stats.publishedQuizzes', 1)->where('stats.draftQuizzes', 1)->where('stats.archivedQuizzes', 1)
            ->where('stats.totalTakes', 3)->where('stats.completedTakes', 2)->where('stats.averageScore', 2)
            ->where('dailyTrend.6.users', 1)->where('dailyTrend.5.users', 1)
            ->where('dailyTrend.6.takes', 1)->where('dailyTrend.5.takes', 1)->where('dailyTrend.6.completedTakes', 1)
            ->where('monthlyGrowth.4.month', '2026-09')->where('monthlyGrowth.4.takes', 1)
            ->where('monthlyGrowth.5.users', 2)->where('monthlyGrowth.5.quizzes', 2)
            ->has('missedQuestions', 1)->where('missedQuestions.0.id', $question->id)
            ->where('missedQuestions.0.misses', 1)->where('missedQuestions.0.attempts', 2)->where('missedQuestions.0.missRate', 50)
            ->where('recentUsers.0.id', $host->id)->missing('recentUsers.0.password_hash'));
    }

    public function test_attempt_index_filters_search_quiz_status_and_paginates_without_secrets(): void
    {
        $this->loginAdmin();
        $quiz = Quiz::factory()->create(['title' => 'HSK Practice']);
        $learner = User::factory()->create(['user_name' => 'LearnerName', 'email' => 'learner@example.com']);
        foreach (range(1, 11) as $index) {
            $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'completed', 'score' => $index]);
        }
        $quiz->takes()->create(['user_id' => $learner->id, 'status' => 'in_progress']);
        $other = Quiz::factory()->create();
        $other->takes()->create(['user_id' => $other->host_id, 'status' => 'completed']);

        $this->get('/admin/takes?search=LearnerName&status=completed&quiz_id='.$quiz->id.'&per_page=10&page=2')
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Takes/Index', false)
                ->where('takes.total', 11)->where('takes.current_page', 2)->has('takes.data', 1)
                ->where('takes.data.0.user.email', 'learner@example.com')->missing('takes.data.0.user.password_hash')
                ->missing('takes.data.0.user.mobile')->where('takes.data.0.quiz.id', $quiz->id));
        $this->get('/admin/takes?search=learner%40example.com')->assertInertia(fn (Assert $page) => $page->where('takes.total', 12));
        $this->get('/admin/takes?search=HSK')->assertInertia(fn (Assert $page) => $page->where('takes.total', 12));
        $this->get('/admin/takes?search=%25')->assertInertia(fn (Assert $page) => $page->where('takes.total', 0));
        $this->get('/admin/takes?search=&status=&quiz_id=')->assertInertia(fn (Assert $page) => $page->where('takes.total', 13));
    }

    public function test_attempt_details_include_archived_quiz_and_selected_answers_without_account_secrets(): void
    {
        $this->loginAdmin();
        $quiz = Quiz::factory()->create();
        $quiz->forceFill(['archived_at' => now()])->save();
        $question = $quiz->questions()->create(['type' => 'single_choice', 'score' => 1, 'active' => true, 'content' => 'Question']);
        $answer = $question->answers()->create(['quiz_id' => $quiz->id, 'content' => 'Answer', 'active' => true, 'correct' => true]);
        $take = $quiz->takes()->create(['user_id' => $quiz->host_id, 'status' => 'completed', 'score' => 1]);
        $take->answers()->create(['question_id' => $question->id, 'answer_id' => $answer->id, 'active' => true]);
        $this->get('/admin/takes?status=completed')->assertOk();

        $this->get('/admin/takes/'.$take->id)->assertInertia(fn (Assert $page) => $page->component('Admin/Takes/Show', false)
            ->where('take.id', $take->id)->where('take.answers.0.answer.correct', true)
            ->where('take.answers.0.question.content', 'Question')->where('take.quiz.questions.0.answers.0.content', 'Answer')
            ->has('take.quiz.archived_at')->missing('take.user.password_hash')->missing('take.user.mobile')
            ->where('indexUrl', fn (string $url): bool => str_contains($url, 'status=completed')));
    }

    public function test_attempt_filters_and_missing_attempt_fail_safely(): void
    {
        $this->loginAdmin();

        $this->get('/admin/takes?search[]=bad&status=unknown&per_page=999&page=0&quiz_id=999999')
            ->assertSessionHasErrors(['search', 'status', 'per_page', 'page', 'quiz_id']);
        $this->get('/admin/takes/999999')->assertNotFound();
    }
}
