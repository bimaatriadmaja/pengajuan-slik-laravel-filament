<?php

namespace App\Filament\Resources\PermohonanResource\Pages;

use App\Filament\Resources\PermohonanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPermohonan extends EditRecord
{
    protected static string $resource = PermohonanResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        // Hanya tampilkan delete untuk user, karena analis dan admin gak bisa delete
        if (Auth::user()->role === 'user') {
            $actions[] = Actions\DeleteAction::make();
        }

        return $actions;
    }

    protected function getFormSchema(): array
    {
        $user = Auth::user();

        if ($user->role === 'analis') {
            // Form hanya menampilkan dua field ini untuk analis
            return [
                $this->getResource()::form(
                    $this->form->getConfig()
                )->getComponents()->filter(fn ($component) => in_array($component->getName(), ['status', 'keterangan', 'no_registrasi']))->toArray(),
            ];
        }

        // Default pakai schema form dari resource (user)
        return parent::getFormSchema();
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = Auth::user();

        if ($user->role === 'analis') {
            // Analis hanya bisa update status dan keterangan
            // Biarkan field lain tetap seperti sebelumnya
            $existing = $this->record->toArray();

            return array_merge($existing, [
                'status' => $data['status'] ?? $existing['status'],
                'keterangan' => $data['keterangan'] ?? $existing['keterangan'],
                'no_registrasi' => $data['no_registrasi'] ?? $existing['no_registrasi'],
            ]);
        }

        return $data;
    }
}
