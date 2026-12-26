<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanLaluLintas extends Model
{
    protected $table = 'laporan_lalu_lintas';
    protected $fillable = [
        'kategori_id',
        'nama_pelapor',
        'kontak_pelapor',
        'lokasi_jalan',
        'keterangan',
        'tingkat_kepadatan',
        'status',
        'tanggal_laporan',
    ];

    protected $casts = [
        'tingkat_kepadatan' => 'integer',
        'tanggal_laporan' => 'date',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLaluLintas::class, 'kategori_id');
    }
}
