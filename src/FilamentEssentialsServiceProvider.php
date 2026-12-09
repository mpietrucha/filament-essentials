<?php

declare(strict_types=1);

namespace Mpietrucha\Filament\Essentials;

use Filament\Actions\Action;
use Filament\Actions\AttachAction;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Imports\ImportColumn;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\QueryBuilder\Constraints\RelationshipConstraint\Operators\IsRelatedToOperator;
use Filament\Resources\Resource;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Actions\RelationManagerAction;
use Livewire\Component;
use Mpietrucha\Filament\Essentials\Console\Commands\GeneratePoliciesCommand;
use Mpietrucha\Filament\Essentials\Console\Commands\UpgradeFilamentCommand;
use Mpietrucha\Filament\Essentials\Mixins\ActionMixin;
use Mpietrucha\Filament\Essentials\Mixins\AttachActionMixin;
use Mpietrucha\Filament\Essentials\Mixins\CheckboxListMixin;
use Mpietrucha\Filament\Essentials\Mixins\ColumnMixin;
use Mpietrucha\Filament\Essentials\Mixins\ExportColumnMixin;
use Mpietrucha\Filament\Essentials\Mixins\FieldMixin;
use Mpietrucha\Filament\Essentials\Mixins\ImageColumnMixin;
use Mpietrucha\Filament\Essentials\Mixins\ImportColumnMixin;
use Mpietrucha\Filament\Essentials\Mixins\IsRelatedToOperatorMixin;
use Mpietrucha\Filament\Essentials\Mixins\LivewireComponentMixin;
use Mpietrucha\Filament\Essentials\Mixins\RelationManagerActionMixin;
use Mpietrucha\Filament\Essentials\Mixins\ResourceMixin;
use Mpietrucha\Filament\Essentials\Mixins\SelectFilterMixin;
use Mpietrucha\Filament\Essentials\Mixins\SelectMixin;
use Mpietrucha\Filament\Essentials\Mixins\TableMixin;
use Mpietrucha\Filament\Essentials\Mixins\TextColumnMixin;
use Mpietrucha\Filament\Essentials\Mixins\TextEntryMixin;
use Mpietrucha\Filament\Essentials\Mixins\TextInputMixin;
use Mpietrucha\Laravel\Essentials\PackageTools\Package;
use Mpietrucha\Laravel\Essentials\PackageTools\PackageServiceProvider;
use Mpietrucha\Support\Arr;

class FilamentEssentialsServiceProvider extends PackageServiceProvider
{
    public function configure(Package $package): void
    {
        $package->name('filament-essentials');

        $package->hasConfigFile();
        $package->hasTranslations();
        $package->hasBladeAnonymousComponents();

        $package->hasMixins([
            Table::class => TableMixin::class,
            Field::class => FieldMixin::class,
            Action::class => ActionMixin::class,
            Column::class => ColumnMixin::class,
            Select::class => SelectMixin::class,
            Resource::class => ResourceMixin::class,
            TextEntry::class => TextEntryMixin::class,
            TextInput::class => TextInputMixin::class,
            TextColumn::class => TextColumnMixin::class,
            ImageColumn::class => ImageColumnMixin::class,
            CheckboxList::class => CheckboxListMixin::class,
            AttachAction::class => AttachActionMixin::class,
            SelectFilter::class => SelectFilterMixin::class,
            ExportColumn::class => ExportColumnMixin::class,
            ImportColumn::class => ImportColumnMixin::class,
            Component::class => LivewireComponentMixin::class,
            IsRelatedToOperator::class => IsRelatedToOperatorMixin::class,
            RelationManagerAction::class => RelationManagerActionMixin::class,
        ]);

        $package->hasCommands([
            UpgradeFilamentCommand::class,
            GeneratePoliciesCommand::class,
        ]);
    }

    public function packageBooted(): void
    {
        $this->registerPackageFilamentJs();
    }

    protected function registerPackageFilamentJs(): void
    {
        $packageName = $this->package->name;

        $js = Js::make($packageName, $this->package->basePath('../resources/dist/index.js'));

        $packageVendorName = sprintf('mpietrucha/%s', $packageName);

        FilamentAsset::register(Arr::wrap($js), $packageVendorName);
    }
}
