<?php

declare(strict_types=1);

use Mpietrucha\Filament\Essentials\Locale\Enum\Contracts\CurrencyInterface;

enum InteractsWithCurrency: string implements CurrencyInterface
{
    use Mpietrucha\Filament\Essentials\Locale\Enum\Concerns\InteractsWithCurrency;
}
