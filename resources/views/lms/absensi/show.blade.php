@extends('layouts.app')

@section('content')

<div class="page-header" style="margin-bottom: 1.25rem;">
    <div style="font-size: 1.35rem; font-weight: 700; color: #0f172a;">
        Presensi Perkuliahan &middot; {{ $sesi->rpsPertemuan?->minggu == 8 ? 'UTS (P-8)' : ($sesi->rpsPertemuan?->minggu == 16 ? 'UAS (P-16)' : 'Pertemuan ' . ($sesi->rpsPertemuan?->minggu ?? '1')) }}
    </div>
    <span style="font-size: 0.85rem; font-weight: 400; color: #64748b; display: block; margin-top: 0.25rem;">
        {{ $pengampu->mataKuliah->kode ?? '' }} - {{ $pengampu->mataKuliah->nama ?? '' }} &middot; Kelas {{ $pengampu->kelas ?? '-' }} &middot; {{ $sesi->tanggal_aktual ? $sesi->tanggal_aktual->format('d M Y') : '-' }} ({{ $sesi->label_waktu }})
    </span>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
    <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'presensi']) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke LMS Presensi
        </a>
        <a href="{{ route('lms.absensi.laporan-mengajar', $pengampu->id) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Cetak Laporan Mengajar
        </a>
    </div>

    @if($editable && !$mahasiswas->isEmpty())
        <form action="{{ route('lms.absensi.hadir-semua', [$pengampu->id, $sesi->id]) }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-success btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Hadirkan Semua Mahasiswa
            </button>
        </form>
    @endif
</div>

<div class="card" style="margin-bottom: 1.5rem; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
    @if($mahasiswas->isEmpty())
        <div style="padding: 2.5rem; text-align: center; color: #94a3b8;">Belum ada mahasiswa yang terdaftar di kelas ini.</div>
    @else
        <form action="{{ route('lms.absensi.store', [$pengampu->id, $sesi->id]) }}" method="POST">
            @csrf

            {{-- Detail Informasi Perkuliahan & Jurnal Mengajar --}}
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.3rem;">Waktu / Jam Kuliah</label>
                        <input type="text" name="waktu_kuliah" value="{{ old('waktu_kuliah', $sesi->waktu_kuliah ?? '08:00 - 09:40 WIB') }}" placeholder="Contoh: 08:00 - 09:40 WIB" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.3rem;">Tanggal Sesi</label>
                        <input type="text" value="{{ $sesi->tanggal_aktual ? $sesi->tanggal_aktual->format('d F Y') : '-' }}" disabled style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 8px; border: 1px solid #e2e8f0; background: #f1f5f9; font-size: 0.85rem; color: #64748b;">
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.3rem;">Ikhtisar Materi Kuliah (Untuk Laporan Mengajar / BAP)</label>
                    <textarea name="ikhtisar_materi" rows="2" style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">{{ old('ikhtisar_materi', $sesi->materi_kuliah) }}</textarea>
                </div>
            </div>

            <div class="table-container" style="overflow-x: auto;">
                <table class="data-table data-table-stack">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 130px;">NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th style="text-align: center; width: 85px; color: #059669;">Hadir</th>
                            <th style="text-align: center; width: 85px; color: #A16207;">Sakit</th>
                            <th style="text-align: center; width: 85px; color: #d97706;">Izin</th>
                            <th style="text-align: center; width: 85px; color: #dc2626;">Alpa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0]; @endphp
                        @foreach($mahasiswas as $mahasiswa)
                            @php
                                $status = $absensis->get($mahasiswa->id)?->status ?? 'hadir';
                                $total[$status]++;
                            @endphp
                            <tr>
                                <td data-label="No">{{ $loop->iteration }}</td>
                                <td data-label="NIM" style="font-weight: 600;">{{ $mahasiswa->nim }}</td>
                                <td data-label="Nama">{{ $mahasiswa->nama }}</td>
                                @foreach(['hadir', 'sakit', 'izin', 'alpa'] as $opsi)
                                    <td data-label="{{ ucfirst($opsi) }}" style="text-align: center;">
                                        <input type="radio" name="status[{{ $mahasiswa->id }}]" value="{{ $opsi }}"
                                               {{ $status === $opsi ? 'checked' : '' }}
                                               {{ $editable ? '' : 'disabled' }}
                                               style="width: 16px; height: 16px; accent-color: #FEC200; cursor: pointer;">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8fafc; font-weight: 700;">
                            <td colspan="3" style="text-align: right; color: #334155;">Jumlah Kehadiran:</td>
                            <td style="text-align: center; color: #059669;">{{ $total['hadir'] }}</td>
                            <td style="text-align: center; color: #A16207;">{{ $total['sakit'] }}</td>
                            <td style="text-align: center; color: #d97706;">{{ $total['izin'] }}</td>
                            <td style="text-align: center; color: #dc2626;">{{ $total['alpa'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($editable)
                <div style="padding: 1rem 1.5rem; text-align: right; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <div style="font-size: 0.78rem; color: #64748b; font-style: italic;">
                        Catatan Kaki: Daftar ini harus diisi setiap selesai perkuliahan sebagai dasar perhitungan honor mengajar.
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Simpan Presensi &amp; Jurnal
                    </button>
                </div>
            @endif
        </form>
    @endif
</div>

@endsection
