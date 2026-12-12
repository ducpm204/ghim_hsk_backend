<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Infrastructure;

use App\Domain\Dialogue\Domain\Repository\DialogueRepository;
use App\Models\DialogueLesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class DbDialogueInfrastructure implements DialogueRepository
{
    /** @param array{hsk_level?: int, topic_id?: int, page?: int} $filters */
    public function listDialogues(array $filters): LengthAwarePaginator
    {
        return $this->visibleLessons()
            ->when(isset($filters['hsk_level']), fn (Builder $query): Builder => $query->where('hsk_level', $filters['hsk_level']))
            ->when(isset($filters['topic_id']), fn (Builder $query): Builder => $query->where('topic_id', $filters['topic_id']))
            ->orderBy('sort_order')->orderBy('id')->paginate(20, ['*'], 'page', $filters['page'] ?? 1);
    }

    public function findBySlug(string $slug): ?DialogueLesson
    {
        return $this->visibleLessons()->where('slug', $slug)
            ->with(['speakers', 'lines' => fn (HasMany $query): HasMany => $query->whereHas('speaker', fn (Builder $speaker): Builder => $speaker->whereNull('deleted_at'))])
            ->first();
    }

    private function visibleLessons(): Builder
    {
        return DialogueLesson::query()
            ->when(! app()->environment('local'), fn (Builder $query): Builder => $query->where('published', true))
            ->with(['topic' => fn (BelongsTo $query): BelongsTo => $query->whereNull('deleted_at')])
            ->withCount([
                'lines' => fn (Builder $query): Builder => $query->whereHas('speaker', fn (Builder $speaker): Builder => $speaker->whereNull('deleted_at')),
                'lines as ready_lines_count' => fn (Builder $query): Builder => $query->whereNotNull('audio_path')->where('audio_path', '!=', '')->whereHas('speaker', fn (Builder $speaker): Builder => $speaker->whereNull('deleted_at')),
            ]);
    }
}
