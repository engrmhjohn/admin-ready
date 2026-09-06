<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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
                    <h3>Sign In</h3>
                    <p>Enter your credentials to continue</p>
                </div>

                @if (session('status'))
                    <div class="alert-message alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" class="form-control @error('email') error @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="you@example.com" required autofocus autocomplete="username">
                            <i class='bx bx-envelope input-icon'></i>
                        </div>
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" class="form-control @error('password') error @enderror"
                                   id="password" name="password"
                                   placeholder="Enter your password" required autocomplete="current-password">
                            <i class='bx bx-lock-alt input-icon'></i>
                        </div>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-options">
                        <label class="form-check-custom">
                            <input type="checkbox" id="remember_me" name="remember">
                            <label for="remember_me">Remember me</label>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot your password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn-submit">Sign In</button>

                    @if (Route::has('register'))
                    <div class="auth-footer">
                        Don't have an account? <a href="{{ route('register') }}">Create one</a>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</body>
</html>
