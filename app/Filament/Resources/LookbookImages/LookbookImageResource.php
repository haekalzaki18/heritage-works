<?php

namespace App\Filament\Resources\LookbookImages;

use App\Filament\Resources\LookbookImages\Pages\CreateLookbookImage;
use App\Filament\Resources\LookbookImages\Pages\EditLookbookImage;
use App\Filament\Resources\LookbookImages\Pages\ListLookbookImages;
use App\Filament\Resources\LookbookImages\Schemas\LookbookImageForm;
use App\Filament\Resources\LookbookImages\Tables\LookbookImagesTable;
use App\Models\LookbookImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LookbookImageResource extends Resource
{
    protected static ?string $model = LookbookImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog';

    public static function form(Schema $schema): Schema
    {
        return LookbookImageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LookbookImagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLookbookImages::route('/'),
            'create' => CreateLookbookImage::route('/create'),
            'edit' => EditLookbookImage::route('/{record}/edit'),
        ];
    }
}
