<?php

namespace Mpietrucha\Filament\Essentials\Record;

use BackedEnum;
use Filament\Models\Contracts\HasAvatar;
use Mpietrucha\Support\Arr;
use Mpietrucha\Support\Exceptions\BadMethodCallException;
use Mpietrucha\Support\Exceptions\InvalidArgumentException;
use Mpietrucha\Support\Instance;
use Mpietrucha\Support\Str;
use Stringable;

/**
 * @internal
 *
 * @method string date(string $attribute, ?string $format = null, ?string $timezone = null)
 * @method string dateTime(string $attribute, ?string $format = null, ?string $timezone = null)
 * @method string isoDate(string $attribute, ?string $format = null, ?string $timezone = null)
 * @method string isoDateTime(string $attribute, ?string $format = null, ?string $timezone = null)
 * @method string isoTime(string $attribute, ?string $format = null, ?string $timezone = null)
 * @method string since(string $attribute, ?string $timezone = null)
 * @method string money(string $attribute, string|BackedEnum|null $currency = null, int $divideBy = 0, string|BackedEnum|null $locale = null, ?int $decimalPlaces = null)
 * @method string numeric(string $attribute, ?int $decimalPlaces = null, ?string $decimalSeparator = null, ?string $thousandsSeparator = null, ?int $maxDecimalPlaces = null, string|BackedEnum|null $locale = null)
 * @method string time(string $attribute, ?string $format = null, ?string $timezone = null)
 */
class Adapter extends Context
{
    /**
     * @param  array<mixed>  $arguments
     */
    public function __call(string $method, array $arguments): string
    {
        if (StateFormatter::incompatible($method)) {
            BadMethodCallException::throw('Call to undefined method %s::%s', get_called_class(), $method);
        }

        $state = Arr::string($arguments, 0) |> $this->get(...);

        return StateFormatter::format($method, $state, array_slice($arguments, 1));
    }

    public function get(string $attribute): string
    {
        $value = data_get($record = $this->record, $attribute);

        if ($value === null) {
            return Str::none();
        }

        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }

        if ($value instanceof Stringable) {
            $value = (string) $value;
        }

        if (! is_scalar($value)) {
            InvalidArgumentException::throw('%s::$%s must be a scalar', Instance::namespace($record), $attribute);
        }

        return (string) $value;
    }

    public function boolean(string $attribute): bool
    {
        return (bool) $this->get($attribute);
    }

    public function avatar(?string $attribute = null): ?string
    {
        if ($attribute) {
            return $this->get($attribute);
        }

        if (! $this->record instanceof HasAvatar) {
            return null;
        }

        return $this->record->getFilamentAvatarUrl();
    }
}
