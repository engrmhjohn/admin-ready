<!-- Sidebar -->
<div class="sidebar sidebar-style-2">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header">
            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center gap-2 text-decoration-none">
                @if (isset($setting) && $setting->main_logo)
                    <img src="{{ asset($setting->main_logo) }}" alt="navbar brand" class="navbar-brand" height="38">
                @else
                    <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm" style="width:36px;height:36px;background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;">
                        <i data-lucide="zap" style="width:20px;height:20px"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="fw-bold text-dark fs-5 lh-1" style="letter-spacing:-0.5px;">ONESKY</span>
                    </div>
                @endif
            </a>
            <div class="nav-toggle ms-auto">
                <button class="btn btn-toggle toggle-sidebar" style="color: #000000 !important;">
                    <i class="gg-menu-right" style="color: #000000 !important;"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler" style="color: #000000 !important;">
                    <i class="gg-menu-left" style="color: #000000 !important;"></i>
                </button>
            </div>
            <button class="topbar-toggler more" style="color: #000000 !important;">
                <i class="gg-more-vertical-alt" style="color: #000000 !important;"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <!-- Section: MAIN -->
                <li class="nav-section-title">MAIN MENU</li>
                <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Section: ADMINISTRATION -->
                @if(auth()->user()->can('user-view') || auth()->user()->can('setting-view'))
                <li class="nav-section-title">ADMINISTRATION</li>
                @endif

                @can('user-view')
                <li class="nav-item submenu {{ request()->routeIs('users*', 'roles*', 'permissions*') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#users" aria-expanded="{{ request()->routeIs('users*', 'roles*', 'permissions*') ? 'true' : 'false' }}">
                        <i data-lucide="users"></i>
                        <p>User Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->routeIs('users*', 'roles*', 'permissions*') ? 'show' : '' }}" id="users">
                        <ul class="nav nav-collapse pb-0">
                            @can('user-view')
                            <li class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                                <a href="{{ route('users.index') }}">
                                    <span class="sub-item">Users</span>
                                </a>
                            </li>
                            @endcan
                            @can('user-trashed')
                            <li class="{{ request()->routeIs('users.trashed') ? 'active' : '' }}">
                                <a href="{{ route('users.trashed') }}">
                                    <span class="sub-item">Trashed Users</span>
                                </a>
                            </li>
                            @endcan
                            @can('role-view')
                            <li class="{{ request()->routeIs('roles*') ? 'active' : '' }}">
                                <a href="{{ route('roles.index') }}">
                                    <span class="sub-item">Roles</span>
                                </a>
                            </li>
                            @endcan
                            @can('permission-view')
                            <li class="{{ request()->routeIs('permissions*') ? 'active' : '' }}">
                                <a href="{{ route('permissions.index') }}">
                                    <span class="sub-item">Permissions</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
                @endcan

                <li class="nav-item submenu {{ request()->routeIs('settings*') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#website" aria-expanded="{{ request()->routeIs('settings*') ? 'true' : 'false' }}">
                        <i data-lucide="globe"></i>
                        <p>Website Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->routeIs('settings*') ? 'show' : '' }}" id="website">
                        <ul class="nav nav-collapse pb-0">
                            @can('setting-view')
                            <li class="{{ request()->routeIs('settings.index') ? 'active' : '' }}">
                                <a href="{{ route('settings.index') }}">
                                    <span class="sub-item">Settings</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
