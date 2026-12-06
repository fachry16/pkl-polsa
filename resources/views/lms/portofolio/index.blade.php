@extends('layouts.app')

@section('content')

<div class="page-header">Portofolio Mata Kuliah OBE</div>

@if($tahunAkademik)
    <p class="page-subtitle">Tahun Akademik: {{ $tahunAkademik->tahun }} {{ ucfirst($tahunAkademik->semester) }} &middot; Evaluasi Siklus Luaran Pembelajaran (OBE)</p>
@endif

@if($pengampus->count())
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
        @foreach($pengampus as $pengampu)
            @php
                $portfolio = $pengampu->portfolio;
                $status = $portfolio?->status ?? 'draf';
            @endphp
            <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; transition: all 0.2s;"
                 onmouseover="this.style.borderColor='#A7F3D0';this.style.boxShadow='0 4px 16px rgba(16,185,129,0.08)';"
                 onmouseout="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                
                {{-- Bagian Atas: Identitas Mata Kuliah & Kelas --}}
                <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #DCFCE7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-weight: 600; font-size: 0.95rem; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $pengampu->mataKuliah->kode ?? '' }} - {{ $pengampu->mataKuliah->nama ?? '-' }}
                        </div>
                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.15rem;">
                            {{ $pengampu->label_semester }} &middot; Kelas {{ $pengampu->kelas ?? '-' }}
                        </div>
                        <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.2rem;">
                            {{ $pengampu->dosen?->user?->name ?? '-' }}
                        </div>
                    </div>
                </div>

                {{-- Bagian Tengah: Status Portofolio & Standar Ambang --}}
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; margin-top: 0.75rem; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                    <div>
                        @if($status === 'disahkan')
                            <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 999px;">
                                Disahkan
                            </span>
                        @elseif($status === 'lengkap')
                            <span style="background: #fffbeb; color: #b45309; border: 1px solid #fef3c7; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 999px;">
                                Menunggu Pengesahan
                            </span>
                        @else
                            <span style="background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 999px;">
                                Draf Portofolio
                            </span>
                        @endif
                    </div>
                    <div style="font-size: 0.75rem; color: #64748b; text-align: right;">
                        <span>Ambang: <strong>{{ $portfolio->ambang_nilai ?? 65 }}</strong></span> &middot; 
                        <span>Target: <strong>{{ $portfolio->target_persen ?? 75 }}%</strong></span>
                    </div>
                </div>

                {{-- Bagian Bawah: Tombol Navigasi --}}
                <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
                    <a href="{{ route('lms.portofolio.show', $pengampu->id) }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        Buka Portofolio
                    </a>
                    <a href="{{ route('lms.show', $pengampu->id) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        Kelas LMS
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; text-align: center; padding: 3rem;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
        </svg>
        <p style="color: #94a3b8; font-size: 0.95rem; margin: 0;">Belum ada portofolio mata kuliah yang tersedia pada semester ini.</p>
    </div>
@endif

@endsection
