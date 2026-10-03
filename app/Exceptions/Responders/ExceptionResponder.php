<?php

namespace App\Exceptions\Responders;

use Illuminate\Http\Exceptions\HttpResponseException;


interface ExceptionResponder
{
    public function __invoke(mixed $exception): HttpResponseException;
}