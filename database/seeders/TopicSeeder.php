<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['daily-life' => '日常生活', 'travel' => '旅行', 'work' => '工作', 'food' => '饮食', 'study' => '学习'] as $slug => $name) {
            Topic::withTrashed()->firstOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
