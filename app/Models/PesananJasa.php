<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananJasa extends Model
{
    protected $table = 'pesanan_jasa';
    protected $fillable = [
        'kategori_id',
        'nama_pemesan',
        'kontak_pemesan',
        'lokasi_alamat',
        'keterangan',
        'estimasi_tarif',
        'status',
        'tanggal_pesanan',
    ];

    protected $casts = [
        'estimasi_tarif' => 'integer',
        'tanggal_pesanan' => 'date',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriJasa::class, 'kategori_id');
    }
}
