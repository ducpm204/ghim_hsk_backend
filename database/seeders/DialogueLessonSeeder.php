<?php

namespace Database\Seeders;

use App\Models\DialogueLesson;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DialogueLessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/hsk-dialogues.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->call(TopicSeeder::class);

        foreach ($data['lessons'] as $index => $item) {
            DB::transaction(function () use ($data, $index, $item): void {
                $lesson = DialogueLesson::withTrashed()->firstOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'topic_id' => Topic::withTrashed()->where('slug', $item['topic'])->firstOrFail()->id,
                        'title' => $item['title'],
                        'description' => $item['description'],
                        'hsk_version' => $data['source']['hsk_version'],
                        'hsk_level' => $item['hsk_level'],
                        'sort_order' => $index + 1,
                        'learning_objectives' => $item['learning_objectives'],
                        'content_origin' => $data['source']['origin'],
                        'source_name' => $data['source']['name'],
                        'source_url' => $data['source']['url'],
                        'content_license' => $data['source']['license'],
                        'published' => false,
                    ],
                );

                if (! $lesson->wasRecentlyCreated) {
                    return;
                }

                $speakers = [];
                foreach ($item['speakers'] as $speakerIndex => $speaker) {
                    $speakers[$speaker['code']] = $lesson->speakers()->create([
                        ...$speaker,
                        'sort_order' => $speakerIndex + 1,
                    ]);
                }

                foreach ($item['lines'] as $lineIndex => $line) {
                    $lesson->lines()->create([
                        'speaker_id' => $speakers[$line['speaker']]->id,
                        'position' => $lineIndex + 1,
                        'text' => $line['text'],
                        'pinyin' => $line['pinyin'],
                        'translation_vi' => $line['translation_vi'],
                        'pronunciation_note_vi' => $line['pronunciation_note_vi'] ?? null,
                    ]);
                }
            });
        }
    }
}
