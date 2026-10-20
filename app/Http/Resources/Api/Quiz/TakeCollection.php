<?php

declare(strict_types=1);

namespace App\Http\Resources\Api\Quiz;

use Illuminate\Http\Resources\Json\ResourceCollection;

final class TakeCollection extends ResourceCollection
{
    public $collects = TakeDetailResource::class;

    public function paginationInformation($request, $paginated, $default): array
    {
        return ['meta' => ['current_page' => $paginated['current_page'], 'last_page' => $paginated['last_page'], 'total' => $paginated['total']]];
    }
}
