# Cấu trúc hệ thống quản lý nông sản

Tài liệu này mô tả cấu trúc thư mục và các tệp đang có trong dự án `QL_NONG_SAN`.

```text
QL_NONG_SAN/
├── assets/                              # Tài nguyên giao diện
│   ├── css/
│   │   ├── pages/                       # CSS riêng cho từng trang/phân hệ
│   │   ├── admin.css                    # Giao diện quản trị
│   │   ├── site.css                     # Giao diện công khai
│   │   └── utilities.css                # Các tiện ích CSS dùng chung
│   └── images/
│       └── logo_nhom05.png              # Logo dự án
├── config/                              # Cấu hình, kết nối và xác thực
│   ├── auth.php                         # Kiểm tra đăng nhập và quyền truy cập
│   ├── config.php                       # Thông số cấu hình và đường dẫn hệ thống
│   └── connect.php                      # Kết nối cơ sở dữ liệu
├── database/
│   └── database.sql                     # Lược đồ và dữ liệu khởi tạo CSDL
├── includes/                            # Thành phần và tiện ích dùng chung
│   ├── admin_footer.php                 # Phần cuối giao diện quản trị
│   ├── admin_header.php                 # Phần đầu giao diện quản trị
│   ├── chung_tu_helpers.php             # Hàm hỗ trợ chứng từ
│   ├── input_validation.php             # Hàm kiểm tra dữ liệu đầu vào
│   ├── password_reset_mailer.php        # Hỗ trợ gửi email đặt lại mật khẩu
│   ├── site_footer.php                  # Phần cuối giao diện công khai
│   └── site_header.php                  # Phần đầu giao diện công khai
├── modules/                             # Các phân hệ quản trị và nghiệp vụ
│   ├── dau_moi/                         # Quản lý đối tác đầu mối
│   ├── don_hang_dau_moi/                # Đơn mua/bán với đầu mối
│   ├── don_hang_tu_do/                  # Đơn hàng khách lẻ
│   ├── gia_nong_san/                    # Quản lý giá nông sản
│   ├── ho_kinh_doanh/                   # Quản lý hộ kinh doanh
│   ├── lien_he/                         # Quản lý yêu cầu liên hệ/tư vấn
│   ├── Log/                             # Tra cứu nhật ký hệ thống
│   ├── profile/                         # Hồ sơ và đổi mật khẩu cá nhân
│   ├── san_pham/                        # Quản lý sản phẩm
│   ├── san_pham_vung_trong/             # Liên kết sản phẩm với vùng trồng
│   ├── tai_khoan/                       # Quản lý tài khoản
│   └── vung_trong/                      # Quản lý vùng trồng, nhập/xuất CSV
├── uploads/                             # Tệp tải lên
│   ├── avatars/                         # Ảnh đại diện
│   └── san_pham/                        # Ảnh sản phẩm
├── admin.php                            # Trang tổng quan quản trị
├── chi_tiet_san_pham.php                # Chi tiết sản phẩm công khai
├── dat_lai_mat_khau.php                 # Đặt lại mật khẩu
├── gioi_thieu.php                       # Trang giới thiệu
├── index.php                            # Trang chủ công khai
├── lien_he.php                          # Trang liên hệ
├── login.php                            # Đăng nhập
├── logout.php                           # Đăng xuất
├── quen_mat_khau.php                    # Yêu cầu đặt lại mật khẩu
├── san_pham.php                         # Danh sách sản phẩm công khai
├── thung_rac.php                        # Trang thùng rác quản trị
├── AJAX.md                              # Tài liệu về các xử lý AJAX
├── Cau_truc.md                          # Tài liệu cấu trúc dự án
├── HUONG_DAN_VA_DAC_TA_HE_THONG.md      # Hướng dẫn và đặc tả hệ thống
├── README.MD                            # Tài liệu thực hành nhóm
├── README123.md                         # Tài liệu bổ sung
└── QL_NONG_SAN.zip                      # Bản nén dự án
```

## Quy ước tổ chức

- Các trang PHP ở thư mục gốc cung cấp trang công khai, đăng nhập và điểm vào khu vực quản trị.
- `config/` chứa cấu hình, kết nối CSDL và các kiểm tra xác thực được dùng bởi ứng dụng.
- Mỗi thư mục con trong `modules/` gom các trang xử lý cho một phân hệ. Tên và số lượng tệp cụ thể khác nhau tùy chức năng; ví dụ `vung_trong/` có các thao tác nhập/xuất CSV, còn phân hệ đơn hàng có biểu mẫu, lưu đơn, lịch sử và chứng từ.
- `includes/` chứa giao diện khung và các hàm hỗ trợ được nhiều trang sử dụng.
- `assets/` chứa CSS và hình ảnh giao diện; `uploads/` chứa hình ảnh do ứng dụng tải lên.
- `database/database.sql` là tệp SQL dùng để tạo/khởi tạo cơ sở dữ liệu cho dự án.

> Cây thư mục trên phản ánh các thư mục và tệp hiện có trong dự án. Các tệp hình ảnh tải lên không được liệt kê riêng vì tên tệp thay đổi theo dữ liệu sử dụng.
