# Website quản lý bán đồng hồ

## Tên đề tài

**Watch Store Management System - Hệ thống quản lý bán đồng hồ**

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

Kho mã nguồn này là ứng dụng web quản lý và bán đồng hồ, xây dựng trên **Laravel 11**
theo mô hình MVC. Hệ thống hỗ trợ hai nhóm người dùng chính là **quản trị viên**
và **người dùng/khách hàng**, với các mục tiêu:

- Quản lý danh mục, thương hiệu, sản phẩm
- Quản lý tài khoản và phân quyền `admin/user`
- Hỗ trợ giỏ hàng, thanh toán, theo dõi đơn hàng
- Theo dõi doanh thu và xuất báo cáo Excel

---

## Bối cảnh và động lực

Dự án xuất phát từ nhu cầu xây dựng một hệ thống thương mại điện tử đơn giản,
dễ triển khai cho bài toán bán đồng hồ trực tuyến, đồng thời đáp ứng nghiệp vụ
quản trị dữ liệu sản phẩm và đơn hàng.

Trong quá trình phát triển, nhóm tập trung xử lý các vấn đề thường gặp:

- Đồng bộ dữ liệu giữa danh mục, thương hiệu, sản phẩm
- Quản lý vai trò người dùng và luồng thao tác khác nhau theo quyền
- Tạo đơn hàng an toàn (kiểm tra tồn kho, trừ kho, lưu lịch sử)
- Tổng hợp số liệu nhanh cho dashboard và báo cáo

Dự án ưu tiên kiến trúc rõ ràng, dễ bảo trì, dễ mở rộng thêm tính năng trong các giai đoạn sau.

---

## Đóng góp chính

- Xây dựng đầy đủ các module nghiệp vụ chính cho website bán đồng hồ
- Thiết kế giao diện và luồng sử dụng tách biệt giữa admin và người dùng
- Áp dụng `SoftDeletes` cho nhiều thực thể để hỗ trợ khôi phục dữ liệu
- Tích hợp lọc/tìm kiếm, phân trang cho các danh sách quản trị
- Tích hợp đánh giá sản phẩm theo từng mục đơn hàng
- Tích hợp xuất báo cáo `.xlsx` bằng `PhpSpreadsheet`

---

## Tổng quan hệ thống

### Pipeline

```text
Người dùng truy cập hệ thống
  -> Xác thực (đăng ký / đăng nhập)
  -> Duyệt danh mục / thương hiệu / sản phẩm
  -> Thêm sản phẩm vào giỏ hàng
  -> Checkout (thông tin nhận hàng + phương thức thanh toán)
  -> Tạo đơn hàng + lưu chi tiết đơn + trừ tồn kho
  -> Theo dõi đơn hàng / gửi đánh giá sau khi hoàn thành
  -> Quản trị viên theo dõi dashboard + báo cáo + quản lý dữ liệu
```

### Diễn giải

- Người dùng thường chỉ thấy dữ liệu đã `published`, admin quản lý toàn bộ dữ liệu.
- Giỏ hàng được lưu theo tài khoản đăng nhập trong session.
- Khi đặt hàng, hệ thống kiểm tra tồn kho và xử lý đơn trong transaction.
- Dashboard hiển thị số liệu khác nhau theo vai trò đăng nhập.

---

## Ví dụ luồng xử lý đơn hàng

Ví dụ dữ liệu sau khi người dùng checkout thành công:

```text
=== ORDER SUMMARY ===
Khách hàng      : user@watchstore.local
Sản phẩm        : Rolex Submariner x1
Tạm tính        : 25,000,000 VND
Phí vận chuyển  : 50,000 VND
Tổng thanh toán : 25,050,000 VND
Mã đơn          : ORD-20260416093000-ABCD
Trạng thái      : pending
Thanh toán      : cod
```

Luồng này thể hiện quy trình nghiệp vụ cốt lõi: từ giỏ hàng -> tạo đơn -> lưu chi tiết ->
cập nhật tồn kho -> theo dõi trạng thái đơn.

---

## Cấu trúc thư mục

```text
Webbandongho moi/
|
|-- app/
|   |-- Http/
|   |   |-- Controllers/     # Xử lý nghiệp vụ (auth, sản phẩm, đơn hàng...)
|   |   `-- Requests/        # Validate dữ liệu đầu vào
|   `-- Models/              # User, Product, Order, Category, Brand...
|-- database/
|   |-- migrations/          # Lược đồ CSDL
|   `-- seeders/             # Dữ liệu mẫu (admin/user)
|-- resources/views/         # Blade templates theo từng module
|-- routes/web.php           # Định nghĩa route web
|-- public/                  # Entry point + assets tĩnh
|-- storage/                 # logs, cache, templates xuất báo cáo
|-- webbandongho.sql         # SQL dump dữ liệu mẫu
|-- artisan
|-- composer.json
`-- README.md
```

---

## Yêu cầu hệ thống

- PHP 8.2 trở lên
- Composer 2.x
- MySQL/MariaDB (khuyến nghị dùng DB tên `webbandongho`)
- Các extension PHP cơ bản cho Laravel (`mbstring`, `openssl`, `pdo_mysql`, `fileinfo`...)

Cài đặt thư viện:

```bash
composer install
```

---

## Cách chạy

### 1) Chuẩn bị môi trường

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Cấu hình kết nối DB trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=webbandongho
DB_USERNAME=root
DB_PASSWORD=
```

### 2) Chuẩn bị dữ liệu

Chọn **một** trong hai cách:

- Cách A (khuyến nghị để có dữ liệu demo): import file `webbandongho.sql`.
- Cách B (khởi tạo trắng): chạy migrate + seed.

```bash
php artisan migrate
php artisan db:seed
```

Lưu ý: nếu đã import `webbandongho.sql`, không nên chạy lại full migrate để tránh lỗi
`table already exists`.

### 3) Chuẩn bị storage và chạy server

```bash
php artisan storage:link
php artisan serve
```

Truy cập: `http://127.0.0.1:8000`

Tài khoản mẫu (khi chạy seeder):

- Admin: admin01 / 123456@
- User: `user`01 / 123456@

Lưu ý thêm cho tính năng xuất báo cáo Excel:

- Đặt file mẫu tại `storage/app/templates/File mẫu excel xuất dữ liệu.xlsx`.
- Nếu không có file mẫu, route export sẽ báo lỗi.

### 4) Chuyển dự án sang máy khác (không lỗi mất ảnh)

- Ảnh upload được lưu tại `storage/app/public/products` và `storage/app/public/brands`.
- Dự án đã có route fallback `/storage/{path}` nên vẫn đọc ảnh từ `storage/app/public` ngay cả khi thiếu symlink `public/storage`.
- Dù vậy, vẫn nên chạy `php artisan storage:link` sau khi copy để tối ưu cách phục vụ file tĩnh.

Checklist khi sang máy mới:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan storage:link
php artisan serve
```

Nếu dùng Git để chuyển source:

- Cần commit cả ảnh trong `storage/app/public/products` và `storage/app/public/brands` (project đã mở `.gitignore` cho 2 thư mục này).
- Nếu chỉ import SQL mà không có file ảnh tương ứng trong `storage/app/public`, DB vẫn có đường dẫn ảnh nhưng ảnh sẽ không hiển thị.

---

## Các chức năng đã triển khai

- Chức năng 1: Xác thực người dùng (đăng ký, đăng nhập, đăng xuất)
- Chức năng 2: Dashboard theo vai trò (admin/user)
- Chức năng 3: Quản lý danh mục, thương hiệu, sản phẩm (CRUD + xóa mềm/khôi phục)
- Chức năng 4: Tìm kiếm, lọc, phân trang danh sách sản phẩm
- Chức năng 5: Giỏ hàng, checkout, tạo đơn hàng và theo dõi đơn
- Chức năng 6: Đánh giá sản phẩm theo từng sản phẩm trong đơn hoàn thành
- Chức năng 7: Quản lý người dùng và cập nhật hồ sơ cá nhân
- Chức năng 8: Thống kê doanh thu theo khoảng thời gian + xuất file Excel

Các chức năng này bám sát các route và controller trong dự án Laravel hiện tại.

---

## Bối cảnh phát triển

Kho mã nguồn này được phát triển theo định hướng:

- Xây dựng bài toán thương mại điện tử quy mô nhỏ cho lĩnh vực đồng hồ
- Thực hành kiến trúc MVC với Laravel
- Thực hành quản trị dữ liệu, phân quyền và xử lý nghiệp vụ đơn hàng
- Tạo nền tảng để mở rộng thêm tính năng trong đồ án/bài tập lớn

---

## Hạn chế hiện tại

- Chưa tích hợp cổng thanh toán online (VNPay/MoMo...)
- Chưa có API riêng cho mobile app
- Chưa có bộ test tự động đầy đủ cho toàn bộ chức năng
- Tính năng export Excel phụ thuộc file mẫu đặt thủ công

---

## Hướng phát triển

- Tích hợp thanh toán trực tuyến và đối soát giao dịch
- Xây dựng API REST/JSON phục vụ mobile frontend
- Bổ sung test tự động (Feature/Unit) cho nghiệp vụ chính
- Mở rộng báo cáo nâng cao (theo sản phẩm, thương hiệu, khách hàng)
- Tối ưu hiệu năng truy vấn khi dữ liệu lớn

---

## Giấy phép

Hiện tại kho mã nguồn chưa đính kèm tệp `LICENSE` riêng.
Khuyến nghị sử dụng cho mục đích học tập, nội bộ nhóm, hoặc bổ sung giấy phép phù hợp trước khi phát hành công khai.

---

## Sử dụng học thuật và trích dẫn

Kho mã nguồn này hướng tới:

- Thực hành đồ án môn học về phát triển web
- Trình diễn nghiệp vụ bán hàng và quản trị trên Laravel
- Làm nền tảng mở rộng cho các đề tài thương mại điện tử
- Nếu đã import sẵn dữ liệu từ file webbandongho.sql, có thể gặp lỗi bảng đã tồn tại khi chạy migrate.
- Trong trường hợp đó, hãy kiểm tra trạng thái CSDL trước khi migrate toàn bộ.
