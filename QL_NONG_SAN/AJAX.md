# AJAX trong chức năng xóa và khôi phục sản phẩm

Tài liệu mô tả cách AJAX được dùng tại trang quản lý sản phẩm và thùng rác của hệ thống.

## AJAX là gì?

AJAX cho phép JavaScript gửi yêu cầu đến máy chủ ở chế độ nền và cập nhật giao diện mà không tải lại toàn bộ trang. Trong hệ thống, `fetch()` gửi yêu cầu, PHP xử lý dữ liệu và trả kết quả JSON.

## Xóa mềm sản phẩm

1. Nhân viên hoặc quản trị viên bấm **Xóa** ở danh sách sản phẩm và xác nhận.
2. JavaScript tạo `FormData` gồm `id_san_pham` và `csrf_token`, rồi gửi `POST` đến `modules/san_pham/delete.php` bằng `fetch()`.
3. PHP kiểm tra quyền, CSRF và mã sản phẩm, sau đó cập nhật `trang_thai = 0`. Sản phẩm được chuyển vào thùng rác, không bị xóa khỏi cơ sở dữ liệu.
4. Máy chủ trả JSON, ví dụ `{ "ok": true }`. Nếu thành công, JavaScript xóa dòng sản phẩm khỏi bảng, cập nhật số lượng và số thứ tự ngay trên trang.

Nếu thất bại, máy chủ trả `{ "ok": false, "errors": [...] }`; giao diện hiển thị thông báo lỗi.

## Khôi phục sản phẩm

1. Mở **Thùng rác**, bấm **Khôi phục** ở sản phẩm cần đưa trở lại và xác nhận.
2. JavaScript gửi biểu mẫu bằng `fetch()` đến `modules/san_pham/thung_rac.php`. Dữ liệu gồm `id_san_pham`, `hanh_dong=khoi_phuc` và `csrf_token`.
3. PHP kiểm tra quyền và CSRF, rồi cập nhật `trang_thai = 1`.
4. Khi trả về `{ "ok": true, "id_san_pham": ..., "hanh_dong": "khoi_phuc" }`, JavaScript xóa dòng đó khỏi bảng thùng rác và cập nhật giao diện. Tải lại trang chính sẽ thấy sản phẩm đã khôi phục.

## Xóa vĩnh viễn trong thùng rác

Nút **Xóa vĩnh viễn** dùng cùng luồng AJAX của trang thùng rác, với `hanh_dong=xoa_vinh_vien`. Thao tác này xóa bản ghi khỏi cơ sở dữ liệu và không thể khôi phục. Nếu sản phẩm còn dữ liệu liên quan, máy chủ trả lỗi và thông báo lý do.

## Thành phần chính

| Thành phần | Vai trò |
|---|---|
| `modules/san_pham/index.php` | Gửi yêu cầu xóa mềm và cập nhật danh sách sản phẩm bằng JavaScript. |
| `modules/san_pham/delete.php` | Kiểm tra yêu cầu, chuyển trạng thái sản phẩm sang thùng rác và trả JSON. |
| `modules/san_pham/thung_rac.php` | Nhận AJAX khôi phục hoặc xóa vĩnh viễn, cập nhật trạng thái/dữ liệu và trả JSON. |

Các yêu cầu AJAX dùng phương thức `POST`, gửi CSRF token và có header `X-Requested-With: XMLHttpRequest`. Mọi thao tác đều được kiểm tra quyền đăng nhập ở phía máy chủ; kiểm tra trên giao diện không thay thế bước kiểm tra này.
