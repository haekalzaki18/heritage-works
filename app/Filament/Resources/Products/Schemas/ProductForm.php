<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('URL Slug')
                    ->required()
                    ->maxLength(255),

                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required(),
                    ])
                    ->required(),
                    
                Toggle::make('is_archived')
                    ->label('Arsipkan Produk (tidak tampil di Collection)')
                    ->default(false),

                TextInput::make('price')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),

                FileUpload::make('image')
                    ->label('Foto Produk')
                    ->image()
                    ->disk('public')
                    ->directory('products-images'),

                FileUpload::make('gallery')
                    ->label('Galeri Detail (Maksimal 3 Foto)')
                    ->image()
                    ->multiple()
                    ->disk('public')
                    ->directory('products-images')
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),

                Section::make('Varian Ukuran & Stok')
                    ->schema([
                        Repeater::make('variants')
                            ->relationship('variants')
                            ->schema([
                                Select::make('size')
                                    ->label('Ukuran')
                                    ->options([
                                        'S' => 'Small (S)',
                                        'M' => 'Medium (M)',
                                        'L' => 'Large (L)',
                                        'XL' => 'Extra Large (XL)',
                                        'XXL' => 'Double XL (XXL)',
                                        'All Size' => 'All Size',
                                    ])
                                    ->required(),

                                TextInput::make('stock')
                                    ->label('Stok')
                                    ->numeric()
                                    ->required()
                                    ->default(0),
                            ])
                            ->columns(2)
                            ->minItems(1)
                            ->required()
                            ->columnSpanFull()
                            ->addActionLabel('Tambah Ukuran'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}