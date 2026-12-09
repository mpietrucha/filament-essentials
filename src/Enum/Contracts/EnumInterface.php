<?php

declare(strict_types=1);

namespace Mpietrucha\Filament\Essentials\Enum\Contracts;

use Filament\Support\Contracts\HasLabel;
use Mpietrucha\Support\Enum\Contracts\EnumInterface as SupportEnumInterface;

interface EnumInterface extends HasLabel, SupportEnumInterface
{
    /**
     * @return class-string<static>
     */
    public static function options(): string;
}
