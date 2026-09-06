<div class="main-header">
    <div class="main-header-logo">
        <div class="logo-header" data-background-color="purple">
            <a href="dashboard.php" class="logo">
                <img src="{{ asset('admin') }}/assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="40">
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
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item topbar-icon">
                    <a class="nav-link" href="{{ url('/') }}" target="_blank" title="View Website">
                        <i data-lucide="external-link"></i>
                    </a>
                </li>
                <li class="nav-item topbar-user dropdown hidden-caret">
                    <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm">
                            @if (Auth::user()->image)
                            <img src="{{ asset(Auth::user()->image) }}" alt="Image" class="avatar-img rounded-circle">
                            @else
                            <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded-circle">
                            @endif
                        </div>
                        <span class="profile-username">
                            <span class="op-7"></span> <span class="fw-bold">{{ Auth::user()->name }}</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <div class="dropdown-user-scroll scrollbar-outer">
                            <li>
                                <div class="user-box">
                                    <div class="avatar-lg">
                                        @if (Auth::user()->image)
                                        <img src="{{ asset(Auth::user()->image) }}" alt="Image" class="avatar-img rounded">
                                        @else
                                        <img src="{{ asset('admin/assets/img/profile.jpg') }}" alt="Default" class="avatar-img rounded">
                                        @endif
                                    </div>
                                    <div class="u-text">
                                        <h4>{{ Auth::user()->name }}</h4>
                                        <p class="text-muted">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i data-lucide="user" style="width:15px;height:15px"></i> My Profile
                                </a>
                                @if(session('impersonator_id'))
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('users.leave-impersonation') }}">
                                    <i data-lucide="log-out" style="width:15px;height:15px"></i> Leave Impersonation
                                </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                        <i data-lucide="log-out" style="width:15px;height:15px"></i> Logout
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
