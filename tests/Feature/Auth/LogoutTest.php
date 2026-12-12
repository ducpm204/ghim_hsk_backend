<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

final class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_logout(): void
    {
        JWTAuth::shouldReceive('parseToken')->once()->andReturnSelf();
        JWTAuth::shouldReceive('invalidate')->once()->with(true);

        $response = $this->withoutMiddleware()->postJson('/api/v1/auth/logout');

        $response
            ->assertOk()->assertJsonMissingPath('data')->assertJsonPath('status_code', 200)
            ->assertJson(['message' => 'Successfully logged out']);
    }
}
