# Schema kho văn phong

- `Work` thuộc `Author`. `Character` thuộc `Work`. `Quote` có các khóa tác phẩm, tác giả, nhân vật tùy trường hợp. Chủ đề sử dụng pivot `quote_topic`. Ảnh trích dẫn dùng `QuoteImage` và disk local. Nguồn nằm trong các trường trên Quote và trong hai manifest hiện có. Repository chưa có model Source hoặc Tag riêng.
- Một tệp `quotes/{work-slug}.json` chứa một mảng UTF-8. `stable_key` trở thành slug của Quote. Tác phẩm và chủ đề trỏ bằng slug. Trích dẫn công cộng lấy tác giả từ tác phẩm đã đối chiếu. Phiên bản này giữ `character_id=null` vì chưa có dữ liệu lời thoại được xác minh để nhập.
- `editorial_reflection` ánh xạ thành `original` + `reflection`, có tác phẩm tham chiếu và không gán tác giả hay nhân vật. `public_domain_quotation` ánh xạ thành `verified` + `poetry` cho đoạn Kiều, cần nguồn công cộng và vị trí.
- `interpretation` và `reflection` được ghép thành hai đoạn trong `commentary`. `source_id` chỉ tới sổ nguồn. Cảm ngộ giữ nguồn thư mục trong tệp nghiên cứu, không gắn URL đó như chứng cứ trích dẫn trên Quote. `title` và `seo_description` nằm trong hồ sơ biên tập. Trang công khai dùng SEO suy ra từ nội dung như hiện tại.
- Không có migration mới. Các loại bản dịch, diễn giải, câu chờ xác minh và lời thoại cần hồ sơ quyền/nguồn riêng trước khi mở rộng importer.
