<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Watch Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg: #050505;
            --panel: #111111;
            --primary: #d4a63f;
            --line: rgba(255, 255, 255, 0.08);
            --muted: #888888;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* Ambient Background */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(212, 166, 63, 0.05) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            z-index: 0;
        }

        .auth-card {
            background: var(--panel);
            border: 1px solid var(--line);
            width: 100%;
            max-width: 450px;
            padding: 50px;
            position: relative;
            z-index: 1;
            box-shadow: 0 40px 100px rgba(0,0,0,0.8);
        }

        .auth-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 40px;
        }

        .auth-brand svg {
            width: 30px;
            height: 30px;
            color: var(--primary);
        }

        .auth-brand h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 0;
        }

        .auth-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            text-align: center;
        }

        .auth-subtitle {
            color: var(--muted);
            text-align: center;
            margin-bottom: 40px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--line);
            padding: 14px 20px;
            color: #fff;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.06);
            outline: none;
        }

        .input-wrapper .form-control {
            padding-right: 52px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            cursor: pointer;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .btn-auth {
            display: block;
            width: 100%;
            background: var(--primary);
            color: #000;
            border: none;
            padding: 16px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s;
        }

        form {
            width: 100%;
        }

        .btn-auth:hover {
            background: #fff;
            transform: translateY(-2px);
        }

        .auth-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        .auth-footer a {
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
            transition: color 0.3s;
        }

        .auth-footer a:hover {
            color: var(--primary);
        }

        .back-to-home {
            position: absolute;
            top: 40px;
            left: 40px;
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .back-to-home:hover {
            color: #fff;
        }

        .invalid-feedback {
            color: #ff4d4f;
            font-size: 12px;
            margin-top: 8px;
            display: block;
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="back-to-home">
        <i class="bi bi-arrow-left"></i> Quay lại trang chủ
    </a>

    <div class="auth-card">
        <div class="auth-brand">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12,2C6.47,2,2,6.47,2,12s4.47,10,10,10s10-4.47,10-10S17.53,2,12,2z M12,20c-4.41,0-8-3.59-8-8s3.59-8,8-8s8,3.59,8,8 S16.41,20,12,20z M12.5,7H11v6l5.2,3.1l0.8-1.2L12.5,12.5V7z"/>
            </svg>
            <h2>Watch Store</h2>
        </div>

        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Đăng nhập tài khoản</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tài khoản / Username</label>
                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Nhập tên đăng nhập" required autofocus>
                @error('username')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Mật khẩu</label>
                <div class="input-wrapper">
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    <i class="bi bi-eye password-toggle"></i>
                </div>
                @error('password')
                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <button type="submit" class="btn-auth">Đăng Nhập</button>

            <div class="auth-footer">
                Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a>
            </div>
        </form>
    </div>

    <script>
        document.querySelector('.password-toggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>
