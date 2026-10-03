<?php

namespace App\Exceptions\Responders;

use App\Enums\StatusCode;
use App\Exceptions\Http\HttpException;
use Illuminate\Http\Exceptions\HttpResponseException;

class ValidationExceptionResponder implements ExceptionResponder
{

    public function __invoke($exception): HttpResponseException
    {
        return new HttpResponseException(response()->json([], StatusCode::BAD_REQUEST));
    }
}
