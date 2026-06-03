<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static string $view = 'filament.pages.edit-profile';

    protected static ?string $title = 'Profil Admin';

    protected static ?string $navigationLabel = 'Profil Saya';

    protected static ?int $navigationSort = 100;

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(table: 'users', ignorable: Auth::user()),
                        TextInput::make('current_password')
                            ->label('Password Saat Ini')
                            ->password()
                            ->required(fn () => filled($this->data['new_password'] ?? null))
                            ->placeholder('Masukkan password saat ini untuk memverifikasi perubahan'),
                        TextInput::make('new_password')
                            ->label('Password Baru')
                            ->password()
                            ->placeholder('Biarkan kosong jika tidak ingin mengubah password'),
                    ])
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $user = Auth::user();
        $formData = $this->form->getState();

        // Validate password changes if any
        if (filled($formData['new_password'] ?? null)) {
            if (!Hash::check($formData['current_password'], $user->password)) {
                $this->addError('data.current_password', 'Password saat ini tidak cocok.');
                return;
            }

            $user->password = Hash::make($formData['new_password']);
        }

        $user->name = $formData['name'];
        $user->email = $formData['email'];
        $user->save();

        Notification::make()
            ->title('Profil berhasil diperbarui!')
            ->success()
            ->send();

        // Clear password fields
        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }
}
