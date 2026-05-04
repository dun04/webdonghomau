<style>
    .ai-chatbot {
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 1200;
        font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;
    }

    .ai-chatbot-toggle {
        width: 58px;
        height: 58px;
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 999px;
        background: linear-gradient(145deg, #d4a63f, #9a6700);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow:
            0 16px 34px rgba(21, 32, 51, 0.18),
            inset 0 1px 0 rgba(255, 255, 255, 0.18);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .ai-chatbot-toggle:hover {
        transform: translateY(-2px);
        box-shadow:
            0 20px 38px rgba(21, 32, 51, 0.22),
            inset 0 1px 0 rgba(255, 255, 255, 0.22);
    }

    .ai-chatbot-toggle svg {
        width: 25px;
        height: 25px;
    }

    .ai-chatbot-panel {
        position: absolute;
        right: 0;
        bottom: 72px;
        width: min(360px, calc(100vw - 24px));
        height: 500px;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.1);
        box-shadow: 0 24px 55px rgba(15, 23, 42, 0.24);
        display: grid;
        grid-template-rows: auto 1fr auto;
        overflow: hidden;
    }

    .ai-chatbot-panel[hidden] {
        display: none !important;
    }

    .ai-chatbot-head {
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(180deg, #fffaf0 0%, #f8f3e8 100%);
        border-bottom: 1px solid rgba(212, 166, 63, 0.22);
    }

    .ai-chatbot-title {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #7a5300;
    }

    .ai-chatbot-subtitle {
        margin: 2px 0 0;
        color: #9a6700;
        font-size: 12px;
    }

    .ai-chatbot-close {
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 999px;
        background: rgba(212, 166, 63, 0.14);
        color: #9a6700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .ai-chatbot-messages {
        padding: 12px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f8fafc;
    }

    .ai-chatbot-message {
        max-width: 82%;
        padding: 10px 12px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.45;
        word-break: break-word;
        white-space: pre-wrap;
    }

    .ai-chatbot-message.user {
        align-self: flex-end;
        color: #ffffff;
        background: linear-gradient(145deg, #d4a63f, #9a6700);
        border-bottom-right-radius: 4px;
    }

    .ai-chatbot-message.bot {
        align-self: flex-start;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.12);
        border-bottom-left-radius: 4px;
    }

    .ai-view-detail {
        display: inline-flex;
        align-items: center;
        margin-left: 6px;
        padding: 3px 8px;
        background: #ffffff;
        color: #9a6700;
        border: 1px solid rgba(212, 166, 63, 0.4);
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        vertical-align: middle;
    }

    .ai-view-detail:hover {
        background: #fff9eb;
        border-color: #9a6700;
        color: #7a5300;
        box-shadow: 0 2px 5px rgba(212, 166, 63, 0.2);
    }

    .ai-chatbot-form {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
        padding: 10px;
        border-top: 1px solid rgba(15, 23, 42, 0.1);
        background: #ffffff;
    }

    .ai-chatbot-input {
        border: 1px solid rgba(15, 23, 42, 0.18);
        border-radius: 12px;
        padding: 10px 12px;
        font: inherit;
        color: #0f172a;
    }

    .ai-chatbot-input:focus {
        outline: none;
        border-color: rgba(212, 166, 63, 0.46);
        box-shadow: 0 0 0 3px rgba(212, 166, 63, 0.12);
    }

    .ai-chatbot-send {
        border: 0;
        border-radius: 12px;
        padding: 0 14px;
        background: linear-gradient(145deg, #d4a63f, #9a6700);
        color: #ffffff;
        font-weight: 700;
        cursor: pointer;
    }

    .ai-chatbot-send[disabled] {
        opacity: 0.65;
        cursor: not-allowed;
    }

    @media (max-width: 640px) {
        .ai-chatbot {
            right: 10px;
            bottom: 10px;
        }

        .ai-chatbot-panel {
            width: calc(100vw - 20px);
            height: min(70vh, 500px);
            right: 0;
            bottom: 70px;
        }
    }
</style>

<div class="ai-chatbot" data-ai-chatbot>
    <section class="ai-chatbot-panel" data-ai-chatbot-panel hidden>
        <header class="ai-chatbot-head">
            <div>
                <h3 class="ai-chatbot-title">Trợ lý AI</h3>
                <p class="ai-chatbot-subtitle">Trả lời nhanh chóng</p>
            </div>
            <button type="button" class="ai-chatbot-close" data-ai-chatbot-close aria-label="Đóng chat">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </header>

        <div class="ai-chatbot-messages" data-ai-chatbot-messages></div>

        <form class="ai-chatbot-form" data-ai-chatbot-form>
            <input class="ai-chatbot-input" type="text" name="message" placeholder="Ví dụ: đồng hồ Apple" autocomplete="off" required>
            <button type="submit" class="ai-chatbot-send" data-ai-chatbot-send>Gửi</button>
        </form>
    </section>

    <button type="button" class="ai-chatbot-toggle" data-ai-chatbot-toggle aria-label="Mở chat với AI" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
            <path d="M8 10h8"></path>
            <path d="M8 14h5"></path>
        </svg>
    </button>
</div>

<script>
    (() => {
        const root = document.querySelector('[data-ai-chatbot]');
        if (!root || root.dataset.ready === '1') {
            return;
        }

        root.dataset.ready = '1';

        const toggle = root.querySelector('[data-ai-chatbot-toggle]');
        const closeBtn = root.querySelector('[data-ai-chatbot-close]');
        const panel = root.querySelector('[data-ai-chatbot-panel]');
        const form = root.querySelector('[data-ai-chatbot-form]');
        const input = form.querySelector('.ai-chatbot-input');
        const sendBtn = root.querySelector('[data-ai-chatbot-send]');
        const messages = root.querySelector('[data-ai-chatbot-messages]');
        const currentUserId = '{{ auth()->id() ?? "guest" }}';
        const isAdmin = {{ (auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin')) ? 'true' : 'false' }};
        const STORAGE_KEY = 'ai_chat_history_' + currentUserId;

        // Xóa các lịch sử cũ của các user khác (nếu có) để tránh lộ thông tin khi logout/login
        for (let i = 0; i < sessionStorage.length; i++) {
            const key = sessionStorage.key(i);
            if (key.startsWith('ai_chat_history_') && key !== STORAGE_KEY) {
                sessionStorage.removeItem(key);
            }
        }

        const saveHistory = (role, text) => {
            const history = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');
            history.push({ role, text });
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history));
        };

        const loadHistory = () => {
            const history = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');
            history.forEach(item => {
                renderMessage(item.role, item.text);
            });
            return history.length > 0;
        };

        const renderMessage = (role, text, isNew = false) => {
            const bubble = document.createElement('div');
            bubble.className = 'ai-chatbot-message ' + role;

            if (role === 'bot') {
                // Xử lý tự động tải file
                const downloadRegex = /\[DOWNLOAD_AUTO\]\((.*?)\)/g;

                if (isNew) {
                    let downloadMatch = downloadRegex.exec(text);
                    if (downloadMatch) {
                        const downloadUrl = downloadMatch[1];
                        // Thực hiện tải file tự động (chỉ khi là tin nhắn mới)
                        const link = document.createElement('a');
                        link.href = downloadUrl;
                        link.style.display = 'none';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                }

                // Luôn loại bỏ mã lệnh khỏi văn bản hiển thị để sạch giao diện
                text = text.replace(downloadRegex, '');

                // Xử lý các loại mã lệnh hiển thị nút bấm (Sản phẩm, Đơn hàng, Cập nhật)
                const tagRegex = /\[(XEM_CHI_TIET|CAP_NHAT_DON|XEM_DON_HANG|DOWNLOAD_LINK|XEM_CHI_TIET_KH)\]\((.*?)\)/g;
                let lastIndex = 0;
                let match;

                while ((match = tagRegex.exec(text)) !== null) {
                    bubble.appendChild(document.createTextNode(text.substring(lastIndex, match.index)));

                    const tagName = match[1];
                    const tagValue = match[2];
                    const btn = document.createElement('a');
                    btn.className = 'ai-view-detail';

                    if (tagName === 'XEM_CHI_TIET') {
                        const [prodId, prodSlug] = tagValue.split('|');
                        if (isAdmin) {
                            btn.href = `{{ url('/products') }}/${prodId}/edit`;
                            btn.textContent = 'Sửa sản phẩm ✎';
                        } else {
                            const finalSlug = prodSlug || prodId;
                            btn.href = `{{ url('/product') }}/${finalSlug}`;
                            btn.textContent = 'Xem chi tiết →';
                        }
                    } else if (tagName === 'CAP_NHAT_DON') {
                        btn.href = `{{ url('/orders') }}/${tagValue}/edit`;
                        btn.textContent = 'Cập nhật đơn ✎';
                    } else if (tagName === 'XEM_DON_HANG') {
                        btn.href = `{{ url('/orders') }}/${tagValue}`;
                        btn.textContent = 'Chi tiết đơn hàng 📋';
                    } else if (tagName === 'DOWNLOAD_LINK') {
                        const [downloadUrl, downloadLabel] = tagValue.split('|');
                        btn.href = downloadUrl;
                        btn.textContent = downloadLabel || 'Tải file Excel ↓';
                    } else if (tagName === 'XEM_CHI_TIET_KH') {
                        btn.href = `{{ url('/users') }}/${tagValue}/edit`;
                        btn.textContent = 'Chi tiết khách hàng 👤';
                    }

                    bubble.appendChild(btn);
                    lastIndex = tagRegex.lastIndex;
                }
                bubble.appendChild(document.createTextNode(text.substring(lastIndex)));
            } else {
                bubble.textContent = text;
            }

            messages.appendChild(bubble);
            messages.scrollTop = messages.scrollHeight;
        };

        const appendMessage = (role, text) => {
            renderMessage(role, text, true);
            saveHistory(role, text);
        };

        const openPanel = () => {
            panel.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');

            // Xóa trắng tin nhắn cũ trong DOM trước khi load lại từ Storage
            messages.innerHTML = '';

            const hasHistory = loadHistory();
            if (!hasHistory) {
                const greeting = isAdmin
                    ? 'Chào quản lý tôi sẵn sàng hỗ trợ ngài!'
                    : 'Chào bạn, mình có thể hỗ trợ gì cho bạn! Mình có thể tư vấn cho bạn những mẫu đồng hồ đang hot của shop.';
                appendMessage('bot', greeting);
            }

            messages.scrollTop = messages.scrollHeight;
            input.focus();
        };

        const closePanel = () => {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', () => {
            if (panel.hidden) {
                openPanel();
            } else {
                closePanel();
            }
        });

        closeBtn.addEventListener('click', closePanel);

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = input.value.trim();

            if (message === '') {
                return;
            }

            appendMessage('user', message);
            input.value = '';
            input.focus();
            sendBtn.disabled = true;

            try {
                const response = await fetch('{{ route('ai.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message })
                });

                const data = await response.json();

                if (!response.ok) {
                    const errorMessage = (data && data.message)
                        ? data.message
                        : 'Xin lỗi, hiện tại không thể kết nối AI.';
                    appendMessage('bot', errorMessage);
                } else {
                    appendMessage('bot', data.reply || 'Mình chưa có câu trả lời phù hợp, bạn thử hỏi lại nhé.');
                }
            } catch (error) {
                appendMessage('bot', 'Đã có lỗi kết nối. Bạn vui lòng thử lại.');
            } finally {
                sendBtn.disabled = false;
            }
        });
    })();
</script>
