<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizRequest;
use App\Models\Quiz;
use App\Models\Topic;
use App\Models\User;
use App\Repositories\Quiz\QuizInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function __construct(private QuizInterface $quizzes) {}

    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'published' => ['nullable', 'boolean'],
            'per_page' => ['sometimes', 'integer', Rule::in([10, 20, 50, 100])],
            'sort' => ['sometimes', Rule::in(['title', 'score', 'published', 'created_at'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'archived' => ['nullable', Rule::in(['0', '1'])],
            'level' => ['nullable', Rule::in(['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6', 'HSK7-9'])],
            'hsk_version' => ['nullable', Rule::in(['2.0', '2026'])],
            'topic_id' => ['nullable', 'integer', Rule::exists('topics', 'id')->whereNull('deleted_at')],
        ]);
        $filters = array_replace(['search' => '', 'published' => '', 'per_page' => 10, 'sort' => 'created_at', 'direction' => 'desc'], $filters);
        $filters['search'] ??= '';
        $filters['published'] ??= '';
        $filters['archived'] = (string) ($filters['archived'] ?? '0');
        $request->session()->put('admin_quizzes_index_url', route('admin.quizzes.index', $filters, false));

        return Inertia::render('Admin/Quizzes/Index', [
            'quizzes' => $this->quizzes->get($filters),
            'filters' => $filters,
            'topics' => Topic::query()->orderBy('sort_order')->orderBy('name')->orderBy('id')->get(['id', 'name', 'active']),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Quizzes/Create', $this->formProps($request));
    }

    public function store(QuizRequest $request): RedirectResponse
    {
        $this->quizzes->create($request->validated());

        return redirect()->route('admin.quizzes.index')->with('success', 'quizzes.createSuccess');
    }

    public function show(Request $request, Quiz $quiz): Response
    {
        return Inertia::render('Admin/Quizzes/Show', [
            'quiz' => $quiz->load(['host:id,user_name', 'topic:id,name,slug', 'metas', 'questions.answers'])->loadCount('takes'),
            'indexUrl' => $request->session()->get('admin_quizzes_index_url', route('admin.quizzes.index')),
        ]);
    }

    public function edit(Request $request, Quiz $quiz): Response
    {
        return Inertia::render('Admin/Quizzes/Edit', [
            ...$this->formProps($request, $quiz),
            'quiz' => array_replace($quiz->load(['metas', 'questions.answers'])->toArray(), [
                'starts_at' => $quiz->starts_at?->format('Y-m-d\TH:i:s'),
                'ends_at' => $quiz->ends_at?->format('Y-m-d\TH:i:s'),
            ]),
            'questionsLocked' => $quiz->takes()->withTrashed()->exists(),
        ]);
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->quizzes->update($quiz, $request->validated());

        return redirect()->route('admin.quizzes.show', $quiz)->with('success', 'quizzes.updateSuccess');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $deleted = $this->quizzes->delete($quiz);

        return redirect()->route('admin.quizzes.index')->with('success', $deleted ? 'quizzes.deleteSuccess' : 'quizzes.archiveSuccess');
    }

    public function archive(Quiz $quiz): RedirectResponse
    {
        $this->quizzes->archive($quiz);

        return back()->with('success', 'quizzes.archiveSuccess');
    }

    public function restore(Quiz $quiz): RedirectResponse
    {
        $this->quizzes->restore($quiz);

        return back()->with('success', 'quizzes.restoreSuccess');
    }

    private function formProps(Request $request, ?Quiz $quiz = null): array
    {
        return [
            'hosts' => User::withTrashed()->where(fn ($query) => $query->whereNull('deleted_at')->orWhere('id', $quiz?->host_id))
                ->orderBy('user_name')->get(['id', 'user_name']),
            'topics' => Topic::query()->where('active', true)->orWhere('id', $quiz?->topic_id)
                ->orderBy('sort_order')->orderBy('name')->orderBy('id')->get(['id', 'name', 'active']),
            'timezone' => config('app.timezone'),
            'indexUrl' => $request->session()->get('admin_quizzes_index_url', route('admin.quizzes.index')),
        ];
    }
}
