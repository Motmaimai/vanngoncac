# Vạn Ngôn Các

*Lưu vạn lời hay, ngẫm một đời người.*

Thư viện tiếng Việt dành cho câu văn, danh ngôn, triết lý và cảm ngộ nhân sinh. Giao diện công khai dùng Blade, Tailwind CSS 4 và Vite. Khu quản trị dùng Filament 4, Livewire 3 và Alpine.

## Khởi chạy

Cần PHP 8.3 trở lên với PDO MySQL, Intl và Zip, Composer 2, Node.js 20.19+ hoặc 22.12+ và MySQL/MariaDB. Tạo schema `vanngoncac` với charset `utf8mb4` và tài khoản có quyền trên schema.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Điền `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` trong `.env`. Đặt `APP_URL=http://127.0.0.1:8000` nếu dùng lệnh `php artisan serve` mặc định. Giữ khóa ứng dụng hiện có khi chạy lại dự án.

```powershell
php artisan migrate
npm.cmd ci
npm.cmd run build
php artisan library:admin
php artisan serve
```

Mở [trang chủ](http://127.0.0.1:8000/) và [khu quản trị](http://127.0.0.1:8000/admin). Trên macOS hoặc Linux, dùng `cp` và `npm` tương ứng. Khi triển khai, cấu hình document root trỏ đến `public/`, bật HTTPS, đặt `APP_DEBUG=false` và cấp quyền ghi cho `storage/` cùng `bootstrap/cache/`.

### Dữ liệu đọc thử

Trong môi trường `local` và `testing`, `php artisan migrate --seed` hoặc `php artisan db:seed` nạp 150 câu sáng tác mẫu lấy cảm hứng từ *Kiếm Lai*, *Vạn Cổ Chí Tôn* và *Cổ Chân Nhân*. Seeder mặc định chỉ nạp bộ mẫu trong hai môi trường này. Có thể gọi riêng bằng:

```powershell
php artisan db:seed --class=WebFictionSampler
```

Mỗi tác phẩm có 50 câu. Website hiển thị nhãn **Sáng tác mẫu** và dùng tên tác phẩm, tác giả, nhân vật để tham chiếu. Seeder chạy lại được và giữ các chỉnh sửa trên bản ghi hiện có.

```powershell
php artisan db:seed --class=KieuSampler
```

Seeder tùy chọn thêm hai trích đoạn *Truyện Kiều* và ghi rõ ấn bản cùng vị trí trích. [Bản Liễu Văn Đường 1866](https://vi.wikisource.org/wiki/Truy%E1%BB%87n_Ki%E1%BB%81u_(b%E1%BA%A3n_Li%E1%BB%85u_V%C4%83n_%C3%90%C6%B0%E1%BB%9Dng_1866)).

### Biên tập

- Trong **Câu văn**, nhập nội dung, chọn tác giả, nhân vật, tác phẩm và chủ đề khi có căn cứ. Dùng **Xem trước** để đọc bản nháp. Trạng thái **Xuất bản** đi kèm thời điểm công bố.
- Để chọn **Đã đối chiếu nguồn**, ghi rõ tài liệu, ấn bản hoặc vị trí trích dẫn và nội dung đã đối chiếu. Khi có đường dẫn, nhập URL HTTP hoặc HTTPS.
- **Câu văn**, **Tác giả** và **Nhân vật** có trang riêng khi tạo hoặc chỉnh sửa. Tác giả và nhân vật hỗ trợ ảnh chân dung JPEG, PNG hoặc WebP tối đa 4 MB. Ảnh xuất hiện ở danh mục khi hồ sơ có câu văn đã xuất bản.
- Trong **Cài đặt website**, cập nhật tên, slogan, lời giới thiệu và mô tả SEO.

## Kiểm tra

```powershell
php artisan test
npm.cmd run build
```

Bộ test dùng SQLite in-memory và cần PDO SQLite cùng GD cho test tải ảnh. Tìm kiếm có dấu và không dấu dùng dữ liệu chuẩn hóa, bao gồm cặp `đ/d`. Tệp cấu hình mẫu mặc định dùng MySQL/MariaDB. Để chạy thử với SQLite, tạo `database/database.sqlite`, đặt `DB_CONNECTION=sqlite` và xóa dòng `DB_DATABASE` trong `.env`.

Để nhận ảnh đủ 4 MB, đặt `upload_max_filesize` của PHP ít nhất 4 MB và `post_max_size` lớn hơn giới hạn tải ảnh.

Xem [thiết kế giao diện](docs/DESIGN_SYSTEM.md) và [ghi chú triển khai](docs/IMPLEMENTATION.md).

Kho hồ sơ văn học có quy trình riêng để kiểm tra trước khi nhập vào MySQL. Xem [hướng dẫn nạp và biên tập dữ liệu](docs/literature/DATASET.md).

Kho câu văn nghiên cứu có tệp riêng theo tác phẩm. Xem [kế hoạch và tiến độ kho văn phong](docs/literature-dataset/MASTER_PLAN.md) và [báo cáo chất lượng](docs/literature-dataset/QUALITY_REPORT.md).
