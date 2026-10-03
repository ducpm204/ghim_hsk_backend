<?php

namespace App\Domain\Staff\Exception;

use App\Enums\StatusCode;
use App\Exceptions\Http\HttpException;
use Exception;

class AuthenticationException extends HttpException
{
    /**
     * @var string $message
     */
    private const MESSAGE = 'Unauthorized.';

    /**
     * @var int $statusCode
     */
    private const STATUS_CODE = StatusCode::UNAUTHORIZED;

    /**
     * constructor.
     * @param int $statusCode
     * @param string $message
     * @param $code int|null
     * @param Exception|null $previous
     */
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
