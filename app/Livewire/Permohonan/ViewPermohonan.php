<?php

// app/Http/Livewire/ViewPermohonan.php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Permohonan;

class ViewPermohonan extends Component
{
    public $record;

    public function mount($id)
    {
        $this->record = Permohonan::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.view-permohonan');
    }
}
