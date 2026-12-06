@extends('layouts.app')

@section('content')

@php
    $materiCount = $pengampu->lmsMateris()->count();
    $tugasCount = $pengampu->lmsTugas()->count();
    $mahasiswaCount = $pengampu->mahasiswas()->count();
    $sesiCount = $pengampu->lmsSesiAbsensis()->count();
@endphp

{{-- 1. Banner Gradien Identitas Kelas LMS (Identik dengan tab lain) --}}
<div style="background: linear-gradient(135deg, #0A0D40 0%, #FEC200 100%); border-radius: 16px; padding: 2rem; color: #ffffff; margin-bottom: 1.5rem; box-shadow: 0 4px 12px rgba(10, 13, 64, 0.15); position: relative; overflow: hidden;">
    <div style="position: absolute; right: -20px; bottom: -20px; opacity: 0.15; pointer-events: none;">
        <svg width="220" height="220" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
    </div>
    <div style="position: relative; z-index: 1;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; flex-wrap: wrap;">
            <span style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(4px); padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">
                {{ $pengampu->mataKuliah->kode ?? 'MK' }} &middot; Kelas {{ $pengampu->kelas ?? '-' }}
            </span>
            @if(Auth::user()->isAdmin())
                <span style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(4px); padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 0.35rem;">Akses Penuh (Admin)</span>
            @endif
            <span style="font-size: 0.8rem; opacity: 0.9;">{{ $pengampu->label_semester }} {{ $pengampu->tahunAkademik?->tahun ? '· TA ' . $pengampu->tahunAkademik->tahun : '' }}</span>
        </div>
        <h1 style="font-size: 1.75rem; font-weight: 700; margin: 0 0 0.5rem; line-height: 1.2;">
            {{ $pengampu->mataKuliah->nama ?? 'Nama Mata Kuliah' }}
        </h1>
        <p style="margin: 0; font-size: 0.9rem; opacity: 0.9; display: flex; align-items: center; gap: 0.5rem;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            {{ $pengampu->dosen?->user?->name ?? 'Dosen Pengampu' }}
        </p>
    </div>
</div>

{{-- 2. Bilah Tab Navigasi LMS (Edge-to-edge, Rata Kanan-Kiri, Portofolio Aktif) --}}
<div class="lms-tab-bar">
    <div class="lms-tab-scroll-track">
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'forum']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            Forum
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'materi']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            Materi
            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $materiCount }}</span>
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'tugas']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
            Tugas
            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $tugasCount }}</span>
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'orang']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            Mahasiswa
            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $mahasiswaCount }}</span>
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'presensi']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            Presensi
            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $sesiCount }}</span>
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'laporan_mengajar']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            Laporan Mengajar
            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $sesiCount }}</span>
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'rekap_nilai']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            Rekap Nilai
        </a>
        <a href="{{ route('lms.show', [$pengampu->id, 'tab' => 'assessment_obe']) }}" class="lms-tab-btn inactive">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            Assessment CPMK
        </a>
        <a href="{{ route('lms.portofolio.show', $pengampu->id) }}" class="lms-tab-btn active">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            Portofolio MK
        </a>
    </div>
</div>

<div class="lms-tab-action-row" style="display: flex; gap: 0.5rem; align-items: center; margin-bottom: 1rem;">
    <a href="{{ route('lms.portofolio.index') }}" class="btn-lms-back" title="Kembali ke Daftar Portofolio">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        <span>Kembali ke Daftar Portofolio</span>
    </a>
    <a href="{{ route('lms.show', $pengampu->id) }}" class="btn-lms-back" title="Buka Ruang Kelas LMS">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        <span>Ruang Kelas LMS</span>
    </a>
</div>

{{-- 3. Header Ringkasan Portofolio & Tombol Aksi --}}
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1.5rem 1.75rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.25rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.65rem; margin-bottom: 0.4rem; flex-wrap: wrap;">
            <h2 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.01em;">Portofolio Mata Kuliah OBE</h2>
            <span style="font-size: 0.74rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; {{ $portfolio->status === 'disahkan' ? 'background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;' : 'background: #fffbeb; color: #b45309; border: 1px solid #fef3c7;' }}">
                {{ $portfolio->status === 'disahkan' ? 'Disahkan' : ($portfolio->status === 'lengkap' ? 'Menunggu Pengesahan' : 'Draf Portofolio') }}
            </span>
        </div>
        <p style="font-size: 0.86rem; color: #64748b; margin: 0; line-height: 1.6;">
            Laporan siklus lengkap evaluasi pembelajaran berbasis luaran (Outcome-Based Education) standar akreditasi POLSA.
        </p>
    </div>

    <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap;">
        @if($isOwnerOrAdmin || $isKaprodiOrAdmin)
            <button type="button" @click="$refs.modalSettings.showModal()" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.45rem 0.85rem; font-size: 0.8rem; border-radius: 8px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                Standar Ambang &amp; Target
            </button>
        @endif
        <a href="{{ route('lms.portofolio.cetak', $pengampu->id) }}" target="_blank" rel="opener" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.45rem 0.95rem; font-size: 0.8rem; border-radius: 8px;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            Cetak PDF Resmi
        </a>
    </div>
</div>

{{-- 4. Sub-Tab 4 Fase (Pill Button Style) --}}
<div x-data="{ fase: 'fase1' }">
    <div style="display: flex; justify-content: flex-start; margin-bottom: 2.25rem;">
        <div class="pill-tab-group">
            <button type="button" @click="fase = 'fase1'" 
                class="pill-tab-btn"
                :class="fase === 'fase1' ? 'active' : ''">
                <span class="pill-badge">Fase 1</span>
                <span>Persiapan Dokumen</span>
            </button>
            <button type="button" @click="fase = 'fase2'" 
                class="pill-tab-btn"
                :class="fase === 'fase2' ? 'active' : ''">
                <span class="pill-badge">Fase 2</span>
                <span>Pengumpulan &amp; Nilai CPMK</span>
            </button>
            <button type="button" @click="fase = 'fase3'" 
                class="pill-tab-btn"
                :class="fase === 'fase3' ? 'active' : ''">
                <span class="pill-badge">Fase 3</span>
                <span>Analisis Ketercapaian</span>
            </button>
            <button type="button" @click="fase = 'fase4'" 
                class="pill-tab-btn"
                :class="fase === 'fase4' ? 'active' : ''">
                <span class="pill-badge">Fase 4</span>
                <span>CQI &amp; Pengesahan</span>
            </button>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- FASE 1: PERSIAPAN DOKUMEN                                                --}}
    {{-- ========================================================================= --}}
    <div x-show="fase === 'fase1'" style="display: flex; flex-direction: column; gap: 2.25rem;">
        
        {{-- Langkah 1: Halaman Muka Identitas Dokumen --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem; flex-wrap: wrap; gap: 0.75rem;">
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 1: Halaman Muka Identitas Dokumen</h3>
                    <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Identitas mata kuliah, dosen, institusi, dan penetapan standar kelulusan.</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem 2rem; font-size: 0.86rem; background: #f8fafc; padding: 1.5rem 1.75rem; border-radius: 10px; border: 1px solid #e2e8f0; line-height: 1.6;">
                <div><span style="color: #64748b;">Institusi:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['institusi'] }}</strong></div>
                <div><span style="color: #64748b;">Program Studi:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['program_studi'] }} ({{ $identitas['jenjang'] }})</strong></div>
                <div><span style="color: #64748b;">Mata Kuliah:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['kode_mk'] }} - {{ $identitas['nama_mk'] }} ({{ $identitas['sks'] }} SKS)</strong></div>
                <div><span style="color: #64748b;">Semester / Kelas:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['semester_label'] }} / Kelas {{ $identitas['kelas'] }}</strong></div>
                <div><span style="color: #64748b;">Tahun Akademik:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['tahun_akademik'] }} ({{ $identitas['semester_akademik'] }})</strong></div>
                <div><span style="color: #64748b;">Dosen Pengampu:</span> <strong style="color: #0f172a; display: block; margin-top: 0.15rem;">{{ $identitas['dosen_nama'] }} (NIDN: {{ $identitas['dosen_nidn'] }})</strong></div>
                <div><span style="color: #64748b;">Ambang Batas Nilai CPMK:</span> <strong style="color: #059669; background: #ecfdf5; padding: 3px 8px; border-radius: 6px; border: 1px solid #a7f3d0; display: inline-block; margin-top: 0.2rem;">&ge; {{ $identitas['ambang_nilai'] }}</strong></div>
                <div><span style="color: #64748b;">Target Ketercapaian Kelas:</span> <strong style="color: #0284c7; background: #f0f9ff; padding: 3px 8px; border-radius: 6px; border: 1px solid #bae6fd; display: inline-block; margin-top: 0.2rem;">&ge; {{ $identitas['target_persen'] }}% Mahasiswa</strong></div>
            </div>
        </div>

        {{-- Langkah 2: Bagian A Capaian Pembelajaran (CPL & CPMK) --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 2 (Bagian A): Capaian Pembelajaran (CPL &amp; CPMK)</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Daftar CPL yang dibebankan, rincian CPMK, taksonomi Bloom, alokasi pertemuan RPS, serta pemetaan relasi.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.75rem;">
                {{-- Daftar CPL --}}
                <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.35rem; background: #f8fafc;">
                    <div style="font-size: 0.88rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.4rem;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #0284c7;"></span>
                        1. CPL yang Dibebankan pada Mata Kuliah
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($cpl_list as $cpl)
                            <div style="background: #ffffff; padding: 0.85rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.83rem;">
                                <strong style="color: #0284c7; font-size: 0.85rem;">{{ $cpl->kode_cpl }}</strong>
                                <p style="margin: 0.3rem 0 0; color: #475569; line-height: 1.5;">{{ $cpl->deskripsi }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Penjabaran CPMK & Relasi ke CPL --}}
                <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 1.35rem; background: #f8fafc;">
                    <div style="font-size: 0.88rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.4rem;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #059669;"></span>
                        2. Penjabaran CPMK &amp; Pemetaan Relasi
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($cpmk_list as $cpmk)
                            @php
                                $map = $mapping->firstWhere('cpmk_id', $cpmk->id);
                            @endphp
                            <div style="background: #ffffff; padding: 0.85rem 1rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.83rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem; flex-wrap: wrap; gap: 0.4rem;">
                                    <strong style="color: #059669; font-size: 0.85rem;">{{ $cpmk->kode_cpmk }}</strong>
                                    <div style="display: flex; gap: 0.4rem; align-items: center;">
                                        <span style="font-size: 0.72rem; color: #b45309; background: #fffbeb; padding: 2px 7px; border-radius: 4px; border: 1px solid #fef3c7;">{{ $cpmk->level_bloom }}</span>
                                        <span style="font-size: 0.72rem; color: #4338ca; background: #eef2ff; padding: 2px 7px; border-radius: 4px; border: 1px solid #c7d2fe;">&rarr; {{ $map?->kode_cpl ?? 'CPL-01' }}</span>
                                    </div>
                                </div>
                                <p style="margin: 0 0 0.4rem; color: #475569; line-height: 1.5;">{{ $cpmk->deskripsi }}</p>
                                <div style="font-size: 0.74rem; color: #94a3b8;">Alokasi: {{ $cpmk->pertemuan }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Langkah 3: Bagian B Rencana Asesmen & Bobot Penilaian --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 3 (Bagian B): Rencana Asesmen &amp; Bobot Penilaian</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Komponen evaluasi pembelajaran yang dibebankan serta distribusi bobot per CPMK.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.75rem;">
                <div class="table-container" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #ffffff;">
                    <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                        <thead>
                            <tr style="background: #f1f5f9; color: #1e293b;">
                                <th style="padding: 0.8rem 1rem;">Komponen Asesmen</th>
                                <th style="padding: 0.8rem 1rem; text-align: right; width: 120px;">Bobot (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bobot_komponen as $komp => $persen)
                                @if($persen > 0)
                                    <tr>
                                        <td style="padding: 0.75rem 1rem; font-weight: 600; color: #1e293b;">{{ ucfirst($komp) }}</td>
                                        <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 700; color: #0f172a;">{{ number_format($persen, 1) }}%</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background: #f8fafc; font-weight: 700;">
                                <td style="padding: 0.8rem 1rem;">Total Bobot Komponen</td>
                                <td style="padding: 0.8rem 1rem; text-align: right; color: #059669;">100.0%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="table-container" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #ffffff;">
                    <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                        <thead>
                            <tr style="background: #f1f5f9; color: #1e293b;">
                                <th style="padding: 0.8rem 1rem;">Distribusi CPMK</th>
                                <th style="padding: 0.8rem 1rem; text-align: right; width: 130px;">Bobot CPMK (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cpmk_list as $cpmk)
                                <tr>
                                    <td style="padding: 0.75rem 1rem; font-weight: 600; color: #1e293b;">{{ $cpmk->kode_cpmk }}</td>
                                    <td style="padding: 0.75rem 1rem; text-align: right; font-weight: 700; color: #0f172a;">{{ number_format($distribusi_cpmk[$cpmk->id] ?? 0, 1) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background: #f8fafc; font-weight: 700;">
                                <td style="padding: 0.8rem 1rem;">Total Distribusi CPMK</td>
                                <td style="padding: 0.8rem 1rem; text-align: right; color: #059669;">{{ number_format(array_sum($distribusi_cpmk), 1) }}%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================================= --}}
    {{-- FASE 2: PENGUMPULAN & PERHITUNGAN DATA                                   --}}
    {{-- ========================================================================= --}}
    <div x-show="fase === 'fase2'" style="display: flex; flex-direction: column; gap: 2.25rem;">
        
        {{-- Langkah 4: Bagian C Nilai CPMK per Mahasiswa --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.85rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 4 (Bagian C): Nilai CPMK per Mahasiswa</h3>
                    <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">
                        Sel berlatar merah menandakan capaian di bawah ambang batas (&lt; {{ $identitas['ambang_nilai'] }}).
                    </p>
                </div>
                <div style="display: flex; gap: 1rem; font-size: 0.78rem; align-items: center; flex-wrap: wrap;">
                    <span style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <span style="width: 14px; height: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 4px;"></span>
                        &ge; {{ $identitas['ambang_nilai'] }} (Lulus Ambang)
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <span style="width: 14px; height: 14px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 4px;"></span>
                        &lt; {{ $identitas['ambang_nilai'] }} (Di Bawah Ambang)
                    </span>
                </div>
            </div>

            <div class="table-container" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow-x: auto; max-height: 520px;">
                <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.83rem;">
                    <thead>
                        <tr style="background: #f1f5f9; color: #1e293b; position: sticky; top: 0; z-index: 10;">
                            <th style="padding: 0.75rem 1rem; width: 45px; text-align: center;">No</th>
                            <th style="padding: 0.75rem 1rem; width: 120px;">NIM</th>
                            <th style="padding: 0.75rem 1rem;">Nama Mahasiswa</th>
                            @foreach($cpmk_list as $cpmk)
                                <th style="padding: 0.75rem 1rem; text-align: center; width: 120px;">{{ $cpmk->kode_cpmk }}</th>
                            @endforeach
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 100px; background: #e2e8f0;">Nilai Akhir</th>
                            <th style="padding: 0.75rem 1rem; text-align: center; width: 65px; background: #e2e8f0;">NA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilai_mahasiswa as $row)
                            <tr>
                                <td style="padding: 0.65rem 1rem; text-align: center;">{{ $loop->iteration }}</td>
                                <td style="padding: 0.65rem 1rem; font-weight: 600; color: #0f172a;">{{ $row->nim }}</td>
                                <td style="padding: 0.65rem 1rem;">{{ $row->nama }}</td>
                                @foreach($cpmk_list as $cpmk)
                                    @php
                                        $skor = $row->cpmk_scores[$cpmk->id]['skor'] ?? 0;
                                        $isGagal = $row->cpmk_scores[$cpmk->id]['is_below_ambang'] ?? false;
                                    @endphp
                                    <td style="padding: 0.65rem 1rem; text-align: center; font-weight: 700; {{ $isGagal ? 'background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;' : 'color: #059669;' }}">
                                        {{ number_format($skor, 2) }}
                                    </td>
                                @endforeach
                                <td style="padding: 0.65rem 1rem; text-align: center; font-weight: 700; background: #f8fafc; color: #0f172a;">
                                    {{ number_format($row->nilai_akhir, 2) }}
                                </td>
                                <td style="padding: 0.65rem 1rem; text-align: center; font-weight: 700; background: #f8fafc;">
                                    <span style="display: inline-block; padding: 2px 7px; border-radius: 4px; font-size: 0.76rem; border: 1px solid #cbd5e1;">
                                        {{ $row->nilai_huruf }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 5 + $cpmk_list->count() }}" style="text-align: center; padding: 2.5rem; color: #94a3b8;">
                                    Belum ada mahasiswa yang terdaftar di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Langkah 5: Bagian I Cara Perhitungan (Metodologi) --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 5 (Bagian I): Cara Perhitungan (Metodologi)</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Formula matematika standar yang digunakan dalam penentuan capaian pembelajaran lulusan.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; font-size: 0.84rem;">
                <div style="padding: 1.25rem 1.35rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">1. Rumus Nilai CPMK Mahasiswa</div>
                    <code style="display: block; background: #ffffff; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid #cbd5e1; color: #0f172a; margin-bottom: 0.5rem; font-size: 0.82rem;">
                        Nilai CPMK = &Sigma;(Nilai Komponen &times; Bobot) &divide; &Sigma;Bobot
                    </code>
                    <p style="color: #64748b; margin: 0; font-size: 0.8rem; line-height: 1.5;">Dihitung dari seluruh instrumen penugasan dan ujian yang dibebankan pada CPMK terkait.</p>
                </div>

                <div style="padding: 1.25rem 1.35rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">2. Rumus Nilai Akhir Mata Kuliah</div>
                    <code style="display: block; background: #ffffff; padding: 0.65rem 0.85rem; border-radius: 6px; border: 1px solid #cbd5e1; color: #0f172a; margin-bottom: 0.5rem; font-size: 0.82rem;">
                        Nilai Akhir = &Sigma;(Nilai Komponen &times; Bobot Total) &divide; 100
                    </code>
                    <p style="color: #64748b; margin: 0; font-size: 0.8rem; line-height: 1.5;">Agregasi terbobot dari seluruh komponen penilaian yang tertuang di RPS.</p>
                </div>

                <div style="padding: 1.25rem 1.35rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">3. Aturan Standar Perhitungan</div>
                    <ul style="margin: 0; padding-left: 1.1rem; color: #475569; font-size: 0.8rem; line-height: 1.6;">
                        <li><strong>Pembulatan:</strong> 2 digit desimal untuk nilai skor, 1 digit desimal untuk persentase capaian.</li>
                        <li><strong>Nilai Kosong:</strong> Tugas/ujian yang tidak dikerjakan mahasiswa bernilai 0.</li>
                        <li><strong>Ketercapaian:</strong> Status Tercapai bila persentase kelulusan kelas &ge; {{ $identitas['target_persen'] }}%.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================================= --}}
    {{-- FASE 3: ANALISIS KETERCAPAIAN                                            --}}
    {{-- ========================================================================= --}}
    <div x-show="fase === 'fase3'" style="display: flex; flex-direction: column; gap: 2.25rem;">
        
        {{-- Langkah 6: Bagian D Ketercapaian CPMK --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 6 (Bagian D): Ketercapaian CPMK</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">
                    Target kelulusan kelas adalah &ge; {{ $identitas['target_persen'] }}% mahasiswa mencapai nilai ambang (&ge; {{ $identitas['ambang_nilai'] }}).
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.35rem;">
                @foreach($ketercapaian_cpmk as $kc)
                    <div style="padding: 1.35rem; border-radius: 12px; border: 1px solid {{ $kc->is_tercapai ? '#a7f3d0' : '#fecaca' }}; background: {{ $kc->is_tercapai ? '#f0fdf4' : '#fef2f2' }}; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem;">
                                <strong style="font-size: 1rem; color: #0f172a;">{{ $kc->kode_cpmk }}</strong>
                                <span style="font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; {{ $kc->is_tercapai ? 'background: #dcfce7; color: #15803d; border: 1px solid #86efac;' : 'background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;' }}">
                                    {{ $kc->status }}
                                </span>
                            </div>
                            <div style="font-size: 1.6rem; font-weight: 800; color: {{ $kc->is_tercapai ? '#15803d' : '#b91c1c' }}; margin-bottom: 0.35rem;">
                                {{ number_format($kc->persen, 1) }}%
                            </div>
                            <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 1rem; line-height: 1.45;">
                                {{ $kc->lulus_count }} dari {{ $kc->total_mhs }} mahasiswa lulus ambang &middot; Rerata: {{ number_format($kc->rata_rata, 2) }}
                            </div>
                        </div>
                        {{-- Progress Bar --}}
                        <div style="width: 100%; height: 7px; background: rgba(0,0,0,0.06); border-radius: 999px; overflow: hidden;">
                            <div style="width: {{ min(100, $kc->persen) }}%; height: 100%; background: {{ $kc->is_tercapai ? '#059669' : '#dc2626' }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Langkah 7: Bagian E Ketercapaian CPL --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 7 (Bagian E): Ketercapaian CPL</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Setiap CPL diukur lewat ketercapaian CPMK yang menopangnya (relasi matrik pembelajaran).</p>
            </div>

            <div class="table-container" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #ffffff;">
                <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                    <thead>
                        <tr style="background: #f1f5f9; color: #1e293b;">
                            <th style="padding: 0.8rem 1rem; width: 120px;">Kode CPL</th>
                            <th style="padding: 0.8rem 1rem;">Deskripsi Capaian Pembelajaran Lulusan</th>
                            <th style="padding: 0.8rem 1rem; width: 170px;">CPMK Penopang</th>
                            <th style="padding: 0.8rem 1rem; text-align: center; width: 120px;">Capaian (%)</th>
                            <th style="padding: 0.8rem 1rem; text-align: center; width: 140px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ketercapaian_cpl as $cpl)
                            <tr>
                                <td style="padding: 0.75rem 1rem; font-weight: 700; color: #0284c7;">{{ $cpl->kode_cpl }}</td>
                                <td style="padding: 0.75rem 1rem; color: #334155; line-height: 1.5;">{{ $cpl->deskripsi }}</td>
                                <td style="padding: 0.75rem 1rem; font-size: 0.8rem; color: #64748b;">{{ $cpl->related_cpmk }}</td>
                                <td style="padding: 0.75rem 1rem; text-align: center; font-weight: 700; font-size: 1rem; color: {{ $cpl->is_tercapai ? '#059669' : '#dc2626' }};">
                                    {{ number_format($cpl->persen, 1) }}%
                                </td>
                                <td style="padding: 0.75rem 1rem; text-align: center;">
                                    <span style="font-size: 0.74rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; {{ $cpl->is_tercapai ? 'background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;' : 'background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;' }}">
                                        {{ $cpl->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Langkah 8: Bagian F Mahasiswa di Bawah Ambang --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 8 (Bagian F): Mahasiswa di Bawah Ambang</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">
                    Sebanyak <strong>{{ $mahasiswa_remedial->count() }}</strong> mahasiswa teridentifikasi memerlukan pendampingan akademik atau remedial.
                </p>
            </div>

            <div class="table-container" style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; background: #ffffff;">
                <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.84rem;">
                    <thead>
                        <tr style="background: #f1f5f9; color: #1e293b;">
                            <th style="padding: 0.8rem 1rem; width: 45px; text-align: center;">No</th>
                            <th style="padding: 0.8rem 1rem; width: 120px;">NIM</th>
                            <th style="padding: 0.8rem 1rem;">Nama Mahasiswa</th>
                            <th style="padding: 0.8rem 1rem; width: 120px; text-align: center;">Nilai Akhir</th>
                            <th style="padding: 0.8rem 1rem;">CPMK Belum Capai Ambang (&lt; {{ $identitas['ambang_nilai'] }})</th>
                            <th style="padding: 0.8rem 1rem; width: 170px; text-align: center;">Rekomendasi Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa_remedial as $mRem)
                            <tr>
                                <td style="padding: 0.75rem 1rem; text-align: center;">{{ $loop->iteration }}</td>
                                <td style="padding: 0.75rem 1rem; font-weight: 600; color: #0f172a;">{{ $mRem->nim }}</td>
                                <td style="padding: 0.75rem 1rem; font-weight: 600;">{{ $mRem->nama }}</td>
                                <td style="padding: 0.75rem 1rem; text-align: center; font-weight: 700; color: #0f172a;">{{ number_format($mRem->nilai_akhir, 2) }}</td>
                                <td style="padding: 0.75rem 1rem;">
                                    <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                                        @foreach($mRem->gagal_cpmk as $gc)
                                            @php
                                                $cpmkObj = $cpmk_list->firstWhere('id', $gc['cpmk_id']);
                                            @endphp
                                            <span style="font-size: 0.74rem; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 6px; font-weight: 600;">
                                                {{ $cpmkObj?->kode_cpmk ?? 'CPMK' }}: {{ number_format($gc['skor'], 1) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td style="padding: 0.75rem 1rem; text-align: center;">
                                    <span style="font-size: 0.74rem; color: #b45309; background: #fffbeb; border: 1px solid #fef3c7; padding: 3px 9px; border-radius: 999px; font-weight: 600;">
                                        Perlu Pendampingan
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 2rem; color: #059669; font-weight: 600;">
                                    Seluruh mahasiswa berhasil mencapai nilai di atas ambang batas (&ge; {{ $identitas['ambang_nilai'] }}).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Langkah 9: Bagian G Narasi Analisis Ketercapaian --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 9 (Bagian G): Narasi Analisis Ketercapaian</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Ringkasan naratif hasil evaluasi ketercapaian capaian pembelajaran mata kuliah.</p>
            </div>

            <div style="padding: 1.35rem 1.5rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.88rem; color: #334155; line-height: 1.7; white-space: pre-line;">
                {{ $narasi_otomatis }}
            </div>
        </div>

    </div>

    {{-- ========================================================================= --}}
    {{-- FASE 4: TINDAK LANJUT & PENGESAHAN                                      --}}
    {{-- ========================================================================= --}}
    <div x-show="fase === 'fase4'" style="display: flex; flex-direction: column; gap: 2.25rem;">
        
        {{-- Langkah 10: Bagian H Rencana Perbaikan Pembelajaran (CQI) --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 10 (Bagian H): Rencana Perbaikan Pembelajaran (CQI)</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">
                    Rencana tindakan Continuous Quality Improvement (CQI) untuk peningkatan mutu perkuliahan semester mendatang.
                </p>
            </div>

            @if($isOwnerOrAdmin || $isKaprodiOrAdmin)
                <form action="{{ route('lms.portofolio.cqi', $pengampu->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <div style="margin-bottom: 1.35rem;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 0.45rem;">
                            Rencana Aksi Perbaikan Pembelajaran (Fokus CPMK, Strategi Pembelajaran, &amp; Rubrik):
                        </label>
                        <textarea name="rencana_perbaikan" rows="5" style="width: 100%; padding: 0.85rem 1rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.86rem; color: #0f172a; outline: none; line-height: 1.6;">{{ old('rencana_perbaikan', $rencana_perbaikan) }}</textarea>
                    </div>

                    <div style="margin-bottom: 1.35rem;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 0.45rem;">
                            Penyesuaian Narasi Analisis Ketercapaian (Opsional):
                        </label>
                        <textarea name="narasi_analisis" rows="3" style="width: 100%; padding: 0.85rem 1rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.86rem; color: #0f172a; outline: none; line-height: 1.6;">{{ old('narasi_analisis', $narasi_otomatis) }}</textarea>
                    </div>

                    <div style="text-align: right; margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.5rem 1.1rem; border-radius: 8px; font-weight: 600;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Simpan Rencana Perbaikan (CQI)
                        </button>
                    </div>
                </form>
            @else
                <div style="padding: 1.35rem 1.5rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.88rem; color: #334155; line-height: 1.7; white-space: pre-line;">
                    {{ $rencana_perbaikan }}
                </div>
            @endif
        </div>

        {{-- Langkah 11: Lembar Pengesahan Tanda Tangan & Tanggal Dokumen --}}
        <div style="background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 1.75rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 0.35rem;">Langkah 11: Pengesahan Dokumen Portofolio</h3>
                <p style="font-size: 0.84rem; color: #64748b; margin: 0; line-height: 1.55;">Verifikasi dan pengesahan digital portofolio mata kuliah oleh Dosen Pengampu dan Ketua Program Studi.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
                
                {{-- Pengesahan Dosen Pengampu --}}
                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.75rem 1.5rem; text-align: center; background: #f8fafc; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="font-size: 0.86rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Dosen Pengampu Mata Kuliah</div>
                        <div style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-bottom: 1.25rem;">{{ $identitas['dosen_nama'] }}</div>
                        
                        <div style="min-height: 80px; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            @if($portfolio->isSignedDosen())
                                <span style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.82rem; font-weight: 700; color: #059669; background: #ecfdf5; padding: 5px 12px; border-radius: 999px; border: 1px solid #a7f3d0;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Ditandatangani Digital
                                </span>
                                <div style="font-size: 0.74rem; color: #64748b; margin-top: 0.45rem;">
                                    {{ $portfolio->signed_dosen_at ? $portfolio->signed_dosen_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                </div>
                            @else
                                <span style="font-size: 0.82rem; color: #94a3b8; font-style: italic;">Belum ditandatangani</span>
                            @endif
                        </div>
                    </div>

                    @if($isOwnerOrAdmin)
                        <form action="{{ route('lms.portofolio.ttd', $pengampu->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="type" value="dosen">
                            <button type="submit" class="btn btn-sm {{ $portfolio->isSignedDosen() ? 'btn-secondary' : 'btn-primary' }}" style="font-size: 0.8rem; padding: 0.45rem 1rem; border-radius: 8px;">
                                {{ $portfolio->isSignedDosen() ? 'Batalkan Tanda Tangan' : 'Tanda Tangani Dokumen' }}
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Pengesahan Ketua Program Studi --}}
                <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.75rem 1.5rem; text-align: center; background: #f8fafc; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="font-size: 0.86rem; font-weight: 700; color: #475569; margin-bottom: 0.35rem;">Ketua Program Studi {{ $identitas['program_studi'] }}</div>
                        <div style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-bottom: 1.25rem;">{{ $identitas['kaprodi_nama'] }}</div>
                        
                        <div style="min-height: 80px; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            @if($portfolio->isSignedKaprodi())
                                <span style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.82rem; font-weight: 700; color: #059669; background: #ecfdf5; padding: 5px 12px; border-radius: 999px; border: 1px solid #a7f3d0;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Disahkan Kaprodi
                                </span>
                                <div style="font-size: 0.74rem; color: #64748b; margin-top: 0.45rem;">
                                    {{ $portfolio->signed_kaprodi_at ? $portfolio->signed_kaprodi_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                </div>
                            @else
                                <span style="font-size: 0.82rem; color: #94a3b8; font-style: italic;">Belum disahkan Kaprodi</span>
                            @endif
                        </div>
                    </div>

                    @if($isKaprodiOrAdmin)
                        <form action="{{ route('lms.portofolio.ttd', $pengampu->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="type" value="kaprodi">
                            <button type="submit" class="btn btn-sm {{ $portfolio->isSignedKaprodi() ? 'btn-secondary' : 'btn-primary' }}" style="font-size: 0.8rem; padding: 0.45rem 1rem; border-radius: 8px;">
                                {{ $portfolio->isSignedKaprodi() ? 'Batalkan Pengesahan' : 'Sahkan Portofolio MK' }}
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        </div>

    </div>
</div>

{{-- Modal Pengaturan Ambang & Target --}}
<dialog x-ref="modalSettings" style="background: transparent; border: none; padding: 0; max-width: 480px; width: 100%;">
    <div style="background: #ffffff; border-radius: 14px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: #0f172a;">Pengaturan Ambang &amp; Target Kelas</h3>
            <button type="button" @click="$refs.modalSettings.close()" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;">&times;</button>
        </div>
        <form action="{{ route('lms.portofolio.settings', $pengampu->id) }}" method="POST" style="padding: 1.5rem; margin: 0;">
            @csrf
            <div style="margin-bottom: 1.1rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                    Ambang Batas Nilai Kelulusan CPMK (Skala 0 - 100) <span style="color: #dc2626;">*</span>
                </label>
                <input type="number" name="ambang_nilai" value="{{ old('ambang_nilai', $portfolio->ambang_nilai) }}" min="0" max="100" step="0.5" required style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">Standar institusi: Nilai minimal 70.00 untuk mencapai kompetensi CPMK.</div>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                    Target Ketercapaian Kelas (%) <span style="color: #dc2626;">*</span>
                </label>
                <input type="number" name="target_persen" value="{{ old('target_persen', $portfolio->target_persen) }}" min="0" max="100" step="0.5" required style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">Standar mutu kelas: Minimal 75.0% mahasiswa memenuhi ambang kelulusan.</div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
                <button type="button" @click="$refs.modalSettings.close()" class="btn btn-secondary btn-sm">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Standar</button>
            </div>
        </form>
    </div>
</dialog>

@endsection
