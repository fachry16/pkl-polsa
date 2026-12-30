@extends('layouts.app')

@section('content')

<div style="background: linear-gradient(135deg, #0A0D40 0%, #FEC200 100%); border-radius: 16px; padding: 2rem; color: #ffffff; margin-bottom: 1.5rem; box-shadow: 0 4px 12px rgba(10, 13, 64, 0.15); position: relative; overflow: hidden;">
    <div style="position: absolute; right: -20px; bottom: -20px; opacity: 0.15; pointer-events: none;">
        <svg width="220" height="220" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
    </div>
    <div style="position: relative; z-index: 1;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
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

{{-- Navigation Tabs (Google Classroom Style) --}}
<div x-data="{ 
    tab: '{{ in_array(request('tab'), ['materi', 'tugas', 'orang', 'presensi', 'laporan_mengajar', 'rekap_nilai', 'assessment_obe']) ? request('tab') : (request('tab') === 'tugas_kelas' ? 'materi' : request('tab', 'forum')) }}',
    showModalTambahPertemuan: false,
    selectedRpsId: '',
    ikhtisarMateri: '',
    tanggalPertemuan: '{{ now()->toDateString() }}',
    waktuPertemuan: '08:00 - 09:40 WIB',
    showModalEditForum: false,
    editForumAction: '',
    editForumPesan: '',
    editForumHasFile: false,
    editForumFileName: '',
    editForumFileUrl: '',
    bukaModalEditForum(action, pesan, hasFile, fileName, fileUrl) {
        this.editForumAction = action;
        this.editForumPesan = pesan;
        this.editForumHasFile = hasFile;
        this.editForumFileName = fileName;
        this.editForumFileUrl = fileUrl;
        this.showModalEditForum = true;
    },
    showModalTambahMateri: false,
    copyLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            alert('Link berhasil disalin ke clipboard!');
        });
    }
}">
    @php
        $drafTugasCount = $pengampu->lmsTugas->where('is_active', false)->count();
    @endphp

    <div class="lms-tab-bar">
        <div class="lms-tab-scroll-track">
            <button type="button" @click="tab = 'forum'; history.replaceState(null, null, '?tab=forum')" 
                class="lms-tab-btn"
                :class="tab === 'forum' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Forum
            </button>

            <button type="button" @click="tab = 'materi'; history.replaceState(null, null, '?tab=materi')" 
                class="lms-tab-btn"
                :class="tab === 'materi' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                Materi
                <span :style="tab === 'materi' ? 'background: rgba(255,255,255,0.25); color: #ffffff;' : 'background: #f1f5f9; color: #475569;'" style="font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $materiCount }}</span>
            </button>

            <button type="button" @click="tab = 'tugas'; history.replaceState(null, null, '?tab=tugas')" 
                class="lms-tab-btn"
                :class="tab === 'tugas' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                Tugas
                <span :style="tab === 'tugas' ? 'background: rgba(255,255,255,0.25); color: #ffffff;' : 'background: #f1f5f9; color: #475569;'" style="font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $tugasCount }}</span>
                @if($drafTugasCount > 0)
                    <span style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-size: 0.65rem; font-weight: 600; padding: 1px 5px; border-radius: 999px;">{{ $drafTugasCount }} Draf</span>
                @endif
            </button>

            <button type="button" @click="tab = 'orang'; history.replaceState(null, null, '?tab=orang')" 
                class="lms-tab-btn"
                :class="tab === 'orang' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Mahasiswa
                <span :style="tab === 'orang' ? 'background: rgba(255,255,255,0.25); color: #ffffff;' : 'background: #f1f5f9; color: #475569;'" style="font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $mahasiswaCount }}</span>
            </button>

            <button type="button" @click="tab = 'presensi'; history.replaceState(null, null, '?tab=presensi')" 
                class="lms-tab-btn"
                :class="tab === 'presensi' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                Presensi
                <span :style="tab === 'presensi' ? 'background: rgba(255,255,255,0.25); color: #ffffff;' : 'background: #f1f5f9; color: #475569;'" style="font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $sesis->count() }}</span>
            </button>

            <button type="button" @click="tab = 'laporan_mengajar'; history.replaceState(null, null, '?tab=laporan_mengajar')" 
                class="lms-tab-btn"
                :class="tab === 'laporan_mengajar' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                Laporan Mengajar
                <span :style="tab === 'laporan_mengajar' ? 'background: rgba(255,255,255,0.25); color: #ffffff;' : 'background: #f1f5f9; color: #475569;'" style="font-size: 0.7rem; font-weight: 700; padding: 1px 6px; border-radius: 999px;">{{ $sesis->count() }}</span>
            </button>

            <button type="button" @click="tab = 'rekap_nilai'; history.replaceState(null, null, '?tab=rekap_nilai')" 
                class="lms-tab-btn"
                :class="tab === 'rekap_nilai' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                Rekap Nilai
            </button>

            <button type="button" @click="tab = 'assessment_obe'; history.replaceState(null, null, '?tab=assessment_obe')" 
                class="lms-tab-btn"
                :class="tab === 'assessment_obe' ? 'active' : 'inactive'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                Assessment CPMK
            </button>
        </div>
    </div>

    <div class="lms-tab-action-row">
        <a href="{{ route('lms.index') }}" 
            class="btn-lms-back"
            title="Kembali ke Daftar Kelas">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Kembali ke Daftar Kelas</span>
        </a>
    </div>

    {{-- TAB 1: FORUM (STREAM) --}}
    <div x-show="tab === 'forum'">
        <div style="display: grid; grid-template-columns: 320px 1fr; gap: 1.5rem; align-items: start;">
            
            {{-- Kolom Kiri: Tugas Mendatang & Pengumuman --}}
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                {{-- Card Mendatang --}}
                <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                        <h3 style="font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0;">Mendatang</h3>
                    </div>
                    @php
                        $tugasMendatang = $pengampu->lmsTugas->filter(fn($t) => $t->is_active && $t->deadline && !$t->deadline->isPast())->sortBy('deadline')->take(5);
                    @endphp
                    @forelse($tugasMendatang as $tugas)
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #f1f5f9;">
                            <a href="{{ route('lms.tugas.show', [$pengampu->id, $tugas->id]) }}" style="font-size: 0.85rem; font-weight: 600; color: #1e293b; text-decoration: none; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $tugas->judul }}
                            </a>
                            <div style="font-size: 0.75rem; color: #ef4444; margin-top: 0.2rem; display: flex; align-items: center; gap: 0.3rem;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                Tenggat: {{ $tugas->deadline->format('d M, H:i') }}
                            </div>
                        </div>
                    @empty
                        <p style="font-size: 0.8rem; color: #94a3b8; margin: 0.5rem 0 0;">Tidak ada tugas yang mendekati tenggat waktu.</p>
                    @endforelse
                    <div style="margin-top: 0.75rem; text-align: right;">
                        <button type="button" @click="tab = 'tugas'; history.replaceState(null, null, '?tab=tugas')" style="background: none; border: none; font-size: 0.8rem; font-weight: 600; color: #A16207; cursor: pointer; padding: 0;">
                            Lihat semua &rarr;
                        </button>
                    </div>
                </div>

                {{-- Pengumuman Kelas (Di Bawah Mendatang) --}}
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <h3 style="font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 0.35rem;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0A0D40" stroke-width="2"><path d="M22 17H2a3 3 0 0 0 3-3V9a7 7 0 0 1 14 0v5a3 3 0 0 0 3 3zm-8.27 4a2 2 0 0 1-3.46 0"></path></svg>
                            Pengumuman
                        </h3>
                    </div>

                    {{-- Form Buat Pengumuman Baru --}}
                    <div x-data="{ openPengumuman: false }" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                        <div @click="openPengumuman = !openPengumuman" style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer;">
                            <div style="width: 2rem; height: 2rem; border-radius: 50%; background: #FFF8E0; color: #A16207; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem; flex-shrink: 0;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"></path></svg>
                            </div>
                            <div style="flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 999px; padding: 0.4rem 0.8rem; font-size: 0.8rem; color: #64748b;">
                                Buat pengumuman...
                            </div>
                        </div>

                        <form x-show="openPengumuman" action="{{ route('lms.pengumuman.store', $pengampu->id) }}" method="POST" style="margin-top: 0.75rem; border-top: 1px solid #f1f5f9; padding-top: 0.75rem; display: none;">
                            @csrf
                            <div class="form-group" style="margin-bottom: 0.5rem;">
                                <input type="text" name="judul" class="form-input" placeholder="Judul Pengumuman" required style="font-size: 0.85rem; padding: 0.4rem 0.6rem;">
                            </div>
                            <div class="form-group" style="margin-bottom: 0.5rem;">
                                <textarea name="isi" class="form-textarea" rows="3" placeholder="Tulis isi pengumuman..." required style="font-size: 0.85rem; padding: 0.4rem 0.6rem;"></textarea>
                            </div>
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <button type="button" @click="openPengumuman = false" class="btn btn-secondary btn-xs">Batal</button>
                                <button type="submit" class="btn btn-primary btn-xs">Posting</button>
                            </div>
                        </form>
                    </div>

                    {{-- List Pengumuman Aktif --}}
                    @forelse($pengampu->lmsPengumumans as $pengumuman)
                        <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.5rem;">
                                <div>
                                    <div style="font-weight: 600; font-size: 0.85rem; color: #1e293b;">{{ $pengumuman->judul }}</div>
                                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">
                                        {{ $pengumuman->created_at->format('d M, H:i') }}
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.25rem;">
                                        <a href="{{ route('lms.pengumuman.edit', [$pengampu->id, $pengumuman->id]) }}" class="btn btn-secondary btn-xs" style="padding: 0.15rem 0.35rem; font-size: 0.65rem;">Edit</a>
                                        <form action="{{ route('lms.pengumuman.destroy', [$pengampu->id, $pengumuman->id]) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?');" style="margin: 0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs" style="padding: 0.15rem 0.35rem; font-size: 0.65rem;">Hapus</button>
                                        </form>
                                    </div>
                            </div>
                            <div style="font-size: 0.8rem; color: #334155; margin-top: 0.5rem; line-height: 1.5; white-space: pre-wrap;">{!! linkify($pengumuman->isi) !!}</div>
                        </div>
                    @empty
                        <p style="font-size: 0.8rem; color: #94a3b8; text-align: center; margin: 0.5rem 0;">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan: Diskusi Forum Kelas --}}
            <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="font-size: 0.95rem; font-weight: 700; color: #1e293b; margin: 0 0 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0A0D40" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        Diskusi Forum Kelas
                    </h3>

                    {{-- Form Kirim Pesan Forum Baru --}}
                    <form action="{{ route('lms.forum.store', $pengampu->id) }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 1.5rem; background: #f8fafc; padding: 1rem; border-radius: 10px; border: 1px solid #e2e8f0;">
                        @csrf
                        <textarea name="pesan" class="form-textarea" rows="2" placeholder="Tulis pesan atau pertanyaan di forum..." required style="background: #fff;"></textarea>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.75rem; flex-wrap: wrap; gap: 0.5rem;">
                            <input type="file" name="file" class="form-input" style="max-width: 250px; padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                            <button type="submit" class="btn btn-primary btn-sm">Kirim Diskusi</button>
                        </div>
                    </form>

                    {{-- List Thread Diskusi --}}
                    @forelse($pengampu->lmsForumDiskusis as $post)
                        <div style="border-bottom: 1px solid #f1f5f9; padding: 1rem 0;">
                            <div style="display: flex; gap: 0.75rem;">
                                <div style="width: 2.25rem; height: 2.25rem; border-radius: 50%; background: linear-gradient(135deg, #FEC200, #FFD54F); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem; flex-shrink: 0;">
                                    {{ substr($post->user->name ?? '?', 0, 2) }}
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <span style="font-weight: 600; font-size: 0.85rem; color: #0f172a;">{{ $post->user->name ?? '-' }}</span>
                                        <span style="font-size: 0.7rem; color: #94a3b8;">{{ $post->created_at->diffForHumans() }}</span>
                                        @if($post->user->isDosen())
                                            <span style="background: #FFF3C4; color: #A16207; border: 1px solid #FFE88F; border-radius: 999px; padding: 0.1rem 0.4rem; font-size: 0.65rem; font-weight: 600;">Dosen</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.85rem; color: #334155; margin-top: 0.35rem; line-height: 1.6; white-space: pre-wrap;">{!! linkify($post->pesan) !!}</div>

                                    @if($post->file_path)
                                        <div style="margin-top: 0.5rem;">
                                            <a href="{{ route('lms.file', ['forum', $post->id]) }}" target="_blank" class="btn btn-secondary btn-xs" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                                                {{ basename($post->file_path) }}
                                            </a>
                                        </div>
                                    @endif

                                    {{-- Actions (30-min limit / Dosen / Admin) --}}
                                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                                        @if(Auth::user()->isAdmin() || (Auth::id() === $post->user_id && $post->isWithinTimeLimit(30)))
                                            <button type="button" @click="bukaModalEditForum('{{ route('lms.forum.update', [$pengampu->id, $post->id]) }}', @js($post->pesan), {{ $post->file_path ? 'true' : 'false' }}, '{{ basename($post->file_path ?? '') }}', '{{ route('lms.file', ['forum', $post->id]) }}')" class="btn btn-secondary btn-xs">Edit</button>
                                        @endif
                                        @if(Auth::user()->isAdmin() || (! $post->user?->isMahasiswa() && $post->isWithinTimeLimit(30)))
                                            <form action="{{ route('lms.forum.destroy', [$pengampu->id, $post->id]) }}" method="POST" onsubmit="return confirm('Hapus pesan ini? Semua balasan terkait juga akan terhapus.');" style="margin: 0;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                            </form>
                                        @endif
                                    </div>

                                    {{-- Balasan Thread --}}
                                    @if($post->replies->count())
                                        <div style="margin-top: 0.75rem; padding-left: 1rem; border-left: 2px solid #e2e8f0; display: flex; flex-direction: column; gap: 0.75rem;">
                                            @foreach($post->replies as $reply)
                                                <div style="display: flex; gap: 0.6rem;">
                                                    <div style="width: 1.75rem; height: 1.75rem; border-radius: 50%; background: #64748b; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.65rem; flex-shrink: 0;">
                                                        {{ substr($reply->user->name ?? '?', 0, 2) }}
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <div style="font-size: 0.8rem; font-weight: 600; color: #1e293b;">
                                                            {{ $reply->user->name ?? '-' }}
                                                            <span style="font-weight: 400; color: #94a3b8; font-size: 0.7rem; margin-left: 0.3rem;">{{ $reply->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <div style="font-size: 0.8rem; color: #475569; margin-top: 0.15rem; white-space: pre-wrap;">{!! linkify($reply->pesan) !!}</div>
                                                        <div style="display: flex; gap: 0.4rem; margin-top: 0.3rem;">
                                                            @if(Auth::user()->isAdmin() || (Auth::id() === $reply->user_id && $reply->isWithinTimeLimit(30)))
                                                                <button type="button" @click="bukaModalEditForum('{{ route('lms.forum.update', [$pengampu->id, $reply->id]) }}', @js($reply->pesan), {{ $reply->file_path ? 'true' : 'false' }}, '{{ basename($reply->file_path ?? '') }}', '{{ route('lms.file', ['forum', $reply->id]) }}')" class="btn btn-secondary btn-xs">Edit</button>
                                                            @endif
                                                            @if(Auth::user()->isAdmin() || (! $reply->user?->isMahasiswa() && $reply->isWithinTimeLimit(30)))
                                                                <form action="{{ route('lms.forum.destroy', [$pengampu->id, $reply->id]) }}" method="POST" onsubmit="return confirm('Hapus balasan ini?');" style="margin: 0;">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Form Balas --}}
                                    <form action="{{ route('lms.forum.store', $pengampu->id) }}" method="POST" style="margin-top: 0.75rem;">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $post->id }}">
                                        <div style="display: flex; gap: 0.5rem;">
                                            <input type="text" name="pesan" class="form-input" placeholder="Tulis balasan..." required style="padding: 0.35rem 0.6rem; font-size: 0.8rem;">
                                            <button type="submit" class="btn btn-secondary btn-sm">Balas</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #94a3b8; font-size: 0.85rem; text-align: center; padding: 2rem 0;">Belum ada percakapan forum. Mulai diskusi pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>

    {{-- TAB 2: MATERI PERKULIAHAN --}}
    <div x-show="tab === 'materi'">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem;">Materi Perkuliahan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Modul pembelajaran, presentasi, dan materi ajar per pertemuan.</p>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                @if(Auth::user()->isAdmin() || (Auth::user()->dosen && $pengampu->dosen_id === Auth::user()->dosen->id))
                    <button type="button" @click="showModalTambahMateri = true" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Unggah Materi
                    </button>
                @endif
                <a href="{{ route('lms.materi.index', $pengampu->id) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    Kelola Materi
                </a>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($pengampu->lmsMateris as $materi)
                <div x-data="{ openMenu: false }" 
                    @click="window.location.href = '{{ route('lms.materi.show', [$pengampu->id, $materi->id]) }}'"
                    style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.03); cursor: pointer;"
                    onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'; this.style.borderColor='#cbd5e1'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.03)'; this.style.borderColor='#e2e8f0'">
                    
                    <div style="display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 0;">
                        <div style="width: 2.75rem; height: 2.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #FFF3C4; color: #A16207;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        </div>

                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                <a href="{{ route('lms.materi.show', [$pengampu->id, $materi->id]) }}" @click.stop style="font-weight: 600; font-size: 0.95rem; color: #1e293b; text-decoration: none;">
                                    {{ $materi->judul }}
                                </a>
                                @if($materi->rpsPertemuan)
                                    <span style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.7rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 4px;">Pertemuan {{ $materi->rpsPertemuan->minggu ?? '?' }}</span>
                                @endif
                            </div>
                            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.2rem;">
                                Diposting: {{ $materi->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
                        <div style="position: relative;" @click.stop>
                            <button type="button" @click="openMenu = !openMenu" @click.outside="openMenu = false" style="background: none; border: none; padding: 0.4rem; cursor: pointer; color: #64748b; border-radius: 50%;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>

                            <div x-show="openMenu" style="position: absolute; right: 0; top: 100%; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); border: 1px solid #e2e8f0; min-width: 140px; z-index: 120; padding: 0.35rem 0; display: none;">
                                <button type="button" @click="copyLink('{{ route('lms.materi.show', [$pengampu->id, $materi->id]) }}'); openMenu = false;" style="width: 100%; text-align: left; padding: 0.5rem 0.85rem; font-size: 0.8rem; background: none; border: none; cursor: pointer; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    Salin Link
                                </button>
                                @if($materi->canBeModified())
                                    <a href="{{ route('lms.materi.edit', [$pengampu->id, $materi->id]) }}" style="width: 100%; text-align: left; padding: 0.5rem 0.85rem; font-size: 0.8rem; background: none; border: none; cursor: pointer; color: #1e293b; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        <span>Edit Materi</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 3rem; text-align: center;">
                    <p style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Belum ada materi perkuliahan yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- TAB 3: TUGAS PERKULIAHAN --}}
    <div x-show="tab === 'tugas'">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem;">Tugas Perkuliahan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Penugasan terstruktur, tenggat waktu, dan pengumpulan tugas mahasiswa.</p>
            </div>
            <div>
                <a href="{{ route('lms.tugas.index', $pengampu->id) }}" class="btn btn-secondary btn-sm" style="position: relative; display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                    Kelola Tugas
                    @if($drafTugasCount > 0)
                        <span style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-size: 0.65rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 999px; margin-left: 0.25rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <span style="width: 5px; height: 5px; border-radius: 50%; background: #d97706;"></span>
                            {{ $drafTugasCount }} Draf
                        </span>
                    @endif
                </a>
            </div>
        </div>

        @if($drafTugasCount > 0)
            <div style="background: #fffbeb; border: 1px solid #fef3c7; border-left: 4px solid #f59e0b; border-radius: 8px; padding: 0.85rem 1.15rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.65rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span style="font-size: 0.85rem; color: #92400e; font-weight: 500;">
                        Terdapat <strong>{{ $drafTugasCount }} draf tugas</strong> dari RPS yang menunggu konfirmasi publikasi.
                    </span>
                </div>
                <a href="{{ route('lms.tugas.index', $pengampu->id) }}" class="btn btn-sm" style="background: #d97706; color: #ffffff; border: 1px solid #b45309; font-size: 0.75rem; padding: 0.25rem 0.75rem; white-space: nowrap; border-radius: 6px; font-weight: 600;">
                    Tinjau Draf
                </a>
            </div>
        @endif

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($pengampu->lmsTugas as $tugas)
                @php
                    $tugasEditUrl = ($tugas->rps_tugas_id && $pengampu->mataKuliah?->rps)
                        ? route('rps.tugas.edit', [$pengampu->mataKuliah->rps->id, $tugas->rps_tugas_id])
                        : route('mata-kuliah.rps.index', $pengampu->mata_kuliah_id);
                @endphp
                <div x-data="{ openMenu: false }" 
                    @click="window.location.href = '{{ route('lms.tugas.show', [$pengampu->id, $tugas->id]) }}'"
                    style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; transition: all 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.03); cursor: pointer;"
                    onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'; this.style.borderColor='#cbd5e1'" onmouseout="this.style.boxShadow='0 1px 3px rgba(0,0,0,0.03)'; this.style.borderColor='#e2e8f0'">
                    
                    <div style="display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 0;">
                        <div style="width: 2.75rem; height: 2.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: #f1f5f9; color: #475569;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                        </div>

                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                <a href="{{ route('lms.tugas.show', [$pengampu->id, $tugas->id]) }}" @click.stop style="font-weight: 600; font-size: 0.95rem; color: #1e293b; text-decoration: none;">
                                    {{ $tugas->judul }}
                                </a>
                                @if($tugas->rpsPertemuan)
                                    <span style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.7rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 4px;">Pertemuan {{ $tugas->rpsPertemuan->minggu ?? '?' }}</span>
                                @endif
                                @if(! $tugas->is_active)
                                    <span style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.7rem; font-weight: 600; padding: 0.12rem 0.5rem; border-radius: 999px; display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <span style="width: 5px; height: 5px; border-radius: 50%; background: #d97706;"></span>
                                        Draf RPS
                                    </span>
                                @elseif($tugas->deadline && $tugas->deadline->isPast())
                                    <span style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; font-size: 0.7rem; font-weight: 600; padding: 0.12rem 0.5rem; border-radius: 999px;">Ditutup</span>
                                @else
                                    <span style="background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; font-size: 0.7rem; font-weight: 600; padding: 0.12rem 0.5rem; border-radius: 999px;">Aktif</span>
                                @endif
                            </div>
                            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.2rem;">
                                Diposting: {{ $tugas->created_at->format('d M Y, H:i') }} &middot;
                                <span style="color: #A16207; font-weight: 500;">{{ $tugas->submissions_count ?? $tugas->submissions->count() }} pengumpulan</span>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
                        @if(! $tugas->is_active)
                            <button type="button" class="btn btn-primary btn-xs" style="display: inline-flex; align-items: center; gap: 0.3rem;"
                                @click.stop="bukaModalPublikasi('{{ route('lms.tugas.tugaskan', [$pengampu->id, $tugas->id]) }}', '{{ addslashes($tugas->judul) }}', {{ $tugas->batas_upload_mb ?? 50 }}, '{{ $tugas->deadline ? $tugas->deadline->format('Y-m-d\TH:i') : '' }}')">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Publikasikan
                            </button>
                        @endif

                        @if($tugas->deadline)
                            <div style="font-size: 0.8rem; color: #64748b; text-align: right;">
                                <span style="display: block; font-size: 0.7rem; color: #94a3b8;">Tenggat</span>
                                {{ $tugas->deadline->format('d M Y, H:i') }}
                            </div>
                        @endif

                        <div style="position: relative;" @click.stop>
                            <button type="button" @click="openMenu = !openMenu" @click.outside="openMenu = false" style="background: none; border: none; padding: 0.4rem; cursor: pointer; color: #64748b; border-radius: 50%;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>

                            <div x-show="openMenu" style="position: absolute; right: 0; top: 100%; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); border: 1px solid #e2e8f0; min-width: 140px; z-index: 120; padding: 0.35rem 0; display: none;">
                                @if(! $tugas->is_active)
                                    <button type="button" @click.stop="openMenu = false; bukaModalPublikasi('{{ route('lms.tugas.tugaskan', [$pengampu->id, $tugas->id]) }}', '{{ addslashes($tugas->judul) }}', {{ $tugas->batas_upload_mb ?? 50 }}, '{{ $tugas->deadline ? $tugas->deadline->format('Y-m-d\TH:i') : '' }}');" style="width: 100%; text-align: left; padding: 0.5rem 0.85rem; font-size: 0.8rem; background: none; border: none; cursor: pointer; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Publikasikan
                                    </button>
                                @endif
                                <button type="button" @click="copyLink('{{ route('lms.tugas.show', [$pengampu->id, $tugas->id]) }}'); openMenu = false;" style="width: 100%; text-align: left; padding: 0.5rem 0.85rem; font-size: 0.8rem; background: none; border: none; cursor: pointer; color: #1e293b; display: flex; align-items: center; gap: 0.5rem;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                    Salin Link
                                </button>
                                @if($tugas->canBeModified())
                                    <a href="{{ $tugasEditUrl }}" style="width: 100%; text-align: left; padding: 0.5rem 0.85rem; font-size: 0.8rem; background: none; border: none; cursor: pointer; color: #1e293b; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        <span>Perbarui di RPS</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 3rem; text-align: center;">
                    <p style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Belum ada penugasan yang dibuat.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- TAB 3: ORANG (PEOPLE) --}}
    <div x-show="tab === 'orang'">
        <div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem;">
            
            {{-- Pengajar / Dosen --}}
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #B8860B; border-bottom: 2px solid #D9A500; padding-bottom: 0.5rem; margin: 0 0 1rem;">
                    Pengajar
                </h2>
                <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;">
                    <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: #FEC200; color: #0A0D40; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem;">
                        {{ substr($pengampu->dosen?->user?->name ?? 'D', 0, 2) }}
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.95rem; color: #1e293b;">{{ $pengampu->dosen?->user?->name ?? '-' }}</div>
                        <div style="font-size: 0.75rem; color: #64748b;">NIDN: {{ $pengampu->dosen?->nidn ?? '-' }} &middot; {{ $pengampu->dosen?->user?->email ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- Mahasiswa --}}
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #D9A500; padding-bottom: 0.5rem; margin-bottom: 1rem;">
                    <h2 style="font-size: 1.25rem; font-weight: 700; color: #B8860B; margin: 0;">
                        Mahasiswa
                    </h2>
                    <span style="font-size: 0.85rem; font-weight: 600; color: #64748b;">{{ $mahasiswaCount }} mahasiswa</span>
                </div>

                <div style="display: flex; flex-direction: column;">
                    @forelse($pengampu->mahasiswas->sortBy('nim') as $mhs)
                        <div style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;">
                            <div style="width: 2.25rem; height: 2.25rem; border-radius: 50%; background: #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.8rem;">
                                {{ substr($mhs->nama ?? $mhs->user?->name ?? 'M', 0, 2) }}
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem; color: #1e293b;">{{ $mhs->nama ?? $mhs->user?->name }}</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">NIM: {{ $mhs->nim }}</div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #94a3b8; font-size: 0.85rem; padding: 1.5rem 0; text-align: center;">Belum ada mahasiswa yang terdaftar di kelas ini.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- TAB PRESENSI --}}
    <div x-show="tab === 'presensi'">
        @php
            $sesiTerbuka = $pengampu->lmsSesiAbsensis()->with(['rpsPertemuan', 'absensis'])->get()->sortBy(fn ($s) => $s->rpsPertemuan?->minggu ?? 99);
            $pertemuanBelumBuka = $pertemuans->filter(fn ($p) => ! $sesis->has($p->id));
            $rpsMateriMap = $pertemuans->pluck('materi', 'id')->toJson();
        @endphp

        {{-- Header Section --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem;">Presensi Perkuliahan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Pertemuan ditambahkan secara manual oleh dosen saat perkuliahan berlangsung untuk mencatat kehadiran mahasiswa.</p>
            </div>
            
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                @if($pertemuanBelumBuka->isNotEmpty())
                    <button type="button" @click="showModalTambahPertemuan = true" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Pertemuan Kuliah
                    </button>
                @endif
                <a href="{{ route('lms.absensi.export', $pengampu->id) }}" target="_blank" rel="opener" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Cetak Jurnal Presensi
                </a>
            </div>
        </div>

        <div class="table-container" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow-x: auto; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <table class="data-table data-table-stack">
                <thead>
                    <tr>
                        <th style="width: 80px;">Pertemuan</th>
                        <th>Materi Perkuliahan</th>
                        <th style="width: 150px;">Tanggal &amp; Waktu</th>
                        <th style="text-align: center; width: 190px;">Ringkasan Kehadiran</th>
                        <th style="text-align: center; width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sesiTerbuka as $sesi)
                        @php
                            $hadir = $sesi->absensis->where('status', 'hadir')->count();
                            $sakit = $sesi->absensis->where('status', 'sakit')->count();
                            $izin = $sesi->absensis->where('status', 'izin')->count();
                            $alpa = $sesi->absensis->where('status', 'alpa')->count();
                            $minggu = $sesi->rpsPertemuan?->minggu;
                            $labelPertemuan = $minggu == 8 ? 'UTS (P-8)' : ($minggu == 16 ? 'UAS (P-16)' : 'P-' . ($minggu ?? $loop->iteration));
                        @endphp
                        <tr>
                            <td style="font-weight: 700; color: #A16207;">{{ $labelPertemuan }}</td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">{{ $sesi->materi_kuliah }}</div>
                                @if($sesi->rpsPertemuan && $sesi->rpsPertemuan->sub_cpmk)
                                    <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.15rem;">{{ $sesi->rpsPertemuan->sub_cpmk }}</div>
                                @endif
                            </td>
                            <td style="font-size: 0.85rem; color: #475569;">
                                <div>{{ $sesi->tanggal_aktual ? $sesi->tanggal_aktual->format('d M Y') : '-' }}</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">{{ $sesi->label_waktu }}</div>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 0.4rem; font-size: 0.75rem; font-weight: 600;">
                                    <span style="color: #059669;" title="Hadir">{{ $hadir }} H</span>
                                    <span style="color: #A16207;" title="Sakit">{{ $sakit }} S</span>
                                    <span style="color: #d97706;" title="Izin">{{ $izin }} I</span>
                                    <span style="color: #dc2626;" title="Alpa">{{ $alpa }} A</span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 0.35rem; align-items: center;">
                                    <a href="{{ route('lms.absensi.show', [$pengampu->id, $sesi->id]) }}" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.6rem;">
                                        Kelola Presensi
                                    </a>
                                    @if(Auth::user()->isAdmin() || (Auth::user()->dosen && Auth::user()->dosen->id === $pengampu->dosen_id))
                                        <form action="{{ route('lms.absensi.destroy', [$pengampu->id, $sesi->id]) }}" method="POST" onsubmit="return confirm('Hapus sesi pertemuan ini beserta data presensinya?')" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="color: #dc2626; padding: 0.25rem 0.45rem; background: #fef2f2; border: 1px solid #fecaca;" title="Hapus Sesi">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" data-label="Informasi" style="text-align: center; padding: 2.5rem 1rem; color: #94a3b8;">
                                <div style="font-weight: 600; font-size: 0.95rem; color: #475569; margin-bottom: 0.35rem;">Belum ada pertemuan perkuliahan yang ditambahkan</div>
                                <p style="font-size: 0.82rem; margin-bottom: 1rem;">Pertemuan tidak otomatis tersedia. Silakan klik tombol di bawah untuk menambahkan pertemuan pertama.</p>
                                @if($pertemuanBelumBuka->isNotEmpty())
                                    <button type="button" @click="showModalTambahPertemuan = true" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                        Tambah Pertemuan Ke-1 Sekarang
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAB LAPORAN MENGAJAR / BAP DOSEN --}}
    <div x-show="tab === 'laporan_mengajar'">
        @php
            $sesiTerbuka = $pengampu->lmsSesiAbsensis()->with(['rpsPertemuan', 'absensis'])->get()->sortBy(fn ($s) => $s->rpsPertemuan?->minggu ?? 99);
            $pertemuanBelumBuka = $pertemuans->filter(fn ($p) => ! $sesis->has($p->id));
            $isPengampuOrAdmin = Auth::user()->isAdmin() || (Auth::user()->dosen && Auth::user()->dosen->id === $pengampu->dosen_id);
        @endphp

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem;">Laporan Mengajar Perkuliahan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Buku Catatan Pelaksanaan Perkuliahan (BAP) sebagai pertanggungjawaban mengajar dan dasar perhitungan honor.</p>
            </div>
            
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                @if($pertemuanBelumBuka->isNotEmpty())
                    <button type="button" @click="showModalTambahPertemuan = true" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Pertemuan Kuliah
                    </button>
                @endif
                <a href="{{ route('lms.absensi.laporan-mengajar', $pengampu->id) }}" target="_blank" rel="opener" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    Cetak Laporan Mengajar
                </a>
            </div>
        </div>

        <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            {{-- Header Metadata Sesuai Format Permintaan --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 0.6rem 1.25rem; font-size: 0.85rem; background: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1.25rem;">
                <div><span style="color: #64748b; font-weight: 600;">Dosen:</span> <strong style="color: #0f172a;">{{ $pengampu->dosen->user->name ?? '-' }}</strong></div>
                <div><span style="color: #64748b; font-weight: 600;">Mata Kuliah:</span> <strong style="color: #0f172a;">{{ $pengampu->mataKuliah->nama ?? '-' }} ({{ $pengampu->mataKuliah->kode ?? '-' }})</strong></div>
                <div><span style="color: #64748b; font-weight: 600;">Program Studi:</span> <strong style="color: #0f172a;">{{ $pengampu->program_studi->nama_prodi ?? $pengampu->mataKuliah->programStudi->nama_prodi ?? 'Teknik Informatika' }}</strong></div>
                <div><span style="color: #64748b; font-weight: 600;">Semester / Kelas:</span> <strong style="color: #0f172a;">{{ $pengampu->label_semester }} / {{ $pengampu->kelas ?? '-' }}</strong></div>
            </div>

            {{-- Tabel Laporan Mengajar --}}
            <div class="table-container" style="overflow-x: auto; margin-bottom: 1rem;">
                <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 0.82rem;">
                    <thead>
                        <tr style="background: #f1f5f9; color: #1e293b;">
                            <th style="width: 85px; text-align: center;">Pertemuan</th>
                            <th style="width: 95px; text-align: center;">Tanggal</th>
                            <th style="width: 115px; text-align: center;">Waktu</th>
                            <th style="text-align: left;">Ikhtisar Materi Kuliah</th>
                            <th style="width: 90px; text-align: center;">Jml Mhs Hadir</th>
                            <th style="width: 90px; text-align: center;">Tidak Hadir</th>
                            <th style="width: 150px; text-align: center;">TTD Dosen / Checklist</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sesiTerbuka as $sesi)
                            @php
                                $hadir = $sesi->absensis->where('status', 'hadir')->count();
                                $tidakHadir = $sesi->absensis->whereIn('status', ['sakit', 'izin', 'alpa'])->count();
                                $minggu = $sesi->rpsPertemuan?->minggu;
                                $labelPertemuan = $minggu == 8 ? 'UTS (P-8)' : ($minggu == 16 ? 'UAS (P-16)' : 'P-' . ($minggu ?? $loop->iteration));
                            @endphp
                            <tr>
                                <td style="text-align: center; font-weight: 700; color: #0f172a;">{{ $labelPertemuan }}</td>
                                <td style="text-align: center;">{{ $sesi->tanggal_aktual ? $sesi->tanggal_aktual->format('d/m/Y') : '-' }}</td>
                                <td style="text-align: center; font-size: 0.78rem;">{{ $sesi->label_waktu }}</td>
                                <td>
                                    <div style="font-weight: 600; color: #1e293b;">{{ $sesi->materi_kuliah }}</div>
                                </td>
                                <td style="text-align: center; font-weight: 700; color: #059669;">{{ $hadir }}</td>
                                <td style="text-align: center; font-weight: 700; color: {{ $tidakHadir > 0 ? '#dc2626' : '#64748b' }};">{{ $tidakHadir }}</td>
                                <td style="text-align: center;">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.35rem;">
                                        @if($sesi->is_verified)
                                            <span style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.72rem; font-weight: 700; color: #059669; background: #ecfdf5; padding: 2px 7px; border-radius: 999px; border: 1px solid #a7f3d0;">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                Terverifikasi
                                            </span>
                                            @if($isPengampuOrAdmin)
                                                <form action="{{ route('lms.absensi.verifikasi', [$pengampu->id, $sesi->id]) }}" method="POST" style="margin: 0;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm" style="font-size: 0.68rem; padding: 0.15rem 0.45rem; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; cursor: pointer;" title="Klik untuk membatalkan verifikasi">
                                                        Batal Verifikasi
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            @if($isPengampuOrAdmin)
                                                <form action="{{ route('lms.absensi.verifikasi', [$pengampu->id, $sesi->id]) }}" method="POST" style="margin: 0;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-primary btn-sm" style="font-size: 0.72rem; padding: 0.25rem 0.6rem; display: inline-flex; align-items: center; gap: 0.3rem;">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                                        Verifikasi TTD
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size: 0.72rem; color: #94a3b8; font-style: italic;">Belum diverifikasi</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 2rem; color: #94a3b8;">
                                    Belum ada pertemuan perkuliahan yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Catatan Kaki Wajib Sesuai Permintaan --}}
            <div style="padding: 0.75rem 1rem; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 6px; font-size: 0.8rem; color: #92400e; font-style: italic;">
                <strong>Catatan Kaki:</strong> Daftar ini harus diisi setiap selesai perkuliahan sebagai dasar perhitungan honor mengajar.
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH PERTEMUAN PERKULIAHAN MANUAL --}}
    <div x-show="showModalTambahPertemuan" x-cloak style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div @click.away="showModalTambahPertemuan = false" style="background: #ffffff; border-radius: 14px; max-width: 540px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden;">
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: #0f172a;">Tambah Pertemuan Perkuliahan Baru</h3>
                <button type="button" @click="showModalTambahPertemuan = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;">&times;</button>
            </div>
            
            <form action="{{ route('lms.absensi.buka', $pengampu->id) }}" method="POST" style="padding: 1.5rem; margin: 0;">
                @csrf

                <div style="margin-bottom: 1.1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Pilih Sesi / Pertemuan RPS <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="rps_pertemuan_id" x-model="selectedRpsId" @change="ikhtisarMateri = JSON.parse('{{ addslashes($rpsMateriMap) }}')[selectedRpsId] || ''" required style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                        <option value="">-- Pilih Pertemuan yang Dilaksanakan --</option>
                        @foreach($pertemuanBelumBuka as $pb)
                            <option value="{{ $pb->id }}">
                                Minggu {{ $pb->minggu }}: {{ $pb->materi }} {{ $pb->minggu == 8 ? '(UTS)' : ($pb->minggu == 16 ? '(UAS)' : '') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.1rem;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                            Tanggal Pelaksanaan <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="date" name="tanggal_aktual" x-model="tanggalPertemuan" required style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                            Waktu / Jam Kuliah
                        </label>
                        <input type="text" name="waktu_kuliah" x-model="waktuPertemuan" placeholder="Contoh: 08:00 - 09:40 WIB" style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Ikhtisar Materi Kuliah
                    </label>
                    <textarea name="ikhtisar_materi" x-model="ikhtisarMateri" rows="3" placeholder="Ringkasan pokok bahasan yang diajarkan pada pertemuan ini..." style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;"></textarea>
                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">Otomatis terisi dari RPS saat pertemuan dipilih, dapat diedit sesuai materi riil yang diajarkan.</div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
                    <button type="button" @click="showModalTambahPertemuan = false" class="btn btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Simpan Pertemuan &amp; Buka Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TAB 4: REKAP NILAI --}}
    <div x-show="tab === 'rekap_nilai'">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem;">Rekap Nilai Perkuliahan</h2>
                <p style="font-size: 0.85rem; color: #64748b; margin: 0;">Rekapitulasi nilai tugas dan komponen penilaian RPS kelas.</p>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <form action="{{ route('lms.tugas.sync', $pengampu->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                        Hitung Ulang Nilai
                    </button>
                </form>
                <a href="{{ route('lms.tugas.rekap.export', array_filter(['pengampu' => $pengampu->id, 'format' => 'print'])) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Export Print
                </a>
                <a href="{{ route('lms.tugas.rekap.export', ['pengampu' => $pengampu->id, 'format' => 'pdf']) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    PDF
                </a>
                <a href="{{ route('lms.tugas.rekap.export', ['pengampu' => $pengampu->id, 'format' => 'excel']) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="3" y1="15" x2="21" y2="15"></line><line x1="9" y1="3" x2="9" y2="21"></line></svg>
                    Excel
                </a>
                <a href="{{ route('lms.tugas.rekap', $pengampu->id) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Halaman Rekap
                </a>
            </div>
        </div>

        @include('lms.tugas._rekap-approval', ['belumDinilai' => $belumDinilai])

        {{-- Tabel Rekap --}}
        <form action="{{ route('lms.tugas.komponen', $pengampu->id) }}" method="POST">
            @csrf
        <div class="table-container" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow-x: auto; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        @foreach($tugasList as $tugas)
                            <th style="text-align: center; font-size: 0.7rem;">{{ Str::limit($tugas->judul, 15) }}</th>
                        @endforeach
                        <th style="text-align: center; font-weight: 700;">Nilai Tugas</th>
                        @foreach($bobot as $komponen => $persen)
                            @if($komponen !== 'tugas' && ($persen > 0 || in_array($komponen, ['absensi', 'keaktifan', 'etika'])))
                                <th style="text-align: center; font-size: 0.7rem;">{{ ucfirst($komponen) }}<br><small style="color:#94a3b8;">({{ $persen }}%)</small>@if($komponen === 'absensi')<br><small style="color:#94a3b8;">auto kehadiran</small>@endif</th>
                            @endif
                        @endforeach
                        <th style="text-align: center; font-weight: 700; background: #f8fafc;">Nilai Angka</th>
                        <th style="text-align: center; font-weight: 700; background: #f8fafc;">Nilai Huruf (NA)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengampu->mahasiswas->sortBy('nim') as $mahasiswa)
                        @php
                            $nilaiTugas = $nilaiByMhs->get($mahasiswa->id)?->firstWhere('komponen', 'tugas')?->nilai;
                            $nilaiAkhir = $nilaiByMhs->get($mahasiswa->id)?->firstWhere('komponen', 'akhir')?->nilai;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td>{{ $mahasiswa->nama }}</td>
                            @foreach($tugasList as $tugas)
                                @php
                                    $submission = $tugas->submissions->where('mahasiswa_id', $mahasiswa->id)->first();
                                    $nilaiSub = $submission?->nilai;
                                @endphp
                                <td style="text-align: center;">
                                    @if($nilaiSub !== null)
                                        <span style="font-weight: 600; color: {{ $nilaiSub >= 60 ? '#059669' : '#dc2626' }};">{{ $nilaiSub }}</span>
                                    @elseif($submission)
                                        <span style="color: #d97706; font-size: 0.75rem;">Blm Dinilai</span>
                                    @else
                                        <span style="color: #cbd5e1;">-</span>
                                    @endif
                                </td>
                            @endforeach
                            <td style="text-align: center; font-weight: 700;">
                                {{ $nilaiTugas !== null ? number_format($nilaiTugas, 2) : '-' }}
                            </td>
                            @foreach($bobot as $komponen => $persen)
                                @if($komponen !== 'tugas' && ($persen > 0 || in_array($komponen, ['absensi', 'keaktifan', 'etika'])))
                                    @php
                                        if ($komponen === 'absensi') {
                                            $nilaiKomponen = app(App\Services\PenilaianService::class)->hitungAbsensi($pengampu, $mahasiswa);
                                        } else {
                                            $nilaiKomponen = $nilaiByMhs->get($mahasiswa->id)?->firstWhere('komponen', $komponen)?->nilai;
                                        }
                                    @endphp
                                    <td style="text-align: center;">
                                        @if($komponen === 'absensi')
                                            <input type="number" value="{{ $nilaiKomponen !== null ? $nilaiKomponen : '' }}" min="0" max="100" step="0.01" readonly tabindex="-1" title="Otomatis dari data kehadiran presensi kelas" style="width: 65px; text-align: center; padding: 0.2rem; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.8rem; background: #f8fafc; color: #64748b;">
                                        @else
                                            <input type="number" name="nilai[{{ $mahasiswa->id }}][{{ $komponen }}]" value="{{ $nilaiKomponen !== null ? $nilaiKomponen : '' }}" min="0" max="100" step="0.01" placeholder="-" style="width: 65px; text-align: center; padding: 0.2rem; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 0.8rem;">
                                        @endif
                                    </td>
                                @endif
                            @endforeach
                            <td style="text-align: center; font-weight: 700; background: #f8fafc;">
                                {{ $nilaiAkhir !== null ? number_format($nilaiAkhir, 2) : '-' }}
                            </td>
                            <td style="text-align: center; background: #f8fafc;">
                                @if($nilaiAkhir !== null)
                                    @php
                                        $huruf = konversiNilaiHurufPolsa($nilaiAkhir);
                                        $badgeStyle = match($huruf) {
                                            'A', 'A-' => 'background: #ecfdf5; color: #059669; border-color: #a7f3d0;',
                                            'B+', 'B' => 'background: #FFF8E0; color: #B8860B; border-color: #FFE88F;',
                                            'B-', 'C+', 'C' => 'background: #fefce8; color: #a16207; border-color: #fde047;',
                                            'C-', 'D' => 'background: #fff7ed; color: #c2410c; border-color: #fdba74;',
                                            default => 'background: #fef2f2; color: #b91c1c; border-color: #fecaca;',
                                        };
                                    @endphp
                                    <span style="{{ $badgeStyle }} border-width: 1px; border-style: solid; padding: 0.2rem 0.55rem; border-radius: 6px; font-weight: 700; font-size: 0.8rem; display: inline-block;">
                                        {{ $huruf }}
                                    </span>
                                @else
                                    <span style="color: #cbd5e1;">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 6 + $tugasList->count() + collect($bobot)->except('tugas')->filter(fn ($p, $k) => $p > 0 || in_array($k, ['absensi', 'keaktifan', 'etika']))->count() }}" class="text-center" style="padding: 2rem; color: #94a3b8;">Belum ada mahasiswa di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Action Bar --}}
        <div style="margin-top: 1.25rem; padding: 1rem 1.25rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <a href="{{ route('assessment.index', ['pengampu_id' => $pengampu->id]) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.85rem;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Lihat Asesmen OBE Kelas
            </a>
            <button type="submit" class="btn btn-success" style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 600; padding: 0.5rem 1.25rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Component &amp; Kirim ke Asesmen OBE
            </button>
        </div>
        </form>
    </div>

    {{-- TAB 6: ASSESSMENT CPMK --}}
    <div x-show="tab === 'assessment_obe'">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 1rem; flex-wrap: wrap;">
                <h2 style="font-size: 1.05rem; font-weight: 800; color: #1e293b; margin: 0;">
                    Assessment CPMK
                </h2>
                @if($pengampu->assessment && $assessmentSummary)
                    <a href="{{ route('assessment.rekap', ['mata_kuliah_id' => $pengampu->mata_kuliah_id, 'tahun_akademik_id' => $pengampu->tahun_akademik_id]) }}" class="btn btn-secondary btn-sm">Rekap</a>
                    <a href="{{ route('assessment.export', ['mata_kuliah_id' => $pengampu->mata_kuliah_id, 'tahun_akademik_id' => $pengampu->tahun_akademik_id, 'format' => 'print']) }}" class="btn btn-secondary btn-sm">Export</a>
                @endif
            </div>

            @if($pengampu->assessment && $assessmentSummary)
                @include('assessment._cpmk-grid', ['selected' => $pengampu, 'summary' => $assessmentSummary, 'filters' => []])
            @else
                <div class="card" style="padding: 1.5rem; text-align: center; color: #64748b;">
                    Assessment CPMK untuk kelas ini belum dibuat.
                    <div style="margin-top: 0.75rem;">
                        <form action="{{ route('lms.assessment', $pengampu->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Mulai Assessment CPMK</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
    {{-- MODAL EDIT PESAN FORUM --}}
    <div x-show="showModalEditForum" x-cloak style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div @click.away="showModalEditForum = false" style="background: #ffffff; border-radius: 14px; max-width: 560px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden;">
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: #0f172a;">Edit Pesan Forum</h3>
                <button type="button" @click="showModalEditForum = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;">&times;</button>
            </div>
            
            <form :action="editForumAction" method="POST" enctype="multipart/form-data" style="padding: 1.5rem; margin: 0;">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 1.1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Pesan Forum <span style="color: #dc2626;">*</span>
                    </label>
                    <textarea name="pesan" x-model="editForumPesan" rows="4" required style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;"></textarea>
                </div>

                <div x-show="editForumHasFile" style="margin-bottom: 1.1rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.6rem 0.8rem;">
                    <div style="font-size: 0.78rem; color: #475569; margin-bottom: 0.35rem;">
                        File saat ini: <a :href="editForumFileUrl" target="_blank" style="color: #A16207; font-weight: 600; text-decoration: underline;" x-text="editForumFileName"></a>
                    </div>
                    <label style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: #dc2626; cursor: pointer;">
                        <input type="checkbox" name="remove_file" value="1">
                        Hapus file saat ini
                    </label>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        <span x-text="editForumHasFile ? 'Ganti File Lampiran (Opsional)' : 'Unggah File Lampiran (Opsional)'"></span>
                    </label>
                    <input type="file" name="file" class="form-input" style="width: 100%; font-size: 0.8rem;">
                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">Format PDF, DOC, PPT, XLS, ZIP, gambar (maks 50 MB)</div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
                    <button type="button" @click="showModalEditForum = false" class="btn btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL UNGGAH MATERI PERKULIAHAN --}}
    <div x-show="showModalTambahMateri" x-cloak style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div @click.away="showModalTambahMateri = false" style="background: #ffffff; border-radius: 14px; max-width: 560px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden;">
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: #0f172a;">Unggah Materi Perkuliahan</h3>
                <button type="button" @click="showModalTambahMateri = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;">&times;</button>
            </div>
            
            <form action="{{ route('lms.materi.store', $pengampu->id) }}" method="POST" enctype="multipart/form-data" style="padding: 1.5rem; margin: 0;">
                @csrf

                <div style="margin-bottom: 1.1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Minggu Pertemuan RPS
                    </label>
                    <select name="rps_pertemuan_id" style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                        <option value="">-- Pilih Minggu Pertemuan (Opsional) --</option>
                        @foreach($pertemuans as $p)
                            <option value="{{ $p->id }}">
                                Minggu {{ $p->minggu }}: {{ \Illuminate\Support\Str::limit($p->materi ?: $p->sub_cpmk, 60) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 1.1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Judul Materi <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="judul" required placeholder="Contoh: Modul 1 - Pengantar Algoritma" style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;">
                </div>

                <div style="margin-bottom: 1.1rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        Deskripsi / Petunjuk Belajar
                    </label>
                    <textarea name="deskripsi" rows="3" placeholder="Tuliskan petunjuk pembelajaran atau ringkasan materi..." style="width: 100%; padding: 0.6rem 0.8rem; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; color: #0f172a; outline: none;"></textarea>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 0.35rem;">
                        File Lampiran Materi
                    </label>
                    <input type="file" name="file" class="form-input" style="width: 100%; font-size: 0.8rem;" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.mp4,.jpg,.png">
                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 0.25rem;">Format PDF, PPT, DOC, XLS, ZIP, video/gambar (maks 50 MB)</div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
                    <button type="button" @click="showModalTambahMateri = false" class="btn btn-secondary btn-sm">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.4rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Posting Materi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('lms.tugas._modal-publikasikan')

@endsection
