<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Quiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class Hsk2026VocabularySeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/hsk2026-vocabulary.json')), true, 512, JSON_THROW_ON_ERROR);
        $version = $data['source']['hsk_version'];

        $intro = json_decode(file_get_contents(database_path('seeders/data/hsk0-introduction.json')), true, 512, JSON_THROW_ON_ERROR);
        // Retire the seeded advanced set without deleting questions or saved attempts.
        Quiz::query()->where('slug', 'like', 'hsk2026-7-9-pinyin-%')->whereNull('archived_at')
            ->update(['archived_at' => now()]);
        $levels = array_merge([$intro], array_filter($data['levels'], fn (array $item): bool => $item['level'] >= 1 && $item['level'] <= 6));

        foreach ($levels as $item) {
            $words = $item['words'];
            $parts = array_chunk($words, 25);
            // Merge a tiny final part while keeping the existing API limit of 30 questions.
            if (count($parts) > 1 && count($parts[array_key_last($parts)]) <= 5) {
                $tail = array_pop($parts);
                $parts[array_key_last($parts)] = array_merge($parts[array_key_last($parts)], $tail);
            }

            foreach ($parts as $partIndex => $part) {
                DB::transaction(function () use ($data, $version, $item, $words, $partIndex, $part): void {
                    $number = str_pad((string) ($partIndex + 1), 3, '0', STR_PAD_LEFT);
                    $level = (string) $item['level'];
                    $quiz = Quiz::withTrashed()->firstOrCreate(
                        ['slug' => 'hsk2026-'.$level.'-pinyin-'.$number],
                        [
                            'host_id' => null,
                            'title' => $item['level'] === 0 ? 'Nhập môn · Cấp 0 · Chữ Hán và pinyin · Bài '.$number : 'HSK '.$level.' · 2026 · Chữ Hán và pinyin · Bài '.$number,
                            'summary' => $item['level'] === 0 ? '25 từ cơ bản · Cấp nhập môn riêng của app, không phải cấp HSK chính thức.' : count($part).' mục từ · HSK '.$version.' · Chọn chữ Hán theo pinyin.',
                            'type' => 1,
                            'score' => count($part),
                            'published' => true,
                            'published_at' => now(),
                            'content' => 'HSK '.$version.': '.$data['source']['url'].'; các cách đọc: '.$data['source']['pronunciations_url'],
                        ],
                    );

                    // Saved attempts refer to these IDs; existing chapters must remain unchanged.
                    if (! $quiz->wasRecentlyCreated) {
                        if ($quiz->host_id !== null) {
                            $quiz->update(['host_id' => null]);
                        }

                        return;
                    }

                    $quiz->metas()->create(['key' => 'level', 'content' => 'HSK'.$level]);
                    $quiz->metas()->create(['key' => 'hsk_version', 'content' => $version]);
                    $quiz->metas()->create(['key' => 'vocabulary_ids', 'content' => json_encode(array_column($part, 'id'), JSON_THROW_ON_ERROR)]);

                    foreach ($part as $index => $word) {
                        $pinyin = mb_strtolower(preg_replace('/\s+/u', '', $word['pinyin']));
                        $choices = [$word['hanzi']];
                        $position = $partIndex * 25 + $index;
                        for ($offset = 1; $offset < count($words) && count($choices) < 4; $offset++) {
                            $candidate = $words[($position + $offset) % count($words)];
                            if (! in_array($candidate['hanzi'], $choices, true) && ! in_array($pinyin, $candidate['readings'], true)) {
                                $choices[] = $candidate['hanzi'];
                            }
                        }
                        if (count($choices) !== 4) {
                            throw new RuntimeException('Không đủ đáp án phân biệt cho mục từ '.$word['id']);
                        }
                        $correctIndex = hexdec(substr(hash('sha256', $version.':'.$word['id']), 0, 2)) % 4;
                        [$choices[0], $choices[$correctIndex]] = [$choices[$correctIndex], $choices[0]];
                        $question = $quiz->questions()->create([
                            'type' => 'single_choice',
                            'active' => true,
                            'level' => $item['level'],
                            'score' => 1,
                            'content' => '选择拼音为“'.$word['pinyin'].'”的词语。'."\n".'Chọn chữ Hán có pinyin trên.',
                        ]);
                        foreach ($choices as $answerIndex => $choice) {
                            $question->answers()->create([
                                'quiz_id' => $quiz->id,
                                'active' => true,
                                'correct' => $answerIndex === $correctIndex,
                                'content' => $choice,
                            ]);
                        }
                    }
                });
            }
        }
    }
}
