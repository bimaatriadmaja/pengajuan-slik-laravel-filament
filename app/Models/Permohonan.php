<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permohonan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tgl_permintaan',
        'no_registrasi',
        'nik',
        'ttl',
        'nama_debitur',
        'tujuan',
        'status',
        'keterangan',
        'lampiran',
        'kartu_keluarga',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted()
    {
        static::saving(function ($model) {
            if (auth()->user()->role !== 'analis') {
                $model->no_registrasi = $model->getOriginal('no_registrasi');
            }
        });
    }

}
