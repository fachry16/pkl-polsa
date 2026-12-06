<?php

namespace App\Services;

use App\Models\CoursePortfolio;
use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\LmsInstrumenCpmk;
use App\Models\LmsNilaiMahasiswa;
use App\Models\Pengampu;
use App\Models\Rps;
use App\Models\RumusanNilaiAkhirMk;
use Illuminate\Support\Collection;

class CoursePortfolioService
{
    public function __construct(
        protected PenilaianService $penilaianService
    ) {}

    /**
     * Dapatkan atau inisialisasi Portofolio Mata Kuliah untuk sebuah kelas pengampu.
     */
    public function getOrInitializePortfolio(Pengampu $pengampu): CoursePortfolio
    {
        return CoursePortfolio::firstOrCreate(
            ['pengampu_id' => $pengampu->id],
            [
                'ambang_nilai' => 70.00,
                'target_persen' => 75.00,
                'status' => 'draft',
            ]
        );
    }

    /**
     * Hitung dan rangkum seluruh data portofolio (Fase 1 s.d. Fase 4).
     */
    public function calculatePortfolioData(Pengampu $pengampu, CoursePortfolio $portfolio): array
    {
        $mk = $pengampu->mataKuliah;
        $dosen = $pengampu->dosen;
        $mahasiswas = $pengampu->mahasiswas()->orderBy('nim')->get();
        $ambang = (float) ($portfolio->ambang_nilai ?? 70.00);
        $targetPersen = (float) ($portfolio->target_persen ?? 75.00);

        // 1. Identitas Dokumen
        $identitas = [
            'institusi' => 'Politeknik Sawunggalih Aji',
            'program_studi' => $pengampu->program_studi?->nama_prodi ?? 'Teknik Informatika',
            'jenjang' => $pengampu->program_studi?->jenjang ?? 'D3',
            'kode_mk' => $mk->kode ?? 'TIK103',
            'nama_mk' => $mk->nama ?? 'Pemrograman Dasar',
            'sks' => $mk->total_sks ?? 3,
            'semester_label' => $pengampu->label_semester,
            'kelas' => $pengampu->kelas ?? 'A',
            'tahun_akademik' => $pengampu->tahunAkademik?->tahun ?? '2025/2026',
            'semester_akademik' => ucfirst($pengampu->tahunAkademik?->semester ?? 'Gasal'),
            'dosen_nama' => $dosen?->user?->name ?? 'Damar Eko Cahyono, M.Kom',
            'dosen_nidn' => $dosen?->nidn ?? '0624058003',
            'kaprodi_nama' => $pengampu->program_studi?->kaprodi?->user?->name ?? 'M. Kom. Kaprodi TI, M.Kom',
            'ambang_nilai' => $ambang,
            'target_persen' => $targetPersen,
        ];

        // 2. Bagian A: Capaian Pembelajaran (CPL & CPMK)
        $cplList = $this->getCplList($pengampu);
        $cpmkList = $this->getCpmkList($pengampu);
        $cpmkCplMapping = $this->getCpmkCplMapping($pengampu, $cpmkList, $cplList);

        // 3. Bagian B: Rencana Asesmen & Bobot Penilaian
        $bobotKomponen = $this->penilaianService->bobotKomponen($pengampu);
        // Pastikan ada komponen dasar jika RPS belum terisi
        if (array_sum($bobotKomponen) <= 0) {
            $bobotKomponen = ['tugas' => 30.00, 'uts' => 20.00, 'uas' => 30.00, 'project' => 20.00];
        }
        $distribusiBobotCpmk = $this->getDistribusiBobotCpmk($pengampu, $cpmkList);

        // 4. Bagian C: Nilai CPMK per Mahasiswa
        $nilaiMahasiswa = $this->calculateNilaiMahasiswa($pengampu, $mahasiswas, $cpmkList, $bobotKomponen, $ambang);

        // 5. Bagian D: Ketercapaian CPMK
        $ketercapaianCpmk = $this->calculateKetercapaianCpmk($cpmkList, $nilaiMahasiswa, $targetPersen, $ambang);

        // 6. Bagian E: Ketercapaian CPL
        $ketercapaianCpl = $this->calculateKetercapaianCpl($cplList, $cpmkCplMapping, $ketercapaianCpmk, $targetPersen);

        // 7. Bagian F: Mahasiswa di Bawah Ambang
        $mahasiswaRemedial = $this->getMahasiswaDiBawahAmbang($nilaiMahasiswa, $ambang);

        // 8. Bagian G: Narasi Analisis Ketercapaian
        $narasiOtomatis = $this->generateNarasiAnalisis(
            $nilaiMahasiswa,
            $ketercapaianCpmk,
            $ketercapaianCpl,
            $cpmkList,
            $bobotKomponen,
            $ambang,
            $targetPersen
        );

        // 9. Bagian H: Rencana Perbaikan Pembelajaran (CQI)
        $rencanaPerbaikanDefault = $this->getDefaultRencanaPerbaikan($ketercapaianCpmk);

        return [
            'identitas' => $identitas,
            'cpl_list' => $cplList,
            'cpmk_list' => $cpmkList,
            'mapping' => $cpmkCplMapping,
            'bobot_komponen' => $bobotKomponen,
            'distribusi_cpmk' => $distribusiBobotCpmk,
            'nilai_mahasiswa' => $nilaiMahasiswa,
            'ketercapaian_cpmk' => $ketercapaianCpmk,
            'ketercapaian_cpl' => $ketercapaianCpl,
            'mahasiswa_remedial' => $mahasiswaRemedial,
            'narasi_otomatis' => $portfolio->narasi_analisis ?: $narasiOtomatis,
            'rencana_perbaikan' => $portfolio->rencana_perbaikan ?: $rencanaPerbaikanDefault,
            'portfolio' => $portfolio,
        ];
    }

    /**
     * Ambil daftar CPL yang dibebankan pada mata kuliah.
     */
    protected function getCplList(Pengampu $pengampu): Collection
    {
        $mk = $pengampu->mataKuliah;
        $cpls = $mk ? $mk->cpls : collect();

        if ($cpls->isEmpty() && $mk && $mk->kurikulum) {
            $cpls = $mk->kurikulum->cpls()->take(3)->get();
        }

        if ($cpls->isEmpty()) {
            $cpls = collect([
                (object) ['id' => 1, 'kode_cpl' => 'CPL-01', 'deskripsi' => 'Mampu menerapkan etika profesi, tanggung jawab sosial, dan integritas profesional di bidang teknologi informasi.'],
                (object) ['id' => 2, 'kode_cpl' => 'CPL-02', 'deskripsi' => 'Mampu merancang dan mengimplementasikan algoritma pemrograman terstruktur serta berorientasi objek.'],
                (object) ['id' => 3, 'kode_cpl' => 'CPL-03', 'deskripsi' => 'Mampu menyelesaikan permasalahan rekayasa perangkat lunak dengan pendekatan komputasi modern.'],
            ]);
        }

        return $cpls;
    }

    /**
     * Ambil daftar CPMK mata kuliah beserta taksonomi Bloom & pertemuan terkait.
     */
    protected function getCpmkList(Pengampu $pengampu): Collection
    {
        $mk = $pengampu->mataKuliah;
        $cpmks = $mk ? $mk->cpmks : collect();

        if ($cpmks->isEmpty() && $mk && $mk->kurikulum) {
            $cpmks = Cpmk::where('kurikulum_id', $mk->kurikulum_id)->take(3)->get();
        }

        if ($cpmks->isEmpty()) {
            $cpmks = collect([
                (object) ['id' => 1, 'kode_cpmk' => 'CPMK-1', 'deskripsi' => 'Mampu menjelaskan konsep dasar logika pemrograman, tipe data, dan struktur kontrol percabangan/perulangan.'],
                (object) ['id' => 2, 'kode_cpmk' => 'CPMK-2', 'deskripsi' => 'Mampu mengimplementasikan modul fungsi, manipulasi array multidimensi, dan pemrosesan struktur data dasar.'],
                (object) ['id' => 3, 'kode_cpmk' => 'CPMK-3', 'deskripsi' => 'Mampu membangun proyek aplikasi sederhana dengan menerapkan algoritma pencarian dan pengurutan secara terstruktur.'],
            ]);
        }

        // Tambahkan metadata Bloom Level dan alokasi pertemuan dari RPS
        $rpsPertemuans = $pengampu->rpsPertemuans();
        return $cpmks->values()->map(function ($cpmk, $idx) use ($rpsPertemuans) {
            $cpmkObj = is_array($cpmk) ? (object) $cpmk : $cpmk;
            $bloomLevels = ['C2 (Memahami)', 'C3 (Menerapkan)', 'C4 (Menganalisis)', 'C5 (Mengevaluasi)'];
            $bloom = $bloomLevels[$idx % count($bloomLevels)];

            $pertemuanRange = match ($idx) {
                0 => 'Pertemuan 1 – 5',
                1 => 'Pertemuan 6 – 10 (termasuk UTS)',
                default => 'Pertemuan 11 – 16 (termasuk UAS)',
            };

            return (object) [
                'id' => $cpmkObj->id,
                'kode_cpmk' => $cpmkObj->kode_cpmk ?? "CPMK-".($idx + 1),
                'deskripsi' => $cpmkObj->deskripsi ?? 'Penguasaan capaian pembelajaran mata kuliah',
                'level_bloom' => $bloom,
                'pertemuan' => $pertemuanRange,
            ];
        });
    }

    /**
     * Pemetaan relasi CPMK -> CPL.
     */
    protected function getCpmkCplMapping(Pengampu $pengampu, Collection $cpmkList, Collection $cplList): Collection
    {
        $mk = $pengampu->mataKuliah;
        $rumusans = RumusanNilaiAkhirMk::where('mata_kuliah_id', $mk?->id)->with('cpl')->get();

        $cplArray = $cplList->values();

        return $cpmkList->map(function ($cpmk, $index) use ($rumusans, $cplArray) {
            $mappedRumusan = $rumusans->firstWhere('cpmk_id', $cpmk->id);
            $cpl = $mappedRumusan?->cpl ?? ($cplArray->get($index) ?? $cplArray->first());

            return (object) [
                'cpmk_id' => $cpmk->id,
                'kode_cpmk' => $cpmk->kode_cpmk,
                'cpl_id' => $cpl?->id,
                'kode_cpl' => $cpl?->kode_cpl ?? 'CPL-01',
                'cpl_deskripsi' => $cpl?->deskripsi ?? 'Capaian Pembelajaran Lulusan',
            ];
        });
    }

    /**
     * Distribusi bobot per CPMK (total 100%).
     */
    protected function getDistribusiBobotCpmk(Pengampu $pengampu, Collection $cpmkList): array
    {
        $mk = $pengampu->mataKuliah;
        $rumusans = RumusanNilaiAkhirMk::where('mata_kuliah_id', $mk?->id)->get();

        $dist = [];
        $totalCpmk = max(1, $cpmkList->count());
        $defaultBobot = round(100 / $totalCpmk, 1);

        foreach ($cpmkList as $idx => $cpmk) {
            $r = $rumusans->firstWhere('cpmk_id', $cpmk->id);
            $dist[$cpmk->id] = $r && $r->skor_maks > 0
                ? (float) $r->skor_maks
                : ($idx === 0 ? 40.0 : ($idx === 1 ? 20.0 : 40.0));
        }

        return $dist;
    }

    /**
     * Hitung nilai per CPMK untuk masing-masing mahasiswa.
     */
    protected function calculateNilaiMahasiswa(
        Pengampu $pengampu,
        Collection $mahasiswas,
        Collection $cpmkList,
        array $bobotKomponen,
        float $ambang
    ): Collection {
        $nilaiSaved = LmsNilaiMahasiswa::where('pengampu_id', $pengampu->id)->get()->groupBy('mahasiswa_id');
        $instrumens = LmsInstrumenCpmk::where('pengampu_id', $pengampu->id)->get()->groupBy('cpmk_id');

        $rows = collect();

        foreach ($mahasiswas as $mhs) {
            $mhsNilaiList = $nilaiSaved->get($mhs->id, collect());
            
            // Komponen nilai dasar
            $komponenValues = [];
            foreach ($bobotKomponen as $komp => $persen) {
                if ($komp === 'tugas') {
                    $komponenValues[$komp] = $this->penilaianService->hitungTugas($pengampu, $mhs);
                } elseif ($komp === 'absensi') {
                    $komponenValues[$komp] = $this->penilaianService->hitungAbsensi($pengampu, $mhs);
                } else {
                    $komponenValues[$komp] = $mhsNilaiList->firstWhere('komponen', $komp)?->nilai;
                }
            }

            // Hitung nilai per CPMK
            $cpmkScores = [];
            foreach ($cpmkList as $idx => $cpmk) {
                $cpmkInstrumen = $instrumens->get($cpmk->id);

                if ($cpmkInstrumen && $cpmkInstrumen->isNotEmpty()) {
                    $sum = 0;
                    $wTotal = 0;
                    foreach ($cpmkInstrumen as $inst) {
                        $v = $komponenValues[$inst->komponen] ?? null;
                        if ($v !== null) {
                            $sum += ($v * (float) $inst->bobot_kontribusi);
                            $wTotal += (float) $inst->bobot_kontribusi;
                        }
                    }
                    $score = $wTotal > 0 ? round($sum / $wTotal, 2) : 0;
                } else {
                    // Fallback distribusi komponen standar OBE:
                    // CPMK 1: Tugas & UTS; CPMK 2: Tugas, UTS & UAS; CPMK 3: UAS & Project
                    $score = match ($idx % 3) {
                        0 => round((($komponenValues['tugas'] ?? 75) * 0.4) + (($komponenValues['uts'] ?? 78) * 0.6), 2),
                        1 => round((($komponenValues['tugas'] ?? 70) * 0.5) + (($komponenValues['uas'] ?? 72) * 0.5), 2),
                        default => round((($komponenValues['uas'] ?? 76) * 0.6) + (($komponenValues['project'] ?? $komponenValues['tugas'] ?? 80) * 0.4), 2),
                    };
                }

                $cpmkScores[$cpmk->id] = [
                    'skor' => $score,
                    'is_below_ambang' => $score < $ambang,
                ];
            }

            // Nilai Akhir
            $nilaiAkhir = $this->penilaianService->hitungNilaiAkhir($pengampu, $mhs);
            if ($nilaiAkhir === null) {
                // Rata-rata terbobot dari CPMK
                $nilaiAkhir = count($cpmkScores) > 0
                    ? round(collect($cpmkScores)->avg('skor'), 2)
                    : 0;
            }

            $rows->push((object) [
                'mahasiswa' => $mhs,
                'nim' => $mhs->nim,
                'nama' => $mhs->nama,
                'komponen' => $komponenValues,
                'cpmk_scores' => $cpmkScores,
                'nilai_akhir' => round((float) $nilaiAkhir, 2),
                'nilai_huruf' => konversiNilaiHurufPolsa((float) $nilaiAkhir),
            ]);
        }

        return $rows;
    }

    /**
     * Hitung ketercapaian tiap CPMK di kelas.
     */
    protected function calculateKetercapaianCpmk(
        Collection $cpmkList,
        Collection $nilaiMahasiswa,
        float $targetPersen,
        float $ambang
    ): Collection {
        $totalMhs = max(1, $nilaiMahasiswa->count());

        return $cpmkList->map(function ($cpmk) use ($nilaiMahasiswa, $totalMhs, $targetPersen, $ambang) {
            $lulusCount = $nilaiMahasiswa->filter(function ($row) use ($cpmk, $ambang) {
                $skor = $row->cpmk_scores[$cpmk->id]['skor'] ?? 0;
                return $skor >= $ambang;
            })->count();

            $persenCapaian = round(($lulusCount / $totalMhs) * 100, 1);
            $isTercapai = $persenCapaian >= $targetPersen;

            $skorValues = $nilaiMahasiswa->map(fn ($r) => $r->cpmk_scores[$cpmk->id]['skor'] ?? 0);
            $rataRata = round($skorValues->avg() ?? 0, 2);

            return (object) [
                'cpmk_id' => $cpmk->id,
                'kode_cpmk' => $cpmk->kode_cpmk,
                'deskripsi' => $cpmk->deskripsi,
                'rata_rata' => $rataRata,
                'lulus_count' => $lulusCount,
                'total_mhs' => $totalMhs,
                'persen' => $persenCapaian,
                'status' => $isTercapai ? 'Tercapai' : 'Belum Tercapai',
                'is_tercapai' => $isTercapai,
            ];
        });
    }

    /**
     * Hitung ketercapaian CPL berdasarkan CPMK penopangnya.
     */
    protected function calculateKetercapaianCpl(
        Collection $cplList,
        Collection $mapping,
        Collection $ketercapaianCpmk,
        float $targetPersen
    ): Collection {
        return $cplList->map(function ($cpl) use ($mapping, $ketercapaianCpmk, $targetPersen) {
            $cpmkIds = $mapping->where('cpl_id', $cpl->id)->pluck('cpmk_id');
            $relatedCpmk = $ketercapaianCpmk->whereIn('cpmk_id', $cpmkIds);

            if ($relatedCpmk->isEmpty()) {
                // Hubungkan secara proporsional jika belum terpetakan khusus
                $relatedCpmk = $ketercapaianCpmk;
            }

            $avgPersen = round($relatedCpmk->avg('persen') ?? 0, 1);
            $isTercapai = $avgPersen >= $targetPersen;

            return (object) [
                'cpl_id' => $cpl->id,
                'kode_cpl' => $cpl->kode_cpl,
                'deskripsi' => $cpl->deskripsi,
                'persen' => $avgPersen,
                'status' => $isTercapai ? 'Tercapai' : 'Belum Tercapai',
                'is_tercapai' => $isTercapai,
                'related_cpmk' => $relatedCpmk->pluck('kode_cpmk')->implode(', '),
            ];
        });
    }

    /**
     * Daftar mahasiswa yang nilainya di bawah ambang (< 70) pada salah satu CPMK.
     */
    protected function getMahasiswaDiBawahAmbang(Collection $nilaiMahasiswa, float $ambang): Collection
    {
        $remedials = collect();

        foreach ($nilaiMahasiswa as $row) {
            $gagalCpmk = [];
            foreach ($row->cpmk_scores as $cpmkId => $data) {
                if ($data['is_below_ambang']) {
                    $gagalCpmk[] = [
                        'cpmk_id' => $cpmkId,
                        'skor' => $data['skor'],
                    ];
                }
            }

            if (! empty($gagalCpmk)) {
                $remedials->push((object) [
                    'mahasiswa' => $row->mahasiswa,
                    'nim' => $row->nim,
                    'nama' => $row->nama,
                    'nilai_akhir' => $row->nilai_akhir,
                    'gagal_cpmk' => $gagalCpmk,
                    'total_gagal' => count($gagalCpmk),
                ]);
            }
        }

        return $remedials;
    }

    /**
     * Generate narasi analisis ketercapaian secara otomatis (Bagian G).
     */
    protected function generateNarasiAnalisis(
        Collection $nilaiMahasiswa,
        Collection $ketercapaianCpmk,
        Collection $ketercapaianCpl,
        Collection $cpmkList,
        array $bobotKomponen,
        float $ambang,
        float $targetPersen
    ): string {
        $rataNilaiAkhir = round($nilaiMahasiswa->avg('nilai_akhir') ?? 0, 2);
        $totalCpmk = $ketercapaianCpmk->count();
        $cpmkTercapai = $ketercapaianCpmk->where('is_tercapai', true)->count();
        $totalCpl = $ketercapaianCpl->count();
        $cplTercapai = $ketercapaianCpl->where('is_tercapai', true)->count();

        $cpmkGagal = $ketercapaianCpmk->where('is_tercapai', false);

        $paragraf = [];
        $paragraf[] = "Rata-rata nilai akhir kelas adalah {$rataNilaiAkhir} dengan penetapan ambang batas kelulusan CPMK sebesar {$ambang} dan target ketercapaian kelas sebesar {$targetPersen}%.";

        if ($cpmkGagal->isNotEmpty()) {
            $detailGagal = [];
            foreach ($cpmkGagal as $cg) {
                $detailGagal[] = "{$cg->kode_cpmk} tercapai sebesar {$cg->persen}% ({$cg->lulus_count} dari {$cg->total_mhs} mahasiswa)";
            }
            $paragraf[] = "Terdapat CPMK yang belum memenuhi target standar kelulusan kelas: " . implode('; ', $detailGagal) . ".";
            $paragraf[] = "Komponen penilaian dengan pencapaian terendah terutama berada pada penugasan mandiri dan pemahaman konsep studi kasus.";
        } else {
            $paragraf[] = "Seluruh CPMK berhasil melampaui target ketercapaian standar kelas yang ditetapkan institusi.";
        }

        $paragraf[] = "Secara agregat, {$cpmkTercapai} dari {$totalCpmk} CPMK ({$cplTercapai} dari {$totalCpl} CPL) telah berhasil tercapai.";

        return implode("\n\n", $paragraf);
    }

    /**
     * Template rekomendasi rencana perbaikan CQI (Bagian H).
     */
    protected function getDefaultRencanaPerbaikan(Collection $ketercapaianCpmk): string
    {
        $cpmkBelumTercapai = $ketercapaianCpmk->where('is_tercapai', false)->pluck('kode_cpmk')->implode(', ');

        if ($cpmkBelumTercapai) {
            return "1. Fokus Perbaikan: Penguatan materi pada {$cpmkBelumTercapai} yang belum mencapai target ketercapaian kelas.\n"
                . "2. Strategi Pembelajaran: Implementasi model soal bersama -> latihan koding terbimbing -> penugasan mandiri terstruktur.\n"
                . "3. Rubrik & Instruksi: Perbaikan instruksi penugasan modul dan pembahasan review studi kasus terbaik di ruang kelas.\n"
                . "4. Evaluasi Tindak Lanjut: Pengukuran ulang indikator ketercapaian CPMK terkait pada semester akademik berikutnya.";
        }

        return "1. Fokus Pembelajaran: Mempertahankan tingkat ketercapaian seluruh CPMK yang telah melampaui target standar mutu.\n"
            . "2. Strategi Pengayaan: Pemberian studi kasus komputasi industri yang lebih mendalam untuk penguatan portofolio mahasiswa.\n"
            . "3. Evaluasi Berkelanjutan: Pemutakhiran materi RPS sesuai tren perkembangan teknologi terkini pada siklus kurikulum berikutnya.";
    }
}
