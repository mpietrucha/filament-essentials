<?php

declare(strict_types=1);

namespace Mpietrucha\Filament\Essentials\Locale\Enum\Contracts;

use Mpietrucha\Filament\Essentials\Enum\Contracts\EnumInterface;
use Mpietrucha\Laravel\Essentials\Locale\Enum\Contracts\CurrencyInterface as LaravelEssentialsCurrencyInterface;

interface CurrencyInterface extends EnumInterface, LaravelEssentialsCurrencyInterface
{
}
