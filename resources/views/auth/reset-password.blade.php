<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
                    <h3>Set New Password</h3>
                    <p>Enter your email and new password to complete the reset process.</p>
                </div>

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" class="form-control @error('email') error @enderror"
                                   id="email" name="email" value="{{ old('email', $request->email) }}"
                                   placeholder="you@example.com" required autofocus autocomplete="username">
                            <i class='bx bx-envelope input-icon'></i>
                        </div>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <div class="input-wrapper">
                            <input type="password" class="form-control @error('password') error @enderror"
                                   id="password" name="password"
                                   placeholder="Create a strong password" required autocomplete="new-password">
                            <i class='bx bx-lock-alt input-icon'></i>
                        </div>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="input-wrapper">
                            <input type="password" class="form-control @error('password_confirmation') error @enderror"
                                   id="password_confirmation" name="password_confirmation"
                                   placeholder="Repeat your password" required autocomplete="new-password">
                            <i class='bx bx-lock-alt input-icon'></i>
                        </div>
                        @error('password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">Reset Password</button>

                    <div class="auth-footer">
                        Remember your password? <a href="{{ route('login') }}">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
