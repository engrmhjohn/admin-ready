<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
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
                    <h3>Reset Password</h3>
                    <p>Forgot your password? No problem. Enter your email and we'll send you a reset link.</p>
                </div>

                @if (session('status'))
                    <div class="alert-message alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" class="form-control @error('email') error @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="you@example.com" required autofocus>
                            <i class='bx bx-envelope input-icon'></i>
                        </div>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">Email Password Reset Link</button>

                    <div class="auth-footer">
                        Remember your password? <a href="{{ route('login') }}">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
