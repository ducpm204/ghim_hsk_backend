<?php

declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static not_started()
 * @method static static in_progress()
 * @method static static completed()
 */
final class TakeStatus extends Enum
{
    public const NOT_STARTED = 'not_started';

    public const IN_PROGRESS = 'in_progress';

    public const COMPLETED = 'completed';
}
