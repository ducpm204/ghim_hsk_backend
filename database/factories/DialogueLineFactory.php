<?php

namespace Database\Factories;

use App\Models\DialogueLine;
use App\Models\DialogueSpeaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DialogueLine>
 */
class DialogueLineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'speaker_id' => DialogueSpeaker::factory(),
            'lesson_id' => fn (array $attributes): int => DialogueSpeaker::findOrFail($attributes['speaker_id'])->lesson_id,
            'position' => 1,
            'text' => '你好！',
            'pinyin' => 'Nǐ hǎo!',
            'translation_vi' => 'Xin chào!',
        ];
    }
}
