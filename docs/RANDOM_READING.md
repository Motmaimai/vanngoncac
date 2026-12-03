# Tùy Duyên

## Tuyến và thành phần

- `GET /tuy-duyen` dựng câu đầu bằng Blade. `/gap-mot-cau-van` chuyển hướng tới URL mới.
- `GET /api/quotes/random?limit=4` trả tối đa năm câu với ID, nội dung, nguồn ngắn và trạng thái. Giới hạn 60 request/phút.
- `POST /tuy-duyen/su-kien` đồng bộ câu đang đọc và ghi các sự kiện tổng hợp. Dùng CSRF và giới hạn 120 request/phút.
- `RandomReadingController` điều phối, `RandomReading` lọc kho và quản lý lượt rút, `random-reading.blade.php` dựng trang, `random-reading.js` xử lý tương tác.
- Tận dụng Laravel Session cùng khóa session của cache hiện có. Cấu hình triển khai nên dùng driver session phía server. Không cần bảng câu văn hoặc dịch vụ bên ngoài.

## Chọn câu và hàng đợi

Dựa trên scope xuất bản. Ưu tiên câu đã đối chiếu nguồn, phỏng theo hoặc sáng tác nguyên bản đã công khai. Riêng môi trường `local`, khi chưa có câu thuộc các nhóm này, trình đọc dùng sáng tác mẫu đã xuất bản, giữ nhãn “Sáng tác mẫu” và chỉ ghi tên tác phẩm tham chiếu. Câu chưa xác minh, bản nháp, câu hẹn giờ và nội dung trống nằm ngoài kho đọc. Kiểm tra lại điều kiện khi lấy từng batch.

Lấy tối đa 256 ID từ một mốc ID ngẫu nhiên, đọc tiếp theo chỉ mục rồi vòng qua đầu nếu cần. Xáo trộn danh sách trong session và ưu tiên đổi tác phẩm hoặc nhân vật khi có lựa chọn. Trong kho có tối đa 256 câu hợp lệ, một vòng đủ chứa toàn kho ở thời điểm tạo. Với kho lớn hơn, chống lặp chỉ áp dụng trong mỗi tập tối đa 256 ID. Tập kế tiếp có thể giao với tập trước. Không dùng phép sắp xếp ngẫu nhiên toàn bảng. Lần rút ở biên hai vòng tránh ID cuối đã cấp khi có lựa chọn. Trên cùng màn hình, trình đọc cũng bỏ qua phần tử trùng câu đang xem.

API giữ tối đa 10 ID đã cấp trước trong session. JavaScript tải bốn câu mỗi đợt, bổ sung khi hàng đợi còn tối đa một câu và giữ lịch sử cục bộ tối đa 32 câu. Không tăng lượt đọc khi tải batch. Khi làm mới, SSR ưu tiên các ID đã cấp chưa đọc và bỏ qua câu đang hiển thị nếu còn lựa chọn. Trong trường hợp mạng gián đoạn hoặc nhiều tab cùng dùng một session, thông báo chuyển câu có thể đến muộn. Lịch sử nút quay lại chỉ sống trong tab hiện tại. Prefetch còn hiệu lực trong 45 giây kể từ lần tải và có thể dùng khi mất mạng. Việc thu hồi nội dung xảy ra sau khi tải trước chỉ được áp dụng chắc chắn ở lần rút mới. Trang và API dùng no-store và trang đọc có noindex.

## Thống kê

Dùng bảng tổng hợp hiện có. Một câu chỉ được ghi nhận khi JavaScript hiển thị câu. Dashboard hiển thị số lần mở, xem, tiến, lùi và rời trải nghiệm. Lượt xem câu từ Tùy Duyên cũng được tính vào bảng xếp hạng câu văn. Lượt rời trang được gửi theo khả năng của trình duyệt. Các quy tắc bỏ qua admin, bot, DNT và GPC được tái sử dụng.
