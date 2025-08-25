<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spesifikasi extends Model
{
    protected $table = 'spesifikasi';
    protected $primaryKey = 'id_obat';
    public $incrementing = false;
    
    protected $fillable = [
        'id_obat',
        'kandungan',
        'bentuk_sediaan',
        'kemasan',
        'satuan',
        'cara_kerja',
        'penyimpanan',
        'komposisi',
        'indikasi',
        'dosis',
        'cara_pakai',
        'efek_samping',
        'kontraindikasi',
    ];

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }
}
