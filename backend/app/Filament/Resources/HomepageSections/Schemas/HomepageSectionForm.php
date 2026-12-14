<?php

namespace App\Filament\Resources\HomepageSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class HomepageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Section details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('section_key')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true)
                            ->disabledOn('edit'),
                        Select::make('section_type')
                            ->options([
                                'hero' => 'Hero',
                                'portfolio_categories' => 'Portfolio categories',
                                'pricing' => 'Pricing packages',
                                'about' => 'About',
                                'latest_stories' => 'Latest stories',
                                'instagram_gallery' => 'Instagram gallery',
                                'newsletter' => 'Newsletter',
                                'footer' => 'Footer',
                            ])
                            ->required()
                            ->native(false)
                            ->disabledOn('edit')
                            ->live(),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_visible')
                            ->label('Show this section on the homepage')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
                Section::make('Hero content')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'hero')
                    ->schema([
                        TextInput::make('heading')->required()->columnSpanFull(),
                        Textarea::make('description')->required()->rows(4)->columnSpanFull(),
                        self::imageUpload('background_image', 'Background image')
                            ->columnSpanFull(),
                        TextInput::make('location_text')->label('Location line')->columnSpanFull(),
                        TextInput::make('primary_button_text'),
                        TextInput::make('primary_button_url'),
                        TextInput::make('secondary_button_text'),
                        TextInput::make('secondary_button_url'),
                        TextInput::make('signature')->default('Bill Natonio'),
                        TextInput::make('meta')->label('Services line')->columnSpanFull(),
                    ]),
                Section::make('Portfolio categories')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'portfolio_categories')
                    ->schema([
                        TextInput::make('heading')->required(),
                        TextInput::make('view_all_text')->default('View all portfolio →'),
                        \Filament\Forms\Components\Placeholder::make('gallery_notice')
                            ->label('Portfolio categories')
                            ->content('Manage categories, cover images, gallery photos, visibility, and order in Portfolio Galleries.')
                            ->columnSpanFull(),
                    ]),
                Section::make('About content')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'about')
                    ->schema([
                        TextInput::make('eyebrow')->default('A little about me'),
                        TextInput::make('heading')->required(),
                        Textarea::make('introduction')->required()->rows(5)->columnSpanFull(),
                        self::imageUpload('main_portrait', 'Main image')
                            ->columnSpanFull(),
                        Repeater::make('collage_images')
                            ->schema([
                                self::imageUpload('url', 'Collage image')->required(),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add collage image')
                            ->columnSpanFull(),
                        Repeater::make('statistics')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('value')->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->addActionLabel('Add statistic'),
                        TextInput::make('button_text'),
                        TextInput::make('button_url'),
                    ]),
                Section::make('Pricing section')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'pricing')
                    ->schema([
                        TextInput::make('heading')->required(),
                        Textarea::make('description')->rows(3)->columnSpanFull(),
                        \Filament\Forms\Components\Placeholder::make('pricing_notice')
                            ->label('Packages')
                            ->content('Manage package names, prices, features, visibility, and order in Pricing Packages.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Latest stories')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'latest_stories')
                    ->schema([
                        TextInput::make('heading')->required(),
                        TextInput::make('view_all_text')->default('View all posts →'),
                        Repeater::make('stories')
                            ->schema([
                                TextInput::make('category')->required(),
                                TextInput::make('title')->required(),
                                Textarea::make('description')->required()->rows(2)->columnSpanFull(),
                                self::imageUpload('image', 'Story image')
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->addActionLabel('Add story')
                            ->reorderable(),
                    ]),
                Section::make('Instagram gallery')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'instagram_gallery')
                    ->schema([
                        TextInput::make('heading')->required()->columnSpanFull(),
                        Repeater::make('images')
                            ->schema([
                                self::imageUpload('url', 'Gallery image')->required(),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('Add image')
                            ->columnSpanFull()
                            ->reorderable(),
                    ]),
                Section::make('Newsletter')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'newsletter')
                    ->schema([
                        TextInput::make('heading')->required(),
                        Textarea::make('description')->required()->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Footer')
                    ->statePath('content')
                    ->visible(fn (Get $get): bool => $get('section_type') === 'footer')
                    ->schema([
                        TextInput::make('copyright_text')->columnSpanFull(),
                        TextInput::make('location_text'),
                        TextInput::make('availability_text'),
                    ]),
            ]);
    }

    private static function imageUpload(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk(config('filesystems.gallery_disk'))
            ->directory('homepage')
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
                    $file = $file['url']
                        ?? $file['path']
                        ?? array_values($file)[0]
                        ?? null;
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
            });
    }
}
