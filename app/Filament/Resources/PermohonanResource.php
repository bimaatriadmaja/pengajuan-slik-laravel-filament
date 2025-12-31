<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermohonanResource\Pages;
use Illuminate\Support\Facades\Storage;
use App\Models\Permohonan;
use App\Models\User;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PermohonanResource\Pages\ViewPermohonan;
use Filament\Tables\Actions\Action;
use App\Exports\PermohonanExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelExcel;

use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PermohonanResource extends Resource
{
    protected static ?string $model = Permohonan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Permohonan SLIK';
    protected static ?string $pluralModelLabel = 'Permohonan';

public static function form(Form $form): Form
{
    $user = auth()->user();
    $isAnalis = $user->role === 'analis';
    $isUser = $user->role === 'user';

    return $form
        ->schema([
            Forms\Components\Hidden::make('tgl_permintaan')
                ->default(now()->toDateString())
                ->dehydrated(true),



            Forms\Components\TextInput::make('nik')
                ->label('NIK')
                ->type('number')
                ->required()
                ->maxLength(16)
                ->disabled(fn (?Permohonan $record) =>
                    $isAnalis || ($isUser && $record && $record->status !== 'belum dicek')
                ),

            Forms\Components\TextInput::make('ttl')
                ->label('Tempat, Tanggal Lahir')
                ->required()
                ->maxLength(255)
                ->disabled(fn (?Permohonan $record) =>
                    $isAnalis || ($isUser && $record && $record->status !== 'belum dicek')
                ),

            Forms\Components\TextInput::make('nama_debitur')
                ->required()
                ->maxLength(255)
                ->disabled(fn (?Permohonan $record) =>
                    $isAnalis || ($isUser && $record && $record->status !== 'belum dicek')
                ),

            Forms\Components\Textarea::make('tujuan')
                ->label('Tujuan')
                ->helperText('Isi dengan lengkap, contoh: cek SLIK pengajuan an... nominal... jangka waktu...')
                ->required()
                ->disabled(fn (?Permohonan $record) =>
                    $isAnalis || ($isUser && $record && $record->status !== 'belum dicek')
                ),
            
            Forms\Components\TextInput::make('no_registrasi')
                ->label('No Registrasi')
                ->nullable()
                ->hiddenOn('create')
                ->visible(fn () => auth()->user()->role === 'analis'),

            Forms\Components\Select::make('status')
                ->options([
                    'belum dicek' => 'Belum Dicek',
                    'pending' => 'Pending',
                    'sudah dicek' => 'Sudah Dicek',
                ])
                ->default('belum dicek')
                ->required()
                ->visible(fn (string $context) => $isAnalis && $context === 'edit'),

            Forms\Components\Textarea::make('keterangan')
                ->nullable()
                ->disabled(fn (?Permohonan $record) =>
                    $isUser && $record && $record->status !== 'belum dicek'
                ),
            
            FileUpload::make('lampiran')
            ->label('KTP (hanya gambar)')
            ->disk('public')
            ->directory('lampiran-permohonan')
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
            ->previewable(true)
            ->downloadable()
            ->openable()
            ->required()
            ->saveUploadedFileUsing(function ($file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = (string) str()->uuid() . '.' . $ext;
                $tmpPath = $file->getRealPath();
        
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    throw new \Exception('File yang diunggah harus berupa gambar (JPG/PNG).');
                }
        
                // Buat image resource dari file sementara
                if (in_array($ext, ['jpg', 'jpeg'])) {
                    $source = imagecreatefromjpeg($tmpPath);
                } else {
                    $source = imagecreatefrompng($tmpPath);
                }
        
                // Kompres ke output buffer
                ob_start();
                if ($ext === 'png') {
                    imagepng($source, null, 7); // level kompresi 0–9
                } else {
                    imagejpeg($source, null, 70); // kualitas 0–100
                }
                $compressed = ob_get_clean();
        
                // Hancurkan resource dari memory
                imagedestroy($source);
        
                // Simpan hasil kompres ke storage publik
                \Storage::disk('public')->put('lampiran-permohonan/' . $filename, $compressed);
        
                // Return path file ke database
                return 'lampiran-permohonan/' . $filename;
            })
            ->disabled(fn (?Permohonan $record) =>
                auth()->user()->role === 'analis' ||
                (auth()->user()->role === 'user' && $record && $record->status !== 'belum dicek')
            ),

            FileUpload::make('kartu_keluarga')
            ->label('Kartu Keluarga (hanya gambar)')
            ->disk('public')
            ->directory('kartu-keluarga')  // folder berbeda dari lampiran
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
            ->previewable(true)
            ->downloadable()
            ->openable()
            ->nullable() // biasanya optional
            ->saveUploadedFileUsing(function ($file) {
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = (string) str()->uuid() . '.' . $ext;
                $tmpPath = $file->getRealPath();

                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    throw new \Exception('File yang diunggah harus berupa gambar (JPG/PNG).');
                }

                // Buat image resource dari file sementara
                if (in_array($ext, ['jpg', 'jpeg'])) {
                    $source = imagecreatefromjpeg($tmpPath);
                } else {
                    $source = imagecreatefrompng($tmpPath);
                }

                // Kompres ke output buffer
                ob_start();
                if ($ext === 'png') {
                    imagepng($source, null, 7); // level kompresi 0–9
                } else {
                    imagejpeg($source, null, 70); // kualitas 0–100
                }
                $compressed = ob_get_clean();

                // Hancurkan resource dari memory
                imagedestroy($source);

                // Simpan hasil kompres ke storage publik
                \Storage::disk('public')->put('kartu-keluarga/' . $filename, $compressed);

                // Return path file ke database
                return 'kartu-keluarga/' . $filename;
            })
            ->disabled(fn (?Permohonan $record) =>
                auth()->user()->role === 'analis' ||
                (auth()->user()->role === 'user' && $record && $record->status !== 'belum dicek')
            ),
    
                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
            ]);
}




public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('user.name')
                ->label('Diajukan Oleh')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('no_registrasi')
                ->label('No Registrasi')
                ->sortable()
                ->searchable(),
                // ->toggleable(isToggledHiddenByDefault: true),
                
            Tables\Columns\TextColumn::make('user.cabang')
                ->label('Kantor Cabang')
                ->searchable(),
                
            Tables\Columns\TextColumn::make('nama_debitur')
                ->label('Nama Debitur')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('nik')
                ->label('NIK')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('ttl')
                ->label('Tempat, Tanggal Lahir')
                ->searchable(),

            Tables\Columns\TextColumn::make('tujuan')
                ->label('Tujuan')
                ->wrap()
                ->limit(100)
                ->tooltip(fn ($record) => $record->tujuan)
                ->searchable(),

            Tables\Columns\TextColumn::make('status')
                ->label('Status')
                ->searchable()
                ->badge()
                ->searchable()
                ->colors([
                    'danger' => 'belum dicek',
                    'warning' => 'pending',
                    'success' => 'sudah dicek',
                ]),

            Tables\Columns\TextColumn::make('keterangan')
                ->label('Keterangan')
                ->wrap()
                ->limit(100)
                ->searchable()
                ->tooltip(fn ($record) => $record->keterangan),

            Tables\Columns\TextColumn::make('lampiran')
                ->label('KTP')
                ->formatStateUsing(fn ($state) => $state ? 'Lihat KTP' : '-')
                ->url(fn ($record) => $record->lampiran ? asset('storage/' . $record->lampiran) : null, true)
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('kartu_keluarga')
                ->label('Kartu Keluarga')
                ->formatStateUsing(fn ($state) => $state ? 'Lihat KK' : '-')
                ->url(fn ($record) => $record->kartu_keluarga ? asset('storage/' . $record->kartu_keluarga) : null, true)
                ->openUrlInNewTab(),

        // Tables\Columns\TextColumn::make('tgl_permintaan')
            //     ->label('Tanggal Permintaan')
            //     ->date()
            //     ->sortable()
            //     ->searchable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal Permintaan')
                ->dateTime()
                ->sortable()
                ->searchable(),
        ])
        
        ->defaultSort('created_at', 'desc')
        
        ->filters([
            Tables\Filters\SelectFilter::make('tahun')
                ->label('Tahun')
                ->options(
                    Permohonan::selectRaw('YEAR(created_at) as year')
                        ->distinct()
                        ->orderBy('year', 'desc')
                        ->pluck('year', 'year')
                )
                ->placeholder('Pilih Tahun')
                ->query(function (Builder $query, array $data) {
                    if (!empty($data['value'])) {
                        $query->whereYear('created_at', $data['value']);
                    }
                }),

            Tables\Filters\SelectFilter::make('bulan')
                ->label('Bulan')
                ->options([
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember',
                ])
                ->placeholder('Pilih Bulan')
                ->query(function (Builder $query, array $data) {
                    if (!empty($data['value'])) {
                        $query->whereMonth('created_at', $data['value']);
                    }
                }),
        ])
        
        ->headerActions([
            Tables\Actions\Action::make('export')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->visible(fn () => in_array(auth()->user()?->role, ['admin', 'analis']))
                ->action(function ($livewire) {

                    $user = auth()->user();

                    $query = $livewire->getFilteredTableQuery();

                    if ($user->role === 'analis') {
                        $query->whereHas('user', function ($q) use ($user) {
                            $q->where('cabang', $user->cabang);
                        });
                    }

                    $records = $query->get();

                    return Excel::download(
                        new PermohonanExport($records),
                        'export-permohonan-' . now()->format('Ymd-His') . '.xlsx',
                        ExcelExcel::XLSX
                    );
                }),
        ])

        ->actions([
            Tables\Actions\Action::make('view')
                ->label('View')
                ->icon('heroicon-o-eye')
                ->url(fn ($record) => static::getUrl('detail', ['record' => $record])),
            Tables\Actions\EditAction::make()
                ->visible(fn () => in_array(auth()->user()?->role, ['user', 'analis'])),
            Tables\Actions\DeleteAction::make()
                ->visible(fn () => auth()->user()?->role === 'user'),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make()
                ->visible(fn () => auth()->user()?->role === 'user')
                ->action(function ($records) {
                    // hanya hapus yg statusnya pending / belum dicek
                    $records
                        ->filter(fn (Permohonan $r) => in_array($r->status, ['pending', 'belum dicek']))
                        ->each->delete();
                })
                ->deselectRecordsAfterCompletion(),
        ])
        // nonaktifkan checkbox untuk baris yang tidak boleh di-bulk-select
        ->checkIfRecordIsSelectableUsing(fn (Permohonan $record): bool =>
            in_array($record->status, ['pending', 'belum dicek'])
        )

        ->recordUrl(fn ($record) => in_array(auth()->user()?->role, ['analis'])
            ? static::getUrl('edit', ['record' => $record])
            : null);
}



    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPermohonans::route('/'),
            'create' => Pages\CreatePermohonan::route('/create'),
            'edit' => Pages\EditPermohonan::route('/{record}/edit'),
            'detail' => Pages\PermohonanDetail::route('/{record}/detail'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->role === 'user') {
            // User hanya bisa lihat miliknya sendiri
            return $query->where('user_id', $user->id);
        }

        if ($user?->role === 'analis') {
            // Analis hanya bisa lihat user dalam cabangnya
            return $query->whereHas('user', function ($q) use ($user) {
                $q->where('cabang', $user->cabang);
            });
        }

        // Admin bisa lihat semua (cabang null = global akses)
        return $query;
    }

public static function canEdit($record): bool
{
    $user = auth()->user();

    // Pegawai hanya bisa edit miliknya dan jika status masih "belum dicek"
    if (
        $user->role === 'user' &&
        auth()->id() === $record->user_id &&
        $record->status === 'belum dicek'
    ) {
        return true;
    }

    // Analis bisa edit semua (tapi hanya beberapa field)
    if ($user->role === 'analis') {
        return true;
    }

    return false;
}


public static function canDelete($record): bool
{
    $user = auth()->user();

    // User hanya bisa delete miliknya sendiri
    // DAN status permohonan bukan "sudah dicek"
    return $user->role === 'user'
        && $user->id === $record->user_id
        && $record->status !== 'sudah dicek';
}


public static function canCreate(): bool
{
    // hanya user yang bisa create
    return auth()->user()?->role === 'user';
}


// public static function mutateFormDataBeforeCreate(array $data): array
// {
//     // Untuk jaga-jaga kalau nilainya tidak masuk
//     $data['tgl_permintaan'] = $data['tgl_permintaan'] ?? now()->toDateString();
//     return $data;
// }
public static function mutateFormDataBeforeCreate(array $data): array
{
    if (request()->hasFile('lampiran')) {
        $file = request()->file('lampiran');
        $filename = (string) str()->uuid() . '.' . $file->getClientOriginalExtension();

        // Pindahkan secara manual ke folder public/storage/lampiran-permohonan
        $file->move(public_path('storage/lampiran-permohonan'), $filename);

        // Simpan path ke database
        $data['lampiran'] = 'lampiran-permohonan/' . $filename;
    }

    return $data;
}



public static function mutateFormDataBeforeSave(array $data): array
{
    unset($data['tgl_permintaan']); // ⬅️ Jangan izinkan perubahan saat update
    return $data;
}

public static function afterSave($record, array $data): void
{
    if (request()->hasFile('lampiran')) {
        $oldLampiran = $record->getOriginal('lampiran');

        if ($oldLampiran && $oldLampiran !== $record->lampiran) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($oldLampiran);
        }
    }
}


}
