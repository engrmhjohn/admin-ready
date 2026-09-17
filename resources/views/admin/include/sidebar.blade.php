<!-- Sidebar -->
<div class="sidebar sidebar-style-2" data-background-color="purple">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="purple">
            <a href="{{ route('dashboard') }}" class="logo text-decoration-none">
                @if (isset($setting) && $setting->alternative_logo)
                    <img src="{{ asset($setting->alternative_logo) }}" alt="navbar brand" class="navbar-brand" height="38">
                @else
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex align-items-center justify-content-center rounded-3 p-2" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); width: 36px; height: 36px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);">
                            <i data-lucide="shield-check" style="width:20px;height:20px;color:#ffffff"></i>
                        </div>
                        <span class="fw-extrabold text-white fs-5 tracking-tight" style="letter-spacing: -0.02em;">ADMIN<span style="color:#818cf8;">READY</span></span>
                    </div>
                @endif
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i data-lucide="layout-dashboard"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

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
                                    <span class="sub-item">Users List</span>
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

                @can('setting-view')
                <li class="nav-item submenu {{ request()->routeIs('settings*') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#website">
                        <i data-lucide="globe"></i>
                        <p>Website Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->routeIs('settings*') ? 'show' : '' }}" id="website">
                        <ul class="nav nav-collapse pb-0">
                            <li class="{{ request()->routeIs('settings.index') ? 'active' : '' }}">
                                <a href="{{ route('settings.index') }}">
                                    <span class="sub-item">General Settings</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endcan
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
