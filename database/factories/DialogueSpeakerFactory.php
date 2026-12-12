<?php

namespace Database\Factories;

use App\Models\DialogueLesson;
use App\Models\DialogueSpeaker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DialogueSpeaker>
 */
class DialogueSpeakerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lesson_id' => DialogueLesson::factory(),
            'code' => 'A',
            'name' => '小明',
            'role_vi' => 'Người học',
            'sort_order' => 1,
        ];
    }
}
