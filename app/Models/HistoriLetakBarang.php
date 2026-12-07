<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriLetakBarang extends Model
{
    protected $table = 'histori_letak_barang';

    public $timestamps = false;

    protected $fillable = [
        'barang_id', 'dari_ruangan_id', 'ke_ruangan_id', 'diubah_oleh_id', 'tanggal_pindah', 'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal_pindah' => 'datetime'];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function dariRuangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'dari_ruangan_id');
    }

    public function keRuangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ke_ruangan_id');
    }

    public function diubahOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh_id');
    }
}
