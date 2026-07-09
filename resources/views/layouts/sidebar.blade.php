{{-- Navigasi utama WMS; menu fitur akan ditambahkan sesuai permission pada tahap berikutnya. --}}
<aside class="left-sidebar with-vertical">
    <div class="d-flex flex-column h-100">
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}"
                class="text-nowrap logo-img d-flex align-items-center gap-2 text-decoration-none">
                <span
                    class="brand-mark rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold">DBM</span>
                <span class="fs-5 fw-semibold text-dark">Next DBM WMS</span>
            </a>
            <button class="btn btn-sm btn-light d-xl-none sidebar-close" type="button" data-sidebar-toggle
                aria-label="Tutup navigasi">
                <i class="ti ti-x"></i>
            </button>
        </div>

        <nav class="sidebar-nav scroll-sidebar grow" aria-label="Navigasi utama">
            <ul id="sidebarnav">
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
                @endphp

                @foreach(config('menu.sidebar', []) as $group)
                    @if(isset($group['menu_label']))
                        <li class="nav-small-cap {{ $group['class'] ?? '' }}">
                            <i class="ti {{ $group['icon'] ?? 'ti-dots' }} nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">{{ $group['menu_label'] }}</span>
                        </li>
                    @endif

                    @if(isset($group['children']))
                        @foreach($group['children'] as $parentMenu)
                            @php $isParentActive = isMenuActive($parentMenu); @endphp
                            
                            @if(!empty($parentMenu['children']))
                                @php $collapseId = 'collapse-' . \Illuminate\Support\Str::slug($parentMenu['title']); @endphp
                                <li class="sidebar-item">
                                    <a class="sidebar-link has-arrow {{ $isParentActive ? 'active' : '' }}" href="#{{ $collapseId }}" data-bs-toggle="collapse" aria-expanded="{{ $isParentActive ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                                        <span><i class="ti {{ $parentMenu['icon'] ?? 'ti-layout-dashboard' }}"></i></span>
                                        <span class="hide-menu">{{ $parentMenu['title'] }}</span>
                                    </a>
                                    <ul id="{{ $collapseId }}" aria-expanded="{{ $isParentActive ? 'true' : 'false' }}" class="collapse first-level {{ $isParentActive ? 'show' : '' }}">
                                        @foreach($parentMenu['children'] as $childMenu)
                                            @php 
                                                $isChildActive = isMenuActive($childMenu);
                                                
                                                // Resolve URL: if this menu has no route but has children, use the first child's route
                                                if (isset($childMenu['route_name']) && Route::has($childMenu['route_name'])) {
                                                    $childUrl = route($childMenu['route_name']);
                                                } elseif (isset($childMenu['route']) && Route::has($childMenu['route'])) {
                                                    $childUrl = route($childMenu['route']);
                                                } elseif (isset($childMenu['children']) && count($childMenu['children']) > 0) {
                                                    $firstChild = $childMenu['children'][0];
                                                    $childUrl = isset($firstChild['route_name']) && Route::has($firstChild['route_name']) ? route($firstChild['route_name']) : (isset($firstChild['route']) && Route::has($firstChild['route']) ? route($firstChild['route']) : $firstChild['url'] ?? '#');
                                                } else {
                                                    $childUrl = $childMenu['url'] ?? '#';
                                                }
                                            @endphp
                                            <li class="sidebar-item">
                                                <a href="{{ $childUrl }}" class="sidebar-link {{ $isChildActive ? 'active' : '' }}">
                                                    <span><i class="ti ti-point"></i></span>
                                                    <span class="hide-menu">{{ $childMenu['title'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                @php
                                    $parentUrl = (isset($parentMenu['route_name']) && Route::has($parentMenu['route_name'])) ? route($parentMenu['route_name']) : ((isset($parentMenu['route']) && Route::has($parentMenu['route'])) ? route($parentMenu['route']) : ($parentMenu['url'] ?? '#'));
                                @endphp
                                <li class="sidebar-item">
                                    <a class="sidebar-link {{ $isParentActive ? 'active' : '' }}" href="{{ $parentUrl }}" @if($isParentActive) aria-current="page" @endif>
                                        <span><i class="ti {{ $parentMenu['icon'] ?? 'ti-layout-dashboard' }}"></i></span>
                                        <span class="hide-menu">{{ $parentMenu['title'] }}</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="sidebar-footer hide-menu mx-3 mb-3 p-3 rounded-3 bg-light">
            <div class="d-flex align-items-center gap-2">
                <span
                    class="round-36 rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center">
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
