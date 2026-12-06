<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LmsSesiAbsensi extends Model
{
    protected $fillable = [
        'pengampu_id',
        'rps_pertemuan_id',
        'tanggal_aktual',
        'waktu_buka',
        'waktu_kuliah',
        'ikhtisar_materi',
        'is_verified',
    ];

    protected $casts = [
        'tanggal_aktual' => 'date',
        'waktu_buka' => 'datetime',
        'is_verified' => 'boolean',
    ];

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function rpsPertemuan()
    {
        return $this->belongsTo(RpsPertemuan::class);
    }

    public function absensis()
    {
        return $this->hasMany(LmsAbsensi::class, 'sesi_id');
    }

    public function canEdit(): bool
    {
        return true;
    }

    public function getLabelWaktuAttribute(): string
    {
        return $this->waktu_kuliah ?: ($this->waktu_buka ? $this->waktu_buka->format('H:i') . ' WIB' : '08:00 - 09:40 WIB');
    }

    public function getMateriKuliahAttribute(): string
    {
        return $this->ikhtisar_materi ?: ($this->rpsPertemuan?->materi ?? 'Pembahasan Materi Sesuai RPS');
    }

    public function getJumlahHadirAttribute(): int
    {
        return $this->absensis()->where('status', 'hadir')->count();
    }

    public function getJumlahTidakHadirAttribute(): int
    {
        return $this->absensis()->whereIn('status', ['sakit', 'izin', 'alpa'])->count();
    }
}
