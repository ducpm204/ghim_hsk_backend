<?php

namespace App\Exceptions\Http;

use Exception;

/**
 */
class HttpException extends Exception
{
    /**
     */
    protected int $statusCode;

    /**
     * constructor.
     * @param int $statusCode
     * @param string|null $message
     * @param $code int|null
     * @param Exception|null $previous
     */
    public function __construct(int $statusCode, string $message = null, $code = 0, Exception $previous = null)
    {
        $this->statusCode = $statusCode;
        parent::__construct(message: $message, code: $code, previous: $previous);
    }

    /**
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}