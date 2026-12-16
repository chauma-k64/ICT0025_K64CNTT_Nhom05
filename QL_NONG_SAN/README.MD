# BÀI TẬP LỚN – NHÓM 05

# ĐỀ TÀI: Quản lý nông sản địa phương (`quanly_nong_san`)

Dự án thuộc học phần **ICT0025_K64CNTT_Nhom05** (kho lưu trữ: `chauma-k64/ICT0025_K64CNTT_Nhom05`). Hệ thống gồm **cổng thông tin công khai** (giới thiệu hợp tác xã, xem/lọc sản phẩm theo vùng trồng, gửi yêu cầu tư vấn) và **khu vực quản trị nội bộ** phân quyền theo vai trò (`Admin` và `NhanVien`).

---

## 1. Công nghệ sử dụng

- **Backend:** PHP (kết nối CSDL qua **PDO** với Prepared Statements, quản lý `$_SESSION` tự động hết hạn sau **30 phút** không hoạt động, bảo vệ **CSRF token**, băm mật khẩu an toàn, phân quyền vai trò `Admin` / `NhanVien`).
- **Database:** MySQL (`InnoDB`, bộ ký tự `utf8mb4_unicode_ci`) — cơ sở dữ liệu `quanly_nong_san`.
- **Frontend:** HTML5, CSS3, JavaScript và **AJAX** (áp dụng cho thao tác xóa mềm và khôi phục sản phẩm không tải lại trang).
- **Môi trường triển khai:** Máy chủ web Apache kèm PHP và MySQL (chạy cục bộ bằng XAMPP và triển khai trực tuyến trên hosting).

---

## 2. Cấu trúc thư mục dự án

```text
QL_NONG_SAN/
├── config/               # Cấu hình kết nối PDO, múi giờ và thiết lập hệ thống (kèm file cấu hình mẫu)
├── includes/             # Các hàm dùng chung: xác thực, phân quyền, CSRF, ghi nhật ký, tiện ích
├── public/               # Cổng thông tin công khai (trang chủ, sản phẩm, vùng trồng, liên hệ tư vấn)
├── admin/                # Khu vực quản trị nội bộ (đăng nhập, dashboard, danh mục, đơn hàng, CSV, thùng rác, tài khoản, nhật ký)
├── assets/               # Tệp CSS, JS và hình ảnh giao diện
├── uploads/              # Thư mục lưu tệp tải lên (ví dụ: uploads/san_pham/)
├── database.sql          # Script khởi tạo cấu trúc CSDL quanly_nong_san và dữ liệu mẫu
├── vung_trong_mau.csv    # Tệp CSV mẫu phục vụ chức năng nhập danh mục vùng trồng
├── phancong.md           # Bảng phân công nhiệm vụ các thành viên trong nhóm
├── donggop.md            # Bảng ghi nhận mức độ hoàn thành và đóng góp của thành viên
└── README.md             # Tài liệu hướng dẫn cài đặt, cấu hình và vận hành hệ thống
```

---

## 3. Hướng dẫn cài đặt và chạy hệ thống

### Bước 1: Chuẩn bị mã nguồn

Đặt thư mục dự án vào thư mục gốc của máy chủ web (ví dụ `C:\xampp\htdocs\QL_NONG_SAN` khi chạy cục bộ trên XAMPP, hoặc thư mục web root trên hosting).

### Bước 2: Khởi tạo cơ sở dữ liệu

1. Khởi động dịch vụ **Apache** và **MySQL**.
2. Mở **phpMyAdmin** (hoặc MySQL client), tạo cơ sở dữ liệu tên `quanly_nong_san` với bảng mã `utf8mb4_unicode_ci`.
3. Chọn **Import** và thực thi tệp `database.sql` để tạo toàn bộ bảng, khóa ngoại và dữ liệu mẫu chạy thử.

### Bước 3: Cấu hình kết nối (không chứa thông tin bí mật)

1. Tạo tệp cấu hình kết nối từ tệp cấu hình mẫu trong thư mục `config/` và điền thông số máy chủ MySQL phù hợp (`host`, `dbname = quanly_nong_san`, `charset = utf8mb4`, tài khoản CSDL cục bộ).
2. Không lưu mật khẩu thật, khóa bảo mật, token thực tế hay thông tin nhạy cảm vào kho mã nguồn công khai.

### Bước 4: Kiểm tra quyền thư mục và chạy thử

1. Đảm bảo thư mục lưu ảnh tải lên (`uploads/san_pham/`) có quyền ghi trên máy chủ.
2. Mở trình duyệt và truy cập địa chỉ dự án trên máy chủ web (ví dụ `http://localhost/QL_NONG_SAN/` hoặc truy cập trang web trên host `http://quanlynongsan.freedev.app `').

---

## 4. Các chức năng và nghiệp vụ chính

- **Cổng thông tin công khai (Khách truy cập):**
  - Xem trang chủ giới thiệu hợp tác xã và nông sản địa phương.
  - Duyệt danh sách sản phẩm, lọc theo vùng trồng/loại nông sản và xem chi tiết sản phẩm.
  - Gửi yêu cầu tư vấn (`lien_he_tu_van`) trực tiếp trên website.
- **Xác thực, phiên làm việc và phân quyền (`Admin` / `NhanVien`):**
  - Đăng nhập/đăng xuất, tự động hết hạn phiên sau **30 phút** không phát sinh thao tác.
  - Quên mật khẩu và đặt lại mật khẩu bằng mã xác thực / token lưu dạng băm có thời hạn (`expires_at`).
  - Phân quyền chặt chẽ: `Admin` kế thừa toàn bộ quyền của `NhanVien` và có thêm quyền nhập tệp CSV vùng trồng, quản lý tài khoản/phân quyền và tra cứu nhật ký hệ thống.
- **Quản lý danh mục và nghiệp vụ lõi:**
  - **Sản phẩm & hình ảnh (`san_pham`, `san_pham_hinh_anh`):** Thêm, sửa, tìm kiếm, quản lý ảnh đại diện và bộ ảnh phụ; xóa mềm và khôi phục sản phẩm mượt mà bằng **AJAX**.
  - **Vùng trồng (`vung_trong`) & mùa vụ (`san_pham_vung_trong`):** Quản lý vùng trồng, liên kết sản phẩm – vùng trồng – mùa vụ; hỗ trợ **xuất CSV** (`NhanVien`, `Admin`) và **nhập CSV** kiểm tra dòng lỗi/trùng mã (`Admin`).
  - **Hộ kinh doanh (`ho_kinh_doanh`), đầu mối (`dau_moi`) & giá (`gia_nong_san`):** Quản lý hộ tham gia, đối tác `THU_MUA` / `XUAT_BAN` và lịch sử giá `MUA` / `BAN`.
  - **Đơn hàng & công nợ lũy kế (`don_hang_dau_moi`, `don_hang_tu_do`):** Tự động tính `thanh_tien = so_luong * don_gia`, số tiền còn lại, cập nhật trạng thái thanh toán (`CHUA_THANH_TOAN`, `THANH_TOAN_MOT_PHAN`, `DA_THANH_TOAN`), tiến độ giao nhận và in chứng từ nội bộ.
  - **Thùng rác, tư vấn & nhật ký hệ thống (`nhat_ky_he_thong`):** Khôi phục hoặc xóa vĩnh viễn có kiểm soát khóa ngoại, xử lý yêu cầu tư vấn và lưu vết thao tác hệ thống.

---

## 5. Phân công, đóng góp, kiểm thử và khai báo nguồn/AI

- **Phân công công việc nhóm:** Xem chi tiết tại tệp [`phancong.md`](./phancong.md).
- **Ghi nhận đóng góp thành viên:** Xem chi tiết tại tệp [`donggop.md`](./donggop.md).
- **Kết quả kiểm thử:** Hệ thống đã được kiểm thử qua các nhóm ca kiểm thử chức năng và bảo mật (dữ liệu đúng, dữ liệu sai/rỗng, không tìm thấy, phân quyền `Admin`/`NhanVien`, CSRF token, hết hạn phiên 30 phút, xuất/nhập CSV vùng trồng với tệp đúng/rỗng/sai cột/sai dữ liệu/trùng mã, xóa mềm/khôi phục bằng AJAX, tính công nợ đơn hàng và khôi phục mật khẩu). Chi tiết bảng ca kiểm thử và minh chứng được trình bày đầy đủ tại **Chương 4** của báo cáo.
- **Khai báo nguồn tham khảo và sử dụng AI:**
  - Tham khảo tài liệu chính thức của PHP (PDO, Session, Password Hashing), MySQL (InnoDB, UTF8MB4) và chuẩn biểu diễn sơ đồ UML.
  - Nhóm có sử dụng công cụ AI hỗ trợ gợi ý cấu trúc tài liệu, rà soát lỗi cú pháp/logic và chuẩn hóa nội dung báo cáo; toàn bộ mã nguồn, dữ liệu và tài liệu cuối cùng đều được các thành viên trong nhóm trực tiếp kiểm tra, chạy thử và chịu trách nhiệm.
