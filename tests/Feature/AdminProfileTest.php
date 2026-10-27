<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use RuntimeException;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_own_profile_without_changing_a_learner_or_status(): void
    {
        $this->withoutVite();
        $admin = Admin::factory()->create();
        $learner = User::factory()->create(['email' => 'learner@example.com']);
        $this->actingAs($admin, 'admin');

        $this->get('/admin/profile')->assertInertia(fn (Assert $page) => $page->component('Admin/Profile/Settings')->where('user.id', $admin->id));
        $this->from('/admin/profile')->post('/admin/profile', ['name' => 'Updated Admin', 'email' => 'learner@example.com', 'status' => 'suspended'])
            ->assertRedirect('/admin/profile')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('admins', ['id' => $admin->id, 'name' => 'Updated Admin', 'email' => 'learner@example.com', 'status' => 'active']);
        $this->assertSame('learner@example.com', $learner->fresh()->email);
        $this->assertDatabaseHas('admin_activities', ['admin_id' => $admin->id, 'action' => 'updated', 'subject_type' => 'admin', 'subject_id' => $admin->id]);
    }

    public function test_profile_rejects_invalid_details_and_duplicate_admin_email(): void
    {
        $admin = Admin::factory()->create();
        $other = Admin::factory()->create();
        $this->actingAs($admin, 'admin');

        $this->post('/admin/profile', ['name' => '', 'email' => $other->email, 'avatar' => UploadedFile::fake()->create('payload.txt', 10, 'text/plain')])
            ->assertSessionHasErrors(['name', 'email', 'avatar']);

        $this->assertSame($admin->email, $admin->fresh()->email);
        $this->assertDatabaseCount('admin_activities', 0);
    }

    public function test_password_change_requires_correct_current_password_and_confirmation(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin');
        $payload = ['name' => $admin->name, 'email' => $admin->email, 'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password'];

        $this->post('/admin/profile', $payload)->assertSessionHasErrors('old_password');
        $this->post('/admin/profile', $payload + ['old_password' => 'wrong-password'])
            ->assertSessionHasErrors('old_password')->assertSessionMissing('_old_input.old_password');
        $this->post('/admin/profile', array_replace($payload, ['old_password' => 'password', 'password_confirmation' => 'mismatch']))->assertSessionHasErrors('password');
        $this->post('/admin/profile', $payload + ['old_password' => 'password'])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-secure-password', $admin->fresh()->password));
        $this->assertDatabaseCount('admin_activities', 1);
    }

    public function test_avatar_replacement_saves_new_image_before_removing_old_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.png', 'old');
        $admin = Admin::factory()->create(['avatar' => 'avatars/old.png']);
        $this->actingAs($admin, 'admin');

        $this->post('/admin/profile', ['name' => $admin->name, 'email' => $admin->email, 'avatar' => UploadedFile::fake()->image('new.png')])->assertSessionHasNoErrors();

        $avatar = $admin->fresh()->avatar;
        Storage::disk('public')->assertExists($avatar);
        Storage::disk('public')->assertMissing('avatars/old.png');
        $this->assertDatabaseHas('admins', ['id' => $admin->id, 'avatar' => $avatar]);
    }

    public function test_failed_audit_save_rolls_back_profile_and_keeps_old_avatar(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.png', 'old');
        $admin = Admin::factory()->create(['avatar' => 'avatars/old.png']);
        $originalName = $admin->name;
        $this->actingAs($admin, 'admin');
        AdminActivity::creating(fn () => throw new RuntimeException('Cannot record activity'));
        Exceptions::fake();

        $this->post('/admin/profile', ['name' => 'Not saved', 'email' => $admin->email, 'avatar' => UploadedFile::fake()->image('new.png')])->assertServerError();

        $this->assertDatabaseHas('admins', ['id' => $admin->id, 'name' => $originalName, 'avatar' => 'avatars/old.png']);
        Storage::disk('public')->assertExists('avatars/old.png');
        $this->assertSame(['avatars/old.png'], Storage::disk('public')->allFiles('avatars'));
        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_guest_cannot_read_or_update_profile(): void
    {
        $this->get('/admin/profile')->assertRedirectToRoute('admin.login.index');
        $this->post('/admin/profile', [])->assertRedirectToRoute('admin.login.index');
    }
}
