<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_user_with_registration_date_and_hashed_password(): void
    {
        $this->freezeTime();
        $this->actingAs(Admin::factory()->create(), 'admin');
        $data = ['user_name' => 'new_student', 'email' => 'new@example.com', 'host' => false, 'password' => 'a-long-password-for-student'];

        $this->post('/admin/users', $data)->assertRedirectToRoute('admin.users.index')->assertSessionHasNoErrors();

        $user = User::where('email', $data['email'])->firstOrFail();
        $this->assertSame(now()->toDateTimeString(), $user->created_at->toDateTimeString());
        $this->assertTrue(Hash::check($data['password'], $user->password_hash));
        $this->assertDatabaseHas('admin_activities', ['subject_id' => $user->id, 'action' => 'created']);
    }

    #[TestWith(['new-password-for-student'])]
    #[TestWith([''])]
    public function test_admin_updates_user_with_optional_password(string $password): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $user = User::factory()->create();
        $oldHash = $user->password_hash;

        $this->put('/admin/users/'.$user->id, [
            'user_name' => $user->user_name, 'email' => $user->email, 'host' => true, 'password' => $password,
        ])->assertRedirectToRoute('admin.users.show', $user)->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertTrue($user->host);
        $this->assertTrue(Hash::check($password ?: 'password', $user->password_hash));
        if ($password === '') {
            $this->assertSame($oldHash, $user->password_hash);
        }
    }

    public function test_email_check_matches_unique_rule_including_deleted_users(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $user = User::factory()->create();
        $this->postJson('/admin/users/check-email', ['email' => $user->email, 'id' => $user->id])->assertExactJson(['exists' => false]);
        $this->postJson('/admin/users/check-email', ['email' => 'unused@example.com'])->assertExactJson(['exists' => false]);
        $user->delete();

        $this->postJson('/admin/users/check-email', ['email' => $user->email])->assertExactJson(['exists' => true]);
        $this->post('/admin/users', ['user_name' => 'other_student', 'email' => $user->email, 'host' => false, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['user_name' => 'other_student']);
    }

    #[TestWith([[], 'email'])]
    #[TestWith([['email' => ['bad']], 'email'])]
    #[TestWith([['email' => 'invalid'], 'email'])]
    #[TestWith([['email' => 'valid@example.com', 'id' => 'bad'], 'id'])]
    #[TestWith([['email' => 'valid@example.com', 'id' => 999], 'id'])]
    public function test_email_check_rejects_invalid_input(array $data, string $field): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->postJson('/admin/users/check-email', $data)->assertUnprocessable()->assertJsonValidationErrors($field);
    }

    public function test_guest_cannot_check_email(): void
    {
        $this->post('/admin/users/check-email', ['email' => 'valid@example.com'])->assertRedirectToRoute('admin.login.index');
    }

    #[TestWith(['sort=password_hash', 'sort'])]
    #[TestWith(['direction=invalid', 'direction'])]
    #[TestWith(['host=invalid', 'host'])]
    #[TestWith(['page=-1', 'page'])]
    public function test_user_list_rejects_invalid_filters(string $query, string $field): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->getJson('/admin/users?'.$query)->assertUnprocessable()->assertJsonValidationErrors($field);
    }

    public function test_users_are_sorted_by_registration_date_by_default(): void
    {
        $this->withoutVite();
        $this->actingAs(Admin::factory()->create(), 'admin');
        User::factory()->create(['created_at' => '2026-01-01 00:00:00', 'updated_at' => '2026-03-01 00:00:00']);
        $newest = User::factory()->create(['created_at' => '2026-02-01 00:00:00', 'updated_at' => '2026-02-01 00:00:00']);

        $this->get('/admin/users')->assertInertia(fn (Assert $page) => $page
            ->where('users.data.0.id', $newest->id)->where('filters.sort', 'created_at'));
    }
}
