<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;

class CustomRegister extends Register
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),

                Select::make('role')
                    ->label('Pilih Jabatan')
                    ->options(
                        Role::whereNotIn('name', ['super_admin'])
                            ->pluck('name', 'name')
                            ->toArray()
                    )
                    ->required(),
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $roleName = $data['role'];
        unset($data['role']);

        $user = parent::handleRegistration($data);
        $user->assignRole($roleName);

        return $user;
    }
}