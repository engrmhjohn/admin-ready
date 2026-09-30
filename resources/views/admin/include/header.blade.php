<div class="main-header">
    <div class="main-header-logo">
        <div class="logo-header">
            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center gap-2 text-decoration-none">
                @if (isset($setting) && $setting->main_logo)
                    <img src="{{ asset($setting->main_logo) }}" alt="Logo" class="navbar-brand" height="36">
                @else
                    <div class="brand-icon text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm" style="width:34px;height:34px;background:linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                        <i data-lucide="zap" style="width:18px;height:18px"></i>
                    </div>
                    <span class="fw-bold text-dark fs-5 tracking-tight">ONESKY</span>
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
    </div>
    <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom bg-white shadow-sm">
        <div class="container-fluid">
            <!-- Left Side Quick Brand Badge -->
            <div class="d-none d-md-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1-5 fw-semibold text-xs">
                    <i data-lucide="shield-check" style="width:14px;height:14px" class="me-1"></i> Admin Portal
                </span>
            </div>

            <!-- Right Side Topbar Navigation -->
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="btn btn-sm btn-light border text-dark d-inline-flex align-items-center gap-1 font-medium rounded-3 px-3 py-1-5 shadow-sm" href="{{ url('/') }}" target="_blank" title="View Public Portal">
                        <i data-lucide="external-link" style="width:14px;height:14px" class="text-primary"></i>
                        <span class="d-none d-sm-inline">Public Portal</span>
                    </a>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret ms-1">
                    <a class="dropdown-toggle profile-pic d-flex align-items-center gap-2 text-decoration-none p-1.5 rounded-pill bg-light border hover-shadow" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm position-relative">
                            @if (Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" alt="User" class="avatar-img rounded-circle border border-2 border-white">
                            @else
                            <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded-circle border border-2 border-white">
                            @endif
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"></span>
                        </div>
                        <div class="profile-username d-none d-lg-flex flex-column text-start me-2">
                            <span class="fw-bold text-dark lh-sm" style="font-size:0.85rem;">{{ Auth::user()->name }}</span>
                            <span class="text-muted text-xs lh-xs" style="font-size:0.75rem;">
                                {{ Auth::user()->roles->first()?->name ?? (Auth::user()->is_superadmin ? 'Super Admin' : 'Employee') }}
                            </span>
                        </div>
                        <i data-lucide="chevron-down" style="width:14px;height:14px" class="text-muted me-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn shadow-lg border-0 rounded-4 mt-2 p-0" style="min-width: 250px; overflow: hidden;">
                        <div class="p-3 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-md">
                                    @if (Auth::user()->image)
                                    <img src="{{ asset(Auth::user()->image) }}" alt="Image" class="avatar-img rounded-circle border border-2 border-white">
                                    @else
                                    <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded-circle border border-2 border-white">
                                    @endif
                                </div>
                                <div class="u-text text-white">
                                    <h6 class="fw-bold mb-0 text-white">{{ Auth::user()->name }}</h6>
                                    <p class="text-white-50 small mb-1.5" style="font-size:0.78rem;">{{ Auth::user()->email }}</p>
                                    <span class="badge bg-white text-primary fw-bold text-xs px-2.5 py-1 rounded-pill shadow-sm">
                                        {{ Auth::user()->roles->first()?->name ?? (Auth::user()->is_superadmin ? 'Super Admin' : 'Employee') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="p-2">
                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="{{ route('profile.edit') }}">
                                <i data-lucide="user" style="width:16px;height:16px" class="text-primary"></i> My Profile
                            </a>
                            @if(session('impersonator_id'))
                            <div class="dropdown-divider my-1"></div>
                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-warning" href="{{ route('users.leave-impersonation') }}">
                                <i data-lucide="log-out" style="width:16px;height:16px"></i> Leave Impersonation
                            </a>
                            @endif
                            <div class="dropdown-divider my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-danger" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i data-lucide="log-out" style="width:16px;height:16px"></i> Logout
                                </a>
                            </form>
                        </div>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
