<?php

namespace App\Filament\Resources\ShowcaseItemResource\Pages;

use App\Filament\Resources\ShowcaseItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditShowcaseItem extends EditRecord
{
    protected static string $resource = ShowcaseItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
