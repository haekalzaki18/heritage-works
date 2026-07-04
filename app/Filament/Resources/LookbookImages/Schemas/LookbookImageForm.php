<?php

namespace App\Filament\Resources\LookbookImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LookbookImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Foto')
                    ->image()
                    ->disk('public')
                    ->directory('lookbook-images')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('caption')
                    ->label('Caption (opsional)')
                    ->maxLength(255)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->default(0)
                    ->helperText('Angka lebih kecil ditampilkan lebih dulu'),

                Toggle::make('is_active')
                    ->label('Tampilkan di Halaman Lookbook')
                    ->default(true),
            ]);
    }
}