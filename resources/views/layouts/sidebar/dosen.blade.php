<aside class="sidebar">
    @include('layouts.partials.sidebar-toggle')
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img class="sidebar-logo-img" src="{{ asset('images/eduva/eduva.png') }}" alt="Eduva">
            @include('layouts.partials.notification-bell')
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard" data-title="Dashboard"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg><span class="nav-text">Dashboard</span></a>
        <a href="{{ route('dosen.self') }}" class="{{ request()->routeIs('dosen.self') ? 'active' : '' }}" title="Data Diri" data-title="Data Diri"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span class="nav-text">Data Diri</span></a>
        @php
            $unreadRps = auth()->user()->unread_rps_count;
            $unreadLms = auth()->user()->unread_lms_count;
            $showKaprodi = (bool) session('sidebar_show_kaprodi', false);
            $showDirektur = (bool) session('sidebar_show_direktur', false);
        @endphp
        @if(auth()->user()->dosen)
            <a href="{{ route('dosen.self.riwayat') }}" class="{{ request()->routeIs('dosen.self.riwayat') ? 'active' : '' }}" title="Riwayat Mengajar &amp; RPS" data-title="Riwayat Mengajar &amp; RPS">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="nav-text">Riwayat Mengajar &amp; RPS</span>
                @if(!auth()->user()->isKaprodi() && $unreadRps > 0)
                    <span class="menu-badge">{{ $unreadRps > 99 ? '99+' : $unreadRps }}</span>
                @endif
            </a>
        @endif
        @php
            $dosenKelasList = auth()->user()->dosen
                ? auth()->user()->dosen->pengampus()->with('mataKuliah')->get()->sortBy('kelas')
                : collect();
        @endphp
        <a href="{{ route('lms.portofolio.index') }}" 
           class="{{ request()->routeIs('lms.portofolio.*') ? 'active' : '' }}" 
           title="Portofolio MK" 
           data-title="Portofolio MK">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
            </svg>
            <span class="nav-text">Portofolio MK</span>
        </a>
        <div class="sidebar-lms-group {{ $dosenKelasList->isNotEmpty() ? 'has-flyout' : '' }}" 
             x-data="{ 
                 openLms: {{ request()->routeIs('lms.*') && !request()->routeIs('lms.portofolio.*') ? 'true' : 'false' }},
                 flyoutOpen: false,
                 flyoutTop: 0,
                 openFlyout(el) {
                     if (!sidebarOpen) {
                         const rect = el.getBoundingClientRect();
                         this.flyoutTop = Math.max(10, Math.min(rect.top, window.innerHeight - 340));
                         this.flyoutOpen = true;
                     }
                 }
             }" 
             @mouseleave="flyoutOpen = false">
            <div class="sidebar-lms-row">
                <a href="{{ route('lms.index') }}" 
                   class="{{ request()->routeIs('lms.index') ? 'active' : (request()->routeIs('lms.*') && !request()->routeIs('lms.portofolio.*') ? 'font-semibold' : '') }}" 
                   title="Kelas LMS Saya" 
                   data-title="Kelas LMS Saya"
                   @mouseenter="openFlyout($el)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
                    <span class="nav-text">Kelas LMS Saya</span>
                    @if($unreadLms > 0)
                        <span class="menu-badge">{{ $unreadLms > 99 ? '99+' : $unreadLms }}</span>
                    @endif
                </a>
                @if($dosenKelasList->isNotEmpty())
                    <button type="button" @click="openLms = !openLms" class="sidebar-dropdown-toggle" title="Buka/Tutup Daftar Kelas">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" :style="openLms ? 'transform: rotate(180deg);' : ''" style="transition: transform 0.2s;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                @endif
            </div>

            @if($dosenKelasList->isNotEmpty())
                {{-- Submenu biasa saat sidebar TERBUKA --}}
                <div x-show="sidebarOpen && openLms" x-cloak class="sidebar-submenu-wrapper">
                    @foreach($dosenKelasList as $c)
                        <a href="{{ route('lms.show', $c->id) }}" 
                           class="sidebar-submenu-item {{ request()->is('kelas/'.$c->id.'*') ? 'active' : '' }}"
                           title="{{ $c->mataKuliah?->nama }} - {{ $c->kelas }}">
                            <strong style="color: #0f172a;">{{ $c->kelas }}</strong> &middot; {{ $c->mataKuliah?->kode }}
                        </a>
                    @endforeach
                </div>

                {{-- Flyout popover melayang saat sidebar TERTUTUP (hover) --}}
                <div x-show="!sidebarOpen && flyoutOpen" 
                     x-cloak 
                     class="sidebar-collapsed-flyout"
                     :style="'top: ' + flyoutTop + 'px;'"
                     @mouseenter="flyoutOpen = true"
                     @mouseleave="flyoutOpen = false">
                    <div class="sidebar-flyout-header">
                        <span class="sidebar-flyout-title">Kelas LMS Saya</span>
                        <a href="{{ route('lms.index') }}" class="sidebar-flyout-all">Lihat Semua</a>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.15rem;">
                        @foreach($dosenKelasList as $c)
                            <a href="{{ route('lms.show', $c->id) }}" 
                               class="sidebar-flyout-item {{ request()->is('kelas/'.$c->id.'*') ? 'active' : '' }}"
                               title="{{ $c->mataKuliah?->nama }}">
                                <span class="badge-kelas">{{ $c->kelas }}</span>
                                <span class="nama-mk">{{ $c->mataKuliah?->nama ?? $c->mataKuliah?->kode }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        @if(auth()->user()->isKaprodi() && $showKaprodi)
            <div class="sidebar-section">
                <div class="sidebar-section-title">Menu Kaprodi</div>
                <a href="{{ route('tahun-akademik.index') }}" class="{{ request()->routeIs('tahun-akademik.*') ? 'active' : '' }}" title="Tahun Akademik" data-title="Tahun Akademik"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span class="nav-text">Tahun Akademik</span></a>
                @if(auth()->user()->dosen)
                    <a href="{{ route('program-studi.kurikulum', auth()->user()->dosen->program_studi_id) }}" class="{{ request()->routeIs('program-studi.kurikulum') || request()->routeIs('kurikulum.*') ? 'active' : '' }}" title="Kurikulum" data-title="Kurikulum"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg><span class="nav-text">Kurikulum</span></a>
                @endif
                <a href="{{ route('rps.pengajuan') }}" class="{{ request()->routeIs('rps.pengajuan') ? 'active' : '' }}" title="Pengajuan RPS" data-title="Pengajuan RPS">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    <span class="nav-text">Pengajuan RPS</span>
                    @if($unreadRps > 0)
                        <span class="menu-badge">{{ $unreadRps > 99 ? '99+' : $unreadRps }}</span>
                    @endif
                </a>
                <a href="{{ route('krs.index') }}" class="{{ request()->routeIs('krs.*') ? 'active' : '' }}" title="KRS" data-title="KRS"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg><span class="nav-text">KRS</span></a>
                <a href="{{ route('monitoring.lms') }}" class="{{ request()->routeIs('monitoring.lms') ? 'active' : '' }}" title="Monitoring LMS" data-title="Monitoring LMS">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span class="nav-text">Monitoring LMS</span>
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" title="Monitoring Mahasiswa" data-title="Monitoring Mahasiswa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span class="nav-text">Monitoring Mahasiswa</span>
                </a>
            </div>
        @endif

        @if(auth()->user()->isDirektur() && $showDirektur)
            <div class="sidebar-section">
                <div class="sidebar-section-title">Menu Direktur</div>
                <a href="{{ route('tahun-akademik.index') }}" class="{{ request()->routeIs('tahun-akademik.*') ? 'active' : '' }}" title="Tahun Akademik" data-title="Tahun Akademik"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg><span class="nav-text">Tahun Akademik</span></a>
                <a href="{{ route('rps.pengajuan') }}" class="{{ request()->routeIs('rps.pengajuan') ? 'active' : '' }}" title="Pengajuan RPS" data-title="Pengajuan RPS">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    <span class="nav-text">Pengajuan RPS</span>
                    @if($unreadRps > 0)
                        <span class="menu-badge">{{ $unreadRps > 99 ? '99+' : $unreadRps }}</span>
                    @endif
                </a>
                <a href="{{ route('monitoring.kelas') }}" class="{{ request()->routeIs('monitoring.kelas') ? 'active' : '' }}" title="Monitoring Kelas" data-title="Monitoring Kelas">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <span class="nav-text">Monitoring Kelas</span>
                </a>
                <a href="{{ route('monitoring.kurikulum') }}" class="{{ request()->routeIs('monitoring.kurikulum') ? 'active' : '' }}" title="Monitoring Kurikulum" data-title="Monitoring Kurikulum">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
                    <span class="nav-text">Monitoring Kurikulum</span>
                </a>
            </div>
        @endif
    </nav>
</aside>