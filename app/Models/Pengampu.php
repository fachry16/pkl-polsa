<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengampu extends Model
{
    protected $fillable = [
        'krs_id',
        'dosen_id',
        'mata_kuliah_id',
        'tahun_akademik_id',
        'semester_akademik',
        'kelas',
    ];

    public function krs()
    {
        return $this->belongsTo(Krs::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function mahasiswas()
    {
        return $this->belongsToMany(Mahasiswa::class, 'pengampu_mahasiswa')
            ->withTimestamps();
    }

    public function lmsMateris()
    {
        return $this->hasMany(LmsMateri::class);
    }

    public function lmsTugas()
    {
        return $this->hasMany(LmsTugas::class);
    }

    public function lmsSubmissions()
    {
        return $this->hasManyThrough(LmsSubmission::class, LmsTugas::class);
    }

    public function lmsForumDiskusis()
    {
        return $this->hasMany(LmsForumDiskusi::class);
    }

    public function lmsPengumumans()
    {
        return $this->hasMany(LmsPengumuman::class);
    }

    public function lmsSesiAbsensis()
    {
        return $this->hasMany(LmsSesiAbsensi::class);
    }

    public function assessment()
    {
        return $this->hasOne(Assessment::class);
    }

    public function portfolio()
    {
        return $this->hasOne(CoursePortfolio::class);
    }

    public function instrumenCpmk()
    {
        return $this->hasMany(LmsInstrumenCpmk::class);
    }

    public function rpsPertemuans()
    {
        return $this->mataKuliah?->rps?->pertemuans()->orderBy('minggu')->get() ?? collect();
    }

    public function getNamaMataKuliahAttribute()
    {
        return $this->mataKuliah?->nama ?? '-';
    }

    public function getKodeMataKuliahAttribute()
    {
        return $this->mataKuliah?->kode ?? '-';
    }

    public function getTotalSksAttribute()
    {
        return $this->mataKuliah ? (int) $this->mataKuliah->getTotalSksAttribute() : 0;
    }

    public function getNamaDosenAttribute()
    {
        return $this->dosen?->user?->name ?? '-';
    }

    public function getNamaKelasAttribute()
    {
        return $this->kelas ?? '-';
    }

    public function getLabelSemesterAttribute(): string
    {
        $semTingkat = $this->mataKuliah?->semester;
        $semAkademik = $this->semester_akademik ?: $this->tahunAkademik?->semester;

        if ($semTingkat && $semAkademik) {
            return "Semester {$semTingkat} (".ucfirst($semAkademik).')';
        } elseif ($semTingkat) {
            return "Semester {$semTingkat}";
        } elseif ($semAkademik) {
            return 'Semester '.ucfirst($semAkademik);
        }

        return 'Semester -';
    }

    public function getLabelKelasAttribute(): string
    {
        $k = $this->nama_kelas;
        if (str_contains($k, '(')) {
            return "Kelas {$k}";
        }

        $tipe = Krs::isKelasA($k) ? 'Pagi' : (Krs::isKelasB($k) ? 'Sore' : '');

        return $tipe ? "Kelas {$k} ({$tipe})" : "Kelas {$k}";
    }

    public function getProgramStudiAttribute()
    {
        return $this->krs?->programStudi ?? $this->mataKuliah?->kurikulum?->programStudi;
    }

    public function getLabelLengkapAttribute(): string
    {
        return "{$this->label_semester} · {$this->label_kelas}";
    }
}
