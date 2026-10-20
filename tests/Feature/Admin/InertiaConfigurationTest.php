<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\Admin as AdminMiddleware;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\Middleware\StartSession;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InertiaConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_inertia_page(): void
    {
        $admin = new Admin;
        $admin->id = 1;

        $this->withoutVite()->actingAs($admin, 'admin')->get('/admin')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dashboard/Index')
            );
    }

    public function test_admin_dashboard_uses_session_and_admin_middleware(): void
    {
        $route = app('router')->getRoutes()->getByName('admin.dashboard.index');

        $this->assertNotNull($route);
        $middleware = app('router')->gatherRouteMiddleware($route);
        $this->assertContains(StartSession::class, $middleware);
        $this->assertContains(AdminMiddleware::class, $middleware);
    }

    public function test_admin_inertia_uses_typescript_entrypoint(): void
    {
        $viteConfig = file_get_contents(base_path('vite.config.js'));
        $rootView = file_get_contents(resource_path('views/app.blade.php'));

        $this->assertIsString($viteConfig);
        $this->assertIsString($rootView);
        $this->assertStringContainsString("'resources/js/app.tsx'", $viteConfig);
        $this->assertStringContainsString('resources/js/app.tsx', $rootView);
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login.index', [
            'url_redirect' => url('/admin'),
        ]));
    }
}
