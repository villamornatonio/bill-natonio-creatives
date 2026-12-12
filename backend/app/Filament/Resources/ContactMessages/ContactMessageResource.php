<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Resources\ContactMessages\Pages\EditContactMessage;
use App\Models\ContactMessage;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-inbox';
    protected static ?string $navigationLabel = 'Contact Inbox';
    protected static ?string $modelLabel = 'Contact Message';
    protected static ?string $pluralModelLabel = 'Contact Messages';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Sender')
                ->columns(2)
                ->schema([
                    TextInput::make('name')->disabled(),
                    TextInput::make('email')->disabled(),
                    TextInput::make('phone')->disabled(),
                    TextInput::make('subject')->disabled(),
                ]),
            Section::make('Message')
                ->schema([
                    Textarea::make('message')
                        ->disabled()
                        ->rows(10)
                        ->columnSpanFull(),
                    Toggle::make('is_read')->label('Mark as read'),
                ]),
            Section::make('Delivery')
                ->columns(2)
                ->schema([
                    TextInput::make('admin_notified_at')->label('Admin email sent at')->disabled(),
                    TextInput::make('confirmation_sent_at')->label('Thank-you email sent at')->disabled(),
                    TextInput::make('ip_address')->disabled(),
                    TextInput::make('created_at')->label('Received at')->disabled(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('subject')->limit(40)->searchable(),
                TextColumn::make('message')->limit(70)->wrap()->searchable(),
                IconColumn::make('is_read')->label('Read')->boolean(),
                IconColumn::make('admin_notified_at')->label('Admin emailed')->boolean(),
                IconColumn::make('confirmation_sent_at')->label('Reply sent')->boolean(),
                TextColumn::make('created_at')->label('Received')->dateTime()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_read')->label('Read status'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
            'edit' => EditContactMessage::route('/{record}/edit'),
        ];
    }
}
