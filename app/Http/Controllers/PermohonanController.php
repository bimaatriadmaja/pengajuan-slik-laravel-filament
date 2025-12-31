<?php
namespace App\Http\Controllers;

use App\Models\Permohonan;

class PermohonanController extends Controller
{
    public function view($id)
    {
        $record = Permohonan::findOrFail($id);

        return view('permohonan.view', compact('record'));
    }
}
