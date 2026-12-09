<?php

declare(strict_types=1);

use Mpietrucha\Filament\Essentials\Enum\Contracts\EnumInterface;

enum InteractsWithEnum implements EnumInterface
{
    use Mpietrucha\Filament\Essentials\Enum\Concerns\InteractsWithEnum;
}
