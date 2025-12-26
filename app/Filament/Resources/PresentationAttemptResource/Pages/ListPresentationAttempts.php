<?php

namespace App\Filament\Resources\PresentationAttemptResource\Pages;

use App\Filament\Resources\PresentationAttemptResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPresentationAttempts extends ListRecords
{
    protected static string $resource = PresentationAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
