<?php
    $errorMessage = $errors->first('name')
        ?: $errors->first('username')
        ?: $errors->first('email')
    ?: $errors->first('phone')
        ?: $errors->first('password');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Watch Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/render.css')); ?>">
    <style>
        :root {
            --line: rgba(36, 87, 245, 0.22);
            --text: #2a2430;
            --muted: #6d6473;
            --accent: #2457f5;
            --accent-2: #1238b7;
            --shadow: 0 24px 80px rgba(30, 20, 40, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            padding: 0;
            background:
                radial-gradient(circle at 12% 18%, rgba(36, 87, 245, 0.13), transparent 24%),
                radial-gradient(circle at 88% 82%, rgba(18, 56, 183, 0.10), transparent 22%),
                linear-gradient(180deg, #f9fbff 0%, #eef2fb 60%, #e8edf9 100%);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.28) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.24) 1px, transparent 1px);
            background-size: 82px 82px;
            opacity: 0.14;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .auth-shell {
            width: min(100%, 760px);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
            flex: 1;
            margin: 0 auto;
            padding: 30px 16px;
        }

        .auth-card {
            width: min(640px, 100%);
            border-radius: 28px;
            border: 1px solid rgba(36, 87, 245, 0.16);
            background: linear-gradient(180deg, #ffffff, #fcfdff);
            box-shadow: var(--shadow);
            padding: 34px 30px 26px;
            position: relative;
            overflow: hidden;
            animation: auth-card-in 0.32s ease;
        }

        .auth-card::before,
        .auth-card::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .auth-card::before {
            width: 220px;
            height: 220px;
            background: rgba(36, 87, 245, 0.10);
            top: -92px;
            left: -72px;
        }

        .auth-card::after {
            width: 176px;
            height: 176px;
            background: rgba(36, 87, 245, 0.07);
            right: -56px;
            bottom: -74px;
        }

        .auth-head {
            text-align: center;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .auth-head h1 {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(42px, 5vw, 56px);
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .auth-head p {
            margin: 10px 0 0;
            color: #5c77d6;
            line-height: 1.2;
            font-size: clamp(18px, 2.3vw, 26px);
        }

        .auth-alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(36, 87, 245, 0.08);
            border: 1px solid rgba(36, 87, 245, 0.22);
            color: #1238b7;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .auth-form {
            display: grid;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .auth-field label {
            display: block;
            margin: 0 0 8px;
            color: #332c39;
            font-size: 18px;
            font-weight: 800;
        }

        .auth-input-shell {
            position: relative;
        }

        .auth-input {
            width: 100%;
            height: 56px;
            border-radius: 15px;
            border: 1.5px solid var(--line);
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            padding: 0 16px;
            font-size: 17px;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .auth-input.has-toggle {
            padding-right: 54px;
        }

        .auth-input::placeholder {
            color: #b1a3af;
        }

        .auth-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(36, 87, 245, 0.14);
            background: #fff;
        }

        .toggle-password {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: var(--accent);
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .toggle-password:hover {
            background: rgba(36, 87, 245, 0.10);
        }

        .toggle-password svg {
            width: 22px;
            height: 22px;
        }

        .auth-button {
            height: 58px;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(180deg, #2a294e, #242744);
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: filter 0.18s ease, transform 0.18s ease;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .auth-button:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }

        .auth-home-hint {
            text-align: center;
            margin: 16px 0 0;
            color: #5e5461;
            font-size: 16px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .auth-home-hint a {
            color: #5e5461;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .auth-footer {
            margin-top: 22px;
            text-align: center;
            color: #5e5461;
            font-weight: 800;
            letter-spacing: 0.01em;
            position: relative;
            z-index: 1;
        }

        .auth-footer a {
            color: #6a59df;
            margin-left: 6px;
        }

        @keyframes auth-card-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 640px) {
            .auth-shell {
                padding: 14px;
            }

            .auth-card {
                padding: 26px 18px 20px;
                border-radius: 22px;
            }

            .auth-head h1 {
                font-size: clamp(34px, 10vw, 44px);
            }

            .auth-head p {
                font-size: 17px;
            }

            .auth-field label {
                font-size: 17px;
            }

            .auth-input {
                font-size: 16px;
                height: 53px;
            }

            .auth-button {
                font-size: 19px;
                height: 54px;
            }

            .auth-home-hint,
            .auth-footer {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <section class="auth-card">
            <div class="auth-head">
                <h1>Đăng Ký</h1>
                <p>Tạo Tài Khoản Mới</p>
            </div>

            <?php if($errorMessage): ?>
                <div class="auth-alert"><?php echo e($errorMessage); ?></div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="<?php echo e(route('register.perform')); ?>">
                <?php echo csrf_field(); ?>

                <div class="auth-field">
                    <label for="field-name">Họ Tên</label>
                    <div class="auth-input-shell">
                        <input id="field-name" class="auth-input" type="text" name="name" placeholder="Nhập Họ Tên Của Bạn" autocomplete="off" value="<?php echo e(old('name')); ?>" required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="field-email">Email</label>
                    <div class="auth-input-shell">
                        <input id="field-email" class="auth-input" type="email" name="email" placeholder="Nhập Email Của Bạn" autocomplete="off" value="<?php echo e(old('email')); ?>" pattern="[A-Za-z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com|live\.com)" title="Email phải có dạng phổ biến như @gmail.com, @yahoo.com, @outlook.com..." required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="field-username">Tài Khoản</label>
                    <div class="auth-input-shell">
                        <input id="field-username" class="auth-input" type="text" name="username" placeholder="Nhập Tên Tài Khoản" autocomplete="off" value="<?php echo e(old('username')); ?>" required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="field-phone">Số Điện Thoại</label>
                    <div class="auth-input-shell">
                        <input id="field-phone" class="auth-input" type="text" name="phone" placeholder="Nhập Số Điện Thoại" autocomplete="off" value="<?php echo e(old('phone')); ?>" inputmode="numeric" pattern="0[0-9]{9}" maxlength="10" title="Số điện thoại phải bắt đầu bằng 0 và đủ 10 số" required>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="field-password">Mật Khẩu</label>
                    <div class="auth-input-shell">
                        <input id="field-password" class="auth-input has-toggle" type="password" name="password" placeholder="Nhập Mật Khẩu" autocomplete="off" minlength="6" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{6,}" title="Mật khẩu tối thiểu 6 ký tự, có chữ hoa, chữ thường và ký tự đặc biệt" required>
                        <button class="toggle-password" type="button" data-toggle-password aria-label="Hiện hoặc ẩn mật khẩu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1.5 12s3.5-7 10.5-7 10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="field-password-confirmation">Xác Nhận Mật Khẩu</label>
                    <div class="auth-input-shell">
                        <input id="field-password-confirmation" class="auth-input has-toggle" type="password" name="password_confirmation" placeholder="Nhập Lại Mật Khẩu" autocomplete="off" required>
                        <button class="toggle-password" type="button" data-toggle-password aria-label="Hiện hoặc ẩn mật khẩu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1.5 12s3.5-7 10.5-7 10.5 7 10.5 7-3.5 7-10.5 7S1.5 12 1.5 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button class="auth-button" type="submit">Xác Nhận</button>
            </form>

            <div class="auth-home-hint"><a href="<?php echo e(route('dashboard')); ?>">Nhấn để quay lại trang chủ sau khi hoàn tất</a></div>

            <div class="auth-footer">
                ĐÃ CÓ TÀI KHOẢN?
                <a href="<?php echo e(route('login')); ?>">ĐĂNG NHẬP</a>
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const shell = button.closest('.auth-input-shell');
                const input = shell ? shell.querySelector('input[type="password"], input[data-password]') : null;

                if (!input) {
                    return;
                }

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                input.dataset.password = '1';
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\duyih\Downloads\chuyên đề 1\Webbandongho moi\resources\views/auth/register.blade.php ENDPATH**/ ?>