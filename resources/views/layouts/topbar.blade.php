{{-- Header operasional dengan kontrol navigasi dan placeholder identitas pengguna. --}}
<header class="topbar bg-info-subtle">
    <div class="with-vertical">
        <nav class="navbar navbar-expand-lg p-0">
            <ul class="navbar-nav">
                <li class="nav-item nav-icon-hover-bg rounded-circle">
                    <button class="nav-link border-0 bg-transparent" type="button" data-sidebar-toggle
                        aria-label="Ubah tampilan navigasi" aria-expanded="true">
                        <i class="ti ti-menu-2"></i>
                    </button>
                </li>
            </ul>


            {{-- Dinamis merender Level 3 (Sub-Child) jika Level 2 (Child) sedang aktif --}}
            <ul class="navbar-nav me-auto ms-3 d-flex align-items-center flex-row gap-3">
                @php
                    if (!function_exists('isMenuActive')) {
                        function isMenuActive($menu)
                        {
                            if (isset($menu['route_name']) && request()->routeIs($menu['route_name'])) {
                                return true;
                            }
                            if (isset($menu['route']) && request()->routeIs($menu['route'])) {
                                return true;
                            }
                            if (isset($menu['active_pattern']) && request()->routeIs($menu['active_pattern'])) {
                                return true;
                            }
                            if (isset($menu['children'])) {
                                foreach ($menu['children'] as $child) {
                                    if (isMenuActive($child)) {
                                        return true;
                                    }
                                }
                            }
                            return false;
                        }
                    }

                    $activeSubChildren = [];
                    $activeParentTitle = '';
                    foreach (config('menu.sidebar', []) as $group) {
                        if (isset($group['children'])) {
                            foreach ($group['children'] as $parentMenu) {
                                if (isset($parentMenu['children'])) {
                                    foreach ($parentMenu['children'] as $childMenu) {
                                        if (isMenuActive($childMenu) && !empty($childMenu['children'])) {
                                            $activeSubChildren = $childMenu['children'];
                                            $activeParentTitle = $childMenu['title'];
                                            break 3;
                                        }
                                    }
                                }
                            }
                        }
                    }
                @endphp

                @if (!empty($activeSubChildren))
                    <li class="nav-item">
                        <div class="btn-group">
                            <button type="button"
                                class="btn bg-success-subtle text-success dropdown-toggle fw-bold d-flex align-items-center gap-2"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti ti-folders"></i> {{ $activeParentTitle }}
                            </button>
                            <ul class="dropdown-menu animated flipInX">
                                @foreach ($activeSubChildren as $subChild)
                                    @php
                                        $isSubChildActive = isMenuActive($subChild);
                                        $subChildUrl =
                                            isset($subChild['route_name']) && Route::has($subChild['route_name'])
                                                ? route($subChild['route_name'])
                                                : (isset($subChild['route']) && Route::has($subChild['route'])
                                                    ? route($subChild['route'])
                                                    : $subChild['url'] ?? '#');
                                    @endphp
                                    <li>
                                        <a class="dropdown-item {{ $isSubChildActive ? 'active bg-success-subtle text-success fw-semibold' : '' }} d-flex align-items-center gap-2"
                                            href="{{ $subChildUrl }}">
                                            <i class="ti ti-point"></i> {{ $subChild['title'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endif
            </ul>

            <div class="navbar-collapse justify-content-end d-flex align-items-center">
                <div class="d-none d-md-block me-4">
                    <span class="fw-semibold text-dark">Warehouse Management System</span>
                </div>
                <ul class="navbar-nav flex-row align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-icon-hover-bg rounded-circle" href="javascript:void(0)" id="themeToggle" aria-label="Toggle Theme">
                            <i class="ti ti-sun fs-6 light-icon d-none"></i>
                            <i class="ti ti-moon fs-6 dark-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center round-36">
                                <i class="ti ti-user"></i>
                            </span>
                            <span class="d-none d-sm-inline fw-semibold">Administrator</span>
                        </span>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

