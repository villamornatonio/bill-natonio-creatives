<?php

namespace App\Filament\Resources\PricingPackages;

use App\Filament\Resources\PricingPackages\Pages\CreatePricingPackage;
use App\Filament\Resources\PricingPackages\Pages\EditPricingPackage;
use App\Filament\Resources\PricingPackages\Pages\ListPricingPackages;
use App\Models\PricingPackage;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PricingPackageResource extends Resource
{
    protected static ?string $model = PricingPackage::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Pricing Packages';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(150),
            TextInput::make('price_label')
                ->label('Price label')
                ->placeholder('From NZ$2,500')
                ->required()
                ->maxLength(100),
            Textarea::make('description')->rows(3)->columnSpanFull(),
            Repeater::make('features')
                ->simple(TextInput::make('feature')->required())
                ->addActionLabel('Add feature')
                ->columnSpanFull(),
            TextInput::make('sort_order')->numeric()->default(0)->required(),
            Toggle::make('is_featured')->label('Highlight this package')->default(false),
            Toggle::make('is_visible')->label('Visible on the homepage')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('price_label')->label('Price'),
                IconColumn::make('is_featured')->label('Featured')->boolean(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
            ])
            ->recordActions([EditAction::make()])
            ->reorderable('sort_order')
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPricingPackages::route('/'),
            'create' => CreatePricingPackage::route('/create'),
            'edit' => EditPricingPackage::route('/{record}/edit'),
        ];
    }
}
