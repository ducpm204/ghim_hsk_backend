<?php

namespace App\Http\Controllers\Admin;

use App\Components\CommonComponent;
use App\Enums\TakeStatus;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Take;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TakeController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'quiz_id' => ['nullable', 'integer', 'exists:quiz,id'],
            'status' => ['nullable', Rule::in(TakeStatus::getValues())],
            'per_page' => ['sometimes', 'integer', Rule::in([10, 20, 50, 100])],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $filters = array_replace(['search' => '', 'quiz_id' => null, 'status' => '', 'per_page' => 10], $filters);
        $filters['search'] ??= '';
        $filters['status'] ??= '';
        $query = Take::query()->select(['id', 'user_id', 'quiz_id', 'status', 'score', 'created_at', 'started_at', 'finished_at'])
            ->with(['user:id,user_name,email', 'quiz:id,title,archived_at']);
        if ($filters['search'] !== '') {
            $query->where(function (Builder $query) use ($filters): void {
                $query->whereHas('user', fn (Builder $user) => $user
                    ->where(CommonComponent::escapeLikeSentence('user_name', $filters['search']))
                    ->orWhere(CommonComponent::escapeLikeSentence('email', $filters['search'])))
                    ->orWhereHas('quiz', fn (Builder $quiz) => $quiz->where(CommonComponent::escapeLikeSentence('title', $filters['search'])));
            });
        }
        if ($filters['quiz_id'] !== null) {
            $query->where('quiz_id', $filters['quiz_id']);
        }
        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }
        $request->session()->put('admin_takes_index_url', route('admin.takes.index', $filters, false));

        return Inertia::render('Admin/Takes/Index', [
            'takes' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate($filters['per_page'])->withQueryString(),
            'filters' => $filters,
            'quizzes' => Quiz::query()->orderBy('title')->get(['id', 'title']),
            'statuses' => TakeStatus::getValues(),
        ]);
    }

    public function show(Request $request, Take $take): Response
    {
        $take->load([
            'user:id,user_name,email',
            'quiz:id,title,archived_at',
            'quiz.questions' => fn (Builder|Relation $query) => $query->withTrashed()->select(['id', 'quiz_id', 'type', 'active', 'score', 'content']),
            'quiz.questions.answers' => fn (Builder|Relation $query) => $query->withTrashed()->select(['id', 'quiz_id', 'question_id', 'content', 'correct', 'active']),
            'answers:id,take_id,question_id,answer_id,active,created_at,updated_at',
            'answers.question:id,quiz_id,content,score,active',
            'answers.answer:id,question_id,content,correct,active',
        ]);

        return Inertia::render('Admin/Takes/Show', [
            'take' => $take->only(['id', 'user_id', 'quiz_id', 'status', 'score', 'published', 'created_at', 'started_at', 'finished_at', 'user', 'quiz', 'answers']),
            'indexUrl' => $request->session()->get('admin_takes_index_url', route('admin.takes.index')),
        ]);
    }
}
