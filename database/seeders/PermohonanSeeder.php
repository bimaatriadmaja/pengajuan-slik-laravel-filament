<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Permohonan;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PermohonanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua user dengan role 'user'
        $pegawai = User::where('role', 'user')->get();

        // Daftar status yang valid
        $statusList = ['belum dicek', 'pending', 'sudah dicek'];

        foreach ($pegawai as $user) {
            for ($i = 1; $i <= 5; $i++) {
                Permohonan::create([
                    'tgl_permintaan' => Carbon::now()->subDays(rand(0, 30)),
                    'nik' => str_pad(rand(100000000000000, 999999999999999), 16, '0', STR_PAD_LEFT), // random 16 digit
                    'ttl' => 'Kota Contoh, ' . Carbon::now()->subYears(rand(20, 50))->format('d F Y'),
                    'nama_debitur' => 'Debitur ' . Str::upper(Str::random(5)),
                    'tujuan' => 'Tujuan permohonan ke-' . $i . ' oleh ' . $user->name,
                    'status' => $statusList[array_rand($statusList)],
                    'keterangan' => 'Keterangan tambahan ' . $i,
                    'lampiran' => null, // bisa diganti path file dummy kalau mau
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
