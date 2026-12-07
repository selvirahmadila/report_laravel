<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_barang', 'nama_barang', 'kategori_id', 'subkategori_id', 'merek', 'model', 'nomor_seri',
        'spesifikasi', 'ruangan_id', 'penanggung_jawab_id', 'kondisi', 'tanggal_perolehan',
        'harga_perolehan', 'sumber_dana', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perolehan' => 'date',
            'harga_perolehan' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function subkategori(): BelongsTo
    {
        return $this->belongsTo(SubkategoriBarang::class, 'subkategori_id');
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function historiLetak(): HasMany
    {
        return $this->hasMany(HistoriLetakBarang::class, 'barang_id')->orderByDesc('tanggal_pindah')->orderByDesc('id');
    }

    public function historiPerbaikan(): HasMany
    {
        return $this->hasMany(HistoriPerbaikanBarang::class, 'barang_id')->orderByDesc('created_at')->orderByDesc('id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'barang_id');
    }
}
