@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang di Sistem Pengarsipan Q-SOFT</p>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📦</div>
        <div class="stat-value">{{ $stats['total_berkas'] }}</div>
        <div class="stat-label">Total Berkas</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">🗂️</div>
        <div class="stat-value">{{ $stats['total_arsip'] }}</div>
        <div class="stat-label">Total Arsip</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">⭐</div>
        <div class="stat-value">{{ $stats['arsip_vital'] }}</div>
        <div class="stat-label">Arsip Vital</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">📤</div>
        <div class="stat-value">{{ $stats['arsip_dipinjam'] }}</div>
        <div class="stat-label">Arsip Dipinjam</div>
    </div>
</div>

<!-- Peminjaman Statistics -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Statistik Peminjaman Arsip</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; padding: 20px;">
        <div style="padding: 20px; background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%); border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">📤</div>
            <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px; color: #2d3436;">{{ $peminjaman_stats['total_dipinjam'] }}</div>
            <div style="font-size: 14px; color: #2d3436;">Sedang Dipinjam</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #55efc4 0%, #00b894 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">✅</div>
            <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px;">{{ $peminjaman_stats['total_dikembalikan'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Dikembalikan</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #ff7675 0%, #d63031 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">⚠️</div>
            <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px;">{{ $peminjaman_stats['total_hilang'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Hilang</div>
        </div>
    </div>
</div>

<!-- Recent Borrowing Activities -->
@if($recent_peminjaman->count() > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Aktivitas Peminjaman Terbaru</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nomor Arsip</th>
                    <th>Nama Arsip</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_peminjaman as $peminjaman)
                <tr>
                    <td>{{ $peminjaman->arsip->nomor_arsip ?? '-' }}</td>
                    <td>{{ $peminjaman->arsip->nama_arsip ?? '-' }}</td>
                    <td>{{ $peminjaman->peminjam_nama }}</td>
                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $badges = [
                                'Dipinjam' => 'warning',
                                'Dikembalikan' => 'success',
                                'Hilang' => 'danger',
                            ];
                            $color = $badges[$peminjaman->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ $peminjaman->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer text-center">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">
            Lihat Semua Peminjaman <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
@endif

<!-- Master Data Statistics -->
@if($user->isAdmin() || $user->isPetugas())
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Statistik Master Data</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">📁</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_klasifikasi'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Klasifikasi</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">📄</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_jenis_naskah'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Jenis Naskah</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">👥</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_pencipta'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Pencipta Arsip</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">🏢</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_gudang'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Gudang</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">📚</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_rak'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Rak</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); color: white; border-radius: 8px; text-align: center;">
            <div style="font-size: 32px; margin-bottom: 10px;">📑</div>
            <div style="font-size: 28px; font-weight: 700; margin-bottom: 5px;">{{ $stats['total_subrak'] }}</div>
            <div style="font-size: 14px; opacity: 0.9;">Subrak</div>
        </div>
    </div>
</div>
@endif

<!-- Welcome Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Pengguna</h3>
    </div>
    <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white;">
        <h2 style="margin-bottom: 10px;">Selamat Datang, {{ $user->name }}! 👋</h2>
        <p style="opacity: 0.9; margin-bottom: 15px;">Anda login sebagai <strong>{{ ucfirst($user->role) }}</strong></p>
        <div style="background: rgba(255, 255, 255, 0.2); padding: 15px; border-radius: 6px;">
            <p style="margin-bottom: 8px;"><strong>Email:</strong> {{ $user->email }}</p>
            <p style="margin-bottom: 8px;"><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Login Terakhir:</strong> {{ now()->format('d F Y, H:i') }} WIB</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
@if($user->isAdmin() || $user->isPetugas())
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Aksi Cepat</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <a href="#" style="padding: 20px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s;">
            <div style="font-size: 32px; margin-bottom: 10px;">📦</div>
            <div style="font-weight: 600;">Tambah Berkas</div>
        </a>
        <a href="#" style="padding: 20px; background: #2ecc71; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s;">
            <div style="font-size: 32px; margin-bottom: 10px;">🗂️</div>
            <div style="font-weight: 600;">Tambah Arsip</div>
        </a>
        <a href="#" style="padding: 20px; background: #e67e22; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s;">
            <div style="font-size: 32px; margin-bottom: 10px;">🔍</div>
            <div style="font-weight: 600;">Cari Arsip</div>
        </a>
        <a href="#" style="padding: 20px; background: #e74c3c; color: white; text-decoration: none; border-radius: 8px; text-align: center; transition: all 0.3s;">
            <div style="font-size: 32px; margin-bottom: 10px;">📤</div>
            <div style="font-weight: 600;">Peminjaman</div>
        </a>
    </div>
</div>
@endif



@endsection
