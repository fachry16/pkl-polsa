<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LmsMateri extends Model
{
    protected $fillable = [
        'pengampu_id',
        'rps_pertemuan_id',
        'judul',
        'deskripsi',
        'file_path',
    ];

    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function rpsPertemuan()
    {
        return $this->belongsTo(RpsPertemuan::class);
    }

    public function progress()
    {
        return $this->hasMany(LmsMateriMahasiswa::class, 'materi_id');
    }

    public function dibacaOleh(Mahasiswa $mahasiswa): bool
    {
        return $this->progress()
            ->where('mahasiswa_id', $mahasiswa->id)
            ->whereNotNull('dibaca_pada')
            ->exists();
    }

    public function komentars()
    {
        return $this->hasMany(LmsTopikKomentar::class, 'topik_id')->where('tipe_topik', 'materi');
    }

    public function canBeModified(): bool
    {
        return $this->created_at ? $this->created_at->addHours(24)->isFuture() : false;
    }

    public function getEffectiveFilePathAttribute(): ?string
    {
        return $this->file_path ?: $this->rpsPertemuan?->file_materi;
    }

    public function getFileNameAttribute(): string
    {
        return $this->rpsPertemuan?->file_materi_nama ?: basename((string) ($this->file_path ?: $this->rpsPertemuan?->file_materi));
    }
}
