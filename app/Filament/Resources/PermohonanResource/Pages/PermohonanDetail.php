<?php

namespace App\Filament\Resources\PermohonanResource\Pages;

use App\Filament\Resources\PermohonanResource;
use Filament\Resources\Pages\Page;
use App\Models\Permohonan;

class PermohonanDetail extends Page
{
    protected static string $resource = PermohonanResource::class;

    protected static string $view = 'filament.resources.permohonan-resource.pages.permohonan-detail';

    public Permohonan $permohonan;

    public function mount($record): void
    {
        $this->permohonan = Permohonan::query()->with('user')->findOrFail($record);
    }
}
