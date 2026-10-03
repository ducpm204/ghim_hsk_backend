<?php

namespace App\Exceptions;

use App\Enums\StatusCode;
use App\Exceptions\Http\HttpException;
use Exception;

class ErrorException extends HttpException
{

    private const MESSAGE = 'エラーが発生しました。';


    private const STATUS_CODE = StatusCode::INTERNAL_ERR;

    public function __construct(
        int $statusCode = self::STATUS_CODE,
        string $message = self::MESSAGE,
        $code = 0,
        Exception $previous = null
    ) {
        parent::__construct(
            statusCode: $statusCode,
            message: $message,
            code: $code,
            previous: $previous
        );
    }
}