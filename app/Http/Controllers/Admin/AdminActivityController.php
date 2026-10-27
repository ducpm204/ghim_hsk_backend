<?php

namespace App\Http\Controllers\Admin;

use App\Components\CommonComponent;
use App\Http\Controllers\Controller;
use App\Models\AdminActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AdminActivityController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', Rule::in(['created', 'updated', 'deleted', 'published', 'unpublished', 'archived', 'restored'])],
            'per_page' => ['sometimes', 'integer', Rule::in([10, 20, 50, 100])],
        ]);
        $activities = AdminActivity::query()->with('admin:id,name,email')
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query->where(CommonComponent::escapeLikeSentence('description', $search)))
            ->when($filters['action'] ?? null, fn (Builder $query, string $action) => $query->where('action', $action))
            ->latest('id')->paginate($filters['per_page'] ?? 20)->withQueryString();

        return Inertia::render('Admin/Activities/Index', ['activities' => $activities, 'filters' => $filters]);
    }
}
