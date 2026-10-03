<?php

namespace App\Exceptions\Domain;

use App\Enums\StatusCode;
use App\Exceptions\Http\HttpException;
use Exception;

class UnprocessableEntityException extends HttpException
{
    /**
     * @var string $message
     */
    private const MESSAGE = 'Unprocessable Entity.';

    /**
     * @var int $statusCode
     */
    private const STATUS_CODE = StatusCode::UNPROCESSABLE_ENTITY;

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
