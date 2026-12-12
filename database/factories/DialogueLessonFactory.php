<?php

namespace Database\Factories;

use App\Models\DialogueLesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DialogueLesson>
 */
class DialogueLessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => 'Làm quen',
            'description' => 'Hội thoại luyện chào hỏi.',
            'hsk_version' => '2026',
            'hsk_level' => 1,
            'learning_objectives' => ['Chào hỏi và giới thiệu tên.'],
            'content_origin' => 'original',
            'source_name' => 'Nội dung luyện hội thoại tự biên soạn',
            'content_license' => 'MIT',
            'published' => false,
        ];
    }
}
