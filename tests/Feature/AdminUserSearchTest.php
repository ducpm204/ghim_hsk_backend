<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminUserSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_search_matches_actual_username_and_email_and_escapes_wildcards(): void
    {
        $this->withoutVite();
        $this->actingAs(Admin::factory()->create(), 'admin');
        $user = User::factory()->create(['user_name' => '中文_Student', 'email' => 'target@example.com']);
        User::factory()->create(['user_name' => 'AnotherStudent']);

        $this->get('/admin/users?search='.urlencode('中文'))->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Users/Index')->has('users.data', 1)->where('users.data.0.id', $user->id));
        $this->get('/admin/users?free_word=target%40example.com')->assertInertia(fn (Assert $page) => $page->has('users.data', 1)->where('users.data.0.id', $user->id));
        $this->get('/admin/users?search=%25')->assertInertia(fn (Assert $page) => $page->has('users.data', 0));
        $this->get('/admin/users?search=_')->assertInertia(fn (Assert $page) => $page->has('users.data', 1)->where('users.data.0.id', $user->id));
    }

    public function test_user_list_uses_allowed_page_sizes_and_defaults_invalid_sizes(): void
    {
        $this->withoutVite();
        $this->actingAs(Admin::factory()->create(), 'admin');
        User::factory()->count(23)->create();

        foreach (['', '?per_page=999999', '?per_page=0', '?per_page=-1', '?per_page=abc', '?per_page[]=20'] as $query) {
            $this->get('/admin/users'.$query)->assertSessionHasNoErrors()->assertInertia(fn (Assert $page) => $page
                ->where('users.per_page', 10)->where('filters.per_page', 10)->has('users.data', 10));
        }
        foreach ([10, 20, 50, 100] as $perPage) {
            $this->get('/admin/users?per_page='.$perPage)->assertInertia(fn (Assert $page) => $page
                ->where('users.per_page', $perPage)->has('users.data', min($perPage, 23)));
        }
        $this->get('/admin/users?per_page=20&page=2')->assertInertia(fn (Assert $page) => $page
            ->where('users.current_page', 2)->has('users.data', 3));
        $this->get('/admin/users?per_page=20&page=999')->assertInertia(fn (Assert $page) => $page
            ->where('users.current_page', 1)->where('users.per_page', 20)->has('users.data', 20));
    }

    public function test_user_dates_are_serialized_as_iso_instead_of_ambiguous_day_first_strings(): void
    {
        $user = User::factory()->create(['registered_at' => '2026-10-27 10:30:00', 'last_login' => '2026-10-27 11:30:00']);

        $this->assertSame('2026-10-27T10:30:00.000000Z', $user->toArray()['registered_at']);
        $this->assertSame('2026-10-27T11:30:00.000000Z', $user->toArray()['last_login']);
    }
}
