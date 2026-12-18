<?php

namespace Mpietrucha\Filament\Essentials\QueryBuilder\Constraints\TrashedConstraint\Operators;

use Filament\QueryBuilder\Constraints\Operators\Operator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @phpstan-type TrashedOperatorQuery Builder<Model>
 */
class TrashedOperator extends Operator
{
    public function getName(): string
    {
        return 'trashed';
    }

    public function getLabel(): string
    {
        return match (true) {
            $this->isInverse() => __('filament-tables::table.filters.trashed.with_trashed'),
            default => __('filament-tables::table.filters.trashed.only_trashed')
        };
    }

    public function getSummary(): string
    {
        return $this->getLabel();
    }

    /**
     * @param  TrashedOperatorQuery  $builder
     * @return TrashedOperatorQuery
     */
    public function applyToBaseFilterQuery(Builder $builder): Builder
    {
        /** @var TrashedOperatorQuery */
        return match (true) {
            $this->isInverse() => $builder->withTrashed(), /** @phpstan-ignore method.notFound */
            default => $builder->onlyTrashed(), /** @phpstan-ignore method.notFound */
        };
    }
}
