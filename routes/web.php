<?php

use App\Models\Permohonan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermohonanController;
use App\Http\Livewire\Permohonan\ViewPermohonan;

use Illuminate\Support\Facades\Artisan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


Route::get('/', function () {
    return redirect(Auth::check() ? '/admin' : '/admin/login');
});


// routes/web.php
Route::view('/upload-test', 'upload-test');

Route::post('/upload-test', function (Request $request) {
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('lampiran-permohonan', 'public');

        return "File berhasil diupload ke: <a href='/storage/{$path}' target='_blank'>Lihat File</a>";
    }

    return 'Gagal upload file.';
});


Route::get('/test-finfo', function () {
    if (class_exists('finfo')) {
        return 'Finfo class is available';
    } else {
        return 'Finfo class NOT found';
    }
});



Route::get('/check-fileinfo', function () {
    return extension_loaded('fileinfo') ? 'fileinfo enabled' : 'fileinfo NOT enabled';
});
// https://slik.arthasarisentosa.co.id/check-fileinfo



Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    Artisan::call('config:cache');

    return "✅ Semua cache Laravel sudah dibersihkan";
});

// https://slik.arthasarisentosa.co.id/clear-cache

