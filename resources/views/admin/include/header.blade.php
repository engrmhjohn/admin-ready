<div class="main-header">
    <div class="main-header-logo">
        <div class="logo-header" data-background-color="purple">
            <a href="{{ route('dashboard') }}" class="logo text-decoration-none">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-3 p-2" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); width: 34px; height: 34px;">
                        <i data-lucide="shield-check" style="width:18px;height:18px;color:#ffffff"></i>
                    </div>
                    <span class="fw-extrabold text-white fs-5 tracking-tight">ADMIN<span style="color:#818cf8;">READY</span></span>
                </div>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>
    <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom" data-background-color="purple">
        <div class="container-fluid">
            <!-- Left Header Badge / Title -->
            <div class="d-none d-md-flex align-items-center gap-2">
                <span class="badge badge-primary-soft px-3 py-2 rounded-pill font-semibold" style="font-size:0.775rem;">
                    <i data-lucide="sparkles" class="me-1" style="width:14px;height:14px;"></i> Enterprise Dashboard
                </span>
            </div>

            <!-- Right Header Actions -->
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center gap-2">
                <li class="nav-item topbar-icon">
                    <a class="nav-link" href="{{ url('/') }}" target="_blank" title="View Live Website">
                        <i data-lucide="globe" class="text-dark"></i>
                    </a>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret">
                    <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm position-relative">
                            @if (Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" alt="Image" class="avatar-img rounded-circle border border-2 border-primary">
                            @else
                            <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded-circle border border-2 border-primary">
                            @endif
                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle" style="width:10px;height:10px;"></span>
                        </div>
                        <span class="profile-username">
                            <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <div class="dropdown-user-scroll scrollbar-outer">
                            <li>
                                <div class="user-box">
                                    <div class="avatar-lg position-relative">
                                        @if (Auth::user()->image)
                                        <img src="{{ asset(Auth::user()->image) }}" alt="Image" class="avatar-img rounded-circle border border-2 border-primary">
                                        @else
                                        <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded-circle border border-2 border-primary">
                                        @endif
                                    </div>
                                    <div class="u-text">
                                        <h4>{{ Auth::user()->name }}</h4>
                                        <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                                        <span class="badge badge-success-soft px-2 py-1" style="font-size: 0.7rem;">Active Session</span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i data-lucide="user" style="width:16px;height:16px"></i> Edit Profile
                                </a>
                                @if(session('impersonator_id'))
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-warning" href="{{ route('users.leave-impersonation') }}">
                                    <i data-lucide="log-out" style="width:16px;height:16px"></i> Leave Impersonation
                                </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i data-lucide="log-out" style="width:16px;height:16px"></i> Log Out
                                    </a>
                                </form>
                            </li>
                        </div>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
