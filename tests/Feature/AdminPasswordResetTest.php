<?php

namespace Tests\Feature;

use App\Mail\ResetPasswordMail;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_request_and_use_a_reset_link_only_once(): void
    {
        Mail::fake();
        $admin = Admin::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'old-password',
        ]);

        $this->from('/admin/forgot-password')->post('/admin/forgot-password', [
            'email' => $admin->email,
        ])->assertRedirect('/admin/forgot-password')->assertSessionHasNoErrors();

        $token = $admin->refresh()->reset_password_token;
        $this->assertNotEmpty($token);
        Mail::assertSent(ResetPasswordMail::class, fn (ResetPasswordMail $mail) => $mail->hasTo($admin->email) && $mail->resetUrl === route('admin.password.reset', ['token' => $token])
        );

        $this->withoutVite()->get('/admin/reset-password/'.$token)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/ResetPassword')
                ->where('token', $token)
                ->where('email', $admin->email)
            );

        $payload = [
            'email' => $admin->email,
            'token' => $token,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ];
        $this->post('/admin/reset-password', $payload)
            ->assertRedirect(route('admin.login.index'));

        $this->assertTrue(Hash::check('new-password', $admin->refresh()->password));
        $this->assertNull($admin->reset_password_token);
        $this->assertNull($admin->reset_password_token_expire);

        $payload['password'] = $payload['password_confirmation'] = 'another-password';
        $this->post('/admin/reset-password', $payload)->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('new-password', $admin->refresh()->password));
    }

    public function test_mail_failure_does_not_expose_reset_link(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'old-password',
        ]);
        Mail::shouldReceive('to')->once()->with($admin->email)->andReturnSelf();
        Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('SMTP unavailable'));

        $this->post('/admin/forgot-password', ['email' => $admin->email])
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('success');
    }

    public function test_expired_reset_link_cannot_change_password(): void
    {
        $admin = Admin::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'old-password',
            'reset_password_token' => 'expired-token',
            'reset_password_token_expire' => now()->subMinute(),
        ]);

        $this->get('/admin/reset-password/expired-token')
            ->assertRedirect(route('admin.password.request'));
        $this->post('/admin/reset-password', [
            'email' => $admin->email,
            'token' => 'expired-token',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-password', $admin->refresh()->password));
    }

    public function test_password_reset_validates_email_token_and_confirmation(): void
    {
        $this->post('/admin/forgot-password', ['email' => 'invalid'])
            ->assertSessionHasErrors('email');

        $this->post('/admin/reset-password', [
            'email' => 'invalid',
            'password' => 'new-password',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'token', 'password']);
    }
}
