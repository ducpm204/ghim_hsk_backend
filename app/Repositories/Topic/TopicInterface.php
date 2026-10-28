<?php

namespace App\Repositories\Topic;

use App\Models\Topic;
use Illuminate\Pagination\LengthAwarePaginator;

interface TopicInterface
{
    public function get(array $filters): LengthAwarePaginator;

    public function create(array $data): Topic;

    public function update(Topic $topic, array $data): void;

    public function delete(Topic $topic): void;
}
