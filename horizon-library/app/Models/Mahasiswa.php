<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';

    protected $fillable = [
        'id_user',
        'NIM',
        'nama',
        'prodi',
        'angkatan',
        'status',
    ];

    protected $casts = [
        'NIM' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'id_mahasiswa', 'id_mahasiswa');
    }
}