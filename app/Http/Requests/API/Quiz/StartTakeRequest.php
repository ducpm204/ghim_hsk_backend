<?php

declare(strict_types=1);

namespace App\Http\Requests\API\Quiz;

use App\Http\Requests\API\ApiFormRequest;

final class StartTakeRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [];
    }
}
