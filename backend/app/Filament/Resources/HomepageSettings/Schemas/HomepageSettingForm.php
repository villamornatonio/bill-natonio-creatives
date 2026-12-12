<?php

namespace App\Filament\Resources\HomepageSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HomepageSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->label('Setting key')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(100)
                    ->helperText('A stable key used by the frontend, for example website_name.'),
                Select::make('type')
                    ->options([
                        'string' => 'Text',
                        'boolean' => 'Yes / No',
                        'integer' => 'Number',
                        'json' => 'JSON',
                    ])
                    ->required()
                    ->native(false),
                Textarea::make('value')
                    ->label('Value')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }
}
