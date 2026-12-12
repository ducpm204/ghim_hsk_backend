<?php

namespace App\Http\Resources\Api\Dialogue;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DialogueLessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'slug' => $this->slug, 'title' => $this->title,
            'description' => $this->description, 'hsk_level' => $this->hsk_level, 'hsk_version' => $this->hsk_version,
            'image_url' => $this->imageUrl(),
            'thumbnail_url' => $this->imageUrl(thumbnail: true),
            'audio_url' => $this->audioUrl($this->audio_disk, $this->audio_path),
            'topic' => $this->topic ? ['id' => $this->topic->id, 'name' => $this->topic->name, 'slug' => $this->topic->slug] : null,
            'lines_count' => $this->lines_count, 'ready_lines_count' => $this->ready_lines_count,
            'preview' => ! $this->published, 'learning_objectives' => $this->learning_objectives ?? [],
            'speakers' => $this->whenLoaded('speakers', fn () => $this->speakers->map(fn ($speaker): array => [
                'id' => $speaker->id, 'code' => $speaker->code, 'name' => $speaker->name, 'role_vi' => $speaker->role_vi,
            ])),
            'lines' => $this->whenLoaded('lines', fn () => $this->lines->map(fn ($line): array => [
                'id' => $line->id, 'speaker_id' => $line->speaker_id, 'position' => $line->position,
                'text' => $line->text, 'pinyin' => $line->pinyin, 'translation_vi' => $line->translation_vi,
                'pronunciation_note_vi' => $line->pronunciation_note_vi,
                'audio_url' => $this->audioUrl($line->audio_disk, $line->audio_path),
            ])),
        ];
    }

    private function imageUrl(bool $thumbnail = false): ?string
    {
        $directory = 'dialogues/'.$this->slug.'/';
        $files = $thumbnail ? ['thumbnail.webp', 'cover.webp', 'cover.png'] : ['cover.webp', 'cover.png'];

        foreach ($files as $file) {
            if (Storage::disk('public')->exists($directory.$file)) {
                return asset('storage/'.$directory.$file);
            }
        }

        return null;
    }

    private function audioUrl(?string $disk, ?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return ($disk ?? 'public') === 'public' ? asset('storage/'.$path) : Storage::disk($disk)->url($path);
    }
}
