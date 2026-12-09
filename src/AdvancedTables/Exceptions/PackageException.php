<?php

declare(strict_types=1);

namespace Mpietrucha\Filament\Essentials\AdvancedTables\Exceptions;

use Mpietrucha\Support\Exceptions\RuntimeException;

class PackageException extends RuntimeException
{
    public static function missing(string $name): never
    {
        static::throw('%s requires archilex/filament-filter-sets to be installed', $name);
    }
}
