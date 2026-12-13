<?php

namespace App\Filament\Resources\GalleryImages;

use App\Filament\Resources\GalleryImages\Pages\CreateGalleryImage;
use App\Filament\Resources\GalleryImages\Pages\EditGalleryImage;
use App\Filament\Resources\GalleryImages\Pages\ListGalleryImages;
use App\Models\GalleryImage;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleryImageResource extends Resource
{
    protected static ?string $model = GalleryImage::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Gallery Images';
    protected static ?string $modelLabel = 'Gallery Image';
    protected static ?string $pluralModelLabel = 'Gallery Images';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('gallery_category_id')
                ->label('Gallery category')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('sort_order')
                ->numeric()
                ->default(0)
                ->required(),
            FileUpload::make('image_path')
                ->label('Image')
                ->image()
                ->disk(config('filesystems.gallery_disk'))
                ->directory('portfolio/images')
                ->visibility('public')
                ->imageEditor()
                ->maxSize(20480)
                ->automaticallyResizeImagesToWidth('2400')
                ->automaticallyResizeImagesToHeight('2400')
                ->automaticallyResizeImagesMode('contain')
                ->automaticallyUpscaleImagesWhenResizing(false)
                ->fetchFileInformation(false)
                ->getUploadedFileUsing(static function ($component, mixed $file, string | array | null $storedFileNames): ?array {
                    if (is_array($file)) {
                        $file = $file['url'] ?? $file['path'] ?? array_values($file)[0] ?? null;
                    }

                    if (! is_string($file) || blank($file)) {
                        return null;
                    }

                    if (filter_var($file, FILTER_VALIDATE_URL)) {
                        return [
                            'name' => basename((string) parse_url($file, PHP_URL_PATH)),
                            'size' => 0,
                            'type' => 'image/*',
                            'url' => $file,
                        ];
                    }

                    return $component->getUploadedFile($file, $storedFileNames);
                })
                ->required()
                ->columnSpanFull(),
            TextInput::make('alt_text')
                ->label('Accessible image description')
                ->maxLength(255)
                ->columnSpanFull(),
            TextInput::make('caption')
                ->maxLength(255)
                ->columnSpanFull(),
            Toggle::make('is_visible')
                ->label('Visible in gallery')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Image')
                    ->state(fn (GalleryImage $record): string => $record->imageUrl())
                    ->square(),
                TextColumn::make('category.name')->label('Category')->searchable()->sortable(),
                TextColumn::make('caption')->limit(50)->searchable(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
            ->filters([
                SelectFilter::make('gallery_category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
            ])
            ->recordActions([EditAction::make()])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGalleryImages::route('/'),
            'create' => CreateGalleryImage::route('/create'),
            'edit' => EditGalleryImage::route('/{record}/edit'),
        ];
    }
}
