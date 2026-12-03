# Artwork trang chủ Vạn Ngôn Các

Các ảnh WebP trong `public/art/home/` được tạo cho giao diện bằng ImageGen tích hợp. Tranh và các crop minh họa dùng trong thư các. Bìa được tải qua mục Tác phẩm và chân dung được tải qua mục Nhân vật trong Filament.

| Asset | Vị trí | Kích thước | Tỷ lệ | Nội dung | Prompt đề xuất | Trạng thái |
|---|---|---|---|---|---|---|
| `river.webp` | Hero desktop, Open Graph, duyên gặp | 1536 × 784 | gần 2:1 | Đình bên sông, thuyền và núi mờ | Panoramic East Asian ink wash on xuan paper, pavilion at right, still river, layered karst mountains, dark jade, negative space at left, no lettering | Có, tranh minh họa gốc |
| `river-mobile.webp` | Hero mobile | 576 × 800 | gần 3:4 | Crop vùng đình và mặt nước | Vertical crop of riverside pavilion, pine branches, spare blue-green ink, no lettering | Có, crop riêng từ tranh hero |
| `plum-reader.webp` | Câu văn trong ngày và thẻ poster | 840 × 630 | 4:3 | Cành mai và người đọc sách vô danh | Intimate East Asian ink wash on warm xuan paper, plum blossom, anonymous reader seen from behind by a spring, warm parchment, no lettering | Có, tranh minh họa gốc |
| `mists.webp`, `pavilion.webp`, `pines.webp`, `plum.webp` | Bìa thay thế và thẻ Tam giáo | 320 × 480 | 2:3 | Các mảng sương, đình, thông và mai | Tall ink wash study using a single landscape motif, paper fiber, jade and charcoal tones, no lettering | Có, các crop trang trí |
| `reader.webp`, `bamboo-walker.webp`, `winter-scholar.webp`, `mountain-traveler.webp`, `plum-parasol.webp` | Chân dung thay thế | 336 × 448 | 3:4 | Nhân vật vô danh trong trúc, thông, núi và mai | Four distinct East Asian ink wash panels, traveler near bamboo, scholar under snowy pine, swordsman in loess mountains and walker with a paper parasol under plum blossom, figures seen from behind, no recognizable characters | Có, được ghi “Tranh minh họa” |
| Bìa theo tác phẩm | Thư viện tác phẩm | tối thiểu 480 × 720 | 2:3 | Ảnh được cấp quyền gắn với từng tác phẩm | Original editorial cover inspired by broad themes approved by the editor, no publisher marks | Cần ảnh do quản trị cung cấp cho những tác phẩm chưa có bìa |
| Chân dung theo nhân vật | Thư viện nhân vật | tối thiểu 480 × 640 | 3:4 | Chân dung được cấp quyền hoặc minh họa được xác nhận | Original approved editorial portrait, subdued ink wash, jade and charcoal, neutral backdrop | Cần ảnh do quản trị cung cấp cho những hồ sơ chưa có chân dung |
| Poster dọc theo câu văn | Ấn phẩm chia sẻ 9:16 | 1080 × 1920 | 9:16 | Tác phẩm minh họa riêng và bố cục chữ đã biên tập | Vertical ink wash with clear negative space for Vietnamese typography, no baked-in text | Chưa có bản xuất 9:16. Homepage có thẻ poster dùng tranh 4:3. |

Tác phẩm hoặc chủ đề chưa có dữ liệu công khai không được dựng thành thẻ riêng. Tam giáo chỉ dùng các chủ đề tương ứng có câu văn đã xuất bản. Giá trị liên hệ chưa có cấu hình trong dữ liệu hiện tại.

## Bộ prompt đã dùng

- **Hero.** Panoramic original ink wash for a Vietnamese East Asian literary archive. Antique riverside pavilion on the right third, wet pine branches framing the upper right, a small ferry, a still wide misty river and layered karst mountains. Dark jade, olive charcoal and handmade xuan paper. Subdued mist on the left to hold an overlay. Keep the pavilion around 72% across and 55% down for the mobile crop. No text, signs or logo.
- **Câu văn trong ngày.** Original horizontal 4:3 East Asian ink wash on handmade xuan paper. Foreground plum blossoms, stone steps, anonymous reader seen from behind by a narrow stream. Blue-jade mist, quiet brushwork, charcoal, olive and parchment. No lettering.
- **Minh họa nhân vật.** Four 3:4 crops in an even 2-by-2 portrait sheet. A traveler in olive beside bamboo, a scholar in gray under snowy pine, a swordsman with a sheathed sword in loess mountains and a traveler under a paper parasol and plum blossom. Anonymous figures seen from behind or with faces turned away. Muted ink and warm paper. No borders or lettering.

## Thư các V3

Kiểm tra các đường dẫn local trong manifest, tỷ lệ và SHA-256 bằng `php artisan literature:import --dry-run`. Audit kho thử nghiệm báo đủ 84 hồ sơ và 168 vị trí ảnh. Manifest V2 dùng lại sáu tệp tranh cho nhiều vai trò. V3 dùng ảnh upload qua route có kiểm tra trạng thái hồ sơ, sau đó mới dùng chữ hoặc tranh cục bộ. Banner và ảnh Open Graph vẫn dùng tranh biên tập khi hồ sơ chưa có banner riêng.

| Entity | Vị trí cần bổ sung | Tỷ lệ, kích thước gợi ý | Hướng mỹ thuật / prompt | Nguồn và trạng thái |
| --- | --- | --- | --- | --- |
| 10 tác giả | Chân dung, banner thư phòng | 1:1 640×640, 3:1 1440×480 | East Asian writing desk, inkstone and xuan paper, visible paper grain, no people or text | Chân dung do tác giả hoặc nhà xuất bản cấp quyền. Đang dùng dấu tên |
| 20 nhân vật, ưu tiên Tề Tĩnh Xuân, Thôi Sàm, Lục Trầm, Trần Bình An, Phương Nguyên | Chân dung và cảnh giới thiệu | 4:5 640×800, 3:1 1440×480 | Original ink-wash character study based on licensed design notes; unobstructed face; no text | Ghi rõ tác giả ảnh và quyền sử dụng. Đang dùng thư pháp, không mạo nhận tạo hình phim |
| 30 tác phẩm, ưu tiên Kiếm Lai, Cổ Chân Nhân, Tiên Nghịch, Tuyết Trung Hãn Đao Hành, Phàm Nhân Tu Tiên, Quỷ Bí Chi Chủ | Bìa và banner thế giới tác phẩm | 2:3 640×960, 3:1 1440×480 | Period-appropriate world sketch, one landmark, distinct palette, empty area for title | Bìa cần quyền sử dụng. Đang dùng bìa chữ và màu mực biên tập |
| Nho gia, Đạo gia, Phật gia và chủ đề còn lại | Tranh khái niệm, banner | 16:9 960×540, 3:1 1440×480 | Books and scholarly pavilion for Nho gia; mist and open mountains for Đạo gia; quiet lotus pond for Phật gia | Tệp repo là tranh minh họa. Cần bổ sung tranh sen riêng cho Phật gia và minh họa riêng cho các chủ đề đang dùng dấu trừu tượng |

Danh sách hồ sơ và mã ảnh chi tiết nằm trong [manifest](../database/data/literature/assets.json). Khi đổi ảnh cần lưu nguồn gốc, quyền sử dụng và ghi công. Không gắn ảnh nguyên tác hoặc ảnh chuyển thể bằng URL bên ngoài.

## Kho văn phong và trang đọc

| Asset | Vị trí, kích thước và tỷ lệ | Nội dung và prompt | Trạng thái |
|---|---|---|---|
| Banner tàng thư | Hero danh sách, 1536 × 784 gần 2:1 | Dùng tranh đình bên sông từ prompt Hero ở trên | Có, dùng lại `river.webp` |
| Minh họa trạng thái trống | Danh sách, 840 × 630, 4:3 | Dùng tranh cành mai và người đọc sách ở trên | Có, dùng lại `plum-reader.webp` |
| Chân dung và bìa | Thẻ và ngữ cảnh, 3:4 và 2:3 | Ảnh được cấp quyền gắn với đúng hồ sơ hoặc tác phẩm | Cần ảnh cho hồ sơ còn trống. Thẻ đọc dùng bố cục chữ khi thiếu. |
| Minh họa theo câu văn | Thẻ ảnh và hero chi tiết, 840 × 630, 4:3 | Tranh lấy cảm hứng từ bối cảnh đã biên tập, không viết chữ lên ảnh | Chỉ dùng ảnh đã gắn vào đúng bản ghi nếu có. |
