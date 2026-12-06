@extends('layouts.app')

@section('content')

<style>
@media print {
    body { background: #fff !important; color: #000 !important; font-size: 10pt; }
    .no-print, header, nav, .sidebar, .sidebar-toggle-btn, .mobile-menu-toggle-btn, footer, .page-header { display: none !important; }
    .app-layout, .main-content, .page-content-wrapper { margin: 0 !important; padding: 0 !important; width: 100% !important; max-width: 100% !important; }
    .card, .table-container { border: none !important; box-shadow: none !important; padding: 0 !important; }
    .report-table th, .report-table td { border: 1px solid #334155 !important; padding: 6px 8px !important; font-size: 9pt !important; }
    .page-break { page-break-after: always; }
    @page { size: A4 landscape; margin: 1.2cm; }
}
</style>

<div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
    <div>
        <button type="button" onclick="kembaliKeLms('{{ route('lms.show', [$pengampu->id, 'tab' => 'laporan_mengajar']) }}')" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem; cursor: pointer;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke Laporan Mengajar
        </button>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <button onclick="window.print()" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Cetak Laporan Mengajar
        </button>
    </div>
</div>

<script>
function kembaliKeLms(fallbackUrl) {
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

<div class="card" style="padding: 2rem; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
    
    {{-- Kop Laporan Resmi --}}
    <div style="display: flex; align-items: center; border-bottom: 2px solid #0f172a; padding-bottom: 1rem; margin-bottom: 1.25rem; gap: 1.25rem;">
        <img src="{{ asset('images/eduva/eduva-logo.png') }}" alt="Logo POLSA" style="height: 58px; width: auto; object-contain;" class="no-print">
        <div style="flex: 1; text-align: center;">
            <div style="font-size: 0.85rem; font-weight: 700; color: #475569; letter-spacing: 1px;">POLITEKNIK SAWUNGGALIH AJI (POLSA)</div>
            <h1 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0.2rem 0; text-transform: uppercase; letter-spacing: 0.5px;">
                LAPORAN MENGAJAR / JURNAL PERKULIAHAN DOSEN
            </h1>
            <div style="font-size: 0.8rem; color: #64748b;">
                Tahun Akademik {{ $pengampu->tahunAkademik->tahun ?? '-' }} (Semester {{ ucfirst($pengampu->tahunAkademik->semester ?? '-') }})
            </div>
        </div>
    </div>

    {{-- Metadata Kelas / Dosen --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 0.75rem 1.5rem; margin-bottom: 1.25rem; font-size: 0.88rem; background: #f8fafc; padding: 1rem 1.25rem; border-radius: 8px; border: 1px solid #e2e8f0;">
        <div style="display: flex; gap: 0.5rem;">
            <span style="width: 110px; color: #64748b; font-weight: 600;">Dosen</span>
            <span style="color: #0f172a; font-weight: 700;">: {{ $pengampu->dosen->user->name ?? '-' }}</span>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <span style="width: 110px; color: #64748b; font-weight: 600;">Mata Kuliah</span>
            <span style="color: #0f172a; font-weight: 700;">: {{ $pengampu->mataKuliah->nama ?? '-' }} ({{ $pengampu->mataKuliah->kode ?? '-' }})</span>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <span style="width: 110px; color: #64748b; font-weight: 600;">Program Studi</span>
            <span style="color: #0f172a; font-weight: 700;">: {{ $pengampu->program_studi->nama_prodi ?? $pengampu->mataKuliah->programStudi->nama_prodi ?? 'Teknik Informatika' }} ({{ $pengampu->program_studi->jenjang ?? $pengampu->mataKuliah->programStudi->jenjang ?? 'D3' }})</span>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <span style="width: 110px; color: #64748b; font-weight: 600;">Semester / Kelas</span>
            <span style="color: #0f172a; font-weight: 700;">: {{ $pengampu->label_semester }} / {{ $pengampu->kelas ?? '-' }}</span>
        </div>
    </div>

    {{-- Tabel Laporan Mengajar --}}
    <div class="table-container" style="overflow-x: auto; margin-bottom: 1.25rem;">
        <table class="report-table" style="width: 100%; border-collapse: collapse; font-size: 0.82rem;">
            <thead>
                <tr style="background: #f1f5f9; color: #1e293b; text-align: center; border-bottom: 2px solid #cbd5e1;">
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 85px;">Pertemuan</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 100px;">Tanggal</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 115px;">Waktu</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; text-align: left;">Ikhtisar Materi Kuliah</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 90px;">Jml Mhs Hadir</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 90px;">Tidak Hadir</th>
                    <th style="padding: 8px; border: 1px solid #cbd5e1; width: 110px;">TTD Dosen / Checklist</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sesis as $sesi)
                    @php
                        $hadir = $sesi->absensis->where('status', 'hadir')->count();
                        $tidakHadir = $sesi->absensis->whereIn('status', ['sakit', 'izin', 'alpa'])->count();
                        $minggu = $sesi->rpsPertemuan?->minggu;
                        $labelPertemuan = $minggu == 8 ? 'UTS (P-8)' : ($minggu == 16 ? 'UAS (P-16)' : 'P-' . ($minggu ?? $loop->iteration));
                    @endphp
                    <tr>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center; font-weight: 700; color: #0f172a;">
                            {{ $labelPertemuan }}
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center;">
                            {{ $sesi->tanggal_aktual ? $sesi->tanggal_aktual->format('d/m/Y') : '-' }}
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center; font-size: 0.78rem;">
                            {{ $sesi->label_waktu }}
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; line-height: 1.45;">
                            <div style="font-weight: 600; color: #1e293b;">{{ $sesi->materi_kuliah }}</div>
                            @if($sesi->rpsPertemuan && $sesi->rpsPertemuan->sub_cpmk)
                                <div style="font-size: 0.72rem; color: #64748b; margin-top: 2px;">{{ $sesi->rpsPertemuan->sub_cpmk }}</div>
                            @endif
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center; font-weight: 700; color: #059669;">
                            {{ $hadir }}
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center; font-weight: 700; color: {{ $tidakHadir > 0 ? '#dc2626' : '#64748b' }};">
                            {{ $tidakHadir }}
                        </td>
                        <td style="padding: 8px; border: 1px solid #cbd5e1; text-align: center;">
                            @if($sesi->is_verified)
                                <span style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.72rem; font-weight: 700; color: #059669; background: #ecfdf5; padding: 2px 8px; border-radius: 999px; border: 1px solid #a7f3d0;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Terverifikasi
                                </span>
                            @else
                                <span style="font-size: 0.75rem; color: #94a3b8;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 2rem; text-align: center; color: #94a3b8; border: 1px solid #cbd5e1;">
                            Belum ada pertemuan perkuliahan yang ditambahkan oleh dosen.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Catatan Kaki Wajib Honor Mengajar --}}
    <div style="margin-top: 1rem; padding: 0.75rem 1rem; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 6px; font-size: 0.8rem; color: #92400e; font-style: italic;">
        <strong>Catatan Kaki:</strong> Daftar ini harus diisi setiap selesai perkuliahan sebagai dasar perhitungan honor mengajar.
    </div>

    {{-- Tanda Tangan Dosen & Kaprodi --}}
    <div style="margin-top: 2rem; display: flex; justify-content: space-between; page-break-inside: avoid;">
        <div style="text-align: center; min-width: 200px;">
            <div style="font-size: 0.8rem; color: #475569; margin-bottom: 3.5rem;">
                Mengetahui,<br>
                Ketua Program Studi {{ $pengampu->mataKuliah->programStudi->nama_prodi ?? 'Teknik Informatika' }}
            </div>
            <div style="font-weight: 700; color: #0f172a; text-decoration: underline; font-size: 0.85rem;">
                {{ $pengampu->mataKuliah->programStudi->kaprodiDosen?->user?->name ?? 'M. Kom. Kaprodi TI, M.Kom' }}
            </div>
            <div style="font-size: 0.75rem; color: #64748b;">
                NIDN: {{ $pengampu->mataKuliah->programStudi->kaprodiDosen?->nidn ?? '0601018002' }}
            </div>
        </div>

        <div style="text-align: center; min-width: 200px;">
            <div style="font-size: 0.8rem; color: #475569; margin-bottom: 3.5rem;">
                Purworejo, {{ now()->translatedFormat('d F Y') }}<br>
                Dosen Pengampu Mata Kuliah
            </div>
            <div style="font-weight: 700; color: #0f172a; text-decoration: underline; font-size: 0.85rem;">
                {{ $pengampu->dosen->user->name ?? '-' }}
            </div>
            <div style="font-size: 0.75rem; color: #64748b;">
                NIDN: {{ $pengampu->dosen->nidn ?? '-' }}
            </div>
        </div>
    </div>

</div>

@endsection
