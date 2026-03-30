<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Suppport\Icons\Heroicon;
use Filament\Schemas\Components\Group;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Fields section (left, 2/3)
                Section::make('Fields')
                    ->description('Main post content and details')
                    ->icon('heroicon-o-pencil')
                    ->schema([
                        Group::make([
                            TextInput::make('title')
                                ->rules(["required", "min:5", "max:10"])
                                ->validationMessages([
                                    "min" => "Title harus minimal 5 karakter",
                                    "required" => "Title wajib diisi"
                                ]),
                            TextInput::make('slug')
                                ->rules('required | min:3 | max:10')
                                ->unique()
                                ->validationMessages([
                                    "required" => "Slug wajib diisi",
                                    "min" => "Slug harus minimal 3 karakter",
                                    "unique" => "Slug harus unik, sudah ada yang pakai"
                                ]),
                            Select::make('category_id')
                                ->relationship('category', 'name')
                                ->required()
                                ->preload()
                                ->searchable(),
                            ColorPicker::make('color'),
                        ])->columns(2),
                        
                        MarkdownEditor::make('content')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpan(2),

                // Meta section (right, 1/3)
                Section::make('Meta')
                    ->description('Additional metadata')
                    ->icon('heroicon-o-tag')
                    ->schema([
                        FileUpload::make('image')
                            ->required()
                            ->disk('public')
                            ->directory('posts'),
                        TagsInput::make('tags'),
                        Checkbox::make('published'),
                        DateTimePicker::make('published_at'),
                    ])
                    ->columnSpan(1),
            ])
            ->columns(3);
    }
}   
