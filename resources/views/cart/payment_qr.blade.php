@extends('layouts.landing_master')

@section('title', 'Thanh toán QR')
@section('subtitle', 'Hoàn tất giao dịch qua phương thức chuyển khoản an toàn')

@section('content')
<style>
    .qr-shell {
        max-width: 600px;
        margin: 0 auto;
    }

    .qr-card {
        background: var(--panel-solid);
        border: 1px solid var(--line);
        padding: 50px 40px;
        border-radius: 4px;
        text-align: center;
    }

    .qr-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .qr-subtitle {
        color: var(--muted);
        font-size: 14px;
        margin-bottom: 30px;
    }

    .timer-wrapper {
        margin-bottom: 40px;
    }

    .timer-box {
        display: inline-block;
        background: rgba(212, 166, 63, 0.1);
        border: 1px solid var(--primary);
        color: var(--primary);
        font-family: 'Space Grotesk', sans-serif;
        font-size: 32px;
        font-weight: 700;
        padding: 15px 30px;
        border-radius: 2px;
        min-width: 160px;
    }

    /* Bank Selection */
    .bank-selector {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-bottom: 40px;
    }

    .bank-option {
        width: 100px;
        height: 60px;
        background: #fff;
        border: 2px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        transition: all 0.3s;
        filter: grayscale(1);
        opacity: 0.6;
    }

    .bank-option.is-active {
        border-color: var(--primary);
        filter: grayscale(0);
        opacity: 1;
        box-shadow: 0 0 15px var(--primary-glow);
        transform: translateY(-5px);
    }

    .bank-option img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .bank-option span {
        font-size: 11px;
        font-weight: 800;
        color: #333;
        text-transform: uppercase;
    }

    .qr-image-container {
        margin-bottom: 40px;
        padding: 20px;
        background: #fff;
        display: none; /* Hidden by default until bank is selected */
        border-radius: 4px;
        animation: fadeIn 0.5s ease;
        color: #333; /* Đảm bảo chữ bên trong container trắng này có màu tối */
    }

    .qr-image-container .detail-label {
        color: #777;
    }

    .qr-image-container .detail-value {
        color: #111;
    }

    .qr-image-container.is-active {
        display: inline-block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .qr-image {
        width: 100%;
        max-width: 300px;
        display: block;
    }

    .payment-details {
        text-align: left;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--line);
        padding: 30px;
        margin-bottom: 30px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 14px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 12px;
    }

    .detail-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .detail-label {
        color: var(--muted);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .detail-value {
        color: #fff;
        font-weight: 600;
        text-align: right;
    }

    .detail-value.highlight {
        color: var(--primary);
        font-size: 18px;
        font-weight: 800;
    }

    .status-text {
        color: var(--primary);
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .loading-dots:after {
        content: '.';
        animation: dots 1.5s steps(5, end) infinite;
    }

    @keyframes dots {
        0%, 20% { content: '.'; }
        40% { content: '..'; }
        60% { content: '...'; }
        80%, 100% { content: ''; }
    }

    @media (max-width: 768px) {
        .qr-card { padding: 30px 20px; }
    }
</style>

<div class="qr-shell">
    <div class="qr-card">
        <h3 class="qr-title">Đơn hàng #{{ $order->order_number }}</h3>
        <p class="qr-subtitle">Vui lòng quét mã QR bên dưới để hoàn tất thanh toán</p>

        <div class="timer-wrapper">
            <div class="timer-box" id="countdown">05:00</div>
        </div>

        <div class="bank-selector">
            <div class="bank-option" onclick="selectBank('bidv', this)">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/69/Logo_BIDV.svg" alt="BIDV" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <span style="display:none">BIDV</span>
            </div>
            <div class="bank-option" onclick="selectBank('mbbank', this)">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/25/Logo_MB_bank_new.png" alt="MB Bank" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <span style="display:none">MB Bank</span>
            </div>
            <div class="bank-option" onclick="selectBank('momo', this)">
                <img src="https://upload.wikimedia.org/wikipedia/vi/f/fe/MoMo_Logo.png" alt="Momo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <span style="display:none">Momo</span>
            </div>
        </div>

        <div id="qr-bidv" class="qr-image-container">
            <img src="{{ asset('images/qr-payment.jpg') }}" class="qr-image" alt="QR BIDV">
            <div class="payment-details" style="margin-top: 20px; margin-bottom: 0; background: rgba(0,0,0,0.05); border-color: #eee;">
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">Số tài khoản</span>
                    <span class="detail-value">2601647122</span>
                </div>
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">Ngân hàng</span>
                    <span class="detail-value">BIDV</span>
                </div>
            </div>
        </div>

        <div id="qr-mbbank" class="qr-image-container">
            <img src="{{ asset('images/mbbank.jpg') }}" class="qr-image" alt="QR MB Bank">
            <div class="payment-details" style="margin-top: 20px; margin-bottom: 0; background: rgba(0,0,0,0.05); border-color: #eee;">
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">Số tài khoản</span>
                    <span class="detail-value">8102004899</span>
                </div>
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">Ngân hàng</span>
                    <span class="detail-value">MB Bank</span>
                </div>
            </div>
        </div>

        <div id="qr-momo" class="qr-image-container">
            <img src="{{ asset('images/momo.jpg') }}" class="qr-image" alt="QR Momo">
            <div class="payment-details" style="margin-top: 20px; margin-bottom: 0; background: rgba(0,0,0,0.05); border-color: #eee;">
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">Ví điện tử</span>
                    <span class="detail-value">Momo</span>
                </div>
                <div class="detail-row" style="border-color: #eee;">
                    <span class="detail-label">SĐT Momo</span>
                    <span class="detail-value">0123.456.789</span>
                </div>
            </div>
        </div>

        <div class="payment-details">
            <div class="detail-row">
                <span class="detail-label">Chủ tài khoản</span>
                <span class="detail-value">NGUYEN TAN DUNG</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Số tiền</span>
                <span class="detail-value highlight">{{ number_format($order->total, 0, ',', '.') }} đ</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Nội dung</span>
                <span class="detail-value" style="color: var(--primary);">Thanh toan don hang {{ $order->order_number }}</span>
            </div>
        </div>

        <p class="status-text" id="status-text">
            <span class="loading-dots">Hệ thống đang chờ xác nhận thanh toán</span>
        </p>
    </div>
</div>

<form id="auto-confirm-form" action="{{ route('orders.auto-confirm', $order) }}" method="POST" style="display: none;">
    @csrf
</form>

<script>
    let timeLeft = 300;
    const countdownElement = document.getElementById('countdown');
    const statusText = document.getElementById('status-text');
    const confirmForm = document.getElementById('auto-confirm-form');

    function selectBank(bankId, element) {
        // Remove active class from all options
        document.querySelectorAll('.bank-option').forEach(opt => opt.classList.remove('is-active'));
        // Add active class to selected option
        element.classList.add('is-active');

        // Hide all QR containers
        document.querySelectorAll('.qr-image-container').forEach(cont => cont.classList.remove('is-active'));
        // Show selected QR container
        document.getElementById('qr-' + bankId).classList.add('is-active');
    }

    // Default select BIDV
    document.addEventListener('DOMContentLoaded', () => {
        const defaultBank = document.querySelector('.bank-option');
        if (defaultBank) selectBank('bidv', defaultBank);
    });

    const timer = setInterval(() => {
        timeLeft--;
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        countdownElement.textContent =
            (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

        if (timeLeft === 180) {
            handleSuccess();
        }

        if (timeLeft <= 0) {
            clearInterval(timer);
            alert("Hết thời gian thanh toán. Vui lòng thử lại.");
            window.location.href = "{{ route('cart.index') }}";
        }
    }, 1000);

    const checkStatusInterval = setInterval(() => {
        fetch("{{ route('orders.check-status', $order) }}")
            .then(response => response.json())
            .then(data => {
                if (data.is_confirmed) {
                    handleSuccess();
                }
            })
            .catch(err => console.error("Lỗi kiểm tra trạng thái:", err));
    }, 3000);

    function handleSuccess() {
        clearInterval(timer);
        clearInterval(checkStatusInterval);
        statusText.innerHTML = "<b style='color: #10b981; text-transform: uppercase; letter-spacing: 0.1em;'>Xác nhận thành công! Đang chuyển hướng...</b>";
        setTimeout(() => {
            confirmForm.submit();
        }, 1500);
    }
</script>
@endsection
