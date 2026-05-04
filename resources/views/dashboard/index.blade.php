@extends('layouts.master')

@php
    $isAdminView = ($mode ?? 'user') === 'admin';
@endphp

@section('title', $isAdminView ? 'Trang quản trị' : 'Trang chủ')
@section('subtitle', $isAdminView ? 'Tổng quan hoạt động cửa hàng đồng hồ' : 'Khám phá sản phẩm và danh mục nổi bật')

@section('header_actions')
    @if ($isAdminView)
        <a class="ghost-btn" href="{{ route('products.index') }}">Quản lý sản phẩm</a>
    @else
        <a class="ghost-btn" href="{{ route('products.index') }}">Mua sắm ngay</a>
    @endif
@endsection

@section('content')
    @if ($isAdminView)
        <div class="puzzle-wrapper reveal">
            <div class="puzzle-grid">
                <article class="stat-card pz-1">
                    <div class="pz-content">
                        <span class="pz-icon">📦</span>
                        <div class="pz-label">Sản phẩm</div>
                        <div class="pz-value">{{ $total_products }}</div>
                    </div>
                </article>
                <article class="stat-card pz-2">
                    <div class="pz-content">
                        <span class="pz-icon">🛍️</span>
                        <div class="pz-label">Đơn hàng</div>
                        <div class="pz-value">{{ $total_orders }}</div>
                    </div>
                </article>
                <article class="stat-card pz-3">
                    <div class="pz-content">
                        <span class="pz-icon">💰</span>
                        <div class="pz-label">Doanh thu</div>
                        <div class="pz-value" style="font-size: 20px;">{{ number_format($total_revenue, 0, ',', '.') }}đ</div>
                    </div>
                </article>
                <article class="stat-card pz-4">
                    <div class="pz-content">
                        <span class="pz-icon">🔥</span>
                        <div class="pz-label">Bán chạy</div>
                        <div class="pz-value" style="font-size: 14px; line-height: 1.2;">{{ \Illuminate\Support\Str::limit($top_product?->name ?? 'N/A', 20) }}</div>
                    </div>
                </article>
            </div>
        </div>

        <div class="section-head reveal" style="margin-top: 12px;">
            <div>
                <h3>{{ $new_products->count() }} sản phẩm mới</h3>
                <p>Danh sách sản phẩm vừa được thêm gần đây.</p>
            </div>
        </div>

        <div class="table-card reveal">
            <x-table :headers="['Ảnh', 'Tên sản phẩm', 'Danh mục', 'Giá', 'Trạng thái']">
                @foreach ($new_products as $product)
                    @php
                        $productImage = trim((string) ($product->image_url ?? ''));
                    @endphp
                    <tr>
                        <td>
                            @if ($productImage !== '')
                                <img src="{{ $productImage }}" alt="{{ $product->name }}" style="width:56px;height:56px;object-fit:cover;border-radius:12px;">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? '-' }}</td>
                        <td>{{ number_format($product->price, 0, ',', '.') }} đ</td>
                        <td><x-status-badge :status="$product->status" /></td>
                    </tr>
                @endforeach
            </x-table>
        </div>

        <div class="section-head reveal" style="margin-top: 30px;">
            <div>
                <h3>Quản lý video giới thiệu</h3>
                <p>Upload video nền, đổi dòng chữ hiển thị ở trang chủ và bật hoặc tắt từng video.</p>
            </div>
        </div>

        @php
            $activeIntroCount = collect($intro_videos ?? [])->where('is_active', true)->count();
            $currentIntroId = $current_intro_video?->id;
        @endphp

        <div class="page-panel reveal" style="margin-bottom: 20px;">
            <div class="section-head" style="margin-bottom: 18px;">
                <div>
                    <h3 style="font-size: 22px;">Video đang chạy trên trang chủ</h3>
                    <p>
                        @if ($current_intro_video)
                            Đây là video mở đầu đang được ưu tiên hiển thị. Hiện có {{ $activeIntroCount }} video đang bật để luân phiên.
                        @else
                            Chưa có video nào trong hệ thống. Trang chủ đang dùng video mẫu mặc định.
                        @endif
                    </p>
                </div>
            </div>

            @if ($current_intro_video)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; align-items: center;">
                    <video
                        src="{{ asset('storage/' . $current_intro_video->video_path) }}"
                        controls
                        muted
                        playsinline
                        preload="metadata"
                        style="width: 100%; border-radius: 18px; border: 1px solid rgba(255,255,255,0.12); background: #000;"
                    ></video>
                    <div style="display: grid; gap: 12px;">
                        <div>
                            <div style="color: var(--primary); font-size: 12px; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase;">Chữ nhỏ</div>
                            <div style="font-size: 18px; color: #fff;">{{ $current_intro_video->subtitle ?: 'Chưa đặt' }}</div>
                        </div>
                        <div>
                            <div style="color: var(--primary); font-size: 12px; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase;">Tiêu đề chính</div>
                            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 34px; line-height: 1.1; color: #fff;">{{ $current_intro_video->title ?: 'Chưa đặt' }}</div>
                        </div>
                        <div>
                            <div style="color: var(--primary); font-size: 12px; font-weight: 800; letter-spacing: 0.14em; text-transform: uppercase;">Mô tả</div>
                            <div style="color: #d8d8d8;">{{ $current_intro_video->description ?: 'Chưa có mô tả cho video này.' }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="page-panel reveal" style="margin-bottom: 20px;">
            <h3 id="form-title" style="margin-bottom: 15px; font-size: 20px;">Tải lên video giới thiệu</h3>
            <form id="banner-form" action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
                @csrf
                <div id="method-field"></div>
                <div class="form-grid">
                    <div class="form-group form-span-2">
                        <label id="video-label">Chọn video giới thiệu (MP4, WebM, MOV - tối đa 100MB)</label>
                        <input type="file" id="video-input" name="video" accept="video/mp4,video/webm,video/quicktime,video/ogg" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Dòng chữ nhỏ phía trên</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="Ví dụ: Bộ sưu tập cao cấp 2026" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Tiêu đề chính ở trang chủ</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Ví dụ: KIỆT TÁC THỜI GIAN" required class="form-control">
                    </div>
                    <div class="form-group form-span-2">
                        <label>Mô tả ngắn bên dưới tiêu đề</label>
                        <textarea name="description" placeholder="Nhập đoạn mô tả ngắn hiển thị trên video nền..." class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Trạng thái hiển thị</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Bật ngay trên trang chủ</option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Tải lên nhưng tạm ẩn</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ghi chú</label>
                        <div style="min-height: 44px; padding: 12px 14px; border-radius: 10px; border: 1px dashed rgba(212,166,63,0.35); background: rgba(212,166,63,0.06); color: #e7d3a0;">
                            Video bật sẽ tham gia vòng lặp nền ở trang chủ. Video tạm ẩn vẫn được giữ trong danh sách quản lý.
                        </div>
                    </div>
                    <div class="form-group form-span-2">
                        <button type="submit" id="submit-btn" class="ghost-btn" style="width: 100%; min-height: 46px;">Tải lên video giới thiệu</button>
                        <div id="cancel-box"></div>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-card reveal">
            <x-table :headers="['Video', 'Chữ nhỏ', 'Tiêu đề', 'Mô tả', 'Trạng thái', 'Hành động']">
                @forelse($intro_videos as $video)
                    <tr>
                        <td>
                            <video
                                src="{{ asset('storage/' . $video->video_path) }}"
                                muted
                                playsinline
                                controls
                                preload="metadata"
                                style="width: 210px; height: 118px; object-fit: cover; border-radius: 12px; background: #000; border: 1px solid rgba(255,255,255,0.1);"
                            ></video>
                        </td>
                        <td>{{ $video->subtitle ?: '-' }}</td>
                        <td>
                            <strong style="color: #fff;">{{ $video->title ?: 'Chưa đặt tiêu đề' }}</strong>
                            <div style="color: var(--muted); font-size: 12px; margin-top: 6px;">Thứ tự phát: {{ $video->order }}</div>
                        </td>
                        <td style="max-width: 320px;">{{ \Illuminate\Support\Str::limit($video->description ?: '-', 140) }}</td>
                        <td>
                            <form action="{{ route('banners.toggle', $video) }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="pill {{ $video->is_active ? 'is-active' : '' }}"
                                    style="cursor: pointer; border: none; background: {{ $video->is_active ? '#e6f4ea' : '#fce8e6' }}; color: {{ $video->is_active ? '#1e7e34' : '#c62828' }};"
                                >
                                    @if ($video->is_active && $currentIntroId === $video->id)
                                        Đang chạy mở đầu
                                    @elseif ($video->is_active)
                                        Đang luân phiên
                                    @else
                                        Đang ẩn
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <button
                                    type="button"
                                    class="ghost-btn"
                                    style="padding: 6px 12px; font-size: 12px;"
                                    onclick="editVideo({{ json_encode($video) }})"
                                >
                                    Sửa
                                </button>
                                <form action="{{ route('banners.destroy', $video) }}" method="POST" onsubmit="return confirm('Xác nhận xóa video giới thiệu này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px; color: #999;">Chưa có video giới thiệu nào. Hệ thống đang dùng video mẫu mặc định ở trang chủ.</td>
                    </tr>
                @endforelse
            </x-table>
        </div>

        <script>
            function editVideo(video) {
                const form = document.getElementById('banner-form');
                const formTitle = document.getElementById('form-title');
                const methodField = document.getElementById('method-field');
                const submitBtn = document.getElementById('submit-btn');
                const videoInput = document.getElementById('video-input');
                const videoLabel = document.getElementById('video-label');
                const cancelBox = document.getElementById('cancel-box');

                // Đổi tiêu đề và action form
                formTitle.innerText = 'Sửa nội dung video: ' + (video.title || 'Không tiêu đề');
                form.action = '/banners/' + video.id;
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';

                // Điền dữ liệu
                form.querySelector('input[name="subtitle"]').value = video.subtitle || '';
                form.querySelector('input[name="title"]').value = video.title || '';
                form.querySelector('textarea[name="description"]').value = video.description || '';
                form.querySelector('select[name="is_active"]').value = video.is_active ? '1' : '0';

                // Video không bắt buộc khi sửa
                videoInput.required = false;
                videoLabel.innerText = 'Chọn video mới (để trống nếu muốn giữ video cũ)';
                submitBtn.innerText = 'Cập nhật video';

                // Thêm nút hủy nếu chưa có
                if (!document.getElementById('cancel-edit')) {
                    cancelBox.innerHTML = `
                        <button type="button" id="cancel-edit" class="ghost-btn"
                                style="width: 100%; margin-top: 10px; border-color: #666; color: #999;">
                            Hủy sửa / Thêm mới
                        </button>
                    `;
                    document.getElementById('cancel-edit').onclick = function() {
                        location.reload();
                    };
                }

                // Cuộn lên form
                form.scrollIntoView({ behavior: 'smooth' });
            }
        </script>
    @else
        <section id="overview" class="hero">
            <div class="hero-banner" data-hero-banner>
                <div class="hero-track" data-hero-track>
                    @foreach (($hero_banners ?? []) as $index => $banner)
                        <article class="hero-slide" data-hero-slide>
                            <img src="{{ $banner['src'] }}" alt="{{ $banner['alt'] }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                        </article>
                    @endforeach
                </div>

                <div class="hero-caption">
                    <strong>Bộ sưu tập đồng hồ nổi bật</strong>
                    <span>Hãy mua ngay</span>
                </div>

                <button class="hero-nav-btn prev" type="button" data-hero-prev aria-label="Ảnh trước">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6"></path>
                    </svg>
                </button>
                <button class="hero-nav-btn next" type="button" data-hero-next aria-label="Ảnh tiếp theo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18l6-6-6-6"></path>
                    </svg>
                </button>

                <div class="hero-dots" aria-label="Điều hướng banner">
                    @foreach (($hero_banners ?? []) as $index => $banner)
                        <button class="hero-dot {{ $index === 0 ? 'is-active' : '' }}" type="button" data-hero-dot="{{ $index }}" aria-label="Đến ảnh {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section reveal">
            <div class="section-head">
                <div>
                    <h3>Sản phẩm nổi bật</h3>
                    <p>Top 8 sản phẩm bán chạy nhất hiện tại.</p>
                </div>
                <a class="ghost-btn" href="{{ route('products.index') }}">Xem tất cả sản phẩm</a>
            </div>

            <div class="products">
                @foreach (($dashboard_products ?? collect()) as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>

        <section class="section reveal">
            <div class="section-head">
                <div>
                    <h3>Thương hiệu nổi bật</h3>
                <p>Top 5 thương hiệu bán chạy nhất.</p>
            </div>
            <a class="ghost-btn" href="{{ route('brands.index') }}">Xem tất cả thương hiệu</a>
        </div>

        <div class="category-grid brand-grid-container" style="grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 16px;">
            @foreach (($brand_highlights ?? []) as $brand)
                <a class="brand-item-link" href="{{ route('brands.index', ['brand' => $brand['slug'], 'apply_filter' => 1]) }}" style="display: block;">
                    <div class="note-card brand-highlight-card">
                        @if (($brand['image'] ?? '') !== '')
                            <img src="{{ $brand['image'] }}" alt="{{ $brand['name'] }}">
                        @else
                            <div class="brand-initial">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($brand['name'], 0, 1)) }}
                            </div>
                        @endif
                        <span class="brand-name-hover">{{ $brand['name'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
        </section>
    @endif
@endsection
