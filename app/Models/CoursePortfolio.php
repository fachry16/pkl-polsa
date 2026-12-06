<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursePortfolio extends Model
{
    protected $fillable = [
        'pengampu_id',
        'ambang_nilai',
        'target_persen',
        'narasi_analisis',
        'rencana_perbaikan',
        'status',
        'signed_dosen_id',
        'signed_dosen_at',
        'signed_kaprodi_id',
        'signed_kaprodi_at',
    ];

    protected $casts = [
        'ambang_nilai' => 'float',
        'target_persen' => 'float',
        'signed_dosen_at' => 'datetime',
        'signed_kaprodi_at' => 'datetime',
    ];

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function signedDosen()
    {
        return $this->belongsTo(User::class, 'signed_dosen_id');
    }

    public function signedKaprodi()
    {
        return $this->belongsTo(User::class, 'signed_kaprodi_id');
    }

    public function isSignedDosen(): bool
    {
        return $this->signed_dosen_at !== null;
    }

    public function isSignedKaprodi(): bool
    {
        return $this->signed_kaprodi_at !== null;
    }
}
