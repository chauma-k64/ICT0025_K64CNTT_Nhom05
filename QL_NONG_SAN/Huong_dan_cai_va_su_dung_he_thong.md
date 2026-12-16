# HƯỚNG DẪN CÀI ĐẶT VÀ SỬ DỤNG HỆ THỐNG

## 1. Cài đặt và chạy

1. Cài XAMPP, chép thư mục dự án vào `C:\xampp\htdocs\QL_NONG_SAN`.
2. Mở XAMPP Control Panel và khởi động **Apache** và **MySQL**.
3. Mở `http://localhost/phpmyadmin`, tạo hoặc chọn cơ sở dữ liệu `quanly_nong_san`, rồi import tệp `database/database.sql`.
4. Kiểm tra thông tin kết nối trong `config/config.php` (mặc định dùng MySQL `localhost`, tài khoản `root`, mật khẩu để trống; đường dẫn `/QL_NONG_SAN`).
5. Truy cập `http://localhost/QL_NONG_SAN/` để mở website. Đăng nhập tại **Đăng nhập** bằng tài khoản nội bộ được cấp.
6. Truy cập hệ thống trên web: `http://quanlynongsan.freedev.app `
## 2. Sử dụng hệ thống

### Khách truy cập

- Tại **Trang chủ**, xem thông tin HTX và vùng trồng.
- Mở **Sản phẩm nông sản** để tìm sản phẩm, xem chi tiết và hình ảnh.
- Mở **Giới thiệu** để tìm hiểu về HTX; dùng **Liên hệ** để gửi yêu cầu tư vấn. Nhân viên tiếp nhận yêu cầu trong khu vực quản trị.

### Nhân viên

Sau khi đăng nhập, dùng menu bên trái để:

- Xem **Tổng quan** và số liệu danh mục.
- Quản lý **Sản phẩm nông sản**, **Vùng trồng**, **Hộ kinh doanh**, **Đầu mối**, **Giá nông sản tham khảo** và liên kết **Sản phẩm vùng trồng**.
- Nhập/xuất danh sách vùng trồng bằng CSV tại mục **Vùng trồng**.
- Lập và tra cứu **Đơn hàng đầu mối** hoặc **Đơn hàng tự do**; xem/in chứng từ từ chi tiết đơn.
- Xem yêu cầu tư vấn trong mục **Yêu cầu tư vấn từ khách hàng**; cập nhật **Hồ sơ cá nhân** hoặc đổi mật khẩu.
- Dùng **Thùng rác** để khôi phục hoặc xóa vĩnh viễn bản ghi được hỗ trợ.

Khi thêm hoặc sửa dữ liệu, mở đúng danh mục, chọn thao tác tương ứng, điền thông tin và lưu. Nên tạo sản phẩm, vùng trồng và đối tác trước khi lập đơn hàng hoặc liên kết dữ liệu.

### Quản trị viên

Quản trị viên có các chức năng của nhân viên, đồng thời có thể dùng **Quản lý tài khoản** để tạo/sửa/khóa tài khoản và **Nhật ký hệ thống** để tra cứu hoạt động.

> Website công khai không có giỏ hàng hoặc thanh toán trực tuyến. Đơn hàng được nhân viên ghi nhận trong khu vực quản trị. Tài khoản đăng nhập do người quản lý hệ thống cấp.
