<?php

namespace App\Filament\Resources\InsuranceRequestResource\Pages;

use App\Filament\Resources\InsuranceRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInsuranceRequest extends EditRecord
{
    protected static string $resource = InsuranceRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم تحديث الطلب بنجاح';
    }
}
