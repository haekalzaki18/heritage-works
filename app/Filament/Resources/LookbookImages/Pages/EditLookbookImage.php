<?php

namespace App\Filament\Resources\LookbookImages\Pages;

use App\Filament\Resources\LookbookImages\LookbookImageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLookbookImage extends EditRecord
{
    protected static string $resource = LookbookImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
