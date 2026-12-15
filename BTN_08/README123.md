# BÁO CÁO THẢO LUẬN: INCLUDE VÀ REQUIRE

**Nhóm thực hiện:** Nhóm 5

---

## 1. Mục đích chung

Cả 4 lệnh `include`, `include_once`, `require`, `require_once` đều dùng để **chèn nội dung của một tệp PHP khác vào tệp hiện tại**, giúp chia nhỏ mã nguồn (như kết nối CSDL, menu đầu trang, chân trang) để tái sử dụng ở nhiều nơi mà không phải viết lặp lại.

---

## 2. Bảng tóm tắt

| Tên lệnh           | Khi thiếu tệp (sai đường dẫn)                            | Nếu gọi lại lần thứ 2       | Khi nào nên dùng?                                                              |
| :----------------- | :------------------------------------------------------- | :-------------------------- | :----------------------------------------------------------------------------- |
| **`include`**      | Báo cảnh báo `Warning`, code phía dưới **vẫn chạy tiếp** | Chèn thêm lần nữa (lặp lại) | Thành phần giao diện lặp lại nhiều lần (VD: thẻ sản phẩm trong vòng lặp)       |
| **`include_once`** | Báo cảnh báo `Warning`, code phía dưới **vẫn chạy tiếp** | **Bỏ qua** (chỉ chèn 1 lần) | Giao diện dùng 1 lần trên trang (`header.php`, `footer.php`)                   |
| **`require`**      | Báo lỗi `Fatal Error`, **dừng ngay chương trình**        | Chèn thêm lần nữa           | Ít dùng thực tế (trừ mẫu giao diện bắt buộc lặp lại)                           |
| **`require_once`** | Báo lỗi `Fatal Error`, **dừng ngay chương trình**        | **Bỏ qua** (chỉ chèn 1 lần) | Tệp kết nối CSDL (`config.php`), tệp chứa các hàm dùng chung (`functions.php`) |

---

## 3. Ghi nhớ

1. **`include` vs `require` (Mức độ bắt buộc):**
   - **`include`** = _Có thì tốt, thiếu cũng không sao_ (dùng cho giao diện phụ).
   - **`require`** = _Bắt buộc phải có, thiếu là dừng web ngay_ (dùng cho kết nối Database, cấu hình).
2. **Có đuôi `_once` (Chống nạp trùng lặp):**
   - Giúp PHP kiểm tra trong **1 lần tải trang**: nếu tệp đã được chèn rồi thì bỏ qua, tránh lỗi khai báo trùng tên hàm .

---
