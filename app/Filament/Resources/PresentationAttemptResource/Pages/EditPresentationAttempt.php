<?php

namespace App\Filament\Resources\PresentationAttemptResource\Pages;

use App\Filament\Resources\PresentationAttemptResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPresentationAttempt extends EditRecord
{
    protected static string $resource = PresentationAttemptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
