<?php

namespace App\Filament\Resources\LookbookImages\Pages;

use App\Filament\Resources\LookbookImages\LookbookImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLookbookImages extends ListRecords
{
    protected static string $resource = LookbookImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
