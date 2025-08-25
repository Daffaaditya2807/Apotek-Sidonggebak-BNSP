<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'id_obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'brand',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'deskripsi',
        'image_url',
        'tanggal_kadaluarsa',
        'id_supplier',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'stok' => 'integer',
        'tanggal_kadaluarsa' => 'date',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function spesifikasi(): HasOne
    {
        return $this->hasOne(Spesifikasi::class, 'id_obat', 'id_obat');
    }

    public function penjualanDetail(): HasMany
    {
        return $this->hasMany(PenjualanDetail::class, 'id_obat', 'id_obat');
    }

    public function pembelianDetail(): HasMany
    {
        return $this->hasMany(PembelianDetail::class, 'id_obat', 'id_obat');
    }

    public function cart(): HasMany
    {
        return $this->hasMany(Cart::class, 'id_obat', 'id_obat');
    }

    /**
     * Check if the medicine is expired
     */
    public function isExpired(): bool
    {
        if (!$this->tanggal_kadaluarsa) {
            return false;
        }

        return $this->tanggal_kadaluarsa->isPast();
    }

    /**
     * Check if the medicine is about to expire (within 30 days)
     */
    public function isAboutToExpire(): bool
    {
        if (!$this->tanggal_kadaluarsa) {
            return false;
        }

        return $this->tanggal_kadaluarsa->diffInDays(now()) <= 30 && !$this->isExpired();
    }

    /**
     * Get expiry status string
     */
    public function getExpiryStatus(): string
    {
        if (!$this->tanggal_kadaluarsa) {
            return 'Tidak ada';
        }

        if ($this->isExpired()) {
            return 'Kadaluarsa';
        }

        if ($this->isAboutToExpire()) {
            return 'Akan kadaluarsa';
        }

        return 'Aman';
    }

    /**
     * Get expiry status badge class
     */
    public function getExpiryStatusClass(): string
    {
        if (!$this->tanggal_kadaluarsa) {
            return 'bg-secondary';
        }

        if ($this->isExpired()) {
            return 'bg-danger';
        }

        if ($this->isAboutToExpire()) {
            return 'bg-warning';
        }

        return 'bg-success';
    }
}
