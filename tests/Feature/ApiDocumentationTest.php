<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

final class ApiDocumentationTest extends TestCase
{
    public function test_swagger_ui_loads_the_openapi_document(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('SwaggerUIBundle', false)
            ->assertSee('/docs/asset/swagger-ui-bundle.js', false);
    }

    public function test_openapi_documents_every_v1_operation_with_its_auth_requirement(): void
    {
        config([
            'l5-swagger.defaults.generate_always' => true,
            'l5-swagger.defaults.paths.docs' => Storage::fake('swagger')->path(''),
        ]);

        $response = $this->get('/docs')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json');

        $spec = $response->json();
        $this->assertSame('./api/v1', $spec['servers'][0]['url']);
        $this->assertSame('bearer', $spec['components']['securitySchemes']['bearerAuth']['scheme']);
        $this->assertSame(['token', 'userInfo', 'status_code'], $spec['components']['schemas']['Token']['required']);
        $this->assertSame(['user', 'status_code'], $spec['components']['schemas']['UserResponse']['required']);
        $this->assertSame(['quiz', 'status_code'], $spec['components']['schemas']['QuizResponse']['required']);
        $this->assertStringNotContainsString('"data":', $response->getContent());

        $documented = [];
        foreach ($spec['paths'] as $path => $operations) {
            foreach ($operations as $method => $operation) {
                if ($method !== 'parameters') {
                    $documented[strtoupper($method).' '.$path] = ($operation['security'] ?? $spec['security']) !== [];
                }
            }
        }

        $registered = [];
        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/v1/')) {
                continue;
            }

            $path = substr($route->uri(), strlen('api/v1'));
            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $registered[$method.' '.$path] = in_array('jwt.verify', $route->gatherMiddleware(), true) || $path === '/refresh';
            }
        }

        ksort($documented);
        ksort($registered);
        $this->assertSame($registered, $documented);
    }

    #[TestWith(['/api/documentation'])]
    #[TestWith(['/docs'])]
    #[TestWith(['/docs/asset/swagger-ui-bundle.js'])]
    public function test_documentation_is_unavailable_in_production(string $path): void
    {
        $this->app->instance('env', 'production');

        $this->get($path)->assertNotFound();
    }
}
