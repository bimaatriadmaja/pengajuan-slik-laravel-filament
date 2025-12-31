<?php

namespace App\Filament\Resources\PermohonanResource\Pages;

use App\Filament\Resources\PermohonanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePermohonan extends CreateRecord
{
    protected static string $resource = PermohonanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tgl_permintaan'] = now()->toDateString();  // otomatis isi tanggal sekarang
        $data['user_id'] = auth()->id();                  // pastikan user_id juga terisi
        return $data;
    }
}
