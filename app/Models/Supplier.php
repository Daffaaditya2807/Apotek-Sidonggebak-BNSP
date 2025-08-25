<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id_supplier';
    
    protected $fillable = [
        'nama_supplier',
        'alamat',
        'kota',
        'telepon',
    ];

    public function obat(): HasMany
    {
        return $this->hasMany(Obat::class, 'id_supplier', 'id_supplier');
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'id_supplier', 'id_supplier');
    }
}
