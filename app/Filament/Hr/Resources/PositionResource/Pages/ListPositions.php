<?php

namespace App\Filament\Hr\Resources\PositionResource\Pages;

use App\Filament\Hr\Resources\PositionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPositions extends ListRecords
{
    protected static string $resource = PositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('افزودن پست جدید'),
        ];
    }
}
