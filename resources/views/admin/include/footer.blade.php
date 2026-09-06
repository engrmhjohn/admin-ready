<footer class="footer">
    <div class="container-fluid">
        <nav class="pull-left">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link fw-bold text-dark" href="{{ url('/') }}" target="_blank">
                        @if (isset($setting) && $setting->company_name)
                            &copy; {{ date('Y') }}, {{ $setting->company_name }}
                        @endif
                    </a>
                </li>
            </ul>
        </nav>
        <div class="copyright ms-auto">
            Made with <i class="fa fa-heart heart text-dark"></i> by <a class="fw-bold text-dark" target="_blank" href="https://www.linkedin.com/in/engrmhjohn/">M.H. John</a>
        </div>
    </div>
</footer>