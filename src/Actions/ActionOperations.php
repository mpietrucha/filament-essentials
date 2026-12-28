<?php

namespace Mpietrucha\Filament\Essentials\Actions;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Operation;
use Mpietrucha\Support\ScopedProperty\Concerns\HasScopedProperties;

abstract class ActionOperations
{
    use HasScopedProperties;

    public static function get(Action $action): ?Operation
    {
        /** @var null|Operation */
        return match (true) {
            $action instanceof CreateAction => Operation::Create,
            $action instanceof EditAction => Operation::Edit,
            $action instanceof ViewAction => Operation::View,
            default => static::getScopedProperty($action, 'operation'),
        };
    }

    public static function set(Action $action, Operation $operation): void
    {
        static::setScopedProperty($action, 'operation', $operation);
    }
}
