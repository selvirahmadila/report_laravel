<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'pegawai_id',
        'ruangan_id',
        'username',
        'password',
        'name',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function handledReports(): HasMany
    {
        return $this->hasMany(Report::class, 'penindak_id');
    }

    public function barangTanggungJawab(): HasMany
    {
        return $this->hasMany(Barang::class, 'penanggung_jawab_id');
    }

    public function historiPerbaikanDitangani(): HasMany
    {
        return $this->hasMany(HistoriPerbaikanBarang::class, 'penanggung_jawab_id');
    }

    public function reportActions(): HasMany
    {
        return $this->hasMany(ReportAction::class);
    }
}
