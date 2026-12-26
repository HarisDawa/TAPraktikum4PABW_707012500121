<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriLaluLintas extends Model
{
    protected $table = 'kategori_lalu_lintas';
    protected $fillable = ['nama_kategori', 'deskripsi', 'tingkat_urgensi'];

    public function laporan(): HasMany
    {
        return $this->hasMany(LaporanLaluLintas::class, 'kategori_id');
    }
}
