<?php

namespace App\Exceptions\Domain;

use App\Enums\StatusCode;
use App\Exceptions\Http\HttpException;
use Exception;

class NotFoundResourceException extends HttpException
{
    /**
     * @var string $message
     */
    private const MESSAGE = 'Not found resource.';

    /**
     * @var int $statusCode
     */
    private const STATUS_CODE = StatusCode::NOT_FOUND;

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
        parent::__construct($statusCode, $message, $code, $previous);
    }
}
