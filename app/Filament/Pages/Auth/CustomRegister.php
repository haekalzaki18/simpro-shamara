<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

// Kita panggil langsung dari akarnya agar tidak ada alasan "Not Found"
class CustomRegister extends \Filament\Pages\Auth\Register 
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        
                        Select::make('role')
                            ->label('Pilih Jabatan')
                            ->options(Role::where('name', '!=', 'super_admin')->pluck('name', 'name'))
                            ->required(),
                    ])
                    ->statePath('data'),
            ),
        ];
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