@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-semibold fs-7 mb-1">Selamat datang, Administrator</h1>
            <p class="text-secondary mb-0">Pantau ringkasan aktivitas gudang hari ini.</p>
        </div>
        <div class="d-flex align-items-center gap-2 text-secondary">
            <i class="ti ti-calendar fs-5"></i>
            <span>{{ now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <div class="row g-4">
        @foreach ([
            ['label' => 'Total Produk', 'value' => '1.284', 'icon' => 'ti-packages', 'theme' => 'primary'],
            ['label' => 'Barang Masuk', 'value' => '48', 'icon' => 'ti-package-import', 'theme' => 'success'],
            ['label' => 'Barang Keluar', 'value' => '32', 'icon' => 'ti-package-export', 'theme' => 'warning'],
            ['label' => 'Stok Menipis', 'value' => '12', 'icon' => 'ti-alert-triangle', 'theme' => 'danger'],
        ] as $summary)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dashboard-stat h-100 mb-0">
                    <div class="card-body d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <p class="text-secondary mb-1">{{ $summary['label'] }}</p>
                            <h2 class="fw-semibold mb-0">{{ $summary['value'] }}</h2>
                        </div>
                        <span class="stat-icon rounded-circle bg-{{ $summary['theme'] }}-subtle text-{{ $summary['theme'] }} d-inline-flex align-items-center justify-content-center">
                            <i class="ti {{ $summary['icon'] }} fs-7"></i>
                        </span>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-12 col-xl-8">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h2 class="card-title fw-semibold mb-1">Aktivitas Gudang</h2>
                            <p class="text-secondary mb-0">Pergerakan barang 7 hari terakhir</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary">Minggu ini</span>
                    </div>
                    <div class="activity-placeholder rounded-3 d-flex flex-column align-items-center justify-content-center text-center p-4">
                        <span class="round-56 rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="ti ti-chart-bar fs-7"></i>
                        </span>
                        <h3 class="fs-4 fw-semibold mb-1">Data aktivitas akan tampil di sini</h3>
                        <p class="text-secondary mb-0">Grafik terisi setelah transaksi gudang mulai dicatat.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <h2 class="card-title fw-semibold mb-1">Akses Cepat</h2>
                    <p class="text-secondary mb-4">Pintasan aktivitas operasional</p>
                    <div class="d-grid gap-3">
                        <button class="btn btn-primary d-flex align-items-center justify-content-center gap-2" type="button" disabled>
                            <i class="ti ti-package-import fs-5"></i> Catat Barang Masuk
                        </button>
                        <button class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2" type="button" disabled>
                            <i class="ti ti-package-export fs-5"></i> Catat Barang Keluar
                        </button>
                        <button class="btn btn-light d-flex align-items-center justify-content-center gap-2" type="button" disabled>
                            <i class="ti ti-clipboard-list fs-5"></i> Lihat Laporan Stok
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
