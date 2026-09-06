<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email</title>
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/login-register.css') }}">
    <link rel="icon" href="{{ asset('admin/assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon"/>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-right">
                <div class="auth-header">
                    <h3>Email Verification</h3>
                    <p>Thanks for signing up! Before getting started, please verify your email address by clicking the link we sent you. If you didn't receive it, we'll gladly send another.</p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert-message alert-success">
                        A new verification link has been sent to the email address you provided during registration.
                    </div>
                @endif

                <div class="d-flex gap-2 mt-4">
                    <form method="POST" action="{{ route('verification.send') }}" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn-submit w-100">
                            <i class='bx bx-envelope'></i> Resend Verification Email
                        </button>
                    </form>
                    <form method="POST" action="{{ route('logout') }}" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn-submit btn-submit-secondary w-100">
                            <i class='bx bx-log-out'></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
