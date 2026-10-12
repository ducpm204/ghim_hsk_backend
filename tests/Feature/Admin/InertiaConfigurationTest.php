<?php

namespace Tests\Feature\Admin;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InertiaConfigurationTest extends TestCase
{
    public function test_admin_dashboard_renders_inertia_page(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dashboard')
            );
    }

    public function test_admin_dashboard_uses_web_middleware(): void
    {
        $route = app('router')->getRoutes()->getByName('admin.dashboard');

        $this->assertNotNull($route);
        $this->assertContains('web', $route->gatherMiddleware());
    }

    public function test_admin_inertia_uses_admin_entrypoint(): void
    {
        $viteConfig = file_get_contents(base_path('vite.config.js'));
        $rootView = file_get_contents(resource_path('views/app.blade.php'));

        $this->assertIsString($viteConfig);
        $this->assertIsString($rootView);
        $this->assertStringContainsString("'resources/js/app.js', 'resources/js/admin.js'", $viteConfig);
        $this->assertStringContainsString('resources/js/admin.js', $rootView);
    }
}
