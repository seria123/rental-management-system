<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * Keep role changes made from the edit form consistent with the dedicated
     * "Assign role" action (activation, tenant profile, notification).
     */
    protected function afterSave(): void
    {
        if ($this->record->wasChanged('role')) {
            $this->record->assignRole($this->record->role);
        }
    }
}
