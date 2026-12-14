<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Resources\Bookings\Pages\EditBooking;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Models\Booking;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Bookings';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Couple and event')
                ->columns(2)
                ->schema([
                    TextInput::make('couple_names')->required()->maxLength(200),
                    DatePicker::make('event_date')->required()->native(false),
                    TextInput::make('location')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('contact_email')->email()->maxLength(255),
                    TextInput::make('contact_phone')->tel()->maxLength(40),
                    TextInput::make('package_name')->label('Package')->maxLength(150),
                    Select::make('status')
                        ->options([
                            'enquiry' => 'Enquiry',
                            'tentative' => 'Tentative hold',
                            'confirmed' => 'Confirmed',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('enquiry')
                        ->required()
                        ->native(false),
                ]),
            Section::make('Booking value')
                ->columns(2)
                ->schema([
                    TextInput::make('total_amount')
                        ->label('Total booking value')
                        ->numeric()
                        ->prefix('NZ$')
                        ->step(0.01)
                        ->minValue(0)
                        ->required()
                        ->default(0),
                    TextInput::make('amount_paid')
                        ->label('Paid so far')
                        ->prefix('NZ$')
                        ->disabled()
                        ->dehydrated(false)
                        ->formatStateUsing(fn (?Booking $record): string => $record?->amount_paid ?? '0.00'),
                    TextInput::make('balance')
                        ->label('Remaining balance')
                        ->prefix('NZ$')
                        ->disabled()
                        ->dehydrated(false)
                        ->formatStateUsing(fn (?Booking $record): string => $record?->balance ?? '0.00'),
                ]),
            Section::make('Payments')
                ->description('Record deposits and installments. Revenue is calculated from these payment records.')
                ->schema([
                    Repeater::make('payments')
                        ->relationship()
                        ->schema([
                            TextInput::make('amount')
                                ->numeric()
                                ->prefix('NZ$')
                                ->step(0.01)
                                ->minValue(0.01)
                                ->required(),
                            DatePicker::make('paid_at')->default(now())->required()->native(false),
                            Select::make('method')
                                ->options([
                                    'bank_transfer' => 'Bank transfer',
                                    'cash' => 'Cash',
                                    'card' => 'Card',
                                    'paypal' => 'PayPal',
                                    'other' => 'Other',
                                ])
                                ->native(false),
                            TextInput::make('reference')->maxLength(150),
                            Textarea::make('notes')->rows(2)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->addActionLabel('Add payment')
                        ->columnSpanFull(),
                ]),
            Section::make('Notes')
                ->schema([
                    Textarea::make('notes')->rows(5)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('couple_names')->searchable()->sortable(),
                TextColumn::make('event_date')->date('d M Y')->sortable(),
                TextColumn::make('location')->searchable()->limit(30),
                TextColumn::make('package_name')->label('Package')->limit(25),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('total_amount')->label('Total')->money('NZD')->sortable(),
                TextColumn::make('amount_paid')->label('Paid')->money('NZD'),
                TextColumn::make('balance')->label('Balance')->money('NZD')
                    ->color(fn (Booking $record): string => (float) $record->balance > 0 ? 'warning' : 'success'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'enquiry' => 'Enquiry',
                        'tentative' => 'Tentative hold',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([EditAction::make()])
            ->defaultSort('event_date');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
