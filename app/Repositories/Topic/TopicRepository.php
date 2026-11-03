<?php

namespace App\Repositories\Topic;

use App\Components\CommonComponent;
use App\Models\AdminActivity;
use App\Models\Quiz;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TopicRepository implements TopicInterface
{
    public function get(array $filters): LengthAwarePaginator
    {
        $query = Topic::query()->withCount('quizzes');
        if ($filters['search'] !== '') {
            $query->where(function (Builder $query) use ($filters): void {
                $query->where(CommonComponent::escapeLikeSentence('name', $filters['search']))
                    ->orWhere(CommonComponent::escapeLikeSentence('slug', $filters['search']));
            });
        }
        if (isset($filters['active']) && $filters['active'] !== '') {
            $query->where('active', $filters['active']);
        }
        $query->orderBy('sort_order')->orderBy('name')->orderBy('id');
        $topics = $query->paginate($filters['per_page'])->withQueryString();
        if ($topics->isEmpty() && $topics->total() > 0) {
            $topics = $query->paginate($filters['per_page'], ['*'], 'page', 1)->withQueryString();
        }

        return $topics;
    }

    public function create(array $data): Topic
    {
        return DB::transaction(function () use ($data): Topic {
            $topic = Topic::create($data);
            AdminActivity::record('created', $topic);

            return $topic;
        });
    }

    public function update(Topic $topic, array $data): void
    {
        DB::transaction(function () use ($topic, $data): void {
            $topic->fill($data)->saveOrFail();
            AdminActivity::record('updated', $topic);
        });
    }

    public function delete(Topic $topic): void
    {
        DB::transaction(function () use ($topic): void {
            AdminActivity::record('deleted', $topic);
            Quiz::withTrashed()->where('topic_id', $topic->id)->update(['topic_id' => null]);
            $topic->delete();
        });
    }
}
