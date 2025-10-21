<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('build/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('build/images/logo-dark.png') }}" alt="" height="17">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('build/images/logo-sm.png') }}" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="{{ asset('build/images/logo-light.png') }}" alt="" height="17">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>

            @php
                $segment = request()->segment(1);
                $config_menu = config('define.backend_menu');
                //dd($config_menu);
            @endphp

            <ul class="navbar-nav" id="navbar-nav">

                @foreach ($config_menu as $key => $menu)
                    <li class="nav-item {{ in_array($segment, $menu['name']) ? 'active' : '' }}">

                        @if (isset($menu['route']))
                            <a class="nav-link menu-link {{ in_array($segment, $menu['name']) ? 'collapsed active' : '' }}"
                                href="{!! route($menu['route']) !!}">
                            @else
                                <a class="nav-link menu-link {{ in_array($segment, $menu['name']) ? 'collapsed active' : '' }}"
                                    href="{{ '#' . $key }}" data-bs-toggle="collapse" role="button"
                                    aria-expanded="false" aria-controls="{{ $key }}">
                        @endif

                        <i class="{{ $menu['icon'] }}"></i>
                        <span data-key="{{ $menu['title'] }}">
                            {{ $menu['title'] }}
                        </span>
                        @if (isset($menu['subMenu']))
                            <span class="fa arrow"></span>
                        @endif

                        </a>

                        @if (isset($menu['subMenu']))
                            <div class="collapse menu-dropdown {{ in_array($segment, $menu['name']) ? 'show' : '' }} "
                                id="{{ $key }}">
                                <ul class="nav nav-sm flex-column">
                                    @foreach ($menu['subMenu'] as $keysub => $subMenu)
                                        <li class="nav-item">
                                            @if ($subMenu['route'])
                                                <a href="{!! route($subMenu['route']) !!}"
                                                    class="nav-link {{ $segment == htmlspecialchars(strtok($subMenu['route'], '.')) ? 'active' : '' }}"
                                                    data-key="{{ $keysub }}">
                                                @else
                                                    <a href="" class="nav-link" data-key="{{ $keysub }}">
                                            @endif
                                            {{ $subMenu['title'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </li>
                @endforeach

            </ul>

        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->

<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
