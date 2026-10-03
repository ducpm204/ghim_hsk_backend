<?php

namespace App\Exceptions;

use App\Events\Error\ServerErrorEvent;
use App\Exceptions\Responders\ExceptionResponder;
use App\Exceptions\Responders\GeneralExceptionResponder;
use Exception;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExceptionResponderFactory
{

    public static function make(Exception|Throwable $exception): ExceptionResponder
    {
        $responderName = self::getResponderName($exception);
        if (!class_exists($responderName)) {
            Log::error($exception->getMessage());
            Log::error($exception->getPrevious()?->getTraceAsString());
            Log::error($exception->getTraceAsString());

            Log::debug(
                'No exception responder was found, so a generic responder will be returned. name=' . $responderName
            );

            event(new ServerErrorEvent($exception));
            return new GeneralExceptionResponder;
        }

        Log::debug($exception->getMessage());
        Log::debug($exception->getPrevious()?->getTraceAsString());
        Log::debug($exception->getTraceAsString());

        return new $responderName;
    }


    private static function getResponderName(Exception|Throwable $exception): string
    {
        $exceptionName = get_class($exception);
        $exceptionName = str_replace('App\\', '', $exceptionName);

        return 'App\Exceptions\Responders\\' . $exceptionName . 'Responder';
    }
}
