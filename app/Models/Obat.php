<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_stok' => 'integer',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (! Storage::disk('public')->exists($this->foto)) {
            return null;
        }

        return asset('storage/' . $this->foto);
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->jumlah_stok <= 0) {
            return 'habis';
        }

        if ($this->jumlah_stok <= 10) {
            return 'menipis';
        }

        return 'tersedia';
    }

    public function getIsKadaluarsaAttribute(): bool
    {
        if (! $this->tanggal_kadaluarsa) {
            return false;
        }

        return $this->tanggal_kadaluarsa->isPast();
    }
}
