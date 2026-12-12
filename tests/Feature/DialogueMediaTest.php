<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\DialogueLesson;
use App\Models\DialogueLine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DialogueMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_manage_media(): void
    {
        $lesson = DialogueLesson::factory()->create();
        $this->get(route('admin.dialogues.index'))->assertRedirect(route('admin.login.index'));
        $this->post(route('admin.dialogues.store', $lesson))->assertRedirect(route('admin.login.index'));
        $this->actingAs(Admin::factory()->create(), 'admin')->withoutVite()
            ->get(route('admin.dialogues.index'))->assertOk()->assertSee($lesson->slug);
    }

    public function test_admin_can_upload_images_and_audio_for_a_lesson_and_line(): void
    {
        Storage::fake('public');
        $line = DialogueLine::factory()->create();
        $lesson = $line->lesson;
        $this->actingAs(Admin::factory()->create(), 'admin');
        $url = route('admin.dialogues.store', $lesson);
        foreach (['cover', 'thumbnail'] as $kind) {
            $this->post($url, ['kind' => $kind, 'file' => UploadedFile::fake()->create('test.webp', 30, 'image/webp')])->assertSessionHasNoErrors()->assertRedirect();
            Storage::disk('public')->assertExists("dialogues/{$lesson->slug}/{$kind}.webp");
        }
        foreach (['line' => $line, 'full' => $lesson] as $kind => $target) {
            $this->post($url, ['kind' => $kind, 'line_id' => $kind === 'line' ? $line->id : null, 'file' => UploadedFile::fake()->create('test.mp3', 100, 'audio/mpeg')], ['Accept' => 'application/json'])->assertNoContent();
            $target->refresh();
            $this->assertSame('public', $target->audio_disk);
            Storage::disk('public')->assertExists($target->audio_path);
        }
        $this->withoutVite()->get(route('admin.dialogues.index', $lesson))
            ->assertOk()->assertInertia(fn ($page) => $page
            ->component('Admin/Dialogues/Index', false)
            ->where('lessons.0.positions.1', $line->id)
            ->where('lesson.lines.0.audio', fn (string $url): bool => str_contains($url, $line->audio_path))
            ->where('lesson.full', fn (string $url): bool => str_contains($url, $lesson->audio_path)));
    }

    public function test_invalid_files_and_lines_from_another_lesson_are_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(Admin::factory()->create(), 'admin');
        $url = route('admin.dialogues.store', DialogueLesson::factory()->create());
        $this->post($url, ['kind' => 'cover', 'file' => UploadedFile::fake()->create('fake.webp', 10, 'text/plain')])->assertSessionHasErrors('file');
        $this->post($url, ['kind' => 'line', 'line_id' => DialogueLine::factory()->create()->id, 'file' => UploadedFile::fake()->create('test.mp3', 50, 'audio/mpeg')])->assertNotFound();
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }
}
