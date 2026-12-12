<?php

namespace Tests\Feature;

use App\Models\DialogueLesson;
use App\Models\DialogueLine;
use App\Models\DialogueSpeaker;
use Database\Seeders\DialogueLessonSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DialogueLessonSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_lessons_have_ordered_speakers_and_complete_bilingual_lines_without_audio(): void
    {
        $this->seed(DialogueLessonSeeder::class);

        $this->assertDatabaseCount('dialogue_lessons', 12);
        $this->assertDatabaseCount('dialogue_speakers', 24);
        $this->assertDatabaseCount('quiz', 0);
        $this->assertDatabaseCount('users', 0);

        foreach ([1, 2, 3] as $level) {
            $this->assertSame(4, DialogueLesson::query()->where('hsk_level', $level)->count());
        }

        foreach (DialogueLesson::with(['speakers', 'lines.speaker'])->get() as $lesson) {
            $this->assertFalse($lesson->published);
            $this->assertSame('MIT', $lesson->content_license);
            $this->assertSame('original', $lesson->content_origin);
            $this->assertNull($lesson->source_url);
            $this->assertNull($lesson->audio_path);
            $this->assertSame(['A', 'B'], $lesson->speakers->pluck('code')->all());
            $this->assertGreaterThanOrEqual(6, $lesson->lines->count());
            $this->assertSame(range(1, $lesson->lines->count()), $lesson->lines->pluck('position')->all());

            foreach ($lesson->lines as $line) {
                $this->assertNotEmpty($line->text);
                $this->assertNotEmpty($line->pinyin);
                $this->assertNotEmpty($line->translation_vi);
                $this->assertSame($lesson->id, $line->speaker->lesson_id);
                $this->assertNull($line->audio_path);
            }
        }
    }

    public function test_reseeding_preserves_ids_edits_audio_and_soft_deleted_content(): void
    {
        $this->seed(DialogueLessonSeeder::class);
        $lesson = DialogueLesson::query()->where('slug', 'hsk-dialogue-1-introductions')->firstOrFail();
        $line = $lesson->lines()->firstOrFail();
        $speaker = $lesson->speakers()->firstOrFail();
        $lineIds = $lesson->lines()->pluck('id')->all();
        $lineCount = DialogueLine::query()->count();

        $lesson->update(['title' => 'Đã biên tập', 'published' => true, 'audio_path' => 'dialogues/full.mp3']);
        $line->update(['text' => '你好！', 'audio_path' => 'dialogues/line.mp3']);
        $speaker->update(['voice_name' => 'reviewed-voice']);
        $line->delete();
        $speaker->delete();
        $lesson->delete();

        $this->seed(DialogueLessonSeeder::class);

        $this->assertDatabaseCount('dialogue_lessons', 12);
        $this->assertDatabaseCount('dialogue_speakers', 24);
        $this->assertDatabaseCount('dialogue_lines', $lineCount);
        $this->assertSoftDeleted($lesson);
        $this->assertSoftDeleted($line);
        $this->assertSoftDeleted($speaker);
        $this->assertDatabaseHas('dialogue_lessons', ['id' => $lesson->id, 'title' => 'Đã biên tập', 'published' => true, 'audio_path' => 'dialogues/full.mp3']);
        $this->assertDatabaseHas('dialogue_lines', ['id' => $line->id, 'text' => '你好！', 'audio_path' => 'dialogues/line.mp3']);
        $this->assertDatabaseHas('dialogue_speakers', ['id' => $speaker->id, 'voice_name' => 'reviewed-voice']);
        $this->assertSame($lineIds, $lesson->lines()->withTrashed()->pluck('id')->all());
        $this->assertSame($speaker->id, $line->fresh()->speaker->id);
    }

    public function test_a_line_cannot_reference_a_speaker_from_another_lesson(): void
    {
        $lesson = DialogueLesson::factory()->create();
        $speaker = DialogueSpeaker::factory()->create();

        $this->expectException(QueryException::class);

        DialogueLine::factory()->create(['lesson_id' => $lesson->id, 'speaker_id' => $speaker->id]);
    }
}
