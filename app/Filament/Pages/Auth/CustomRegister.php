<?php
namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;

class CustomRegister extends BaseRegister 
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
                    ->label('Role')
                    ->options([
                        'Admin' => 'Admin',
                        'Finance' => 'Finance',
                        'Produksi' => 'Produksi',
                    ])
                    ->required(),
            ]);            

                    
    }

    protected function handleRegistration(array $data): Model
    {
        $roleName = $data['role'] ?? null;
        unset($data['role']);

        $user = parent::handleRegistration($data);

        if ($roleName) {
            $user->assignRole($roleName);
        }

        return $user;
    }

    protected function getRedirectUrl(): string
    {
        return '/admin/login';
    }
}