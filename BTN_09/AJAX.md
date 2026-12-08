# Nhóm 05

# Thảo luận nhóm: Tìm hiểu về AJAX

## 1. AJAX là gì?

- **Tên đầy đủ:** _Asynchronous JavaScript and XML_ (JavaScript và XML bất đồng bộ).
- **Bản chất:** Không phải ngôn ngữ lập trình, mà là một **kỹ thuật** giúp trang web gửi/nhận dữ liệu ngầm với máy chủ (server) mà **không cần tải lại (reload) toàn bộ trang**.

## 2. Ví dụ thực tế

- **Bấm Like / Bình luận trên Facebook:** Lượt thích tăng lên ngay lập tức mà trang web không bị chớp giật hay tải lại từ đầu.
- **Gợi ý tìm kiếm:** Gõ vài chữ cái, danh sách gợi ý tự động hiện ra ngay bên dưới.

## 3. Cách hoạt động (4 bước đơn giản)

1. **Thao tác:** Người dùng bấm nút hoặc nhập liệu trên web.
2. **Gửi yêu cầu ngầm:** JavaScript gửi yêu cầu lên server (dùng `fetch` hoặc `XMLHttpRequest`). Trong lúc chờ, người dùng vẫn lướt web bình thường.
3. **Server xử lý:** Server lấy dữ liệu và trả về (thường dùng định dạng **JSON** cho nhẹ).
4. **Cập nhật giao diện:** JavaScript nhận dữ liệu và thay đổi đúng vùng nội dung cần thiết trên màn hình.

## 4. Ưu & Nhược điểm

- **Ưu điểm:**
  - Trải nghiệm mượt mà, tốc độ phản hồi nhanh.
  - Tiết kiệm băng thông (chỉ tải phần dữ liệu mới, không tải lại cả giao diện).
- **Nhược điểm:**
  - Khó tối ưu SEO (công cụ tìm kiếm khó đọc dữ liệu tải ngầm).
  - Nút "Back" (Quay lại) trên trình duyệt dễ bị lỗi do không lưu lịch sử thay đổi trạng thái.
