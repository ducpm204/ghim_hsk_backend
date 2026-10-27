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

    public function test_user_list_rejects_unbounded_pagination_and_invalid_query_types(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        $this->get('/admin/users?search[]=bad&per_page=999999&sort=password_hash&direction=bad&page=-1&host=bad')
            ->assertSessionHasErrors(['search', 'per_page', 'sort', 'direction', 'page', 'host']);
    }

    public function test_user_dates_are_serialized_as_iso_instead_of_ambiguous_day_first_strings(): void
    {
        $user = User::factory()->create(['registered_at' => '2026-10-27 10:30:00', 'last_login' => '2026-10-27 11:30:00']);

        $this->assertSame('2026-10-27T10:30:00.000000Z', $user->toArray()['registered_at']);
        $this->assertSame('2026-10-27T11:30:00.000000Z', $user->toArray()['last_login']);
    }
}
