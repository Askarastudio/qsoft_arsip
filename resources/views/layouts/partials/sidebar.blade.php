<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <div class="sidebar-logo-text">Q</div>
        </div>
        <div class="sidebar-title">Q-SOFT</div>
        <div class="sidebar-subtitle">Pengarsipan Setwan</div>
    </div>

    <div class="sidebar-menu">
        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            <span>Dashboard</span>
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
        <div style="padding: 15px 20px; font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px;">
            Master Data
        </div>

        <a href="{{ route('instrument-klasifikasi.index') }}" class="menu-item {{ request()->routeIs('instrument-klasifikasi.*') ? 'active' : '' }}">
            <span class="menu-icon">📁</span>
            <span>Instrumen Klasifikasi</span>
        </a>

        <a href="{{ route('jenis-naskah-dinas.index') }}" class="menu-item {{ request()->routeIs('jenis-naskah-dinas.*') ? 'active' : '' }}">
            <span class="menu-icon">📄</span>
            <span>Jenis Naskah Dinas</span>
        </a>

        <a href="{{ route('pencipta-arsip.index') }}" class="menu-item {{ request()->routeIs('pencipta-arsip.*') ? 'active' : '' }}">
            <span class="menu-icon">👥</span>
            <span>Pencipta Arsip</span>
        </a>

        <a href="{{ route('gudang.index') }}" class="menu-item {{ request()->routeIs('gudang.*') ? 'active' : '' }}">
            <span class="menu-icon">🏢</span>
            <span>Gudang</span>
        </a>

        <a href="{{ route('rak.index') }}" class="menu-item {{ request()->routeIs('rak.*') ? 'active' : '' }}">
            <span class="menu-icon">📚</span>
            <span>Rak</span>
        </a>

        <a href="{{ route('subrak.index') }}" class="menu-item {{ request()->routeIs('subrak.*') ? 'active' : '' }}">
            <span class="menu-icon">📑</span>
            <span>Sub Rak</span>
        </a>
        @endif

        <div style="padding: 15px 20px; font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px;">
            Arsip
        </div>

        @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('berkas.index') }}" class="menu-item {{ request()->routeIs('berkas.*') ? 'active' : '' }}">
            <span class="menu-icon">📦</span>
            <span>Berkas</span>
        </a>

        <a href="{{ route('arsip.index') }}" class="menu-item {{ request()->routeIs('arsip.*') ? 'active' : '' }}">
            <span class="menu-icon">🗂️</span>
            <span>Arsip</span>
        </a>
        @endif

        <a href="{{ route('pencarian-arsip.index') }}" class="menu-item {{ request()->routeIs('pencarian-arsip.*') ? 'active' : '' }}">
            <span class="menu-icon">🔍</span>
            <span>Pencarian Arsip</span>
        </a>

        @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('peminjaman.index') }}" class="menu-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <span class="menu-icon">📤</span>
            <span>Peminjaman Arsip</span>
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <div style="padding: 15px 20px; font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px;">
            Laporan
        </div>

        <a href="{{ route('laporan.arsip') }}" class="menu-item {{ request()->routeIs('laporan.arsip*') ? 'active' : '' }}">
            <span class="menu-icon">📈</span>
            <span>Laporan Arsip</span>
        </a>

        <a href="{{ route('laporan.retensi') }}" class="menu-item {{ request()->routeIs('laporan.retensi*') ? 'active' : '' }}">
            <span class="menu-icon">⏰</span>
            <span>Laporan Retensi</span>
        </a>

        <a href="{{ route('laporan.peminjaman') }}" class="menu-item {{ request()->routeIs('laporan.peminjaman*') ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            <span>Laporan Peminjaman</span>
        </a>

        <div style="padding: 15px 20px; font-size: 12px; opacity: 0.7; text-transform: uppercase; letter-spacing: 1px;">
            Pengaturan
        </div>

        <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="menu-icon">👤</span>
            <span>Manajemen User</span>
        </a>
        @endif
    </div>
</div>
