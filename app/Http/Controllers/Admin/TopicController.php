<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TopicRequest;
use App\Models\Topic;
use App\Repositories\Topic\TopicInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TopicController extends Controller
{
    public function __construct(private TopicInterface $topics) {}

    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
            'per_page' => ['sometimes', 'integer', Rule::in([10, 20, 50, 100])],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $filters['search'] ??= '';
        $filters['active'] ??= '';
        $filters['per_page'] ??= 10;
        $request->session()->put('admin_topics_index_url', route('admin.topics.index', $filters, false));

        return Inertia::render('Admin/Topics/Index', ['topics' => $this->topics->get($filters), 'filters' => $filters]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Admin/Topics/Create', [
            'indexUrl' => $request->session()->get('admin_topics_index_url', route('admin.topics.index')),
        ]);
    }

    public function store(TopicRequest $request): RedirectResponse
    {
        $this->topics->create($request->validated());

        return redirect()->route('admin.topics.index')->with('success', 'topics.createSuccess');
    }

    public function show(Request $request, Topic $topic): Response
    {
        return Inertia::render('Admin/Topics/Show', [
            'topic' => $topic->loadCount('quizzes'),
            'quizzes' => $topic->quizzes()->select(['id', 'topic_id', 'title', 'published', 'archived_at'])
                ->latest('id')->paginate(10)->withQueryString(),
            'indexUrl' => $request->session()->get('admin_topics_index_url', route('admin.topics.index')),
        ]);
    }

    public function edit(Topic $topic): Response
    {
        return Inertia::render('Admin/Topics/Edit', ['topic' => $topic]);
    }

    public function update(TopicRequest $request, Topic $topic): RedirectResponse
    {
        $this->topics->update($topic, $request->validated());

        return redirect()->route('admin.topics.show', $topic)->with('success', 'topics.updateSuccess');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        $this->topics->delete($topic);

        return redirect()->route('admin.topics.index')->with('success', 'topics.deleteSuccess');
    }
}
