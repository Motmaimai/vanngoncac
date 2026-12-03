# Báo cáo chất lượng dữ liệu

| Nhóm | Hồ sơ | Có metadata và ảnh hiển thị | Vị trí minh họa thay thế |
| --- | ---: | ---: | ---: |
| Tác giả | 10 | 10 | 20 |
| Tác phẩm | 30 | 30 | 60 |
| Nhân vật | 20 | 20 | 40 |
| Chủ đề | 24 | 24 | 48 |
| Tổng | 84 | 84 | 168 |

- **PASS** · 84/84 hồ sơ có mô tả, SEO, nguồn và hai vị trí ảnh. Audit trên schema MySQL thử nghiệm báo 0 hồ sơ thiếu, 0 thiếu metadata, 0 thiếu quan hệ bắt buộc và 0 lỗi ảnh. Seeder chạy offline, toàn bộ bản ghi dùng các quan hệ theo slug với khóa ngoại.
- **WARNING** · 168 vị trí dùng 6 tệp ảnh minh họa WebP nội bộ. Có 0 ảnh thật, 0 ảnh bìa nguyên bản, 0 tệp ảnh tải từ bên thứ ba. Một số tiểu sử và giới thiệu ngắn hơn khung độ dài biên tập đề xuất. Các trường thiếu chứng cứ và phạm vi đọc nguồn được nêu trong tài liệu nguồn.
- **FAIL** · Chưa ghi nhận lỗi kiểm tra tự động trên dữ liệu mới. Tỷ lệ hoàn thiện kỹ thuật 100% chỉ áp dụng cho trường bắt buộc của dataset, không phải tỷ lệ xác minh từng nhận định hoặc tiêu chí độ dài.
- 19 test Laravel, 189 assertions. Build Vite thành công. Database đang dùng và production không được seed trong lần triển khai này.

