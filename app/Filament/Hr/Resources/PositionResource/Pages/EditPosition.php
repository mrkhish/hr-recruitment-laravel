<?php

namespace App\Filament\Hr\Resources\PositionResource\Pages;

use App\Filament\Hr\Resources\PositionResource;
use Filament\Resources\Pages\EditRecord;

class EditPosition extends EditRecord
{
    protected static string $resource = PositionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
