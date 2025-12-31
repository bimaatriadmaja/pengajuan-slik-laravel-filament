<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationLabel = 'Ganti Password';
    protected static ?string $title = 'Ganti Password';
    protected static ?string $slug = 'change-password';
    protected static ?int $navigationSort = 99;


    // ✅ biar tampil di sidebar menu
    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    protected static string $view = 'filament.pages.change-password';

    public ?string $current_password = null;
    public ?string $new_password = null;
    public ?string $new_password_confirmation = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('current_password')
                ->label('Password Lama')
                ->password()
                ->revealable()
                ->required()
                ->rules(['required', 'current_password']),

            Forms\Components\TextInput::make('new_password')
                ->label('Password Baru')
                ->password()
                ->revealable()
                ->required()
                ->minLength(8),

            Forms\Components\TextInput::make('new_password_confirmation')
                ->label('Konfirmasi Password Baru')
                ->password()
                ->revealable()
                ->required()
                ->same('new_password'),
        ];
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        $user = auth()->user();

        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);

        Notification::make()
            ->success()
            ->title('Password berhasil diganti.')
            ->send();

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
    }
}
