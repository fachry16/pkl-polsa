<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio MK - {{ $identitas['kode_mk'] }} {{ $identitas['nama_mk'] }} - Kelas {{ $identitas['kelas'] }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            line-height: 1.35;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .no-print {
            margin-bottom: 1.5rem;
            padding: 0.75rem 1rem;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: sans-serif;
            font-size: 0.85rem;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0 !important; }
            .page-break { page-break-before: always; }
        }
        .header-kop {
            text-align: center;
            border-bottom: 2.5px solid #000;
            padding-bottom: 0.5rem;
            margin-bottom: 1.25rem;
        }
        .header-kop h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-kop h3 {
            margin: 2px 0 0;
            font-size: 11pt;
            font-weight: normal;
        }
        .header-kop p {
            margin: 2px 0 0;
            font-size: 9pt;
            font-style: italic;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 1.25rem;
        }
        .doc-title h1 {
            font-size: 12.5pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .doc-title p {
            margin: 3px 0 0;
            font-size: 10pt;
        }
        .section-box {
            margin-bottom: 1.25rem;
        }
        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            background: #e2e8f0;
            padding: 4px 8px;
            border: 1px solid #000;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        table.tbl-report {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 0.75rem;
        }
        table.tbl-report th, table.tbl-report td {
            border: 1px solid #000;
            padding: 4px 6px;
        }
        table.tbl-report th {
            background: #f1f5f9;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .cell-red {
            background: #fee2e2 !important;
            color: #b91c1c !important;
            font-weight: bold;
        }
        .meta-grid {
            width: 100%;
            margin-bottom: 0.75rem;
            font-size: 10pt;
        }
        .meta-grid td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .signature-box {
            width: 100%;
            margin-top: 1.5rem;
        }
        .signature-box td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 10pt;
        }
    </style>
</head>
<body>

{{-- Toolbar Tombol Cetak Browser --}}
<div class="no-print">
    <div>
        <strong>Dokumen Resmi Portofolio Mata Kuliah OBE</strong> &middot; Politeknik Sawunggalih Aji
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <button onclick="window.print()" style="padding: 6px 12px; background: #0f172a; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85rem;">
            Cetak Dokumen / Simpan PDF
        </button>
        <button onclick="kembaliAtauTutup('{{ route('lms.portofolio.show', $pengampu->id) }}')" style="padding: 6px 12px; background: #e2e8f0; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; font-size: 0.85rem;">
            Tutup
        </button>
    </div>
</div>

{{-- KOP SURAT POLSA --}}
<div class="header-kop">
    <h2>POLITEKNIK SAWUNGGALIH AJI (POLSA)</h2>
    <h3>PROGRAM STUDI {{ strtoupper($identitas['program_studi']) }} ({{ $identitas['jenjang'] }})</h3>
    <p>Jl. W.R. Supratman No. 25, Kutoarjo, Kabupaten Purworejo, Jawa Tengah 54212</p>
</div>

{{-- JUDUL DOKUMEN --}}
<div class="doc-title">
    <h1>PORTOFOLIO MATA KULIAH BERBASIS OBE</h1>
    <p>Tahun Akademik {{ $identitas['tahun_akademik'] }} — Semester {{ $identitas['semester_akademik'] }}</p>
</div>

{{-- HALAMAN MUKA: IDENTITAS DOKUMEN --}}
<div class="section-box">
    <div class="section-title">Halaman Muka: Identitas Dokumen &amp; Standar Kelulusan</div>
    <table class="meta-grid">
        <tr>
            <td style="width: 25%;">Nama Institusi</td>
            <td style="width: 2%;">:</td>
            <td style="width: 28%;">{{ $identitas['institusi'] }}</td>
            <td style="width: 23%;">Ambang Batas Nilai CPMK</td>
            <td style="width: 2%;">:</td>
            <td><strong>&ge; {{ $identitas['ambang_nilai'] }}</strong> (Skala 0 - 100)</td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td>{{ $identitas['program_studi'] }} ({{ $identitas['jenjang'] }})</td>
            <td>Target Ketercapaian Kelas</td>
            <td>:</td>
            <td><strong>&ge; {{ $identitas['target_persen'] }}% Mahasiswa</strong></td>
        </tr>
        <tr>
            <td>Mata Kuliah / SKS</td>
            <td>:</td>
            <td>{{ $identitas['kode_mk'] }} - {{ $identitas['nama_mk'] }} ({{ $identitas['sks'] }} SKS)</td>
            <td>Jumlah Mahasiswa Terdaftar</td>
            <td>:</td>
            <td>{{ $nilai_mahasiswa->count() }} Mahasiswa</td>
        </tr>
        <tr>
            <td>Semester / Kelas</td>
            <td>:</td>
            <td>{{ $identitas['semester_label'] }} / Kelas {{ $identitas['kelas'] }}</td>
            <td>Dosen Pengampu</td>
            <td>:</td>
            <td>{{ $identitas['dosen_nama'] }} (NIDN: {{ $identitas['dosen_nidn'] }})</td>
        </tr>
    </table>
</div>

{{-- BAGIAN A: CAPAIAN PEMBELAJARAN (CPL & CPMK) --}}
<div class="section-box">
    <div class="section-title">Bagian A: Capaian Pembelajaran (CPL &amp; CPMK)</div>
    
    <div style="font-weight: bold; margin-bottom: 3px;">1. Capaian Pembelajaran Lulusan (CPL) yang Dibebankan:</div>
    <table class="tbl-report">
        <thead>
            <tr>
                <th style="width: 15%;">Kode CPL</th>
                <th>Deskripsi Capaian Pembelajaran Lulusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cpl_list as $cpl)
                <tr>
                    <td class="text-center font-bold">{{ $cpl->kode_cpl }}</td>
                    <td>{{ $cpl->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="font-weight: bold; margin-bottom: 3px;">2. Penjabaran CPMK, Tingkat Taksonomi Bloom, &amp; Relasi CPL:</div>
    <table class="tbl-report">
        <thead>
            <tr>
                <th style="width: 12%;">Kode CPMK</th>
                <th>Deskripsi Capaian Pembelajaran Mata Kuliah</th>
                <th style="width: 18%;">Tingkat Bloom</th>
                <th style="width: 18%;">Alokasi Pertemuan</th>
                <th style="width: 12%;">Relasi CPL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cpmk_list as $cpmk)
                @php
                    $m = $mapping->firstWhere('cpmk_id', $cpmk->id);
                @endphp
                <tr>
                    <td class="text-center font-bold">{{ $cpmk->kode_cpmk }}</td>
                    <td>{{ $cpmk->deskripsi }}</td>
                    <td class="text-center">{{ $cpmk->level_bloom }}</td>
                    <td class="text-center">{{ $cpmk->pertemuan }}</td>
                    <td class="text-center font-bold">{{ $m?->kode_cpl ?? 'CPL-01' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- BAGIAN B: RENCANA ASESMEN & BOBOT PENILAIAN --}}
<div class="section-box">
    <div class="section-title">Bagian B: Rencana Asesmen &amp; Bobot Penilaian</div>
    <table class="meta-grid">
        <tr>
            <td style="width: 50%; padding-right: 10px;">
                <div style="font-weight: bold; margin-bottom: 3px;">Komponen Asesmen Perkuliahan:</div>
                <table class="tbl-report">
                    <thead>
                        <tr>
                            <th>Komponen Evaluasi</th>
                            <th style="width: 35%;">Bobot (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bobot_komponen as $k => $p)
                            @if($p > 0)
                                <tr>
                                    <td>{{ ucfirst($k) }}</td>
                                    <td class="text-center font-bold">{{ number_format($p, 1) }}%</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td style="width: 50%; padding-left: 10px;">
                <div style="font-weight: bold; margin-bottom: 3px;">Distribusi Bobot per CPMK:</div>
                <table class="tbl-report">
                    <thead>
                        <tr>
                            <th>Capaian (CPMK)</th>
                            <th style="width: 35%;">Distribusi Bobot (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cpmk_list as $cpmk)
                            <tr>
                                <td class="text-center font-bold">{{ $cpmk->kode_cpmk }}</td>
                                <td class="text-center font-bold">{{ number_format($distribusi_cpmk[$cpmk->id] ?? 0, 1) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
</div>

{{-- BAGIAN C: NILAI CPMK PER MAHASISWA --}}
<div class="section-box page-break">
    <div class="section-title">Bagian C: Nilai CPMK per Mahasiswa</div>
    <p style="font-size: 8.5pt; margin: 0 0 5px; font-style: italic;">
        * Sel berlatar gelap/merah menunjukkan capaian mahasiswa di bawah ambang batas (&lt; {{ $identitas['ambang_nilai'] }}).
    </p>
    <table class="tbl-report">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 80px;">NIM</th>
                <th>Nama Mahasiswa</th>
                @foreach($cpmk_list as $cpmk)
                    <th style="width: 65px;">{{ $cpmk->kode_cpmk }}</th>
                @endforeach
                <th style="width: 65px;">Nilai Akhir</th>
                <th style="width: 35px;">NA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilai_mahasiswa as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center font-bold">{{ $row->nim }}</td>
                    <td>{{ $row->nama }}</td>
                    @foreach($cpmk_list as $cpmk)
                        @php
                            $skor = $row->cpmk_scores[$cpmk->id]['skor'] ?? 0;
                            $isGagal = $row->cpmk_scores[$cpmk->id]['is_below_ambang'] ?? false;
                        @endphp
                        <td class="text-center {{ $isGagal ? 'cell-red' : '' }}">
                            {{ number_format($skor, 2) }}
                        </td>
                    @endforeach
                    <td class="text-center font-bold">{{ number_format($row->nilai_akhir, 2) }}</td>
                    <td class="text-center font-bold">{{ $row->nilai_huruf }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- BAGIAN I: CARA PERHITUNGAN (METODOLOGI) --}}
<div class="section-box">
    <div class="section-title">Bagian I: Cara Perhitungan (Metodologi)</div>
    <table class="tbl-report">
        <tr>
            <td style="width: 35%; font-weight: bold;">Rumus Nilai CPMK Mahasiswa</td>
            <td>Nilai CPMK = &Sigma;(Nilai Komponen &times; Bobot Komponen) &divide; &Sigma;Bobot Komponen</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Rumus Nilai Akhir Perkuliahan</td>
            <td>Nilai Akhir = &Sigma;(Nilai Komponen &times; Bobot Komponen) &divide; 100</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Standar Ketercapaian &amp; Pembulatan</td>
            <td>
                - Pembulatan: 2 digit desimal untuk nilai skor, 1 digit desimal untuk persentase capaian.<br>
                - Ketercapaian CPMK: Dinyatakan "Tercapai" apabila &ge; {{ $identitas['target_persen'] }}% mahasiswa mencapai nilai &ge; {{ $identitas['ambang_nilai'] }}.<br>
                - Nilai Kosong: Tugas atau ujian yang tidak dikumpulkan oleh mahasiswa dihitung bernilai 0.
            </td>
        </tr>
    </table>
</div>

{{-- BAGIAN D & E: KETERCAPAIAN CPMK DAN CPL --}}
<div class="section-box">
    <div class="section-title">Bagian D &amp; E: Analisis Ketercapaian CPMK dan CPL</div>
    <table class="meta-grid">
        <tr>
            <td style="width: 50%; padding-right: 10px;">
                <div style="font-weight: bold; margin-bottom: 3px;">Ketercapaian CPMK (Target &ge; {{ $identitas['target_persen'] }}%):</div>
                <table class="tbl-report">
                    <thead>
                        <tr>
                            <th>CPMK</th>
                            <th>Lulus / Mhs</th>
                            <th>Capaian (%)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ketercapaian_cpmk as $kc)
                            <tr>
                                <td class="text-center font-bold">{{ $kc->kode_cpmk }}</td>
                                <td class="text-center">{{ $kc->lulus_count }} / {{ $kc->total_mhs }}</td>
                                <td class="text-center font-bold">{{ number_format($kc->persen, 1) }}%</td>
                                <td class="text-center font-bold {{ $kc->is_tercapai ? '' : 'cell-red' }}">
                                    {{ $kc->status }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td style="width: 50%; padding-left: 10px;">
                <div style="font-weight: bold; margin-bottom: 3px;">Ketercapaian CPL (Diukur lewat CPMK):</div>
                <table class="tbl-report">
                    <thead>
                        <tr>
                            <th>Kode CPL</th>
                            <th>CPMK Terkait</th>
                            <th>Capaian (%)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ketercapaian_cpl as $cpl)
                            <tr>
                                <td class="text-center font-bold">{{ $cpl->kode_cpl }}</td>
                                <td class="text-center" style="font-size: 8.5pt;">{{ $cpl->related_cpmk }}</td>
                                <td class="text-center font-bold">{{ number_format($cpl->persen, 1) }}%</td>
                                <td class="text-center font-bold {{ $cpl->is_tercapai ? '' : 'cell-red' }}">
                                    {{ $cpl->status }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
</div>

{{-- BAGIAN F: MAHASISWA DI BAWAH AMBANG --}}
<div class="section-box">
    <div class="section-title">Bagian F: Daftar Mahasiswa di Bawah Ambang Kelulusan (&lt; {{ $identitas['ambang_nilai'] }})</div>
    <table class="tbl-report">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 85px;">NIM</th>
                <th>Nama Mahasiswa</th>
                <th style="width: 65px;">Nilai Akhir</th>
                <th>CPMK yang Belum Tercapai</th>
                <th style="width: 140px;">Tindak Lanjut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa_remedial as $mRem)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center font-bold">{{ $mRem->nim }}</td>
                    <td>{{ $mRem->nama }}</td>
                    <td class="text-center font-bold">{{ number_format($mRem->nilai_akhir, 2) }}</td>
                    <td>
                        @foreach($mRem->gagal_cpmk as $gc)
                            @php $cpmkObj = $cpmk_list->firstWhere('id', $gc['cpmk_id']); @endphp
                            <span>{{ $cpmkObj?->kode_cpmk ?? 'CPMK' }} ({{ number_format($gc['skor'], 1) }}){{ !$loop->last ? ', ' : '' }}</span>
                        @endforeach
                    </td>
                    <td class="text-center font-bold">Perlu Pendampingan / Remedial</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center font-bold" style="padding: 10px;">
                        Seluruh mahasiswa berhasil mencapai ambang kelulusan (&ge; {{ $identitas['ambang_nilai'] }}).
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- BAGIAN G: NARASI ANALISIS KETERCAPAIAN --}}
<div class="section-box">
    <div class="section-title">Bagian G: Narasi Analisis Ketercapaian</div>
    <div style="border: 1px solid #000; padding: 8px 10px; font-size: 9.5pt; line-height: 1.45; white-space: pre-line;">
{{ $narasi_otomatis }}
    </div>
</div>

{{-- BAGIAN H: RENCANA PERBAIKAN PEMBELAJARAN (CQI) --}}
<div class="section-box">
    <div class="section-title">Bagian H: Rencana Perbaikan Pembelajaran (CQI)</div>
    <div style="border: 1px solid #000; padding: 8px 10px; font-size: 9.5pt; line-height: 1.45; white-space: pre-line;">
{{ $rencana_perbaikan }}
    </div>
</div>

{{-- LEMBAR PENGESAHAN --}}
<div class="section-box" style="page-break-inside: avoid;">
    <div class="section-title">Pengesahan Dokumen Portofolio Mata Kuliah</div>
    <table class="signature-box">
        <tr>
            <td>
                Purworejo, {{ $portfolio->signed_dosen_at ? $portfolio->signed_dosen_at->format('d F Y') : now()->format('d F Y') }}<br>
                <strong>Dosen Pengampu Mata Kuliah,</strong>
                <div style="height: 55px; display: flex; align-items: center; justify-content: center; margin: 4px 0;">
                    @if($portfolio->isSignedDosen())
                        <div style="border: 1.5px dashed #059669; padding: 4px 8px; font-size: 8pt; color: #059669; font-weight: bold; border-radius: 4px;">
                            [TANDATANGAN DIGITAL]<br>
                            {{ $portfolio->signed_dosen_at->format('d/m/Y H:i') }} WIB
                        </div>
                    @else
                        <span style="color: #94a3b8; font-style: italic;">(Belum Ditandatangani)</span>
                    @endif
                </div>
                <u><strong>{{ $identitas['dosen_nama'] }}</strong></u><br>
                NIDN. {{ $identitas['dosen_nidn'] }}
            </td>
            <td>
                Purworejo, {{ $portfolio->signed_kaprodi_at ? $portfolio->signed_kaprodi_at->format('d F Y') : now()->format('d F Y') }}<br>
                <strong>Mengetahui &amp; Mengesahkan,<br>Ketua Program Studi {{ $identitas['program_studi'] }},</strong>
                <div style="height: 55px; display: flex; align-items: center; justify-content: center; margin: 4px 0;">
                    @if($portfolio->isSignedKaprodi())
                        <div style="border: 1.5px dashed #059669; padding: 4px 8px; font-size: 8pt; color: #059669; font-weight: bold; border-radius: 4px;">
                            [PENGESAHAN KAPRODI]<br>
                            {{ $portfolio->signed_kaprodi_at->format('d/m/Y H:i') }} WIB
                        </div>
                    @else
                        <span style="color: #94a3b8; font-style: italic;">(Belum Disahkan)</span>
                    @endif
                </div>
                <u><strong>{{ $identitas['kaprodi_nama'] }}</strong></u><br>
                Ketua Program Studi
            </td>
        </tr>
    </table>
</div>

<script>
function kembaliAtauTutup(fallbackUrl) {
    if (window.opener && !window.opener.closed) {
        window.opener.focus();
        window.close();
    } else {
        window.close();
        setTimeout(function() {
            window.location.href = fallbackUrl;
        }, 150);
    }
}
</script>

</body>
</html>
