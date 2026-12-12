<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

final class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_without_setting_privileged_fields(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'user_name' => 'new_student',
            'email' => 'student@example.com',
            'password' => 'secret123',
            'first_name' => 'Student',
            'host' => true,
            'id' => 900,
        ]);

        $response->assertCreated()
            ->assertJsonPath('status_code', 201)
            ->assertJsonPath('user.user_name', 'new_student')
            ->assertJsonPath('user.host', false)
            ->assertJsonMissingPath('data')->assertJsonStructure(['user' => ['created_at']])
            ->assertJsonMissingPath('user.password_hash');

        $user = User::query()->where('user_name', 'new_student')->firstOrFail();
        $this->assertTrue(Hash::check('secret123', $user->password_hash));
        $this->assertNotSame(900, $user->id);
        $this->assertNotNull($user->created_at);

        $this->postJson('/api/v1/auth/login', [
            'user_name' => 'new_student',
            'password' => 'secret123',
        ])->assertOk()->assertJsonMissingPath('data')->assertJsonStructure(['token', 'userInfo', 'status_code']);
    }

    public function test_registration_requires_valid_fields(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'user_name' => 'ab',
            'email' => 'invalid',
            'password' => '123',
            'intro' => str_repeat('a', 256),
        ])->assertUnprocessable()->assertJsonValidationErrors(['user_name', 'email', 'password', 'intro']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_duplicate_username_email_and_mobile(): void
    {
        $user = User::factory()->create(['mobile' => '0123456789']);

        $this->postJson('/api/v1/auth/register', [
            'user_name' => $user->user_name,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'password' => 'secret123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['user_name', 'email', 'mobile']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/v1/auth/register')->assertUnprocessable();
        }

        $this->postJson('/api/v1/auth/register')
            ->assertOk()->assertJsonPath('status_code', 429);
    }

    public function test_profile_returns_only_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $token = JWTAuth::fromUser($user);

        $this->withToken($token)->getJson('/api/v1/auth/profile?id='.$other->id)
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonMissingPath('data')->assertJsonPath('user.email', $user->email)
            ->assertJsonMissingPath('user.password_hash');
    }

    public function test_profile_requires_a_token(): void
    {
        $this->getJson('/api/v1/auth/profile')->assertOk()
            ->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_profile_rejects_an_invalid_token(): void
    {
        $this->withToken('invalid')->getJson('/api/v1/auth/profile')->assertOk()
            ->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_profile_rejects_an_expired_token(): void
    {
        config(['jwt.ttl' => 1]);
        $token = JWTAuth::fromUser(User::factory()->create());
        $this->travel(2)->minutes();

        $this->withToken($token)->getJson('/api/v1/auth/profile')->assertOk()
            ->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_login_profile_and_logout_share_the_unwrapped_auth_contract(): void
    {
        $user = User::factory()->create(['password_hash' => Hash::make('secret123')]);
        $login = $this->postJson('/api/v1/auth/login', [
            'user_name' => $user->user_name,
            'password' => 'secret123',
        ])->assertOk()->assertJsonMissingPath('data')
            ->assertJsonPath('userInfo.id', $user->id)
            ->assertJsonMissingPath('userInfo.password_hash')
            ->assertJsonPath('status_code', 200);

        $token = $login->json('token');
        $this->resetAuthentication();
        $this->withToken($token)->getJson('/api/v1/auth/profile')
            ->assertOk()->assertJsonMissingPath('data')->assertJsonPath('user.id', $user->id);

        $this->resetAuthentication();
        $this->withToken($token)->postJson('/api/v1/auth/logout')
            ->assertOk()->assertExactJson(['message' => 'Successfully logged out', 'status_code' => 200]);

        $this->resetAuthentication();
        $this->withToken($token)->getJson('/api/v1/auth/profile')
            ->assertJsonMissingPath('user')->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_refresh_rotates_the_token_and_the_new_token_can_access_profile(): void
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);

        $response = $this->withToken($token)->postJson('/api/v1/refresh');
        $response->assertOk()->assertJsonMissingPath('data')->assertJsonPath('userInfo.id', $user->id);
        $newToken = $response->json('token');
        $this->assertNotSame($token, $newToken);

        $this->resetAuthentication();
        $this->withToken($newToken)->getJson('/api/v1/auth/profile')
            ->assertOk()->assertJsonPath('user.id', $user->id);

        $this->resetAuthentication();
        $this->withToken($token)->getJson('/api/v1/auth/profile')->assertOk()
            ->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Unauthenticated.');

        $this->resetAuthentication();
        $this->withToken($token)->postJson('/api/v1/refresh')->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_refresh_accepts_an_expired_token_inside_the_refresh_window(): void
    {
        config(['jwt.ttl' => 1, 'jwt.refresh_ttl' => 60]);
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);
        $this->travel(2)->minutes();

        $response = $this->withToken($token)->postJson('/api/v1/refresh');
        $response->assertOk()->assertJsonMissingPath('data')->assertJsonPath('userInfo.id', $user->id);

        $this->resetAuthentication();
        $this->withToken($response->json('token'))->getJson('/api/v1/auth/profile')
            ->assertOk()->assertJsonPath('user.id', $user->id);
    }

    public function test_refresh_rejects_a_token_outside_the_refresh_window(): void
    {
        config(['jwt.ttl' => 1, 'jwt.refresh_ttl' => 2]);
        $token = JWTAuth::fromUser(User::factory()->create());
        $this->travel(3)->minutes();

        $this->withToken($token)->postJson('/api/v1/refresh')->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_refresh_requires_a_token(): void
    {
        $this->postJson('/api/v1/refresh')->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_refresh_rejects_an_invalid_token(): void
    {
        $this->withToken('invalid')->postJson('/api/v1/refresh')->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_refresh_rejects_a_deleted_user(): void
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);
        $user->delete();

        $this->withToken($token)->postJson('/api/v1/refresh')->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_api_errors_follow_the_restored_exception_response_contract(): void
    {
        Route::get('/api/v1/test-error', function (): void {
            throw new \RuntimeException('Private database details');
        });

        $this->getJson('/api/v1/test-error')->assertOk()
            ->assertJsonPath('status_code', 500)->assertJsonPath('message', 'Private database details');
        $this->getJson('/api/v1/missing')->assertOk()->assertJsonPath('status_code', 404);
        $this->postJson('/api/v1/auth/login')->assertUnprocessable();
    }

    public function test_login_rejects_wrong_credentials_with_unauthorized_code(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', [
            'user_name' => $user->user_name,
            'password' => 'wrong-password',
        ])->assertOk()->assertJsonPath('status_code', 401);
    }

    public function test_user_crud_endpoints_are_removed(): void
    {
        foreach ([
            ['GET', '/api/v1/users'],
            ['POST', '/api/v1/users'],
            ['GET', '/api/v1/users/1'],
            ['PUT', '/api/v1/users/1'],
            ['DELETE', '/api/v1/users/1'],
        ] as [$method, $uri]) {
            $this->json($method, $uri)->assertOk()->assertJsonPath('status_code', 404);
        }
    }

    private function resetAuthentication(): void
    {
        // Each real HTTP request starts with fresh JWT and guard instances.
        auth()->forgetGuards();
        app('tymon.jwt')->unsetToken();
        JWTAuth::unsetToken();
        app('tymon.jwt.manager')->setRefreshFlow(false);
    }
}
