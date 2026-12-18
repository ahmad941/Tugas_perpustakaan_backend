<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';
    protected $primaryKey = 'id_pertemuan';

    protected $fillable = [
        'pertemuan_ke',
        'tanggal',
        'session_name',
        'kode_absensi',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'qr_payload',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'id_pertemuan', 'id_pertemuan');
    }

    public function isOpen(): bool
    {
        return $this->status === 'active'
            && $this->waktu_mulai !== null
            && $this->waktu_selesai !== null
            && now()->between($this->waktu_mulai, $this->waktu_selesai);
    }
}