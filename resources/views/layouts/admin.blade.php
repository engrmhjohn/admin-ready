<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>@yield('title', 'Admin Dashboard')</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (isset($setting) && $setting->favicon)
    <link rel="icon" href="{{ asset($setting->favicon) }}" type="image/x-icon"/>
    @endif

    <!-- Google Fonts - Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

	<!-- CSS Files -->
	<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/plugins.min.css">
	<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/kaiadmin.min.css">
	<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/fonts.min.css">

    <!-- Box Icons -->
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Dropify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropify@0.2.2/dist/css/dropify.min.css">

    <!-- Animate.css (for SweetAlert2 bounce) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

	<!-- Custom CSS -->
	<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/custom.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            background-color: #f8fafc !important;
            color: #1e293b;
        }
        .select2-dropdown { z-index: 9999 !important; }
        .select2-search__field { width: 100% !important; }
    </style>

    @stack('styles')
</head>
<body>
	<div class="wrapper">
		@include('admin.include.sidebar')
		<div class="main-panel">
			@include('admin.include.header')
            @if(session('impersonator_id'))
            <div class="alert alert-warning text-center rounded-0 m-0 py-2" style="background:#fff3cd;">
                <strong class="me-2"><i class='bx bx-incognito'></i> Impersonating:</strong>
                <span class="me-3">{{ auth()->user()->name }} ({{ auth()->user()->email ?? '' }})</span>
                <a href="{{ route('users.leave-impersonation') }}" class="btn btn-sm btn-warning fw-bold">
                    <i class='bx bx-log-out'></i> Leave
                </a>
            </div>
            @endif
            @yield('content')
            @include('admin.include.footer')
		</div>
	</div>

	<!-- Core JS -->
	<script src="{{ asset('admin') }}/assets/js/core/jquery-3.7.1.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/core/popper.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/core/bootstrap.min.js"></script>

	<!-- Plugins -->
	<script src="{{ asset('admin') }}/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/chart.js/chart.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/chart-circle/circles.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/datatables/datatables.min.js"></script>
	<!-- bootstrap-notify removed -- using SweetAlert2 toasts -->
	<script src="{{ asset('admin') }}/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/jsvectormap/world.js"></script>
    <script src="{{ asset('admin') }}/assets/js/plugin/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/sweetalert/sweetalert.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/plugin/summernote/summernote-lite.min.js"></script>
    <script src="{{ asset('admin') }}/assets/js/plugin/select2/select2.full.min.js"></script>
	<script src="{{ asset('admin') }}/assets/js/plugin/webfont/webfont.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Dropify -->
    <script src="https://cdn.jsdelivr.net/npm/dropify@0.2.2/dist/js/dropify.min.js"></script>

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

	<!-- Kaiadmin JS -->
	<script src="{{ asset('admin') }}/assets/js/kaiadmin.min.js"></script>

    <!-- Global Initialization -->
    <script>
        WebFont.load({
            google: {"families":["Public Sans:300,400,500,600,700"]},
            custom: {"families":["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
            active: function() { sessionStorage.fonts = true; }
        });

        // SweetAlert2 Toast
        window.Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            showClass: { popup: 'animate__animated animate__bounceInRight' },
            hideClass: { popup: 'animate__animated animate__bounceOutRight' },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
        const Toast = window.Toast;

        $(document).ready(function() {

            // Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // DataTables
            $('.basic-datatables').DataTable();

            // Flatpickr
            if (typeof flatpickr !== 'undefined') {
                $('.datepicker').each(function() {
                    if (!this._flatpickr) {
                        flatpickr(this, { dateFormat: 'F j, Y', allowInput: true });
                    }
                });
                $('.datetimepicker').each(function() {
                    if (!this._flatpickr) {
                        flatpickr(this, { enableTime: true, dateFormat: 'F j, Y H:i', allowInput: true });
                    }
                });
                $('.timepicker').each(function() {
                    if (!this._flatpickr) {
                        flatpickr(this, { enableTime: true, noCalendar: true, dateFormat: 'H:i', allowInput: true });
                    }
                });
            }

            // Dropify
            if (typeof $.fn.dropify !== 'undefined') {
                $('.dropify').dropify({
                    messages: { default: 'Drag & drop or click', remove: 'Remove' }
                });
            }

            // Select2
            $('.select2').select2({ theme: "bootstrap", width: "100%" });
            $('.multipleSelect2').select2({ theme: "bootstrap", placeholder: "--Select--", width: "100%" });
            $('.multiple-states').select2({ theme: "bootstrap" });

            // Tagsinput
            $('.tagsinput').tagsinput({ tagClass: 'badge-info' });

            // Summernote
            $('.summernote').summernote({
                placeholder: '',
                fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Times New Roman'],
                tabsize: 2, height: 300,
                lineHeights: ['0.5', '1', '1.5', '2', '2.5', '3'],
                callbacks: {
                    onPaste: function (e) {
                        e.preventDefault();
                        var text = (e.originalEvent || e).clipboardData.getData('text/plain');
                        document.execCommand('insertText', false, text);
                    }
                }
            });

            // Toast notifications (SweetAlert2)
            @if(session('success'))
                Toast.fire({ icon: 'success', title: '{{ session('success') }}' });
            @endif
            @if(session('danger'))
                Toast.fire({ icon: 'error', title: '{{ session('danger') }}' });
            @endif
            @if(session('error'))
                Toast.fire({ icon: 'error', title: '{{ session('error') }}' });
            @endif
            @if (!empty($errors->all()))
                @foreach ($errors->all() as $error)
                    Toast.fire({ icon: 'warning', title: '{{ $error }}' });
                @endforeach
            @endif

            // Color picker
            $(".customColorInput, .customColorTextInput").on("input", function() {
                var val = $(this).val();
                $(this).siblings(".customColorInput, .customColorTextInput").val(val);
                localStorage.setItem("bodyColor", val);
            });

            // Sweet alerts
            $('.delete_sweet_alert').click(function(e) {
                e.preventDefault();
                var form = $(this).closest("form");
                Swal.fire({
                    title: 'Do you want to delete this?',
                    text: "Once deleted, you will not be able to recover this!",
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#3085d6', cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it'
                }).then(function(r) { if (r.isConfirmed) form.submit(); });
            });

            $('.toggle_sweet_alert').click(function(e) {
                e.preventDefault();
                var form = $(this).closest("form");
                Swal.fire({
                    title: 'Do you want to change the status?',
                    text: "This will immediately update the status.",
                    icon: 'info', showCancelButton: true,
                    confirmButtonColor: '#ffc107', cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, change status'
                }).then(function(r) { if (r.isConfirmed) form.submit(); });
            });

            $('.restore_sweet_alert').click(function(e) {
                e.preventDefault();
                var form = $(this).closest("form");
                Swal.fire({
                    title: 'Do you want to restore this user?',
                    text: "This action will reactivate the user account.",
                    icon: 'question', showCancelButton: true,
                    confirmButtonColor: '#17A2B8', cancelButtonColor: '#6C757D',
                    confirmButtonText: 'Yes, restore it'
                }).then(function(r) { if (r.isConfirmed) form.submit(); });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
