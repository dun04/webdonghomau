@extends(auth()->user()->role === 'admin' ? 'layouts.master' : 'layouts.landing_master')

@section('title', 'Thông tin cá nhân')
@section('subtitle', 'Cập nhật thông tin tài khoản của bạn')

@section('content')
@php
    $isAdminProfile = auth()->user()->isAdmin();
@endphp

<style>
    .section .content-wrap {
        width: min(1320px, 100%);
        margin-left: auto;
        margin-right: auto;
    }
    .profile-container {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
    }
    .profile-card {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        padding: 40px 44px;
        border-radius: 4px;
    }
    .form-section-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--line);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 30px;
        row-gap: 16px;
    }
    .form-group {
        margin-bottom: 14px;
    }
    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--muted);
        margin-bottom: 8px;
    }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1px solid var(--line);
        padding: 12px 15px;
        color: #fff;
        border-radius: 2px;
        font-family: inherit;
        transition: all 0.3s;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        border-color: var(--primary);
        background: rgba(255,255,255,0.08);
        outline: none;
    }
    .form-group textarea {
        height: 100px;
        resize: vertical;
    }
    .btn-gold {
        background: var(--primary);
        color: #000;
        border: none;
        padding: 15px 30px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 14px;
    }
    .btn-gold:hover {
        background: #fff;
        transform: translateY(-2px);
    }
    .btn-outline {
        background: transparent;
        border: 1px solid var(--line);
        color: #fff;
        padding: 10px 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 12px;
        margin-bottom: 20px;
    }
    .btn-outline:hover {
        border-color: #fff;
        background: rgba(255,255,255,0.05);
    }
    .alert-danger {
        background: rgba(255, 77, 79, 0.1);
        border: 1px solid rgba(255, 77, 79, 0.3);
        color: #ff4d4f;
        padding: 10px;
        margin-top: 5px;
        font-size: 13px;
    }
    [hidden] { display: none !important; }

    @media (max-width: 1200px) {
        .section .content-wrap {
            width: min(1120px, 100%);
        }

        .profile-container {
            max-width: 1080px;
        }
    }

    @media (max-width: 900px) {
        .section .content-wrap {
            width: 100%;
        }

        .profile-card {
            padding: 26px 18px;
        }

        .profile-grid {
            grid-template-columns: 1fr;
            row-gap: 12px;
        }

        .form-group[style*="grid-column: span 2"] {
            grid-column: span 1 !important;
        }
    }
</style>

<div class="profile-container">
    <div class="profile-card">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <h3 class="form-section-title">Thông tin cơ bản</h3>
            <div class="profile-grid">
                <div class="form-group">
                    <label>Họ tên</label>
                    <input type="text" name="name" value="{{ old('name', $profile_user->name) }}" required>
                    @error('name') <div class="alert-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" value="{{ old('username', $profile_user->username) }}" required>
                    @error('username') <div class="alert-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile_user->email) }}" required>
                    @error('email') <div class="alert-danger">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile_user->phone) }}" required>
                    @error('phone') <div class="alert-danger">{{ $message }}</div> @enderror
                </div>
            </div>

            @unless($isAdminProfile)
                <h3 class="form-section-title" style="margin-top: 30px;">Địa chỉ giao hàng mặc định</h3>
                <div class="profile-grid">
                    <div class="form-group">
                        <label>Tỉnh thành</label>
                        <select name="shipping_city">
                            <option value="">Chọn tỉnh thành</option>
                            <option value="ha_noi" @selected(old('shipping_city', $profile_user->shipping_city) === 'ha_noi')>Hà Nội</option>
                            <option value="tp_ho_chi_minh" @selected(old('shipping_city', $profile_user->shipping_city) === 'tp_ho_chi_minh' || old('shipping_city', $profile_user->shipping_city) === 'ho_chi_minh')>Thành phố Hồ Chí Minh</option>
                            <option value="da_nang" @selected(old('shipping_city', $profile_user->shipping_city) === 'da_nang')>Đà Nẵng</option>
                            <option value="hai_phong" @selected(old('shipping_city', $profile_user->shipping_city) === 'hai_phong')>Hải Phòng</option>
                            <option value="can_tho" @selected(old('shipping_city', $profile_user->shipping_city) === 'can_tho')>Cần Thơ</option>
                            {{-- Rút gọn danh sách để demo, trong thực tế sẽ đầy đủ --}}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Phường/Xã</label>
                        <input type="text" name="shipping_ward" value="{{ old('shipping_ward', $profile_user->shipping_ward) }}">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Số nhà, tên đường</label>
                        <input type="text" name="shipping_street" value="{{ old('shipping_street', $profile_user->shipping_street) }}">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Ghi chú giao hàng</label>
                        <textarea name="shipping_note">{{ old('shipping_note', $profile_user->shipping_note) }}</textarea>
                    </div>
                </div>
            @endunless

            @php
                $shouldShowPasswordPanel = $errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation');
            @endphp

            <div style="margin-top: 20px;">
                <button type="button" class="btn-outline" id="passwordToggleBtn">
                    {{ $shouldShowPasswordPanel ? 'Hủy đổi mật khẩu' : 'Đổi mật khẩu' }}
                </button>
            </div>

            <div id="passwordPanel" @if(!$shouldShowPasswordPanel) hidden @endif>
                <h3 class="form-section-title">Bảo mật</h3>
                <div class="profile-grid">
                    <div class="form-group">
                        <label>Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" id="current_password">
                        @error('current_password') <div class="alert-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group"></div>
                    <div class="form-group">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="password" id="new_password" disabled>
                        @error('password') <div class="alert-danger">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label>Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" id="confirm_password" disabled>
                    </div>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: right;">
                <button type="submit" class="btn-gold">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('passwordToggleBtn');
    const panel = document.getElementById('passwordPanel');
    const currentPass = document.getElementById('current_password');
    const newPasses = [document.getElementById('new_password'), document.getElementById('confirm_password')];

    toggleBtn.addEventListener('click', () => {
        const isHidden = panel.hidden;
        panel.hidden = !isHidden;
        toggleBtn.textContent = isHidden ? 'Hủy đổi mật khẩu' : 'Đổi mật khẩu';

        if (!isHidden) {
            currentPass.value = '';
            newPasses.forEach(i => { i.value = ''; i.disabled = true; });
        }
    });

    currentPass.addEventListener('input', () => {
        const hasValue = currentPass.value.length > 0;
        newPasses.forEach(i => i.disabled = !hasValue);
    });
});
</script>
@endsection

