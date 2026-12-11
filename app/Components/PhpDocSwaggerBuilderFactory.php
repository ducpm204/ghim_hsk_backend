<?php

declare(strict_types=1);

namespace App\Components;

use L5Swagger\CustomBuilderInterface;
use OpenApi\Builder;
use OpenApi\Builder\Mode;
use OpenApi\Loggers\DefaultLogger;

final class PhpDocSwaggerBuilderFactory implements CustomBuilderInterface
{
    public function create(): Builder
    {
        return (new Builder)
            ->setMode(Mode::CLASSIC)
            ->setLogger(new DefaultLogger);
    }
}
