# Watch Store Management System

## Tên đề tài

**Hệ thống quản lý và kinh doanh đồng hồ trực tuyến - Watch Store**

## Giới thiệu nhóm

| STT | Họ và tên             | Mã sinh viên |
| --- | ------------------------ | -------------- |
| 1   | Nguyễn Tấn Dũng       | 20221006       |
| 2   | Nguyễn Thành Đạt     | 20221080       |
| 3   | Quàng Văn Thiêm       | 20221002       |
| 4   | Ngô Anh Quân           | 20221071       |
| 5   | Trần Thị Hoàng Quỳnh | 20221008       |

---

## Giới thiệu dự án

Kho mã nguồn này là ứng dụng web quản lý và bán đồng hồ cao cấp, xây dựng trên nền tảng **Laravel 11** theo mô hình MVC. Hệ thống được thiết kế với giao diện hiện đại (tông màu vàng gold/đen), tập trung vào trải nghiệm người dùng và quy trình quản trị chuyên nghiệp.

### Các nhóm người dùng:
- **Quản trị viên (Admin):** Toàn quyền quản lý kho hàng, đơn hàng, khách hàng và xem báo cáo doanh thu.
- **Khách hàng (User):** Trải nghiệm mua sắm, thanh toán QR, theo dõi đơn hàng và tương tác với Chatbot AI.

---

## Tính năng nổi bật

- **Giao diện hiện đại:** Sử dụng font 'Plus Jakarta Sans', thiết kế bo góc mềm mại, hiệu ứng đốm mờ (blobs) và tông màu vàng đồng sang trọng.
- **Quy trình thanh toán QR:** Hỗ trợ thanh toán chuyển khoản với mã QR động, bộ đếm ngược 5 phút và cơ chế tự động xác nhận đơn hàng sau 2 phút (polling).
- **Quản lý đơn hàng chặt chẽ:** Luồng trạng thái logic: *Chờ xử lý -> Đang xử lý -> Đang giao hàng -> Hoàn thành/Đã hủy*. Khách hàng có quyền tự hủy đơn khi hàng chưa được giao.
- **Chatbot AI thông minh:** Hỗ trợ tư vấn sản phẩm dựa trên giỏ hàng và tra cứu trạng thái đơn hàng trực tiếp.
- **Báo cáo chuyên sâu:** Thống kê doanh thu trực quan và xuất dữ liệu ra file Excel phục vụ kế toán.

---

## Cấu trúc hệ thống (Pipeline)

```text
Khách hàng truy cập
  -> Đăng ký/Đăng nhập (Giao diện hiện đại)
  -> Xem sản phẩm (Phân trang 6 sp/trang, lọc theo thương hiệu/danh mục)
  -> Chatbot AI tư vấn lựa chọn đồng hồ
  -> Thêm giỏ hàng (Badge số lượng thời gian thực)
  -> Thanh toán (COD hoặc Chuyển khoản QR)
  -> Theo dõi đơn hàng (Polling trạng thái từ Admin)
  -> Đánh giá sản phẩm sau khi nhận hàng thành công
```

---

## Cấu trúc thư mục dự án

```text
Webbandongho moi/
|-- app/
|   |-- Http/Controllers/    # Điều hướng logic (Cart, Order, Product, AI...)
|   `-- Models/              # Thực thể dữ liệu (Product, Order, Customer...)
|-- database/                # Lược đồ database và dữ liệu mẫu
|-- resources/views/         # Giao diện Blade (Layout master, components)
|-- public/
|   |-- images/              # Banner danh mục, QR thanh toán tĩnh
|   `-- storage/             # Ảnh sản phẩm/thương hiệu (link từ storage)
|-- storage/app/public/      # Nơi lưu trữ ảnh vật lý thực tế
|-- webbandongho.sql         # Database backup đầy đủ dữ liệu demo
`-- README.md
```

---

## Hướng dẫn cài đặt và Chạy dự án

### 1) Chuẩn bị môi trường
Yêu cầu: PHP >= 8.2, MySQL, Composer.

```bash
composer install
copy .env.example .env
php artisan key:generate
```

### 2) Cấu hình Database
Tạo DB tên `webbandongho` trong MySQL, sau đó cập nhật file `.env`:

```env
DB_DATABASE=webbandongho
DB_USERNAME=root
DB_PASSWORD=
```

### 3) Khởi tạo dữ liệu
- **Cách 1 (Khuyên dùng):** Import file `webbandongho.sql` vào MySQL để có đầy đủ sản phẩm, ảnh và cấu hình.
- **Cách 2:** Chạy lệnh `php artisan migrate --seed` (Khởi tạo trắng).

### 4) Kích hoạt hệ thống
Quan trọng nhất để hiển thị ảnh sản phẩm:

```bash
php artisan storage:link
php artisan serve
```

Truy cập: `http://127.0.0.1:8000`

---

## Hướng dẫn khi di chuyển sang máy khác
Để web hoạt động hoàn hảo trên máy mới mà không bị lỗi ảnh:
1. Copy toàn bộ thư mục dự án (bao gồm cả thư mục `storage`).
2. Chạy lệnh `composer install`.
3. Chạy `php artisan storage:link` (Nếu dùng Windows, hãy xóa thư mục `public/storage` cũ trước khi chạy).
4. Cập nhật `APP_URL` trong file `.env` nếu cổng chạy server thay đổi.

---

## Tài khoản dùng thử (Dữ liệu mẫu)
- **Quản trị viên:** `admin01` / `123456@`
- **Khách hàng:** `user01` / `123456@`

---

## Công nghệ sử dụng
- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Blade Template, CSS3 (Flexbox/Grid), JavaScript (Vanilla/Polling)
- **Database:** MySQL
- **Thư viện:** Maatwebsite/Excel (Xuất báo cáo), AI Integration (Hỗ trợ chatbot)

---

## Ghi chú tính năng Excel
Tính năng xuất báo cáo yêu cầu file mẫu đặt tại đường dẫn:
`storage/app/templates/File mẫu excel xuất dữ liệu.xlsx`
