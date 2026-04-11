<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watch Store Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/render.css">
</head>
<body>
    <div class="page">
        <div class="shell">
            <header class="navbar">
                <a class="brand" href="/" aria-label="Về trang chủ">
                    <div class="brand-mark">JUNT</div>
                    <div class="brand-copy">
                        <h1>Watch Store</h1>
                    </div>
                </a>
                <div class="nav-center">
                    <form class="search-form" method="get" action="<?= $isAdmin ? '/admin-products' : '/products' ?>">
                        <input type="search" name="q" value="<?= h($searchQuery) ?>" placeholder="Tìm kiếm ở đây?">
                        <button type="submit" aria-label="Tìm kiếm">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="M20 20l-3.5-3.5"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="nav-right">
                    <?php if ($isLoggedIn): ?>
                        <nav class="nav-links">
                            <?php foreach ($navItems as $item): ?>
                                <a href="<?= h($item['href']) ?>" class="<?= ($section === $item['key'] || ($section === 'product' && $item['key'] === 'products')) ? 'is-active' : '' ?>"><?= h($item['label']) ?></a>
                            <?php endforeach; ?>
                        </nav>

                        <div class="nav-actions">
                            <?php if (!$isAdmin): ?>
                                <a class="nav-icon-link" href="/cart" aria-label="Giỏ hàng">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="9" cy="20" r="1.5"></circle>
                                        <circle cx="18" cy="20" r="1.5"></circle>
                                        <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2"></path>
                                    </svg>
                                </a>
                            <?php endif; ?>

                            <div class="account-menu" data-account-menu>
                                <button class="avatar-link" type="button" data-account-toggle aria-label="Tài khoản" aria-expanded="false">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 21c1.8-4 5.2-6 8-6s6.2 2 8 6"></path>
                                    </svg>
                                </button>

                                <div class="account-dropdown" data-account-dropdown>
                                    <a href="/profile">Thông tin cá nhân</a>
                                    <a class="is-danger" href="/logout">Đăng xuất</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <nav class="guest-auth-links">
                            <a href="<?= h($loginUrl) ?>" class="<?= $section === 'login' ? 'is-active' : '' ?>">Đăng nhập</a>
                            <a href="<?= h($registerUrl) ?>" class="<?= $section === 'register' ? 'is-active' : '' ?>">Đăng ký</a>
                        </nav>
                    <?php endif; ?>
                </div>
            </header>
        </div>

        <?php if ($flashMessage !== null): ?>
            <section class="section">
                <div class="flash-banner <?= h(($flashMessage['type'] ?? 'info') === 'error' ? 'is-error' : 'is-success') ?>">
                    <?= h((string) ($flashMessage['message'] ?? '')) ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($section === 'dashboard' && $isAdmin): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Trang quản trị</h3>
                        <p>Tổng quan nhanh các module quản lý dành cho tài khoản admin.</p>
                    </div>
                </div>

                <div class="grid-4">
                    <article class="stat-card">
                        <div class="label">Sản phẩm</div>
                        <div class="value"><?= h((string) $adminOverview['products']) ?></div>
                        <div class="note">Danh sách sản phẩm có thể thêm, sửa, xóa mềm.</div>
                    </article>
                    <article class="stat-card">
                        <div class="label">Đơn hàng</div>
                        <div class="value"><?= h((string) $adminOverview['orders']) ?></div>
                        <div class="note">Theo dõi và cập nhật trạng thái đơn hàng nhanh.</div>
                    </article>
                    <article class="stat-card">
                        <div class="label">Thương hiệu</div>
                        <div class="value"><?= h((string) $adminOverview['brands']) ?></div>
                        <div class="note">Quản lý danh mục thương hiệu/nhóm sản phẩm.</div>
                    </article>
                    <article class="stat-card">
                        <div class="label">Người dùng</div>
                        <div class="value"><?= h((string) $adminOverview['users']) ?></div>
                        <div class="note">Phân quyền và quản lý thông tin tài khoản.</div>
                    </article>
                </div>
            </section>

            <section class="section">
                <div class="admin-grid">
                    <div class="page-panel">
                        <h4 class="admin-panel-title">Quản lý sản phẩm</h4>
                        <p class="muted-note">Thêm, sửa, xóa sản phẩm tại trang quản trị sản phẩm.</p>
                        <div class="summary-actions"><a class="ghost-btn" href="/admin-products">Mở quản lý sản phẩm</a></div>
                    </div>

                    <div class="page-panel">
                        <h4 class="admin-panel-title">Quản lý đơn hàng</h4>
                        <p class="muted-note">Thêm, sửa, xóa đơn hàng theo tình trạng xử lý thực tế.</p>
                        <div class="summary-actions"><a class="ghost-btn" href="/admin-orders">Mở quản lý đơn hàng</a></div>
                    </div>

                    <div class="page-panel">
                        <h4 class="admin-panel-title">Quản lý thương hiệu</h4>
                        <p class="muted-note">Thêm, sửa, xóa thương hiệu để tổ chức danh mục tốt hơn.</p>
                        <div class="summary-actions"><a class="ghost-btn" href="/admin-brands">Mở quản lý thương hiệu</a></div>
                    </div>

                    <div class="page-panel">
                        <h4 class="admin-panel-title">Quản lý người dùng</h4>
                        <p class="muted-note">Thêm, sửa, xóa người dùng và đổi phân quyền admin/user.</p>
                        <div class="summary-actions"><a class="ghost-btn" href="/admin-users">Mở quản lý người dùng</a></div>
                    </div>
                </div>
            </section>
        <?php elseif ($section === 'dashboard'): ?>
            <section id="overview" class="hero">
                <div class="hero-banner" data-hero-banner>
                    <div class="hero-track" data-hero-track>
                        <?php foreach ($heroBanners as $index => $banner): ?>
                            <article class="hero-slide" data-hero-slide>
                                <img src="<?= h($banner['src']) ?>" alt="<?= h($banner['alt']) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                            </article>
                        <?php endforeach; ?>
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
                        <?php foreach ($heroBanners as $index => $banner): ?>
                            <button class="hero-dot <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-hero-dot="<?= $index ?>" aria-label="Đến ảnh <?= $index + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Sản phẩm nổi bật</h3>
                        <p>Một số mẫu đang được quan tâm nhiều trong tuần này.</p>
                    </div>
                    <a class="ghost-btn" href="/products">Xem tất cả sản phẩm</a>
                </div>

                <div class="products">
                    <?php foreach ($dashboardProducts as $product): ?>
                        <a class="product-card product-link" href="/product/<?= h($product['slug']) ?>" aria-label="Xem chi tiết <?= h($product['name']) ?>">
                            <div class="swatch <?= h($product['accent']) ?> <?= !empty($product['image'] ?? '') ? 'has-image' : '' ?>">
                                <?php if (!empty($product['image'] ?? '')): ?>
                                    <img class="product-thumb" src="<?= h((string) $product['image']) ?>" alt="<?= h($product['name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <strong>⌚</strong>
                                <?php endif; ?>
                                <div class="badge"><?= h($product['status']) ?></div>
                            </div>
                            <div class="product-body">
                                <h4><?= h($product['name']) ?></h4>
                                <p><?= h($product['category']) ?> - hàng chính hãng, bảo hành 24 tháng.</p>
                            </div>
                            <div class="product-footer">
                                <div class="price"><?= h(number_format($product['price'], 0, ',', '.')) ?> VND</div>
                                <div class="pill">Kho: <?= h((string) $product['stock']) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Thương hiệu nổi bật</h3>
                        <p>Các hãng đang được khách hàng lựa chọn nhiều nhất.</p>
                    </div>
                    <a class="ghost-btn" href="/brands">Xem tất cả thương hiệu</a>
                </div>

                <div class="category-grid">
                    <?php foreach ($brandHighlights as $brand): ?>
                        <div class="note-card">
                            <h4><?= h($brand['name']) ?> - <?= h($brand['country']) ?></h4>
                            <p><?= h($brand['line']) ?>. <?= h($brand['note']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($section === 'admin-products'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Quản lý sản phẩm</h3>
                        <?php if ($hasSearchQuery): ?>
                            <p>Từ khóa "<?= h($searchQuery) ?>" - tìm thấy <?= h((string) count($adminProducts)) ?> sản phẩm.</p>
                        <?php else: ?>
                            <p>Thêm, sửa, xóa sản phẩm trực tiếp trong khu vực quản trị.</p>
                        <?php endif; ?>
                    </div>
                    <?php if ($hasSearchQuery): ?>
                        <a class="ghost-btn" href="/admin-products">Xóa tìm kiếm</a>
                    <?php endif; ?>
                </div>

                <?php if (!$pdo): ?>
                    <div class="page-panel search-empty">
                        <h4>Không kết nối được cơ sở dữ liệu</h4>
                        <p class="muted-note">Vui lòng kiểm tra cấu hình MySQL trong file .env để dùng chức năng quản trị.</p>
                    </div>
                <?php else: ?>
                    <div class="admin-grid">
                        <div class="page-panel">
                            <h4 class="admin-panel-title">Thêm sản phẩm mới</h4>
                            <form class="admin-form" method="post" action="/admin-products" enctype="multipart/form-data">
                                <input type="hidden" name="admin_action" value="product_create">
                                <div class="admin-form-columns">
                                    <div>
                                        <label>Tên sản phẩm</label>
                                        <input type="text" name="name" required>
                                    </div>
                                    <div>
                                        <label>Danh mục</label>
                                        <select name="category_id" required>
                                            <option value="">-- Chọn danh mục --</option>
                                            <?php foreach ($adminCategories as $category): ?>
                                                <option value="<?= h((string) ($category['id'] ?? '')) ?>"><?= h((string) ($category['name'] ?? '')) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Giá (VND)</label>
                                        <input type="number" min="0" step="1000" name="price" required>
                                    </div>
                                    <div>
                                        <label>Tồn kho</label>
                                        <input type="number" min="0" step="1" name="stock" value="0" required>
                                    </div>
                                </div>
                                <div>
                                    <label>Trạng thái</label>
                                    <select name="status">
                                        <option value="published"><?= h(translateProductStatus('published')) ?></option>
                                        <option value="draft"><?= h(translateProductStatus('draft')) ?></option>
                                    </select>
                                </div>
                                <div>
                                    <label>Ảnh sản phẩm (URL hoặc đường dẫn)</label>
                                    <input type="text" name="image" placeholder="Ví dụ: /storage/products/rolex.jpg hoặc https://...">
                                </div>
                                <div>
                                    <label>Hoặc chọn ảnh từ máy</label>
                                    <input type="file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
                                </div>
                                <div>
                                    <label>Mô tả</label>
                                    <textarea name="description"></textarea>
                                </div>
                                <div class="summary-actions"><button class="ghost-btn" type="submit">Thêm sản phẩm</button></div>
                            </form>
                        </div>

                        <div class="page-panel">
                            <h4 class="admin-panel-title">Sửa sản phẩm</h4>
                            <?php if ($editingProduct !== null): ?>
                                <form class="admin-form" method="post" action="/admin-products" enctype="multipart/form-data">
                                    <input type="hidden" name="admin_action" value="product_update">
                                    <input type="hidden" name="product_id" value="<?= h((string) ($editingProduct['id'] ?? '')) ?>">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Tên sản phẩm</label>
                                            <input type="text" name="name" value="<?= h((string) ($editingProduct['name'] ?? '')) ?>" required>
                                        </div>
                                        <div>
                                            <label>Danh mục</label>
                                            <select name="category_id" required>
                                                <?php foreach ($adminCategories as $category): ?>
                                                    <option value="<?= h((string) ($category['id'] ?? '')) ?>" <?= ((int) ($category['id'] ?? 0) === (int) ($editingProduct['category_id'] ?? 0)) ? 'selected' : '' ?>><?= h((string) ($category['name'] ?? '')) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label>Giá (VND)</label>
                                            <input type="number" min="0" step="1000" name="price" value="<?= h((string) (int) ($editingProduct['price'] ?? 0)) ?>" required>
                                        </div>
                                        <div>
                                            <label>Tồn kho</label>
                                            <input type="number" min="0" step="1" name="stock" value="<?= h((string) (int) ($editingProduct['stock'] ?? 0)) ?>" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <?php $editingProductStatus = normalizeCodeValue((string) ($editingProduct['status'] ?? '')); ?>
                                        <select name="status">
                                            <option value="published" <?= $editingProductStatus === 'published' ? 'selected' : '' ?>><?= h(translateProductStatus('published')) ?></option>
                                            <option value="draft" <?= $editingProductStatus === 'draft' ? 'selected' : '' ?>><?= h(translateProductStatus('draft')) ?></option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Ảnh sản phẩm (URL hoặc đường dẫn)</label>
                                        <input type="text" name="image" value="<?= h((string) ($editingProduct['image'] ?? '')) ?>" placeholder="Ví dụ: /storage/products/rolex.jpg hoặc https://...">
                                    </div>
                                    <div>
                                        <label>Hoặc chọn ảnh mới từ máy</label>
                                        <input type="file" name="image_file" accept="image/jpeg,image/png,image/gif,image/webp">
                                    </div>
                                    <div>
                                        <label>Mô tả</label>
                                        <textarea name="description"><?= h((string) ($editingProduct['description'] ?? '')) ?></textarea>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="submit">Cập nhật sản phẩm</button>
                                        <a class="ghost-btn" href="/admin-products">Bỏ chọn</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="admin-empty-state">Chọn nút Sửa ở bảng bên dưới để nạp dữ liệu lên form chỉnh sửa.</div>
                                <div class="admin-form admin-form-disabled" aria-hidden="true">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Tên sản phẩm</label>
                                            <input type="text" disabled>
                                        </div>
                                        <div>
                                            <label>Danh mục</label>
                                            <select disabled>
                                                <option>-- Chọn danh mục --</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label>Giá (VND)</label>
                                            <input type="number" disabled>
                                        </div>
                                        <div>
                                            <label>Tồn kho</label>
                                            <input type="number" disabled>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <select disabled>
                                            <option><?= h(translateProductStatus('published')) ?></option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Ảnh sản phẩm (URL hoặc đường dẫn)</label>
                                        <input type="text" disabled>
                                    </div>
                                    <div>
                                        <label>Hoặc chọn ảnh mới từ máy</label>
                                        <input type="file" disabled>
                                    </div>
                                    <div>
                                        <label>Mô tả</label>
                                        <textarea disabled></textarea>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="button" disabled>Cập nhật sản phẩm</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <section class="section">
                        <div class="table-card">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tên</th>
                                        <th>Ảnh</th>
                                        <th>Danh mục</th>
                                        <th>Giá</th>
                                        <th>Kho</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($adminProducts as $item): ?>
                                        <tr>
                                            <td><?= h((string) ($item['id'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['name'] ?? '')) ?></td>
                                            <td>
                                                <?php if (!empty($item['image'] ?? '')): ?>
                                                    <img src="<?= h((string) $item['image']) ?>" alt="<?= h((string) ($item['name'] ?? 'Sản phẩm')) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid rgba(21,32,51,0.12);">
                                                <?php else: ?>
                                                    --
                                                <?php endif; ?>
                                            </td>
                                            <td><?= h((string) ($item['category_name'] ?? '')) ?></td>
                                            <td><?= h(number_format((float) ($item['price'] ?? 0), 0, ',', '.')) ?> VND</td>
                                            <td><?= h((string) ($item['stock'] ?? '0')) ?></td>
                                            <td><?= h((string) ($item['status_label'] ?? $item['status'] ?? '')) ?></td>
                                            <td>
                                                <div class="admin-inline-actions">
                                                    <a class="ghost-btn" href="/admin-products?edit_product=<?= h((string) ($item['id'] ?? '')) ?>">Sửa</a>
                                                    <form method="post" action="/admin-products" onsubmit="return confirm('Xóa sản phẩm này?');">
                                                        <input type="hidden" name="admin_action" value="product_delete">
                                                        <input type="hidden" name="product_id" value="<?= h((string) ($item['id'] ?? '')) ?>">
                                                        <button class="danger-btn" type="submit">Xóa</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'admin-orders'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Quản lý đơn hàng</h3>
                        <p>Thêm, sửa, xóa đơn hàng và trạng thái xử lý.</p>
                    </div>
                </div>

                <?php if (!$pdo): ?>
                    <div class="page-panel search-empty">
                        <h4>Không kết nối được cơ sở dữ liệu</h4>
                        <p class="muted-note">Vui lòng kiểm tra cấu hình MySQL trong file .env để dùng chức năng quản trị.</p>
                    </div>
                <?php else: ?>
                    <div class="admin-grid">
                        <div class="page-panel">
                            <h4 class="admin-panel-title">Thêm đơn hàng</h4>
                            <form class="admin-form" method="post" action="/admin-orders">
                                <input type="hidden" name="admin_action" value="order_create">
                                <div class="admin-form-columns">
                                    <div>
                                        <label>Tên khách hàng</label>
                                        <input type="text" name="customer_name" required>
                                    </div>
                                    <div>
                                        <label>Email khách hàng</label>
                                        <input type="email" name="customer_email" required>
                                    </div>
                                    <div>
                                        <label>Số điện thoại</label>
                                        <input type="text" name="customer_phone">
                                    </div>
                                    <div>
                                        <label>Tổng tiền (VND)</label>
                                        <input type="number" min="0" step="1000" name="total" required>
                                    </div>
                                </div>
                                <div class="admin-form-columns">
                                    <div>
                                        <label>Phí vận chuyển (VND)</label>
                                        <input type="number" min="0" step="1000" name="shipping_fee" value="0" required>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <select name="status">
                                            <option value="pending"><?= h(translateOrderStatus('pending')) ?></option>
                                            <option value="processing"><?= h(translateOrderStatus('processing')) ?></option>
                                            <option value="completed"><?= h(translateOrderStatus('completed')) ?></option>
                                            <option value="cancelled"><?= h(translateOrderStatus('cancelled')) ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="summary-actions"><button class="ghost-btn" type="submit">Thêm đơn hàng</button></div>
                            </form>
                        </div>

                        <div class="page-panel">
                            <h4 class="admin-panel-title">Sửa đơn hàng</h4>
                            <?php if ($editingOrder !== null): ?>
                                <form class="admin-form" method="post" action="/admin-orders">
                                    <input type="hidden" name="admin_action" value="order_update">
                                    <input type="hidden" name="order_id" value="<?= h((string) ($editingOrder['id'] ?? '')) ?>">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Tổng tiền (VND)</label>
                                            <input type="number" min="0" step="1000" name="total" value="<?= h((string) (int) ($editingOrder['total'] ?? 0)) ?>" required>
                                        </div>
                                        <div>
                                            <label>Phí vận chuyển (VND)</label>
                                            <input type="number" min="0" step="1000" name="shipping_fee" value="<?= h((string) (int) ($editingOrder['shipping_fee'] ?? 0)) ?>" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <select name="status">
                                            <?php $editingOrderStatus = normalizeCodeValue((string) ($editingOrder['status'] ?? '')); ?>
                                            <?php foreach (['pending', 'processing', 'completed', 'cancelled'] as $statusValue): ?>
                                                <option value="<?= h($statusValue) ?>" <?= $editingOrderStatus === $statusValue ? 'selected' : '' ?>><?= h(translateOrderStatus($statusValue)) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="submit">Cập nhật đơn hàng</button>
                                        <a class="ghost-btn" href="/admin-orders">Bỏ chọn</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="admin-empty-state">Chọn nút Sửa trong bảng để chỉnh sửa đơn hàng.</div>
                                <div class="admin-form admin-form-disabled" aria-hidden="true">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Tổng tiền (VND)</label>
                                            <input type="number" disabled>
                                        </div>
                                        <div>
                                            <label>Phí vận chuyển (VND)</label>
                                            <input type="number" disabled>
                                        </div>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <select disabled>
                                            <option><?= h(translateOrderStatus('pending')) ?></option>
                                        </select>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="button" disabled>Cập nhật đơn hàng</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <section class="section">
                        <div class="table-card">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Mã đơn</th>
                                        <th>Khách hàng</th>
                                        <th>Email</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($adminOrders as $item): ?>
                                        <tr>
                                            <td><?= h((string) ($item['id'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['order_number'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['customer_name'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['customer_email'] ?? '')) ?></td>
                                            <td><?= h(number_format((float) ($item['total'] ?? 0), 0, ',', '.')) ?> VND</td>
                                            <td><?= h((string) ($item['status_label'] ?? $item['status'] ?? '')) ?></td>
                                            <td>
                                                <div class="admin-inline-actions">
                                                    <a class="ghost-btn" href="/admin-orders?edit_order=<?= h((string) ($item['id'] ?? '')) ?>">Sửa</a>
                                                    <form method="post" action="/admin-orders" onsubmit="return confirm('Xóa đơn hàng này?');">
                                                        <input type="hidden" name="admin_action" value="order_delete">
                                                        <input type="hidden" name="order_id" value="<?= h((string) ($item['id'] ?? '')) ?>">
                                                        <button class="danger-btn" type="submit">Xóa</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'admin-brands'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Quản lý thương hiệu</h3>
                        <p>Thêm, sửa, xóa thương hiệu (danh mục) trong hệ thống.</p>
                    </div>
                </div>

                <?php if (!$pdo): ?>
                    <div class="page-panel search-empty">
                        <h4>Không kết nối được cơ sở dữ liệu</h4>
                        <p class="muted-note">Vui lòng kiểm tra cấu hình MySQL trong file .env để dùng chức năng quản trị.</p>
                    </div>
                <?php else: ?>
                    <div class="admin-grid">
                        <div class="page-panel">
                            <h4 class="admin-panel-title">Thêm thương hiệu</h4>
                            <form class="admin-form" method="post" action="/admin-brands">
                                <input type="hidden" name="admin_action" value="brand_create">
                                <div>
                                    <label>Tên thương hiệu</label>
                                    <input type="text" name="name" required>
                                </div>
                                <div>
                                    <label>Trạng thái</label>
                                    <select name="status">
                                        <option value="published"><?= h(translatePublishStatus('published')) ?></option>
                                        <option value="draft"><?= h(translatePublishStatus('draft')) ?></option>
                                    </select>
                                </div>
                                <div>
                                    <label>Mô tả</label>
                                    <textarea name="description"></textarea>
                                </div>
                                <div class="summary-actions"><button class="ghost-btn" type="submit">Thêm thương hiệu</button></div>
                            </form>
                        </div>

                        <div class="page-panel">
                            <h4 class="admin-panel-title">Sửa thương hiệu</h4>
                            <?php if ($editingBrand !== null): ?>
                                <form class="admin-form" method="post" action="/admin-brands">
                                    <input type="hidden" name="admin_action" value="brand_update">
                                    <input type="hidden" name="category_id" value="<?= h((string) ($editingBrand['id'] ?? '')) ?>">
                                    <div>
                                        <label>Tên thương hiệu</label>
                                        <input type="text" name="name" value="<?= h((string) ($editingBrand['name'] ?? '')) ?>" required>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <?php $editingBrandStatus = normalizeCodeValue((string) ($editingBrand['status'] ?? '')); ?>
                                        <select name="status">
                                            <option value="published" <?= $editingBrandStatus === 'published' ? 'selected' : '' ?>><?= h(translatePublishStatus('published')) ?></option>
                                            <option value="draft" <?= $editingBrandStatus === 'draft' ? 'selected' : '' ?>><?= h(translatePublishStatus('draft')) ?></option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Mô tả</label>
                                        <textarea name="description"><?= h((string) ($editingBrand['description'] ?? '')) ?></textarea>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="submit">Cập nhật thương hiệu</button>
                                        <a class="ghost-btn" href="/admin-brands">Bỏ chọn</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="admin-empty-state">Chọn nút Sửa trong bảng để chỉnh sửa thương hiệu.</div>
                                <div class="admin-form admin-form-disabled" aria-hidden="true">
                                    <div>
                                        <label>Tên thương hiệu</label>
                                        <input type="text" disabled>
                                    </div>
                                    <div>
                                        <label>Trạng thái</label>
                                        <select disabled>
                                            <option><?= h(translatePublishStatus('published')) ?></option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Mô tả</label>
                                        <textarea disabled></textarea>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="button" disabled>Cập nhật thương hiệu</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <section class="section">
                        <div class="table-card">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tên thương hiệu</th>
                                        <th>Slug</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($adminBrands as $item): ?>
                                        <tr>
                                            <td><?= h((string) ($item['id'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['name'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['slug'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['status_label'] ?? $item['status'] ?? '')) ?></td>
                                            <td>
                                                <div class="admin-inline-actions">
                                                    <a class="ghost-btn" href="/admin-brands?edit_brand=<?= h((string) ($item['id'] ?? '')) ?>">Sửa</a>
                                                    <form method="post" action="/admin-brands" onsubmit="return confirm('Xóa thương hiệu này?');">
                                                        <input type="hidden" name="admin_action" value="brand_delete">
                                                        <input type="hidden" name="category_id" value="<?= h((string) ($item['id'] ?? '')) ?>">
                                                        <button class="danger-btn" type="submit">Xóa</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'admin-users'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Quản lý người dùng</h3>
                        <p>Thêm, sửa, xóa người dùng và phân quyền admin/user.</p>
                    </div>
                </div>

                <?php if (!$pdo): ?>
                    <div class="page-panel search-empty">
                        <h4>Không kết nối được cơ sở dữ liệu</h4>
                        <p class="muted-note">Vui lòng kiểm tra cấu hình MySQL trong file .env để dùng chức năng quản trị.</p>
                    </div>
                <?php else: ?>
                    <div class="admin-grid">
                        <div class="page-panel">
                            <h4 class="admin-panel-title">Thêm người dùng</h4>
                            <form class="admin-form" method="post" action="/admin-users">
                                <input type="hidden" name="admin_action" value="user_create">
                                <div class="admin-form-columns">
                                    <div>
                                        <label>Họ tên</label>
                                        <input type="text" name="name" required>
                                    </div>
                                    <div>
                                        <label>Tài khoản</label>
                                        <input type="text" name="username" required>
                                    </div>
                                    <div>
                                        <label>Email</label>
                                        <input type="email" name="email" required>
                                    </div>
                                    <div>
                                        <label>Số điện thoại</label>
                                        <input type="text" name="phone">
                                    </div>
                                    <div>
                                        <label>Mật khẩu</label>
                                        <input type="password" name="password" required>
                                    </div>
                                    <div>
                                        <label>Vai trò</label>
                                        <select name="role">
                                            <option value="user"><?= h(translateUserRole('user')) ?></option>
                                            <option value="admin"><?= h(translateUserRole('admin')) ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="summary-actions"><button class="ghost-btn" type="submit">Thêm người dùng</button></div>
                            </form>
                        </div>

                        <div class="page-panel">
                            <h4 class="admin-panel-title">Sửa người dùng</h4>
                            <?php if ($editingAdminUser !== null): ?>
                                <form class="admin-form" method="post" action="/admin-users">
                                    <input type="hidden" name="admin_action" value="user_update">
                                    <input type="hidden" name="user_id" value="<?= h((string) ($editingAdminUser['id'] ?? '')) ?>">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Họ tên</label>
                                            <input type="text" name="name" value="<?= h((string) ($editingAdminUser['name'] ?? '')) ?>" required>
                                        </div>
                                        <div>
                                            <label>Tài khoản</label>
                                            <input type="text" name="username" value="<?= h((string) ($editingAdminUser['username'] ?? '')) ?>" required>
                                        </div>
                                        <div>
                                            <label>Email</label>
                                            <input type="email" name="email" value="<?= h((string) ($editingAdminUser['email'] ?? '')) ?>" required>
                                        </div>
                                        <div>
                                            <label>Số điện thoại</label>
                                            <input type="text" name="phone" value="<?= h((string) ($editingAdminUser['phone'] ?? '')) ?>">
                                        </div>
                                        <div>
                                            <label>Mật khẩu mới (không bắt buộc)</label>
                                            <input type="password" name="password">
                                        </div>
                                        <div>
                                            <label>Vai trò</label>
                                            <?php $editingUserRole = normalizeCodeValue((string) ($editingAdminUser['role'] ?? '')); ?>
                                            <select name="role">
                                                <option value="user" <?= !$editingUserRole || $editingUserRole === 'user' ? 'selected' : '' ?>><?= h(translateUserRole('user')) ?></option>
                                                <option value="admin" <?= isAdminRoleValue($editingUserRole) ? 'selected' : '' ?>><?= h(translateUserRole('admin')) ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="submit">Cập nhật người dùng</button>
                                        <a class="ghost-btn" href="/admin-users">Bỏ chọn</a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <div class="admin-empty-state">Chọn nút Sửa trong bảng để chỉnh sửa người dùng.</div>
                                <div class="admin-form admin-form-disabled" aria-hidden="true">
                                    <div class="admin-form-columns">
                                        <div>
                                            <label>Họ tên</label>
                                            <input type="text" disabled>
                                        </div>
                                        <div>
                                            <label>Tài khoản</label>
                                            <input type="text" disabled>
                                        </div>
                                        <div>
                                            <label>Email</label>
                                            <input type="email" disabled>
                                        </div>
                                        <div>
                                            <label>Số điện thoại</label>
                                            <input type="text" disabled>
                                        </div>
                                        <div>
                                            <label>Mật khẩu mới (không bắt buộc)</label>
                                            <input type="password" disabled>
                                        </div>
                                        <div>
                                            <label>Vai trò</label>
                                            <select disabled>
                                                <option><?= h(translateUserRole('user')) ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="summary-actions">
                                        <button class="ghost-btn" type="button" disabled>Cập nhật người dùng</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <section class="section">
                        <div class="table-card">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Họ tên</th>
                                        <th>Tài khoản</th>
                                        <th>Email</th>
                                        <th>Vai trò</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($adminUsers as $item): ?>
                                        <tr>
                                            <td><?= h((string) ($item['id'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['name'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['username'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['email'] ?? '')) ?></td>
                                            <td><?= h((string) ($item['role_label'] ?? $item['role'] ?? '')) ?></td>
                                            <td>
                                                <div class="admin-inline-actions">
                                                    <a class="ghost-btn" href="/admin-users?edit_user=<?= h((string) ($item['id'] ?? '')) ?>">Sửa</a>
                                                    <form method="post" action="/admin-users" onsubmit="return confirm('Xóa người dùng này?');">
                                                        <input type="hidden" name="admin_action" value="user_delete">
                                                        <input type="hidden" name="user_id" value="<?= h((string) ($item['id'] ?? '')) ?>">
                                                        <button class="danger-btn" type="submit">Xóa</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'products'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <?php if ($hasSearchQuery): ?>
                            <h3>Kết quả tìm kiếm</h3>
                            <p>Từ khóa "<?= h($searchQuery) ?>" - tìm thấy <?= h((string) $searchResultCount) ?> sản phẩm phù hợp.</p>
                        <?php else: ?>
                            <h3>Tất cả sản phẩm</h3>
                            <p>Danh sách mẫu đồng hồ hiện có trong kho, đã sẵn sàng giao ngay.</p>
                        <?php endif; ?>
                    </div>
                    <?php if ($hasSearchQuery): ?>
                        <a class="ghost-btn" href="/products">Xóa tìm kiếm</a>
                    <?php else: ?>
                        <a class="ghost-btn" href="/brands">Lọc theo thương hiệu</a>
                    <?php endif; ?>
                </div>

                <?php if (!empty($filteredProducts)): ?>
                    <div class="products">
                        <?php foreach ($filteredProducts as $product): ?>
                            <a class="product-card product-link" href="/product/<?= h($product['slug']) ?>" aria-label="Xem chi tiết <?= h($product['name']) ?>">
                                <div class="swatch <?= h($product['accent']) ?> <?= !empty($product['image'] ?? '') ? 'has-image' : '' ?>">
                                    <?php if (!empty($product['image'] ?? '')): ?>
                                        <img class="product-thumb" src="<?= h((string) $product['image']) ?>" alt="<?= h($product['name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <strong>⌚</strong>
                                    <?php endif; ?>
                                    <div class="badge"><?= h($product['status']) ?></div>
                                </div>
                                <div class="product-body">
                                    <h4><?= h($product['name']) ?></h4>
                                    <p><?= h($product['category']) ?> - sản phẩm chính hãng, hỗ trợ trả góp 0%.</p>
                                </div>
                                <div class="product-footer">
                                    <div class="price"><?= h(number_format($product['price'], 0, ',', '.')) ?> VND</div>
                                    <div class="pill">Kho: <?= h((string) $product['stock']) ?></div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="page-panel search-empty">
                        <h4>Không tìm thấy sản phẩm phù hợp</h4>
                        <p class="muted-note">Không có kết quả cho từ khóa "<?= h($searchQuery) ?>". Bạn thử từ khóa khác hoặc xem toàn bộ sản phẩm.</p>
                        <div class="summary-actions">
                            <a class="ghost-btn" href="/products">Xem tất cả sản phẩm</a>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'product' && $currentProduct !== null): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Chi tiết sản phẩm</h3>
                        <p>Thông tin đầy đủ để bạn đánh giá nhanh trước khi đặt mua.</p>
                    </div>
                    <a class="ghost-btn" href="/products">Quay lại danh sách sản phẩm</a>
                </div>

                <div class="detail-layout">
                    <article class="detail-hero">
                        <div class="detail-swatch <?= h($currentProduct['accent']) ?> <?= !empty($currentProduct['image'] ?? '') ? 'has-image' : '' ?>">
                            <?php if (!empty($currentProduct['image'] ?? '')): ?>
                                <button class="detail-image-trigger" type="button" data-detail-image-open aria-label="Xem ảnh lớn sản phẩm">
                                    <img class="detail-thumb" src="<?= h((string) $currentProduct['image']) ?>" alt="<?= h($currentProduct['name']) ?>" loading="eager">
                                </button>
                            <?php else: ?>
                                <strong>⌚</strong>
                            <?php endif; ?>
                            <div class="badge"><?= h($currentProduct['status']) ?></div>
                        </div>
                        <div class="detail-content">
                            <h3><?= h($currentProduct['name']) ?></h3>
                            <p><?= h($currentProduct['description']) ?></p>
                            <div class="detail-meta">
                                <span class="detail-pill">Danh mục: <?= h($currentProduct['category']) ?></span>
                                <span class="detail-pill">Giá: <?= h(number_format($currentProduct['price'], 0, ',', '.')) ?> VND</span>
                                <span class="detail-pill">Kho: <?= h((string) $currentProduct['stock']) ?> sản phẩm</span>
                            </div>
                        </div>
                    </article>

                    <aside class="detail-spec">
                        <h4>Thông số nhanh</h4>
                        <ul class="spec-list">
                            <li>
                                <span>Tình trạng</span>
                                <strong><?= h($currentProduct['status']) ?></strong>
                            </li>
                            <li>
                                <span>Danh mục</span>
                                <strong><?= h($currentProduct['category']) ?></strong>
                            </li>
                            <li>
                                <span>Giá bán</span>
                                <strong><?= h(number_format($currentProduct['price'], 0, ',', '.')) ?> VND</strong>
                            </li>
                            <li>
                                <span>Tồn kho</span>
                                <strong><?= h((string) $currentProduct['stock']) ?> sản phẩm</strong>
                            </li>
                        </ul>

                        <div class="summary-actions">
                            <form method="post" action="/product/<?= h($currentProduct['slug']) ?>">
                                <input type="hidden" name="action" value="add_to_cart">
                                <button class="ghost-btn" type="submit">Thêm vào giỏ hàng</button>
                            </form>
                            <a class="ghost-btn" href="/products">Xem sản phẩm khác</a>
                        </div>
                    </aside>
                </div>
            </section>
        <?php elseif ($section === 'orders'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Trang đơn hàng</h3>
                        <p>Kiểm tra nhanh trạng thái đơn hàng và số tiền theo từng đơn.</p>
                    </div>
                    <a class="ghost-btn" href="/cart">Mở giỏ hàng</a>
                </div>

                <div class="table-card">
                    <?php if (empty($recentOrders)): ?>
                        <div class="page-panel">
                            <p class="muted-note">Bạn chưa có đơn hàng nào.</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã đơn</th>
                                    <th>Khách hàng</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $index => $order): ?>
                                    <tr>
                                        <td><?= h((string) ($index + 1)) ?></td>
                                        <td><?= h($order['code']) ?></td>
                                        <td><?= h($order['customer']) ?></td>
                                        <td><?= h($order['total']) ?></td>
                                        <td>
                                            <?php
                                                $statusClass = match ($order['status']) {
                                                    'Hoàn tất' => 'is-success',
                                                    'Đang giao', 'Đang xử lý' => 'is-info',
                                                    default => 'is-warn',
                                                };
                                            ?>
                                            <span class="status <?= h($statusClass) ?>"><?= h($order['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </section>
        <?php elseif ($section === 'categories'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Danh mục</h3>
                        <p>Khám phá các danh mục sản phẩm hiện có dành cho tài khoản người dùng.</p>
                    </div>
                    <a class="ghost-btn" href="/products">Xem sản phẩm</a>
                </div>

                <div class="category-grid">
                    <?php foreach ($userCategories as $category): ?>
                        <div class="note-card">
                            <h4><?= h((string) ($category['name'] ?? 'Danh mục')) ?></h4>
                            <p><?= h((string) ($category['description'] ?? 'Danh mục đồng hồ chính hãng đang được cập nhật.')) ?></p>
                            <p><strong>Trạng thái:</strong> <?= h((string) ($category['status_label'] ?? 'Đang bán')) ?></p>
                            <p><strong>Sản phẩm:</strong> <?= h((string) ((int) ($category['product_count'] ?? 0))) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($section === 'brands'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Thương hiệu</h3>
                        <p>Thông tin nhanh về các hãng đồng hồ đang có tại cửa hàng.</p>
                    </div>
                    <a class="ghost-btn" href="/products">Xem sản phẩm</a>
                </div>

                <div class="category-grid">
                    <?php foreach ($brandHighlights as $brand): ?>
                        <div class="note-card">
                            <h4><?= h($brand['name']) ?></h4>
                            <p><strong>Quốc gia:</strong> <?= h($brand['country']) ?></p>
                            <p><?= h($brand['line']) ?>. <?= h($brand['note']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php elseif ($section === 'cart'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Giỏ hàng</h3>
                        <p>Danh sách sản phẩm bạn đã chọn trước khi tạo đơn.</p>
                    </div>
                    <div class="summary-actions">
                        <a class="ghost-btn" href="/products">Tiếp tục mua hàng</a>
                        <?php if (!empty($cartItems)): ?>
                            <a class="ghost-btn" href="/checkout">Thanh toán</a>
                        <?php else: ?>
                            <button class="ghost-btn" type="button" disabled>Thanh toán</button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-card">
                    <?php if (empty($cartItems)): ?>
                        <div class="page-panel">
                            <p class="muted-note">Giỏ hàng của bạn đang trống.</p>
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="cart-product-cell">
                                                <span class="cart-product-media">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img class="cart-product-thumb" src="<?= h((string) $item['image']) ?>" alt="<?= h((string) $item['name']) ?>" loading="lazy">
                                                    <?php else: ?>
                                                        <span class="cart-product-fallback">SP</span>
                                                    <?php endif; ?>
                                                </span>
                                                <p class="cart-product-name"><?= h((string) $item['name']) ?></p>
                                            </div>
                                        </td>
                                        <td>
                                            <form class="cart-qty-control" method="post" action="/cart">
                                                <input type="hidden" name="action" value="adjust_cart_quantity">
                                                <input type="hidden" name="slug" value="<?= h((string) $item['slug']) ?>">
                                                <button class="cart-qty-btn" type="submit" name="direction" value="decrease" aria-label="Giảm số lượng">-</button>
                                                <span class="cart-qty-value"><?= h((string) $item['quantity']) ?></span>
                                                <button class="cart-qty-btn" type="submit" name="direction" value="increase" aria-label="Tăng số lượng">+</button>
                                            </form>
                                        </td>
                                        <td><?= h(number_format($item['unit_price'], 0, ',', '.')) ?> VND</td>
                                        <td><?= h(number_format($item['unit_price'] * $item['quantity'], 0, ',', '.')) ?> VND</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div class="cart-summary">
                    <div class="summary-item">
                        <p class="label">Tạm tính</p>
                        <p class="value"><?= h(number_format($cartSubtotal, 0, ',', '.')) ?> VND</p>
                    </div>
                    <div class="summary-item">
                        <p class="label">Phí vận chuyển</p>
                        <p class="value"><?= h(number_format($cartShippingFee, 0, ',', '.')) ?> VND</p>
                    </div>
                    <div class="summary-item">
                        <p class="label">Tổng cộng</p>
                        <p class="value"><?= h(number_format($cartTotal, 0, ',', '.')) ?> VND</p>
                    </div>
                </div>
            </section>
        <?php elseif ($section === 'checkout'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Trang thanh toán</h3>
                        <p>Xác nhận lại sản phẩm và tổng tiền trước khi hoàn tất thanh toán.</p>
                    </div>
                    <a class="ghost-btn" href="/cart">Quay lại giỏ hàng</a>
                </div>

                <?php if (empty($cartItems)): ?>
                    <div class="page-panel">
                        <p class="muted-note">Giỏ hàng của bạn đang trống, chưa thể thanh toán.</p>
                        <div class="summary-actions">
                            <a class="ghost-btn" href="/products">Mua sắm ngay</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="table-card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Đơn giá</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="cart-product-cell">
                                                <span class="cart-product-media">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img class="cart-product-thumb" src="<?= h((string) $item['image']) ?>" alt="<?= h((string) $item['name']) ?>" loading="lazy">
                                                    <?php else: ?>
                                                        <span class="cart-product-fallback">SP</span>
                                                    <?php endif; ?>
                                                </span>
                                                <p class="cart-product-name"><?= h((string) $item['name']) ?></p>
                                            </div>
                                        </td>
                                        <td><?= h((string) $item['quantity']) ?></td>
                                        <td><?= h(number_format($item['unit_price'], 0, ',', '.')) ?> VND</td>
                                        <td><?= h(number_format($item['unit_price'] * $item['quantity'], 0, ',', '.')) ?> VND</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-summary">
                        <div class="summary-item">
                            <p class="label">Tạm tính</p>
                            <p class="value"><?= h(number_format($cartSubtotal, 0, ',', '.')) ?> VND</p>
                        </div>
                        <div class="summary-item">
                            <p class="label">Phí vận chuyển</p>
                            <p class="value"><?= h(number_format($cartShippingFee, 0, ',', '.')) ?> VND</p>
                        </div>
                        <div class="summary-item">
                            <p class="label">Tổng cộng</p>
                            <p class="value"><?= h(number_format($cartTotal, 0, ',', '.')) ?> VND</p>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        <?php elseif ($section === 'profile'): ?>
            <section class="section">
                <div class="section-head">
                    <div>
                        <h3>Thông tin cá nhân</h3>
                        <p>Quản lý hồ sơ và tài khoản đăng nhập của bạn.</p>
                    </div>
                    <div class="summary-actions profile-head-actions">
                        <a class="ghost-btn" href="/orders">Đơn hàng của tôi</a>
                        <a class="ghost-btn" href="/cart">Giỏ hàng</a>
                        <a class="ghost-btn" href="/logout">Đăng xuất</a>
                    </div>
                </div>

                <div class="page-panel profile-card">
                    <div class="profile-row">
                        <p class="name">Họ và tên</p>
                        <p class="value"><?= h((string) ($currentUser['name'] ?? 'Khách hàng')) ?></p>
                    </div>
                    <div class="profile-row">
                        <p class="name">Tài khoản</p>
                        <p class="value"><?= h((string) ($currentUser['username'] ?? 'N/A')) ?></p>
                    </div>
                    <div class="profile-row">
                        <p class="name">Email</p>
                        <p class="value"><?= h((string) ($currentUser['email'] ?? 'Chưa cập nhật')) ?></p>
                    </div>
                    <div class="profile-password-box">
                        <h4 class="profile-password-title">Đổi mật khẩu</h4>
                        <p class="profile-password-note">Mật khẩu mới cần có tối thiểu 6 ký tự.</p>

                        <form class="admin-form profile-password-form" method="post" action="/profile">
                            <input type="hidden" name="action" value="change_password">

                            <div>
                                <label for="profile-current-password">Mật khẩu hiện tại</label>
                                <input id="profile-current-password" type="password" name="current_password" required>
                            </div>

                            <div class="admin-form-columns">
                                <div>
                                    <label for="profile-new-password">Mật khẩu mới</label>
                                    <input id="profile-new-password" type="password" name="new_password" minlength="6" required>
                                </div>

                                <div>
                                    <label for="profile-new-password-confirm">Xác nhận mật khẩu mới</label>
                                    <input id="profile-new-password-confirm" type="password" name="new_password_confirm" minlength="6" required>
                                </div>
                            </div>

                            <div class="summary-actions">
                                <button class="ghost-btn" type="submit">Cập nhật mật khẩu</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        <?php endif; ?>

    </div>

    <?php if ($section === 'product' && $currentProduct !== null && !empty($currentProduct['image'] ?? '')): ?>
        <div class="detail-image-dialog" data-detail-image-dialog aria-hidden="true">
            <button class="detail-image-close" type="button" data-detail-image-close aria-label="Đóng">×</button>
            <div class="detail-image-stage" role="dialog" aria-modal="true" aria-label="Xem ảnh sản phẩm">
                <div class="detail-image-viewport" data-detail-image-viewport>
                    <img class="detail-image-zoom-target" src="<?= h((string) $currentProduct['image']) ?>" alt="<?= h((string) ($currentProduct['name'] ?? 'Ảnh sản phẩm')) ?>" loading="eager">
                </div>
            </div>
        </div>
    <?php endif; ?>

    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="footer-grid">
                <section class="footer-brand">
                    <h3>SHOP <span>WATCH STORE</span></h3>
                    <p>Hệ thống bán đồng hồ chính hãng uy tín, mẫu mã đa dạng từ cổ điển đến thể thao hiện đại. Hỗ trợ tư vấn và giao hàng toàn quốc.</p>
                </section>

                <section>
                    <h4 class="footer-title">Liên hệ</h4>
                    <ul class="contact-list">
                        <li class="contact-item">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .8 2.8a2 2 0 0 1-.5 2L8.1 9.9a16 16 0 0 0 6 6l1.4-1.3a2 2 0 0 1 2-.5c.9.4 1.8.7 2.8.8a2 2 0 0 1 1.7 2Z"></path>
                            </svg>
                            0383177942
                        </li>
                        <li class="contact-item">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"></path>
                                <path d="m22 7-10 6L2 7"></path>
                            </svg>
                            duyih122@gmail.com
                        </li>
                        <li class="contact-item">
                            <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 1 1 18 0Z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            Hà Nội, Việt Nam
                        </li>
                    </ul>
                </section>

                <section>
                    <h4 class="footer-title">Kết nối</h4>
                    <div class="social-list">
                        <a class="social-link" href="#" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M14 8h3V4h-3a5 5 0 0 0-5 5v3H6v4h3v4h4v-4h3l1-4h-4V9a1 1 0 0 1 1-1Z"></path>
                            </svg>
                        </a>
                        <a class="social-link" href="#" aria-label="YouTube">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M21.6 7.2a2.8 2.8 0 0 0-2-2C17.9 4.7 12 4.7 12 4.7s-5.9 0-7.6.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2 12a29 29 0 0 0 .4 4.8 2.8 2.8 0 0 0 2 2c1.7.5 7.6.5 7.6.5s5.9 0 7.6-.5a2.8 2.8 0 0 0 2-2A29 29 0 0 0 22 12a29 29 0 0 0-.4-4.8ZM10 15.5v-7l6 3.5-6 3.5Z"></path>
                            </svg>
                        </a>
                        <a class="social-link" href="#" aria-label="Discord">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.3 4.4A16.5 16.5 0 0 0 16.2 3a11.4 11.4 0 0 0-.5 1.1 15.6 15.6 0 0 0-4.6 0 11.4 11.4 0 0 0-.5-1.1A16.5 16.5 0 0 0 6.5 4.4C3.7 8.6 3 12.6 3.4 16.5a16.7 16.7 0 0 0 5.1 2.6c.4-.6.8-1.2 1.1-1.9-.6-.2-1.2-.5-1.7-.8.1-.1.2-.1.3-.2a11.8 11.8 0 0 0 7.6 0l.3.2c-.5.3-1.1.6-1.7.8.3.7.7 1.3 1.1 1.9a16.7 16.7 0 0 0 5.1-2.6c.6-4.5-.9-8.5-3.3-12.1ZM9.7 14.2c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2Zm4.6 0c-1 0-1.8-.9-1.8-2s.8-2 1.8-2 1.8.9 1.8 2-.8 2-1.8 2Z"></path>
                            </svg>
                        </a>
                    </div>
                </section>
            </div>

            <div class="footer-bottom">© <?= h($currentYear) ?> WATCH STORE VN - All Rights Reserved.</div>
        </div>
    </footer>

    <script src="/assets/js/render.js"></script>
    </body>
</html>

