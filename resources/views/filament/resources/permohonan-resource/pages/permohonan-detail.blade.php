@php
    use Illuminate\Support\Carbon;

    $status = $this->permohonan->status;

    $statusColor = match ($status) {
        'belum dicek' => 'danger',
        'pending' => 'warning',
        'sudah dicek' => 'success',
        default => 'secondary',
    };

    $statusIcon = match ($status) {
        'belum dicek' => 'heroicon-o-x-circle',
        'pending' => 'heroicon-o-clock',
        'sudah dicek' => 'heroicon-o-check-circle',
        default => 'heroicon-o-question-mark-circle',
    };
@endphp

<x-filament::page>
    <x-filament::card>
        <x-slot name="header">
            <h2 class="text-xl font-bold">Detail Permohonan</h2>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left divide-y divide-gray-200">
                <tbody>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium w-1/3">Tanggal Permintaan</td>
                        <td class="px-4 py-2">{{ Carbon::parse($this->permohonan->tgl_permintaan)->format('d-m-Y') }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">No Registrasi</td>
                        <td class="px-4 py-2">{{ $this->permohonan->no_registrasi ?? '-' }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">NIK</td>
                        <td class="px-4 py-2">{{ $this->permohonan->nik }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">TTL</td>
                        <td class="px-4 py-2">{{ $this->permohonan->ttl }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Nama Debitur</td>
                        <td class="px-4 py-2">{{ $this->permohonan->nama_debitur }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Tujuan</td>
                        <td class="px-4 py-2">{{ $this->permohonan->tujuan }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Status</td>
                        <td class="px-4 py-2">
                            <x-filament::badge color="{{ $statusColor }}" icon="{{ $statusIcon }}">
                                {{ ucfirst($status) }}
                            </x-filament::badge>
                        </td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Keterangan</td>
                        <td class="px-4 py-2">{{ $this->permohonan->keterangan ?? '-' }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">KTP</td>
                        <td class="px-4 py-2">
                            @if ($this->permohonan->lampiran)
                                <a href="{{ asset('storage/' . $this->permohonan->lampiran) }}" target="_blank" class="text-primary-600 underline">
                                    📎 Lihat KTP
                                </a>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Kartu Keluarga</td>
                        <td class="px-4 py-2">
                            @if ($this->permohonan->kartu_keluarga)
                                <a href="{{ asset('storage/' . $this->permohonan->kartu_keluarga) }}" target="_blank" class="text-primary-600 underline">
                                    📎 Lihat Kartu Keluarga
                                </a>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">User</td>
                        <td class="px-4 py-2">{{ $this->permohonan->user->name ?? '-' }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Dibuat pada</td>
                        <td class="px-4 py-2">{{ $this->permohonan->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                    <tr class="odd:bg-gray-50">
                        <td class="px-4 py-2 text-gray-600 font-medium">Terakhir diupdate</td>
                        <td class="px-4 py-2">{{ $this->permohonan->updated_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <x-filament::button
                tag="a"
                href="{{ route('filament.admin.resources.permohonans.index') }}"
                icon="heroicon-o-arrow-left"
            >
                Kembali ke Daftar
            </x-filament::button>
        </div>
    </x-filament::card>
</x-filament::page>
