<?php

declare(strict_types=1);

namespace Mpietrucha\Filament\Essentials\Locale\Enum\Concerns;

use Mpietrucha\Filament\Essentials\Enum\Concerns\InteractsWithEnum;
use Mpietrucha\Filament\Essentials\Locale\Enum\Contracts\CurrencyInterface;

/**
 * @phpstan-require-implements CurrencyInterface
 */
trait InteractsWithCurrency
{
    use InteractsWithEnum;
    use \Mpietrucha\Laravel\Essentials\Locale\Enum\Concerns\InteractsWithCurrency;
}
