<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="BlastMU Portal Login">
    <meta name="author" content="BlastMU">

    <title>BlastMU - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="{{ asset('assets/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <style>
        :root {
            --accent-blue: #2563eb;
            --accent-blue-dark: #1e40af;
            --accent-blue-light: #3b82f6;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #eff6ff 0%, #dbeafe 50%, #bfdbfe 100%);
            position: relative;
            overflow: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }

        /* Floating blobs */
        .glow-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }
        .blob-1 {
            width: 500px; height: 500px;
            background: rgba(37, 99, 235, 0.12);
            top: -100px; left: -100px;
        }
        .blob-2 {
            width: 400px; height: 400px;
            background: rgba(59, 130, 246, 0.1);
            bottom: -80px; right: -80px;
        }
        .blob-3 {
            width: 300px; height: 300px;
            background: rgba(147, 197, 253, 0.15);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Login Card */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 960px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 28px;
            box-shadow:
                0 8px 32px rgba(37, 99, 235, 0.12),
                0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            display: flex;
            min-height: 520px;
        }

        /* Left Panel */
        .login-panel-left {
            flex: 1;
            background: linear-gradient(145deg, var(--accent-blue-dark) 0%, var(--accent-blue) 50%, var(--accent-blue-light) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }

        .login-panel-left::before {
            content: '';
            position: absolute;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            top: -60px; right: -60px;
        }

        .login-panel-left::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            bottom: -50px; left: -40px;
        }

        .brand-logo {
            width: 90px;
            height: auto;
            margin-bottom: 24px;
            filter: brightness(0) invert(1) drop-shadow(0 4px 16px rgba(0,0,0,0.2));
            position: relative;
            z-index: 1;
        }

        .brand-name {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }

        .brand-tagline {
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            text-align: center;
            margin-top: 12px;
            line-height: 1.6;
            max-width: 220px;
            position: relative;
            z-index: 1;
        }

        .brand-badge {
            margin-top: 28px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        /* Right Panel */
        .login-panel-right {
            flex: 1;
            padding: 50px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 36px;
        }

        /* Form Inputs */
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            z-index: 2;
        }

        .input-icon input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            color: var(--text-dark);
            background: #f8faff;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-icon input:focus {
            border-color: var(--accent-blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .input-icon input::placeholder {
            color: #b0bac9;
        }

        /* Alert */
        .alert-custom {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            color: #dc2626;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Remember Me */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .custom-check {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
            color: var(--text-muted);
        }

        .custom-check input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--accent-blue);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--accent-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: var(--accent-blue-dark);
            text-decoration: underline;
        }

        /* Login Button */
        .btn-login-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--accent-blue-dark) 100%);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.35);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(37, 99, 235, 0.5);
        }

        .btn-login-submit:active {
            transform: translateY(0);
        }

        /* Error text */
        .field-error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
            }

            .login-panel-left {
                padding: 36px 24px;
                min-height: auto;
            }

            .brand-logo {
                width: 64px;
            }

            .brand-name {
                font-size: 24px;
            }

            .login-panel-right {
                padding: 36px 28px;
            }
        }
    </style>
</head>

<body>
    <!-- Background blobs -->
    <div class="glow-blob blob-1"></div>
    <div class="glow-blob blob-2"></div>
    <div class="glow-blob blob-3"></div>

    <div class="login-wrapper">
        <div class="login-card">

            <!-- Left Branding Panel -->
            <div class="login-panel-left d-none d-md-flex">
                <img src="{{ asset('assets/img/Logo-mono.png') }}" alt="BlastMU Logo" class="brand-logo">
                <div class="brand-name">BlastMU</div>
                <p class="brand-tagline">WhatsApp Gateway &amp; Broadcast System Profesional</p>
                <div class="brand-badge">
                    <i class="fab fa-whatsapp"></i>
                    Realtime &amp; Terjadwal
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="login-panel-right">
                <!-- Mobile Logo -->
                <div class="d-flex d-md-none align-items-center gap-2 mb-4" style="gap:10px;">
                    <img src="{{ asset('assets/img/Logo-mono.png') }}" alt="BlastMU" style="height:36px;filter:hue-rotate(0deg)">
                    <span style="font-family:'Outfit',sans-serif;font-weight:800;font-size:22px;color:var(--accent-blue);letter-spacing:1px;">BlastMU</span>
                </div>

                <h1 class="login-title">Selamat Datang! 👋</h1>
                <p class="login-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

                @if(session('error'))
                    <div class="alert-custom">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="input-group-custom">
                        <label for="inputEmail">Alamat Email</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input
                                type="email"
                                id="inputEmail"
                                name="email"
                                placeholder="contoh@email.com"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                            >
                        </div>
                        @error('email')
                            <span class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="input-group-custom">
                        <label for="inputPassword">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input
                                type="password"
                                id="inputPassword"
                                name="password"
                                placeholder="Masukkan password Anda"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                        @error('password')
                            <span class="field-error"><i class="fas fa-circle-exclamation"></i>{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="remember-row">
                        <label class="custom-check">
                            <input type="checkbox" name="remember" id="rememberMe">
                            Ingat saya
                        </label>
                        <a href="{{ '/reset' }}" class="forgot-link">Lupa Password?</a>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-login-submit">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk ke Dashboard
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
