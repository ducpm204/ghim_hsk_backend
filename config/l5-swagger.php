<?php

use App\Components\PhpDocSwaggerBuilderFactory;
use App\Http\Middleware\AllowLocalApiDocumentation;

return [
    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'HSK Quiz API',
            ],
            'routes' => [
                'api' => 'api/documentation',
                'group_options' => [
                    'middleware' => [AllowLocalApiDocumentation::class],
                ],
            ],
            'paths' => [
                'docs_json' => 'api-docs.json',
                'annotations' => [app_path('Http/Actions/Api')],
            ],
            'scanOptions' => [
                'builder_factory' => PhpDocSwaggerBuilderFactory::class,
            ],
        ],
    ],
];
