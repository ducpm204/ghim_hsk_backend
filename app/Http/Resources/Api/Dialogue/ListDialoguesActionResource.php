<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Dialogue;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListDialoguesActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $page = $this->resource['dialogues'];

        return [
            'dialogues' => DialogueLessonResource::collection($page->items()),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'total' => $page->total(),
            ],
            'status_code' => $this->resource['status_code'],
        ];
    }
}
