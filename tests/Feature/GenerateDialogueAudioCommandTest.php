<?php

namespace Tests\Feature;

use App\Models\DialogueLesson;
use App\Models\DialogueLine;
use App\Models\DialogueSpeaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Tests\TestCase;

class GenerateDialogueAudioCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.azure_speech', [
            'key' => 'test-key-not-for-production',
            'region' => 'southeastasia',
            'voice_a' => 'zh-CN-XiaoxiaoNeural',
            'voice_b' => 'zh-CN-YunxiNeural',
        ]);
        Storage::fake('public');
        Sleep::fake();
        Http::preventStrayRequests();
    }

    private function lesson(): DialogueLesson
    {
        $lesson = DialogueLesson::factory()->create(['slug' => 'audio-test']);
        $speakerA = DialogueSpeaker::factory()->create(['lesson_id' => $lesson->id, 'code' => 'A']);
        $speakerB = DialogueSpeaker::factory()->create(['lesson_id' => $lesson->id, 'code' => 'B', 'voice_name' => 'zh-CN-YunyangNeural']);
        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $speakerA->id, 'position' => 1, 'text' => '你好！A & B < C']);
        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $speakerB->id, 'position' => 2, 'text' => '谢谢！']);

        return $lesson;
    }

    private function fakeAudio(): void
    {
        Http::fake(['*.tts.speech.microsoft.com/*' => Http::response('ID3-fake-audio', 200, ['Content-Type' => 'audio/mpeg'])]);
    }

    public function test_generates_individual_and_full_audio_with_escaped_text_and_speaker_voices(): void
    {
        $this->fakeAudio();
        $lesson = $this->lesson();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();

        Http::assertSentCount(3);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://southeastasia.tts.speech.microsoft.com/cognitiveservices/v1'
            && $request->hasHeader('Ocp-Apim-Subscription-Key', 'test-key-not-for-production')
            && $request->hasHeader('X-Microsoft-OutputFormat', 'audio-24khz-48kbitrate-mono-mp3')
            && str_contains($request->body(), 'A &amp; B &lt; C')
            && str_contains($request->body(), 'zh-CN-XiaoxiaoNeural')
            && str_contains($request->body(), 'zh-CN-YunyangNeural')
            && str_contains($request->body(), '<break time="600ms"/>'));

        foreach ($lesson->lines()->get() as $line) {
            Storage::disk('public')->assertExists($line->audio_path);
            $this->assertStringContainsString('dialogues/audio-test/lines/', $line->audio_path);
        }
        Storage::disk('public')->assertExists($lesson->fresh()->audio_path);
        $this->assertFalse($lesson->fresh()->published);
    }

    public function test_rerunning_skips_cached_audio_and_regenerates_a_missing_file(): void
    {
        $this->fakeAudio();
        $lesson = $this->lesson();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        Http::assertSentCount(3);

        Storage::disk('public')->delete($lesson->lines()->firstOrFail()->audio_path);
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        Http::assertSentCount(4);
    }

    public function test_text_or_voice_changes_invalidate_the_line_and_full_audio(): void
    {
        $this->fakeAudio();
        $lesson = $this->lesson();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        $line = $lesson->lines()->firstOrFail();
        $oldLinePath = $line->audio_path;
        $oldFullPath = $lesson->fresh()->audio_path;
        $line->update(['text' => '再见！']);

        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        Http::assertSentCount(5);
        $this->assertNotSame($oldLinePath, $line->fresh()->audio_path);
        $this->assertNotSame($oldFullPath, $lesson->fresh()->audio_path);

        $line->speaker->update(['voice_name' => 'zh-CN-YunxiNeural']);
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        Http::assertSentCount(7);
    }

    public function test_failure_preserves_completed_lines_and_can_resume_without_exposing_response_secrets(): void
    {
        $lesson = $this->lesson();
        Http::fake(['*.tts.speech.microsoft.com/*' => Http::sequence()
            ->push('ID3-first', 200, ['Content-Type' => 'audio/mpeg'])
            ->push('sensitive-response-test-key-not-for-production', 429)
            ->push('ID3-resumed-line', 200, ['Content-Type' => 'audio/mpeg'])
            ->push('ID3-resumed-full', 200, ['Content-Type' => 'audio/mpeg'])]);

        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])
            ->expectsOutputToContain('HTTP 429')
            ->doesntExpectOutputToContain('sensitive-response')
            ->doesntExpectOutputToContain('test-key-not-for-production')->assertFailed();
        $lines = $lesson->lines()->get();
        Storage::disk('public')->assertExists($lines[0]->audio_path);
        $this->assertNull($lines[1]->audio_path);
        $this->assertNull($lesson->fresh()->audio_path);

        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertSuccessful();
        Http::assertSentCount(4);
    }

    public function test_dry_run_does_not_need_credentials_or_create_audio(): void
    {
        $lesson = $this->lesson();
        config()->set('services.azure_speech.key', null);
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug, '--dry-run' => true])->assertSuccessful();
        Http::assertNothingSent();
        $this->assertNull($lesson->fresh()->audio_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_missing_credentials_or_unknown_lesson_fails_without_requests(): void
    {
        $lesson = $this->lesson();
        config()->set('services.azure_speech.key', '');
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertFailed();
        $this->artisan('dialogues:generate-audio', ['--lesson' => 'missing'])->assertFailed();
        Http::assertNothingSent();
    }

    public function test_deleted_speaker_is_rejected_before_any_audio_is_generated(): void
    {
        $lesson = $this->lesson();
        $lesson->speakers()->firstOrFail()->delete();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertFailed();
        Http::assertNothingSent();
    }

    public function test_all_selects_active_lessons_and_force_regenerates_cached_files(): void
    {
        $this->fakeAudio();
        $lesson = $this->lesson();
        DialogueLesson::factory()->create()->delete();
        $this->artisan('dialogues:generate-audio', ['--all' => true])->assertSuccessful();
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug, '--force' => true])->assertSuccessful();
        Http::assertSentCount(6);
    }

    public function test_non_audio_response_does_not_mark_a_line_as_generated(): void
    {
        $lesson = $this->lesson();
        Http::fake(['*.tts.speech.microsoft.com/*' => Http::response('<error/>', 200, ['Content-Type' => 'text/xml'])]);
        $this->artisan('dialogues:generate-audio', ['--lesson' => $lesson->slug])->assertFailed();
        $this->assertNull($lesson->lines()->firstOrFail()->audio_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
