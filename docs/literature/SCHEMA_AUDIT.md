# Audit schema

| Model | Trường và quan hệ tái sử dụng | Bổ sung |
| --- | --- | --- |
| Author | Tên, slug duy nhất, giới thiệu, chân dung, tác phẩm và câu văn | Metadata hồ sơ và banner |
| Work | Tên, slug duy nhất, giới thiệu, bìa, khóa tác giả, nhân vật và câu văn | Metadata, banner, nhiều chủ đề |
| Character | Tên, slug duy nhất, giới thiệu, chân dung, khóa tác phẩm và câu văn | Metadata và banner |
| Topic | Tên, slug duy nhất, mô tả, pivot câu văn | Metadata, ảnh đại diện, banner, nhiều tác phẩm |
| Quote | Tác giả, tác phẩm, nhân vật, chủ đề, phân loại, trạng thái xuất bản, chứng cứ và ghi chú nguồn | Giữ nguyên schema và dữ liệu |
| QuoteImage, SiteSetting, DailyQuote | Ảnh trích dẫn, cài đặt website, câu văn mỗi ngày | Giữ nguyên schema |

Migration `2026_01_01_000005_add_literature_catalog_metadata.php` thêm các trường sau.

| Trường | Kiểu | Giá trị mặc định và sử dụng |
| --- | --- | --- |
| original_name | varchar(255) | Null. Tên nguyên ngữ và tra cứu |
| short_description | varchar(600) | Null. Tóm tắt thẻ và hồ sơ |
| meta_title, meta_description | varchar(80), varchar(180) | Null. Tiêu đề và mô tả SEO |
| references | JSON | Null. Danh sách nhãn nguồn, URL HTTPS và loại chứng cứ |
| artwork_key | varchar(24) | Null. Khóa bộ tranh thay thế cục bộ |
| banner_path, thumbnail_path | varchar(255) | Null. Đường dẫn ảnh trên disk local. Thumbnail dùng riêng cho Topic |
| catalog_status | varchar(16), index | Null. Theo trạng thái câu văn như trước. Giá trị published hoặc draft điều khiển công bố hồ sơ độc lập |
| sort_order | unsigned smallint | 0. Thứ tự biên tập |
| topic_work | hai FK, khóa chính ghép | Chống trùng cặp. Xóa liên kết khi hồ sơ tương ứng bị xóa |

Trường mới cho phép null để giữ tương thích dữ liệu cũ. Seeder kiểm dữ liệu chuẩn trước transaction, dựa vào slug duy nhất và FK hiện có. Filament xác thực các trường, còn route công khai kiểm tra quyền hiển thị trước khi trả ảnh tải lên.

