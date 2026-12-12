<?php

namespace App\Filament\Resources\GalleryCategories;

use App\Filament\Resources\GalleryCategories\Pages\CreateGalleryCategory;
use App\Filament\Resources\GalleryCategories\Pages\EditGalleryCategory;
use App\Filament\Resources\GalleryCategories\Pages\ListGalleryCategories;
use App\Models\GalleryCategory;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryCategoryResource extends Resource
{
    protected static ?string $model = GalleryCategory::class;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Portfolio Galleries';
    protected static ?string $modelLabel = 'Gallery Category';
    protected static ?string $pluralModelLabel = 'Gallery Categories';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')
                ->required()
                ->maxLength(150)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, $set): void {
                    $set('slug', str($state)->slug()->toString());
                }),
            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(150),
            FileUpload::make('cover_image_path')
                ->label('Cover image')
                ->image()
                ->disk(config('filesystems.gallery_disk'))
                ->directory('portfolio/covers')
                ->visibility('public')
                ->imageEditor()
                ->maxSize(10240)
                ->automaticallyResizeImagesToWidth('1600')
                ->automaticallyResizeImagesToHeight('1600')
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
                ->columnSpanFull()
                ->helperText('Used as the category image on the homepage. Gallery images can be added separately.'),
            Textarea::make('description')
                ->rows(3)
                ->columnSpanFull(),
            TextInput::make('sort_order')
                ->numeric()
                ->default(0)
                ->required(),
            Toggle::make('is_visible')
                ->label('Visible on the website')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_image_path')
                    ->label('Cover')
                    ->state(fn (GalleryCategory $record): ?string => $record->coverImageUrl())
                    ->square(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('slug')->searchable(),
                TextColumn::make('images_count')
                    ->label('Images')
                    ->counts('images')
                    ->sortable(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->reorderable('sort_order')
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGalleryCategories::route('/'),
            'create' => CreateGalleryCategory::route('/create'),
            'edit' => EditGalleryCategory::route('/{record}/edit'),
        ];
    }
}
