<?php

declare(strict_types=1);

namespace App\Domain\Dialogue\Domain\Repository;

use App\Models\DialogueLesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DialogueRepository
{
    /** @param array{hsk_level?: int, topic_id?: int, page?: int} $filters */
    public function listDialogues(array $filters): LengthAwarePaginator;

    public function findBySlug(string $slug): ?DialogueLesson;
}
