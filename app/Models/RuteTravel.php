<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RuteTravel extends Model
{
    use HasFactory;

    protected $table = 'rute_travel';

    protected $fillable = [
        'armada_id', 'kota_asal', 'kota_tujuan', 'harga',
        'jenis_kendaraan', 'estimasi', 'deskripsi', 'is_active',
    ];

    protected $casts = [
        'harga' => 'integer',
        'is_active' => 'boolean',
    ];

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getRuteLabelAttribute(): string
    {
        return $this->kota_asal . ' - ' . $this->kota_tujuan;
    }
}
