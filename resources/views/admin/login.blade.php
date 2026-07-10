<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - 7Needle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
    
    <style>
        :root {
            --login-glow: rgba(12, 183, 160, 0.15);
            --login-border: rgba(12, 183, 160, 0.3);
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #111111;
            background-image:
                radial-gradient(circle at 80% 20%, rgba(12, 183, 160, 0.25) 0%, transparent 65%),
                radial-gradient(circle at 10% 90%, rgba(12, 183, 160, 0.2) 0%, transparent 55%),
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 40px 40px, 40px 40px;
            position: relative;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo img {
            height: 42px;
            width: auto;
            object-fit: contain;
            filter: invert(1) hue-rotate(180deg);
            margin: 0 auto;
        }

        .login-card {
            background: rgba(18, 21, 28, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-lg);
            padding: 40px;
            position: relative;
            overflow: hidden;
            transition: border-color var(--transition), box-shadow var(--transition);
        }

        .login-card:hover {
            border-color: var(--login-border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px var(--login-glow);
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), #00d4ff);
        }

        .login-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .login-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 14px;
            color: var(--text-gray);
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-gray);
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light-gray);
            pointer-events: none;
            transition: color var(--transition);
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 44px !important;
            background: rgba(11, 13, 16, 0.6);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            color: var(--text-dark);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition), background-color var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            background: rgba(11, 13, 16, 0.9);
            box-shadow: 0 0 0 3px rgba(12, 183, 160, 0.15);
        }

        .form-control:focus + .input-icon {
            color: var(--primary-blue);
        }

        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 14px;
            background: var(--primary-blue);
            color: #ffffff;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color var(--transition), transform var(--transition), box-shadow var(--transition);
            margin-top: 10px;
        }

        .btn-login:hover {
            background: var(--primary-blue-hover);
            box-shadow: 0 4px 12px rgba(12, 183, 160, 0.3);
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            color: #f87171;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            color: #34d399;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .back-to-home {
            text-align: center;
            margin-top: 24px;
        }

        .back-to-home a {
            font-size: 13px;
            color: var(--text-gray);
            transition: color var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-to-home a:hover {
            color: var(--primary-blue);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>



    <div class="login-wrapper">
        <div class="login-logo">
            <a href="/">
                <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo">
            </a>
        </div>

        <div class="login-card">
            <div class="login-header">
                <h2>Admin Panel</h2>
                <p>Enter credentials to access the 7Needle dashboard</p>
            </div>

            <!-- Error Alerts -->
            @if ($errors->has('login_error'))
                <div class="alert-error">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ $errors->first('login_error') }}</span>
                </div>
            @endif

            <!-- Session Success Alerts -->
            @if (session('success'))
                <div class="alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" class="form-control" placeholder="Email or Username" value="{{ old('username') }}" required autocomplete="username">
                        <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••••••" required autocomplete="current-password">
                        <svg class="input-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Access Dashboard
                </button>
            </form>
        </div>

        <div class="back-to-home">
            <a href="/">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to main website
            </a>
        </div>
    </div>

</body>
</html>
