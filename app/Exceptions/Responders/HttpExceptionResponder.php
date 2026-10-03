<?php

namespace App\Exceptions\Responders;

use App\Exceptions\Http\HttpException;
use Illuminate\Http\Exceptions\HttpResponseException;


class HttpExceptionResponder implements ExceptionResponder
{
    public function __invoke($exception): HttpResponseException
    {
        return new HttpResponseException(response()->json([], $exception->getStatusCode()));
    }
}
