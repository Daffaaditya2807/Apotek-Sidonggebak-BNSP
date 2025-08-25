<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table = 'cart';
    
    protected $fillable = [
        'id_pelanggan',
        'id_obat',
        'jumlah',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];

    /**
     * Get the pelanggan that owns the cart item.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Get the obat that belongs to the cart item.
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id_obat');
    }

    /**
     * Calculate subtotal for this cart item
     */
    public function getSubtotalAttribute()
    {
        return $this->obat ? $this->obat->harga_jual * $this->jumlah : 0;
    }

    /**
     * Scope untuk cart berdasarkan pelanggan
     */
    public function scopeForPelanggan($query, $idPelanggan)
    {
        return $query->where('id_pelanggan', $idPelanggan);
    }

    /**
     * Scope untuk cart berdasarkan tanggal
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('tanggal', $date);
    }
}
