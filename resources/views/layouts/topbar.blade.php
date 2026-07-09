{{-- Header operasional dengan kontrol navigasi dan identitas pengguna. --}}
<header class="topbar">
    <div class="with-vertical">
        <nav class="navbar navbar-expand-lg p-0">
            <ul class="navbar-nav">
                <li class="nav-item nav-icon-hover-bg rounded-circle ms-n2">
                    <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)" data-sidebar-toggle>
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>

            {{-- Menampilkan menu level 3 secara dinamis HANYA saat parent level 2 sedang aktif --}}
            <ul class="navbar-nav quick-links d-none d-lg-flex align-items-center">
                @php
                    if (!function_exists('isMenuActive')) {
                        function isMenuActive($menu) {
                            if (isset($menu['route_name']) && request()->routeIs($menu['route_name'])) return true;
                            if (isset($menu['route']) && request()->routeIs($menu['route'])) return true;
                            if (isset($menu['active_pattern']) && request()->routeIs($menu['active_pattern'])) return true;
                            if (isset($menu['children'])) {
                                foreach ($menu['children'] as $child) {
                                    if (isMenuActive($child)) return true;
                                }
                            }
                            return false;
                        }
                    }

                    $activeLevel3Menus = [];
                    $activeLevel2Title = 'Apps';
                    
                    foreach (config('menu.sidebar', []) as $group) {
                        if (isset($group['children'])) {
                            foreach ($group['children'] as $level1) {
                                if (isMenuActive($level1) && isset($level1['children'])) {
                                    foreach ($level1['children'] as $level2) {
                                        if (isMenuActive($level2) && isset($level2['children']) && count($level2['children']) > 0) {
                                            $activeLevel3Menus = $level2['children'];
                                            $activeLevel2Title = $level2['title'];
                                            break 3;
                                        }
                                    }
                                }
                            }
                        }
                    }
                @endphp

                @if(count($activeLevel3Menus) > 0)
                <li class="nav-item nav-icon-hover-bg rounded w-auto dropdown d-none d-lg-block mx-0">
                    <div class="hover-dd">
                        <a class="nav-link" href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ $activeLevel2Title }}<span class="mt-1"><i class="ti ti-chevron-down fs-3"></i></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-nav dropdown-menu-animate-up py-0">
                            <div class="row">
                                <div class="col-12">
                                    <div class="ps-3 pe-4 py-3">
                                        @foreach ($activeLevel3Menus as $subChild)
                                            @php
                                                $isSubChildActive = isMenuActive($subChild);
                                                $subChildUrl = isset($subChild['route_name']) && Route::has($subChild['route_name']) ? route($subChild['route_name']) : (isset($subChild['route']) && Route::has($subChild['route']) ? route($subChild['route']) : $subChild['url'] ?? '#');
                                            @endphp
                                            <a href="{{ $subChildUrl }}" class="d-flex align-items-center pb-9 position-relative">
                                                <div class="text-bg-light rounded-1 me-3 p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti {{ $subChild['icon'] ?? 'ti-point' }} fs-5 {{ $isSubChildActive ? 'text-primary' : 'text-dark' }}"></i>
                                                </div>
                                                <div class="d-inline-block">
                                                    <h6 class="mb-1 fw-semibold fs-3 {{ $isSubChildActive ? 'text-primary' : 'text-dark hover-primary' }}">{{ $subChild['title'] }}</h6>
                                                    <span class="fs-2 d-block text-body-secondary">Buka fitur {{ strtolower($subChild['title']) }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endif
            </ul>

            <a class="navbar-toggler nav-icon-hover-bg rounded-circle p-0 mx-0 border-0" href="javascript:void(0)" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="ti ti-dots fs-7"></i>
            </a>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="javascript:void(0)" class="nav-link nav-icon-hover-bg rounded-circle mx-0 ms-n1 d-flex d-lg-none align-items-center justify-content-center"
                        type="button" data-bs-toggle="offcanvas" data-bs-target="#mobilenavbar" aria-controls="offcanvasWithBothOptions">
                        <i class="ti ti-align-justified fs-7"></i>
                    </a>
                    
                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                        <li class="nav-item">
                            <span class="d-none d-md-block fw-semibold text-dark me-3">Warehouse Management System</span>
                        </li>

                        {{-- Theme Toggle --}}
                        <li class="nav-item">
                            <a class="nav-link nav-icon-hover-bg rounded-circle" href="javascript:void(0)" id="themeToggle" aria-label="Toggle Theme">
                                <i class="ti ti-sun fs-6 light-icon d-none"></i>
                                <i class="ti ti-moon fs-6 dark-icon"></i>
                            </a>
                        </li>

                        {{-- Profile Dropdown --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" aria-expanded="false" data-bs-toggle="dropdown">
                                <div class="d-flex align-items-center">
                                    <div class="user-profile-img">
                                        <img src="{{ asset('images/profile/user-1.jpg') }}" class="rounded-circle" width="35" height="35" alt="user" />
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                                <div class="profile-dropdown position-relative" data-simplebar>
                                    <div class="py-3 px-7 pb-0">
                                        <h5 class="mb-0 fs-5 fw-semibold">User Profile</h5>
                                    </div>
                                    <div class="d-flex align-items-center py-9 mx-7 border-bottom">
                                        <img src="{{ asset('images/profile/user-1.jpg') }}" class="rounded-circle" width="80" height="80" alt="user" />
                                        <div class="ms-3">
                                            <h5 class="mb-1 fs-3">Administrator</h5>
                                            <span class="mb-1 d-block">Admin</span>
                                            <p class="mb-0 d-flex align-items-center gap-2">
                                                <i class="ti ti-mail fs-4"></i> admin@dbm.com
                                            </p>
                                        </div>
                                    </div>
                                    <div class="message-body">
                                        <a href="#" class="py-8 px-7 mt-8 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('images/svgs/icon-account.svg') }}" alt="icon" width="24" height="24" />
                                            </span>
                                            <div class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">My Profile</h6>
                                                <span class="fs-2 d-block text-body-secondary">Account Settings</span>
                                            </div>
                                        </a>
                                        <a href="#" class="py-8 px-7 d-flex align-items-center">
                                            <span class="d-flex align-items-center justify-content-center text-bg-light rounded-1 p-6">
                                                <img src="{{ asset('images/svgs/icon-tasks.svg') }}" alt="icon" width="24" height="24" />
                                            </span>
                                            <div class="w-100 ps-3">
                                                <h6 class="mb-1 fs-3 fw-semibold lh-base">My Task</h6>
                                                <span class="fs-2 d-block text-body-secondary">To-do and Daily Tasks</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="d-grid py-4 px-7 pt-8">
                                        <form action="{{ route('logout') }}" method="POST" class="d-grid">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary">Log Out</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>

