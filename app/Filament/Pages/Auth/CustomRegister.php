<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Grid;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;

class CustomRegister extends BaseRegister 
{
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        // Membagi layout menjadi 2 kolom seperti di desain Figma
                        Grid::make(2)->schema([
                            TextInput::make('first_name')
                                ->label('First Name')
                                ->placeholder('Input text here')
                                ->required(),
                                
                            TextInput::make('last_name')
                                ->label('Last Name')
                                ->placeholder('Input text here')
                                ->required(),
                                
                            TextInput::make('email')
                                ->label('Email Address')
                                ->email()
                                ->placeholder('Input text here')
                                ->required(),
                                
                            TextInput::make('phone')
                                ->label('Phone Number')
                                ->tel()
                                ->placeholder('Input text here')
                                ->required(),
                                
                            TextInput::make('password')
                                ->label('Password')
                                ->password()
                                ->placeholder('Input text here')
                                ->required(),

                            Select::make('role')
                                ->label('Role')
                                // Sembunyikan admin/super_admin agar tidak sembarang orang bisa mendaftar
                                ->options(Role::where('name', '!=', 'super_admin')->pluck('name', 'name'))
                                ->required(),
                        ]),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    // Fungsi ini akan menyatukan First Name & Last Name sebelum dikirim ke database
    protected function mutateFormDataBeforeRegister(array $data): array
    {
        // Gabungkan nama depan dan belakang untuk mengisi kolom 'name' bawaan Laravel
        $data['name'] = $data['first_name'] . ' ' . $data['last_name'];
        
        // Simpan nomor telepon (Pastikan tabel users di database sudah punya kolom 'phone' ya!)
        $data['phone'] = $data['phone']; 

        return $data;
    }

    protected function handleRegistration(array $data): Model
    {
        // 1. Tangkap jabatan yang dipilih
        $roleName = $data['role'];
        
        // 2. Buang data yang tidak ada di tabel users agar tidak terjadi error SQL
        unset($data['role']);
        unset($data['first_name']);
        unset($data['last_name']);
        
        // 3. Simpan user ke database
        $user = parent::handleRegistration($data);
        
        // 4. Berikan jabatan (Role) ke user yang baru mendaftar
        $user->assignRole($roleName);
        
        return $user;
    }
}