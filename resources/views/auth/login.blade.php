<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — FJ Lubricants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #0b1120;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
        }
        .login-left {
            flex: 1.05;
            background: linear-gradient(145deg, #0f172a 0%, #112a26 55%, #064e3b 100%);
            color: #f8fafc;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .login-left .logo-box {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 14px;
            padding: 14px 20px;
            display: inline-block;
            max-width: 220px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }
        .login-left .logo-box img {
            max-height: 64px;
            width: auto;
            display: block;
        }
        .login-left h2 {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            margin: 28px 0 12px;
        }
        .login-left p {
            color: #cbd5e1;
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .feature-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6ee7b7;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12.5px;
            font-weight: 600;
            margin: 0 6px 8px 0;
        }
        .login-right {
            flex: 1;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .mobile-logo {
            display: none;
            text-align: center;
            margin-bottom: 20px;
        }
        .mobile-logo img {
            max-height: 58px;
            width: auto;
        }
        .login-right h3 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .login-right .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }
        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #334155;
        }
        .form-control {
            border-radius: 10px;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            font-size: 14.5px;
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.2);
        }
        .btn-fj {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: #fff;
            font-weight: 700;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            font-size: 15px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-fj:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.3);
        }
        @media (max-width: 768px) {
            .login-left { display: none; }
            .mobile-logo { display: block; }
            .login-right { padding: 36px 24px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <div>
                <div class="logo-box">
                    <img src="{{ asset('welcome-logo.png') }}" alt="FJ Lubricants Logo">
                </div>
                <h2>FJ Lubricants<br>Distribution Portal</h2>
                <p>Complete control over your local &amp; distributor sales, customer ledgers, recoveries, and inventory.</p>
                <div>
                    <span class="feature-pill">Live Ledgers</span>
                    <span class="feature-pill">Sales &amp; Billing</span>
                    <span class="feature-pill">Recoveries</span>
                    <span class="feature-pill">Analytics</span>
                </div>
            </div>
            <div class="small text-white-50">
                &copy; {{ date('Y') }} FJ Lubricants. All rights reserved.
            </div>
        </div>

        <div class="login-right">
            <div class="mobile-logo">
                <img src="{{ asset('welcome-logo.png') }}" alt="FJ Lubricants Logo">
            </div>

            <h3>Welcome Back</h3>
            <p class="subtitle">Sign in to your account to continue</p>

            @if (session('status'))
                <div class="alert alert-success py-2 small">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required autofocus autocomplete="username" placeholder="Enter your email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required autocomplete="current-password" placeholder="Enter your password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label small text-muted" for="remember_me">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none text-success fw-semibold">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-fj">Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>
