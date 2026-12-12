<?php

declare(strict_types=1);

namespace App\Providers\Domain;

use App\Domain\Dialogue\Domain\Repository\DialogueRepository;
use App\Domain\Dialogue\Infrastructure\DbDialogueInfrastructure;
use Illuminate\Support\ServiceProvider;

class DialogueDomainProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            DialogueRepository::class,
            DbDialogueInfrastructure::class
        );
    }
}
