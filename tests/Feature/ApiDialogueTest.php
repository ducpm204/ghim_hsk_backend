<?php

namespace Tests\Feature;

use App\Models\DialogueLesson;
use App\Models\DialogueLine;
use App\Models\DialogueSpeaker;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class ApiDialogueTest extends TestCase
{
    use RefreshDatabase;

    private function authenticate(): void
    {
        $this->withToken(JWTAuth::fromUser(User::factory()->create()));
    }

    public function test_guest_cannot_read_lessons(): void
    {
        $this->getJson('/api/v1/dialogues')->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_production_hides_drafts_and_filters_level(): void
    {
        $this->authenticate();
        $draft = DialogueLesson::factory()->create();
        DialogueLesson::factory()->create(['published' => true, 'hsk_level' => 2]);
        $lesson = DialogueLesson::factory()->create(['published' => true]);
        $this->getJson('/api/v1/dialogues?hsk_level=1')->assertOk()->assertJsonMissingPath('data')->assertJsonCount(1, 'dialogues')->assertJsonPath('dialogues.0.id', $lesson->id);
        $this->getJson('/api/v1/dialogues/'.$draft->slug)->assertNotFound()->assertJsonMissingPath('data');
        $this->getJson('/api/v1/dialogues?hsk_level=7')->assertUnprocessable();
    }

    public function test_detail_orders_lines_and_omits_deleted_speakers_and_voice_configuration(): void
    {
        $this->authenticate();
        $lesson = DialogueLesson::factory()->create(['published' => true, 'audio_path' => 'dialogues/full.mp3']);
        $speaker = DialogueSpeaker::factory()->create(['lesson_id' => $lesson->id, 'voice_name' => 'private-voice']);
        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $speaker->id, 'position' => 2]);
        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $speaker->id, 'position' => 1, 'audio_path' => 'dialogues/example.mp3']);
        $deleted = DialogueSpeaker::factory()->create(['lesson_id' => $lesson->id, 'code' => 'B']);
        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $deleted->id, 'position' => 3]);
        $deleted->delete();
        $this->getJson('/api/v1/dialogues/'.$lesson->slug)->assertOk()
            ->assertJsonMissingPath('data')->assertJsonCount(2, 'dialogue.lines')->assertJsonCount(1, 'dialogue.speakers')
            ->assertJsonPath('dialogue.lines.0.position', 1)->assertJsonPath('dialogue.lines_count', 2)
            ->assertJsonPath('dialogue.ready_lines_count', 1)->assertJsonPath('dialogue.lines.1.audio_url', null)
            ->assertJsonMissingPath('dialogue.speakers.0.voice_name')
            ->assertJsonPath('dialogue.audio_url', url('storage/dialogues/full.mp3'))
            ->assertJsonPath('dialogue.lines.0.audio_url', url('storage/dialogues/example.mp3'));
    }

    public function test_local_environment_can_preview_unpublished_lessons(): void
    {
        $this->authenticate();
        $this->app['env'] = 'local';
        $lesson = DialogueLesson::factory()->create();
        $this->getJson('/api/v1/dialogues/'.$lesson->slug)->assertOk()->assertJsonPath('dialogue.preview', true);
    }

    public function test_topic_filter_applies_before_pagination(): void
    {
        $this->authenticate();
        DialogueLesson::factory()->count(21)->create(['published' => true]);
        $topic = Topic::factory()->create();
        $lesson = DialogueLesson::factory()->create(['published' => true, 'topic_id' => $topic->id]);
        $this->getJson('/api/v1/dialogues?topic_id='.$topic->id)
            ->assertOk()->assertJsonMissingPath('data')->assertJsonCount(1, 'dialogues')->assertJsonPath('dialogues.0.id', $lesson->id)->assertJsonPath('meta.total', 1);
    }

    public function test_images_use_optimized_files_and_handle_legacy_or_missing_images(): void
    {
        $this->authenticate();
        Storage::fake('public');
        $lesson = DialogueLesson::factory()->create(['published' => true]);
        $path = 'dialogues/'.$lesson->slug.'/';
        $endpoint = '/api/v1/dialogues/'.$lesson->slug;
        $this->getJson($endpoint)->assertOk()->assertJsonPath('dialogue.image_url', null)->assertJsonPath('dialogue.thumbnail_url', null);

        Storage::disk('public')->put($path.'cover.png', 'original');
        $this->getJson($endpoint)->assertJsonPath('dialogue.image_url', url('storage/'.$path.'cover.png'))
            ->assertJsonPath('dialogue.thumbnail_url', url('storage/'.$path.'cover.png'));

        Storage::disk('public')->put($path.'cover.webp', 'optimized');
        Storage::disk('public')->put($path.'thumbnail.webp', 'thumbnail');
        $this->getJson($endpoint)->assertJsonPath('dialogue.image_url', url('storage/'.$path.'cover.webp'))
            ->assertJsonPath('dialogue.thumbnail_url', url('storage/'.$path.'thumbnail.webp'));
        $this->getJson('/api/v1/dialogues')->assertJsonPath('dialogues.0.thumbnail_url', url('storage/'.$path.'thumbnail.webp'));
    }
}
