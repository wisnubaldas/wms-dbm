{{-- Navigasi utama WMS; menu fitur akan ditambahkan sesuai permission pada tahap berikutnya. --}}
<aside class="left-sidebar with-vertical">
    <div class="d-flex flex-column h-100">
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="text-nowrap logo-img d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold">DBM</span>
                <span class="fs-5 fw-semibold text-dark">Next DBM WMS</span>
            </a>
            <button class="btn btn-sm btn-light d-xl-none sidebar-close" type="button" data-sidebar-toggle aria-label="Tutup navigasi">
                <i class="ti ti-x"></i>
            </button>
        </div>

        <nav class="sidebar-nav scroll-sidebar flex-grow-1" aria-label="Navigasi utama">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Utama</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link active" href="{{ route('dashboard') }}" aria-current="page">
                        <span><i class="ti ti-layout-dashboard"></i></span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="nav-small-cap mt-3">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Operasional</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="#" aria-disabled="true">
                        <span><i class="ti ti-package-import"></i></span>
                        <span class="hide-menu">Barang Masuk</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="#" aria-disabled="true">
                        <span><i class="ti ti-package-export"></i></span>
                        <span class="hide-menu">Barang Keluar</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="#" aria-disabled="true">
                        <span><i class="ti ti-packages"></i></span>
                        <span class="hide-menu">Stok Gudang</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer hide-menu mx-3 mb-3 p-3 rounded-3 bg-light">
            <div class="d-flex align-items-center gap-2">
                <span class="round-36 rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center">
                    <i class="ti ti-building-warehouse"></i>
                </span>
                <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate">Gudang Utama</div>
                    <small class="text-secondary">Sistem aktif</small>
                </div>
            </div>
        </div>
    </div>
</aside>
