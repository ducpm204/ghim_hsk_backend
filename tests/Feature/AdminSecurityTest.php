<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_posts_require_csrf_outside_unit_test_bypass(): void
    {
        $this->withoutVite();
        $this->app->instance('env', 'local');

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertStatus(419);
        $this->post('/admin/quizzes', [])->assertStatus(419);
    }

    public function test_active_admin_can_login_with_long_password_and_remember_without_external_redirect(): void
    {
        $this->freezeTime();
        $admin = Admin::factory()->create(['password' => 'a-secure-password-longer-than-sixteen']);
        $this->withSession(['existing' => 'value']);
        $before = session()->getId();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'a-secure-password-longer-than-sixteen', 'remember' => true, 'url_redirect' => 'https://evil.example'])
            ->assertRedirectToRoute('admin.dashboard.index')->assertCookie(Auth::guard('admin')->getRecallerName());

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertNotSame($before, session()->getId());
        $this->assertSame(now()->toDateTimeString(), $admin->fresh()->last_login);
    }

    public function test_inactive_admin_cannot_login_or_keep_an_existing_session(): void
    {
        $this->withoutVite();
        foreach (['suspended', 'pending'] as $status) {
            $admin = Admin::factory()->create(['status' => $status]);
            $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
                ->assertSessionHasErrors('email');
            $this->assertGuest('admin');
            $this->actingAs($admin, 'admin')->withSession(['private' => 'value']);
            $this->get('/admin/users')->assertRedirectToRoute('admin.login.index');
            $this->assertGuest('admin');
            $this->assertNull(session('private'));
        }
    }

    public function test_bad_login_reports_error_without_echoing_or_flashing_password(): void
    {
        $this->withoutVite();
        $admin = Admin::factory()->create();

        $this->from('/admin/login')->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong-password'])
            ->assertRedirect('/admin/login')->assertSessionHasErrors('email')->assertSessionMissing('_old_input.password');
        $this->get('/admin/login?password=secret')->assertInertia(fn (Assert $page) => $page
            ->component('Auth/Login')->missing('data.request.password'));
        $this->assertGuest('admin');
    }

    public function test_logout_invalidates_session(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->withSession(['private' => 'value']);

        $this->post('/admin/logout')->assertRedirectToRoute('admin.login.index');

        $this->assertGuest('admin');
        $this->assertNull(session('private'));
    }
}
