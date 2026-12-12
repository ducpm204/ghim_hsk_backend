<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DialogueMediaRequest;
use App\Models\AdminActivity;
use App\Models\DialogueLesson;
use App\Models\DialogueLine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class DialogueMediaController extends Controller
{
    public function index(?DialogueLesson $lesson = null): Response
    {
        $lessons = DialogueLesson::query()->with('lines:id,lesson_id,position')->orderBy('sort_order')->orderBy('id')->get();
        $lesson ??= $lessons->first();

        return Inertia::render('Admin/Dialogues/Index', [
            'lessons' => $lessons->map(fn (DialogueLesson $item): array => [
                ...$item->only('id', 'title', 'slug', 'hsk_level'),
                'thumbnail' => $this->preview("dialogues/{$item->slug}/thumbnail.webp") ?? $this->preview("dialogues/{$item->slug}/cover.webp"),
                'positions' => $item->lines->pluck('id', 'position'),
            ]),
            'lesson' => $lesson ? [
                ...$lesson->only('id', 'slug', 'published'),
                'cover' => $this->preview("dialogues/{$lesson->slug}/cover.webp") ?? $this->preview("dialogues/{$lesson->slug}/cover.png"),
                'thumbnail' => $this->preview("dialogues/{$lesson->slug}/thumbnail.webp"),
                'full' => $this->preview($lesson->audio_path, $lesson->audio_disk),
                'lines' => $lesson->lines()->with('speaker')->get()->map(fn (DialogueLine $line): array => [
                    ...$line->only('id', 'position', 'text', 'translation_vi'),
                    'speaker' => $line->speaker?->name,
                    'audio' => $this->preview($line->audio_path, $line->audio_disk),
                ]),
            ] : null,
        ]);
    }

    public function store(DialogueMediaRequest $request, DialogueLesson $lesson): RedirectResponse|HttpResponse
    {
        $kind = $request->validated('kind');
        $file = $request->file('file');
        $directory = "dialogues/{$lesson->slug}";
        $target = $kind === 'line' ? $lesson->lines()->findOrFail($request->integer('line_id')) : $lesson;
        $name = match ($kind) {
            'full' => 'full-'.$file->hashName(),
            'line' => sprintf('lines/%03d-%s', $target->position, $file->hashName()),
            default => $kind.'.webp',
        };

        $path = $file->storeAs($directory, $name, 'public');
        if (! $path) {
            throw ValidationException::withMessages(['file' => __('validation.uploaded', ['attribute' => 'file'])]);
        }
        if (in_array($kind, ['full', 'line'], true)) {
            $target->fill(['audio_disk' => 'public', 'audio_path' => $path])->saveOrFail();
        }
        AdminActivity::record('updated', $lesson);

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return to_route('admin.dialogues.index', $lesson)->with('success', 'dialogues.saved');
    }

    private function preview(?string $path, ?string $disk = null): ?string
    {
        if (! $path) {
            return null;
        }
        $storage = Storage::disk($disk ?? 'public');
        if (! $storage->exists($path)) {
            return null;
        }

        $url = ($disk ?? 'public') === 'public' ? asset('storage/'.$path) : $storage->url($path);

        return $url.'?v='.$storage->lastModified($path);
    }
}
