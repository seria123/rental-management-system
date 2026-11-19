<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Provision any role-specific records (for example a tenant profile) and
     * notify the new user about the access they were granted.
     */
    protected function afterCreate(): void
    {
        $this->record->assignRole($this->record->role);
    }
}
