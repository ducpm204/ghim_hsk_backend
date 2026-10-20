<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_application_uses_isolated_test_environment(): void
    {
        $this->assertSame('.env.test', $this->app->environmentFile());
        $this->assertSame('testing', $this->app->environment());
        $this->assertSame('AI JLPT Test', config('app.name'));
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }

    /**
     * A basic test example.
     */
    public function test_home_page_redirects_to_admin_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('admin.login.index'));
    }
}
