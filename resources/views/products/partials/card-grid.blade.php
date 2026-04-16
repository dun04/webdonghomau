@php
    $emptyMessage = $emptyMessage ?? 'Không có sản phẩm phù hợp.';
@endphp

<div class="products">
    @forelse ($products as $index => $product)
        @php
            $accents = ['accent-gold', 'accent-blue', 'accent-emerald', 'accent-coral'];
            $accent = $accents[$index % count($accents)];
            $normalizedStatus = strtolower(trim((string) $product->status));
            $statusTranslations = [
                'draft' => 'Bản nháp',
                'pending' => 'Chờ xử lý',
                'processing' => 'Đang xử lý',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                'paid' => 'Đã thanh toán',
                'unpaid' => 'Chưa thanh toán',
                'active' => 'Đang hoạt động',
            ];
            $statusLabel = (int) $product->stock <= 0
                ? 'Hết hàng'
                : (($normalizedStatus === 'published' || $normalizedStatus === '' || $normalizedStatus === 'active')
                    ? ((int) $product->stock < 5 ? 'Sắp hết' : 'Đang bán')
                    : ($statusTranslations[$normalizedStatus] ?? ucfirst(str_replace('_', ' ', (string) $product->status))));
            $productImage = trim((string) ($product->image ?? ''));
            $normalizedImage = str_replace('\\', '/', $productImage);
            $imageUrl = '';

            if ($normalizedImage !== '') {
                if (preg_match('/^https?:\/\//i', $normalizedImage) === 1 || str_starts_with($normalizedImage, '/')) {
                    $imageUrl = $normalizedImage;
                } else {
                    if (str_starts_with($normalizedImage, 'public/')) {
                        $normalizedImage = substr($normalizedImage, 7);
                    }

                    if (str_starts_with($normalizedImage, 'storage/')) {
                        $imageUrl = asset($normalizedImage);
                    } else {
                        $imageUrl = asset('storage/' . ltrim($normalizedImage, '/'));
                    }
                }
            }

            $avgRating = (float) ($product->avg_rating ?? 0);
            $reviewsCount = (int) ($product->reviews_count ?? 0);
            $ratingLabel = $reviewsCount > 0
                ? '★ ' . number_format($avgRating, 1) . ' (' . $reviewsCount . ' đánh giá)'
                : 'Chưa có đánh giá';
        @endphp
        <a class="product-card product-link" href="{{ route('products.show', $product->slug) }}" aria-label="Xem chi tiết {{ $product->name }}">
            <div class="swatch {{ $accent }} {{ $product->image ? 'has-image' : '' }}">
                @if ($imageUrl !== '')
                    <img class="product-thumb" src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                @else
                    <strong>⌚</strong>
                @endif
                <div class="badge">{{ $statusLabel }}</div>
            </div>
            <div class="product-body">
                <h4>{{ $product->name }}</h4>
                <p>{{ $product->brand?->name ?? 'Thương hiệu' }} - {{ $product->category?->name ?? 'Danh mục' }}.</p>
                <p style="margin:6px 0 0;font-size:13px;color:#415273;font-weight:700;">{{ $ratingLabel }}</p>
            </div>
            <div class="product-footer">
                <div class="price">{{ number_format($product->price, 0, ',', '.') }} VND</div>
                <div class="pill">Kho: {{ $product->stock }}</div>
            </div>
        </a>
    @empty
        <div class="page-panel">
            <p class="muted-note">{{ $emptyMessage }}</p>
        </div>
    @endforelse
</div>