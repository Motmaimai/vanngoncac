# Kho hồ sơ văn học

## Vận hành

Dữ liệu nằm trong `database/data/literature`. Bốn tệp `authors.json`, `works.json`, `characters.json`, `topics.json` chứa nội dung tiếng Việt, SEO và khóa quan hệ bằng slug. `sources.json` lưu 34 nguồn. `assets.json` lưu từng vị trí ảnh cùng xuất xứ, kích thước, MIME, checksum và trạng thái fallback. Ứng dụng và seeder sử dụng tệp cục bộ, không gọi URL nguồn lúc chạy.

Trên MySQL phát triển hoặc staging đã xác nhận:

```sh
php artisan migrate
php artisan literature:import --dry-run
php artisan db:seed --class=LiteratureDatabaseSeeder
php artisan literature:import
php artisan literature:audit --strict
npm run build
```

Seeder mặc định của dự án không tự nạp bộ này. Seeder chuyên biệt và lệnh import tương đương ở chế độ mặc định. Lần sau bỏ qua slug đã tồn tại. Dùng `literature:import --fill-missing` sau khi rà soát hồ sơ trùng slug để điền metadata hiện còn null. Chế độ này giữ tên, nội dung đã biên tập, trạng thái, ảnh tải lên và khóa ngoại hiện hữu. Nếu muốn xuất bản hồ sơ cũ mới bổ sung, đặt trạng thái riêng trong Filament. Audit đánh dấu hồ sơ thiếu và ảnh lỗi là FAIL, ảnh minh họa thay thế hợp lệ là WARNING.

Khi triển khai production, xác nhận đúng database, sao lưu và chạy quy trình trên staging trước. Sau khi phát hành mã và asset, chạy `php artisan migrate --force`, rồi `php artisan literature:import --dry-run`. Khi đã duyệt dữ liệu, chạy `php artisan literature:import --force` và `php artisan literature:audit --strict`. Xem lại các slug đã có trước nếu audit báo thiếu metadata. Không dùng lệnh làm mới database.

## Quy trình biên tập

1. Tác giả. Kiểm tra bút danh và cách viết nguyên ngữ trong hồ sơ nhà phát hành, phỏng vấn hoặc cơ quan văn học. Tìm theo cả bút danh và tên dịch trước khi tạo slug.
2. Tác phẩm. Dùng trang ấn bản hoặc danh mục nhà xuất bản, liên kết tác giả theo slug, bổ sung phần giới thiệu tiếng Việt tự biên soạn. Thêm chủ đề theo cách đọc do thư viện biên tập.
3. Nhân vật. Xác định nhân vật thuộc đúng tác phẩm, lưu tên nguyên ngữ khi đối chiếu được. Gắn rõ nhãn chuyển thể nếu nguồn đến từ phim. Tránh suy diễn tình tiết chỉ có trong chuyển thể.
4. Chủ đề. Tạo mô tả khái niệm, gợi ý đọc, SEO và liên kết tác phẩm phù hợp. Khuyến nghị tách chủ đề biên tập khỏi dữ kiện nguyên tác.
5. Ảnh. Kiểm tra chủ sở hữu, giấy phép chuyển thể/sử dụng và yêu cầu ghi công. Chỉ tải JPEG, PNG hoặc WebP hợp lệ qua Filament. Ghi URL gốc, tác giả ảnh, giấy phép, ngày tải, MIME, kích thước và checksum vào manifest nếu thêm ảnh vào dataset. Dùng tranh hiện có nếu quyền chưa rõ. Mỗi hồ sơ có vị trí ảnh chính và banner. Xem danh sách các vị trí cần thay trong `assets.json` qua cờ `is_fallback`.
6. Chạy dry-run và audit. Kiểm tra lại nội dung mới bằng tay, bao gồm nguồn và tính đúng của mối quan hệ. Mã kiểm tra cấu trúc và tệp, còn tính xác thực cần người biên tập đối chiếu.

Tham khảo [audit schema](SCHEMA_AUDIT.md), [nguồn nghiên cứu](DATA_SOURCES.md) và [báo cáo chất lượng](DATA_QUALITY_REPORT.md).

