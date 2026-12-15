-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 14, 2026 lúc 04:39 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanly_nong_san`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dau_moi`
--

CREATE TABLE `dau_moi` (
  `id_dau_moi` int(11) NOT NULL,
  `ma_dau_moi` varchar(30) NOT NULL,
  `ten_dau_moi` varchar(150) NOT NULL,
  `loai_dau_moi` enum('THU_MUA','XUAT_BAN') NOT NULL,
  `nguoi_lien_he` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dia_chi` varchar(255) NOT NULL,
  `id_san_pham` int(11) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dau_moi`
--

INSERT INTO `dau_moi` (`id_dau_moi`, `ma_dau_moi`, `ten_dau_moi`, `loai_dau_moi`, `nguoi_lien_he`, `so_dien_thoai`, `dia_chi`, `id_san_pham`, `ghi_chu`, `trang_thai`) VALUES
(1, 'DM001', 'Công ty TNHH Xuất nhập khẩu Nông sản Tây Bắc', 'XUAT_BAN', 'Trần Minh Tuấn', '0901223344', 'TP. Sơn La, tỉnh Sơn La', 1, 'Thu mua xoài xuất khẩu số lượng lớn', 1),
(2, 'DM002', 'Hệ thống Siêu thị Nông sản Sạch Hà Nội', 'XUAT_BAN', 'Lê Thu Trang', '0918998877', 'Quận Cầu Giấy, Hà Nội', 2, 'Nhập mận hậu đóng khay theo tuần', 1),
(3, 'DM003', 'Công ty Chế biến Cà phê Sơn La', 'XUAT_BAN', 'Phạm Hoàng Long', '0988123456', 'Huyện Mai Sơn, tỉnh Sơn La', 3, 'Thu mua cà phê nhân Arabica', 1),
(4, 'DM004', 'Thương lái tự do Nguyễn Văn Bình', 'THU_MUA', 'Nguyễn Văn Bình', '0377889900', 'Huyện Sông Mã, tỉnh Sơn La', 4, 'Thu mua nhãn tươi tại vườn', 1),
(5, 'DM005', 'Hộ kinh doanh sản xuất Tuấn Anh', 'THU_MUA', 'Lò Tuấn Anh', '0842892099', 'Xã Chiềng Hoa, tỉnh Sơn La', 7, 'Chất lượng đạt chuẩn', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang_dau_moi`
--

CREATE TABLE `don_hang_dau_moi` (
  `id_don_hang` int(11) NOT NULL,
  `ma_don` varchar(30) NOT NULL,
  `loai_don` enum('XUAT_BAN','MUA_VE') NOT NULL DEFAULT 'XUAT_BAN',
  `id_dau_moi` int(11) NOT NULL,
  `id_san_pham` int(11) NOT NULL,
  `so_luong` decimal(10,2) NOT NULL,
  `don_gia` decimal(12,2) NOT NULL,
  `thanh_tien` decimal(14,2) NOT NULL,
  `da_thanh_toan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `trang_thai_tt` enum('CHUA_THANH_TOAN','THANH_TOAN_MOT_PHAN','DA_THANH_TOAN') NOT NULL DEFAULT 'CHUA_THANH_TOAN',
  `tien_do` enum('CHO_XAC_NHAN','DANG_GIAO_NHAN','HOAN_THANH','DA_HUY') NOT NULL DEFAULT 'CHO_XAC_NHAN',
  `ngay_dat` date NOT NULL,
  `ngay_giao_du_kien` date DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang_dau_moi`
--

INSERT INTO `don_hang_dau_moi` (`id_don_hang`, `ma_don`, `loai_don`, `id_dau_moi`, `id_san_pham`, `so_luong`, `don_gia`, `thanh_tien`, `da_thanh_toan`, `trang_thai_tt`, `tien_do`, `ngay_dat`, `ngay_giao_du_kien`, `ghi_chu`, `trang_thai`) VALUES
(1, 'DH001', 'XUAT_BAN', 1, 1, 1200.00, 32000.00, 38400000.00, 20000000.00, 'THANH_TOAN_MOT_PHAN', 'DANG_GIAO_NHAN', '2026-12-01', '2026-12-05', 'Xuất lô hàng đi Hà Nội, khách đã cọc 20 triệu, còn nợ 18.4 triệu', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang_tu_do`
--

CREATE TABLE `don_hang_tu_do` (
  `id_don_hang_tu_do` int(11) NOT NULL,
  `ma_don` varchar(30) NOT NULL,
  `ten_khach_hang` varchar(150) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `id_san_pham` int(11) NOT NULL,
  `so_luong` decimal(10,2) NOT NULL,
  `don_gia` decimal(12,2) NOT NULL,
  `thanh_tien` decimal(14,2) NOT NULL,
  `da_thanh_toan` decimal(14,2) NOT NULL DEFAULT 0.00,
  `trang_thai_tt` enum('CHUA_THANH_TOAN','THANH_TOAN_MOT_PHAN','DA_THANH_TOAN') NOT NULL DEFAULT 'CHUA_THANH_TOAN',
  `tien_do` enum('CHO_XAC_NHAN','DANG_GIAO_NHAN','HOAN_THANH','DA_HUY') NOT NULL DEFAULT 'CHO_XAC_NHAN',
  `ngay_dat` date NOT NULL,
  `ngay_giao_du_kien` date DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang_tu_do`
--

INSERT INTO `don_hang_tu_do` (`id_don_hang_tu_do`, `ma_don`, `ten_khach_hang`, `so_dien_thoai`, `dia_chi`, `id_san_pham`, `so_luong`, `don_gia`, `thanh_tien`, `da_thanh_toan`, `trang_thai_tt`, `tien_do`, `ngay_dat`, `ngay_giao_du_kien`, `ghi_chu`, `trang_thai`) VALUES
(2, 'DH003', 'Mùa A Chạu', '0842892085', 'Xã Chiềng Hoa - Tỉnh Sơn La', 3, 5.00, 30000.00, 150000.00, 150000.00, 'DA_THANH_TOAN', 'HOAN_THANH', '2026-12-09', '2026-12-15', 'Giao cho khách hàng đơn lẻ', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gia_nong_san`
--

CREATE TABLE `gia_nong_san` (
  `id_gia` int(11) NOT NULL,
  `id_san_pham` int(11) NOT NULL,
  `loai_gia` enum('MUA','BAN') NOT NULL,
  `gia` decimal(12,2) NOT NULL,
  `ngay_ap_dung` date NOT NULL,
  `ngay_ket_thuc` date DEFAULT NULL,
  `id_tai_khoan` int(11) NOT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `gia_nong_san`
--

INSERT INTO `gia_nong_san` (`id_gia`, `id_san_pham`, `loai_gia`, `gia`, `ngay_ap_dung`, `ngay_ket_thuc`, `id_tai_khoan`, `ghi_chu`) VALUES
(1, 1, 'MUA', 18000.00, '2026-05-01', '2026-05-31', 2, 'Giá thu mua tại vườn loại 1'),
(2, 1, 'BAN', 25000.00, '2026-05-01', '2026-05-31', 2, 'Giá bán sỉ tại kho HTX'),
(3, 2, 'MUA', 22000.00, '2026-05-10', NULL, 2, 'Giá đầu vụ, đang áp dụng'),
(4, 2, 'BAN', 32000.00, '2026-05-10', NULL, 2, 'Giá bán đóng hộp tiêu chuẩn'),
(5, 3, 'MUA', 50000.00, '2026-11-01', NULL, 1, 'Giá thu mua cà phê nhân xô'),
(6, 3, 'BAN', 100000.00, '2026-12-10', '2027-02-10', 1, 'Cà phê thô');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ho_kinh_doanh`
--

CREATE TABLE `ho_kinh_doanh` (
  `id_ho` int(11) NOT NULL,
  `ma_ho` varchar(30) NOT NULL,
  `ten_ho` varchar(150) NOT NULL,
  `ten_chu_ho` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `dia_chi_chi_tiet` varchar(255) NOT NULL,
  `id_vung_trong` int(11) NOT NULL,
  `ngay_tham_gia` date NOT NULL,
  `trang_thai` tinyint(4) DEFAULT 1 COMMENT '1: đang tham gia; 0: ngừng tham gia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `ho_kinh_doanh`
--

INSERT INTO `ho_kinh_doanh` (`id_ho`, `ma_ho`, `ten_ho`, `ten_chu_ho`, `so_dien_thoai`, `dia_chi_chi_tiet`, `id_vung_trong`, `ngay_tham_gia`, `trang_thai`) VALUES
(1, 'HKD001', 'Hộ sản xuất Vì Văn Hùng', 'Vì Văn Hùng', '0356112233', 'Bản Khoóng, xã Chiềng Pằn', 1, '2023-03-15', 1),
(2, 'HKD002', 'Hộ sản xuất Mùa A Sáng', 'Mùa A Sáng', '0389445566', 'Tiểu khu Pa Khen, xã Tân Lập', 2, '2022-11-20', 1),
(3, 'HKD003', 'Hộ sản xuất Lò Văn Minh', 'Lò Văn Minh', '0966778899', 'Bản Tòng, xã Chiềng Ban', 3, '2024-01-10', 1),
(4, 'HKD004', 'Hộ sản xuất Cầm Văn Toàn', 'Cầm Văn Toàn', '0944556677', 'Bản Hùn, xã Chiềng Khoong', 4, '2023-06-05', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lien_he_tu_van`
--

CREATE TABLE `lien_he_tu_van` (
  `id_lien_he` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `noi_dung` text NOT NULL,
  `thoi_gian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lien_he_tu_van`
--

INSERT INTO `lien_he_tu_van` (`id_lien_he`, `ho_ten`, `so_dien_thoai`, `noi_dung`, `thoi_gian`) VALUES
(3, 'Mùa A Chạu', '0900000013', 'không có gì', '2026-12-08 20:32:43');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhat_ky_he_thong`
--

CREATE TABLE `nhat_ky_he_thong` (
  `id_log` int(11) NOT NULL,
  `id_tai_khoan` int(11) DEFAULT NULL,
  `ten_nguoi_thuc_hien` varchar(100) NOT NULL,
  `hanh_dong` enum('DANG_NHAP','DANG_XUAT','THEM_MOI','CAP_NHAT','XOA_MEM','KHOI_PHUC','XOA_VINH_VIEN') NOT NULL,
  `bang_tac_dong` varchar(50) NOT NULL,
  `ma_doi_tuong` varchar(50) DEFAULT NULL,
  `noi_dung` text NOT NULL,
  `dia_chi_ip` varchar(45) DEFAULT NULL,
  `thoi_gian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhat_ky_he_thong`
--

INSERT INTO `nhat_ky_he_thong` (`id_log`, `id_tai_khoan`, `ten_nguoi_thuc_hien`, `hanh_dong`, `bang_tac_dong`, `ma_doi_tuong`, `noi_dung`, `dia_chi_ip`, `thoi_gian`) VALUES
(1, 1, 'Nguyễn Văn Quản Trị', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-03 14:01:24'),
(2, 1, 'Nguyễn Văn Quản Trị', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-03 14:01:43'),
(3, 1, 'Nguyễn Văn Quản Trị', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-03 14:02:22'),
(4, 1, 'Nguyễn Văn Quản Trị', 'XOA_MEM', 'san_pham', '7', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-03 14:03:07'),
(6, 1, 'Nguyễn Văn Quản Trị', 'KHOI_PHUC', 'san_pham', '7', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-03 14:05:41'),
(7, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-03 14:13:07'),
(8, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-03 14:13:15'),
(9, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-03 14:27:26'),
(10, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-03 14:44:07'),
(11, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-03 15:24:12'),
(12, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 08:22:18'),
(13, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 09:33:18'),
(14, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP007', 'Cập nhật thông tin & hình ảnh sản phẩm Táo mèo222 (SP007)', '::1', '2026-12-08 09:34:01'),
(15, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP005', 'Cập nhật thông tin & hình ảnh sản phẩm Chè Shan tuyết Tà Xùa (SP005)', '::1', '2026-12-08 09:34:18'),
(16, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP004', 'Cập nhật thông tin & hình ảnh sản phẩm Nhãn lồng Sông Mã (SP004)', '::1', '2026-12-08 09:34:26'),
(17, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP003', 'Cập nhật thông tin & hình ảnh sản phẩm Cà phê nhân Arabica (SP003)', '::1', '2026-12-08 09:34:57'),
(18, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP003', 'Cập nhật thông tin & hình ảnh sản phẩm Cà phê nhân Arabica (SP003)', '::1', '2026-12-08 09:35:08'),
(19, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 13:43:47'),
(20, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP007', 'Cập nhật thông tin & hình ảnh sản phẩm Táo mèo (SP007)', '::1', '2026-12-08 14:06:10'),
(21, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP005', 'Cập nhật thông tin & hình ảnh sản phẩm Chè Shan tuyết Tà Xùa (SP005)', '::1', '2026-12-08 14:14:20'),
(22, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP004', 'Cập nhật thông tin & hình ảnh sản phẩm Nhãn lồng Sông Mã (SP004)', '::1', '2026-12-08 14:16:20'),
(23, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP003', 'Cập nhật thông tin & hình ảnh sản phẩm Cà phê nhân Arabica (SP003)', '::1', '2026-12-08 14:22:38'),
(24, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP002', 'Cập nhật thông tin & hình ảnh sản phẩm Mận hậu Mộc Châu (SP002)', '::1', '2026-12-08 14:23:03'),
(25, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP001', 'Cập nhật thông tin & hình ảnh sản phẩm Xoài tròn Yên Châu (SP001)', '::1', '2026-12-08 14:23:47'),
(26, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham', 'SP009', 'Thêm mới sản phẩm Thảo quả khô (SP009)', '::1', '2026-12-08 14:30:40'),
(27, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham', 'SP010', 'Thêm mới sản phẩm Đào tây bắc (SP010)', '::1', '2026-12-08 15:05:37'),
(28, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP007', 'Cập nhật thông tin & hình ảnh sản phẩm Táo mèo (SP007)', '::1', '2026-12-08 15:06:59'),
(29, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham', 'SP011', 'Thêm mới sản phẩm Dứa (SP011)', '::1', '2026-12-08 15:07:55'),
(30, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham', 'SP012', 'Thêm mới sản phẩm Quả Hồng (SP012)', '::1', '2026-12-08 15:09:49'),
(31, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 16:14:11'),
(32, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-08 16:16:09'),
(33, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 20:32:57'),
(34, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP007', 'Cập nhật thông tin & hình ảnh sản phẩm Táo mèo (SP007)', '::1', '2026-12-08 20:41:01'),
(35, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-08 21:48:32'),
(36, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-08 22:22:20'),
(37, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 07:54:42'),
(38, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-09 08:30:36'),
(39, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP012', 'Cập nhật thông tin & hình ảnh sản phẩm Quả Hồng Sông Mã (SP012)', '::1', '2026-12-09 09:01:09'),
(40, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP011', 'Cập nhật thông tin & hình ảnh sản phẩm Dứa Mường La (SP011)', '::1', '2026-12-09 09:01:49'),
(41, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 14:11:59'),
(42, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách 4 vùng trồng ra tệp CSV UTF-8', '::1', '2026-12-09 14:27:03'),
(43, NULL, 'Hệ thống', 'THEM_MOI', 'vung_trong', 'EXPORT_EXCEL', 'Xuất danh sách 4 vùng trồng ra tệp Excel', '::1', '2026-12-09 14:30:43'),
(44, NULL, 'Hệ thống', 'THEM_MOI', 'vung_trong', 'EXPORT_EXCEL', 'Xuất danh sách 4 vùng trồng ra tệp Excel', '::1', '2026-12-09 14:31:36'),
(45, NULL, 'Hệ thống', 'THEM_MOI', 'vung_trong', 'EXPORT_EXCEL', 'Xuất danh sách 4 vùng trồng ra tệp Excel', '::1', '2026-12-09 14:33:07'),
(46, NULL, 'Hệ thống', 'THEM_MOI', 'vung_trong', 'EXPORT_EXCEL', 'Xuất danh sách 4 vùng trồng ra tệp Excel', '::1', '2026-12-09 14:34:45'),
(47, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_EXCEL', 'Xuất danh sách 4 vùng trồng ra tệp Excel', '::1', '2026-12-09 14:35:23'),
(48, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách 4 vùng trồng ra tệp CSV UTF-8', '::1', '2026-12-09 14:44:38'),
(49, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 19:08:14'),
(50, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách 4 vùng trồng ra tệp CSV UTF-8', '::1', '2026-12-09 19:08:25'),
(51, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'IMPORT_CSV', 'Nhập thành công 3 vùng trồng từ tệp CSV', '::1', '2026-12-09 19:13:41'),
(52, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách 7 vùng trồng ra tệp CSV UTF-8', '::1', '2026-12-09 19:14:01'),
(53, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 19:17:55'),
(54, 2, 'Lò Thị Hoa', 'DANG_NHAP', 'tai_khoan', 'nhanvien01', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 19:18:01'),
(55, 2, 'Lò Thị Hoa', 'CAP_NHAT', 'tai_khoan', '2', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-09 19:18:46'),
(56, 2, 'Lò Thị Hoa', 'DANG_XUAT', 'tai_khoan', 'nhanvien01', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 19:20:57'),
(57, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 19:21:00'),
(58, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham', 'DF', 'Thêm mới sản phẩm fsf (DF)', '::1', '2026-12-09 19:29:09'),
(59, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:30:10'),
(60, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP012', 'Cập nhật thông tin & hình ảnh sản phẩm Quả Hồng Sông Mã (SP012)', '::1', '2026-12-09 19:31:12'),
(61, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:31:28'),
(62, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:31:32'),
(63, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:31:47'),
(64, 1, 'Mùa A Chạu', 'XOA_MEM', 'vung_trong', '8', 'Chuyển vùng trồng vào thùng rác', '::1', '2026-12-09 19:32:18'),
(65, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'vung_trong', '8', 'Khôi phục vùng trồng từ thùng rác', '::1', '2026-12-09 19:32:27'),
(66, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:33:06'),
(67, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:36:02'),
(68, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:36:13'),
(69, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:38:56'),
(70, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:39:08'),
(71, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:48:10'),
(72, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '8', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:48:15'),
(73, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:48:38'),
(74, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:49:05'),
(75, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:50:55'),
(76, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '14', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:51:09'),
(77, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '14', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:51:21'),
(78, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:51:34'),
(79, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '12', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:51:39'),
(80, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:51:54'),
(81, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '12', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:51:57'),
(82, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:55:28'),
(83, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 19:55:37'),
(84, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 19:56:07'),
(85, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '8', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 20:01:38'),
(86, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 20:01:47'),
(87, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP007', 'Cập nhật thông tin & hình ảnh sản phẩm Táo mèo (SP007)', '::1', '2026-12-09 20:02:54'),
(88, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP010', 'Cập nhật thông tin & hình ảnh sản phẩm Đào tây bắc (SP010)', '::1', '2026-12-09 20:03:06'),
(89, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP009', 'Cập nhật thông tin & hình ảnh sản phẩm Thảo quả khô (SP009)', '::1', '2026-12-09 20:03:20'),
(90, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP011', 'Cập nhật thông tin & hình ảnh sản phẩm Dứa Mường La (SP011)', '::1', '2026-12-09 20:03:28'),
(91, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP012', 'Cập nhật thông tin & hình ảnh sản phẩm Quả Hồng Sông Mã (SP012)', '::1', '2026-12-09 20:03:35'),
(92, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP004', 'Cập nhật thông tin & hình ảnh sản phẩm Nhãn lồng Sông Mã (SP004)', '::1', '2026-12-09 20:04:49'),
(93, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP002', 'Cập nhật thông tin & hình ảnh sản phẩm Mận hậu Mộc Châu (SP002)', '::1', '2026-12-09 20:05:08'),
(94, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham', 'SP001', 'Cập nhật thông tin & hình ảnh sản phẩm Xoài tròn Yên Châu (SP001)', '::1', '2026-12-09 20:05:32'),
(95, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 20:16:48'),
(96, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 20:16:59'),
(97, 1, 'Mùa A Chạu', 'THEM_MOI', 'tai_khoan', 'tuananh02', 'Tạo tài khoản tuananh02', '::1', '2026-12-09 20:20:29'),
(98, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:21:04'),
(99, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'lotuananh02', 'Đăng nhập thất bại', '::1', '2026-12-09 20:21:15'),
(100, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'lotuananh02', 'Đăng nhập thất bại', '::1', '2026-12-09 20:21:24'),
(101, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'lotuananh02', 'Đăng nhập thất bại', '::1', '2026-12-09 20:21:44'),
(102, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:21:48'),
(103, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:22:08'),
(104, 4, 'Lò Tuấn Anh', 'DANG_NHAP', 'tai_khoan', 'tuananh02', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:22:22'),
(105, 4, 'Lò Tuấn Anh', 'CAP_NHAT', 'tai_khoan', '4', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-09 20:22:36'),
(106, 4, 'Lò Tuấn Anh', 'CAP_NHAT', 'tai_khoan', '4', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-09 20:22:56'),
(107, 4, 'Lò Tuấn Anh', 'DANG_XUAT', 'tai_khoan', 'tuananh02', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:25:03'),
(108, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:25:04'),
(109, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '3', 'Cập nhật tài khoản thanhngoc03', '::1', '2026-12-09 20:26:32'),
(110, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '3', 'Mở khóa tài khoản', '::1', '2026-12-09 20:26:37'),
(111, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '2', 'Cập nhật tài khoản anaitong04', '::1', '2026-12-09 20:27:12'),
(112, 1, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '2', 'Cập nhật tài khoản anaitong04', '::1', '2026-12-09 20:27:35'),
(113, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:35:38'),
(114, 4, 'Lò Tuấn Anh', 'DANG_NHAP', 'tai_khoan', 'tuananh02', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:35:47'),
(115, 4, 'Lò Tuấn Anh', 'CAP_NHAT', 'tai_khoan', '4', 'Đổi mật khẩu cá nhân', '::1', '2026-12-09 20:36:15'),
(116, 4, 'Lò Tuấn Anh', 'DANG_XUAT', 'tai_khoan', 'tuananh02', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:36:20'),
(117, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:36:22'),
(118, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:36:49'),
(119, 4, 'Lò Tuấn Anh', 'DANG_NHAP', 'tai_khoan', 'tuananh02', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:36:56'),
(120, 4, 'Lò Tuấn Anh12', 'CAP_NHAT', 'tai_khoan', '4', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-09 20:37:04'),
(121, 4, 'Lò Tuấn Anh12', 'DANG_XUAT', 'tai_khoan', 'tuananh02', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:37:06'),
(122, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:37:07'),
(123, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:39:04'),
(124, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:39:24'),
(125, 1, 'Mùa A Chạu', 'THEM_MOI', 'tai_khoan', 'chauma123', 'Tạo tài khoản chauma123', '::1', '2026-12-09 20:40:21'),
(126, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:40:27'),
(127, 5, 'Mùa A Chạu A', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:40:41'),
(128, 5, 'Mùa A Chạu A', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:40:46'),
(129, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 20:40:51'),
(130, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 20:41:06'),
(131, NULL, 'Hệ thống', 'CAP_NHAT', 'tai_khoan', '5', 'Đặt lại mật khẩu qua email', '::1', '2026-12-09 21:10:55'),
(132, NULL, 'Hệ thống', 'CAP_NHAT', 'tai_khoan', '5', 'Đặt lại mật khẩu qua email', '::1', '2026-12-09 21:26:35'),
(133, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 21:26:43'),
(134, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 21:27:03'),
(135, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:12'),
(136, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:18'),
(137, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:24'),
(138, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:25'),
(139, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:36'),
(140, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:38'),
(141, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:55'),
(142, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập thất bại', '::1', '2026-12-09 21:27:56'),
(143, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 21:28:15'),
(144, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-09 21:28:21'),
(145, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-09 21:28:22'),
(146, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 21:40:55'),
(147, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '12', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 21:41:01'),
(148, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 21:41:09'),
(149, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '12', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 21:41:12'),
(150, 1, 'Mùa A Chạu', 'XOA_VINH_VIEN', 'san_pham', '14', 'Xóa vĩnh viễn sản phẩm', '::1', '2026-12-09 21:41:17'),
(151, 1, 'Mùa A Chạu', 'XOA_VINH_VIEN', 'san_pham', '8', 'Xóa vĩnh viễn sản phẩm', '::1', '2026-12-09 21:41:21'),
(152, 1, 'Mùa A Chạu', 'XOA_MEM', 'dau_moi', '4', 'Chuyển đầu mối vào thùng rác', '::1', '2026-12-09 21:42:57'),
(153, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'dau_moi', '4', 'Khôi phục đầu mối từ thùng rác', '::1', '2026-12-09 21:43:03'),
(154, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'ho_kinh_doanh', '4', 'Khôi phục hộ kinh doanh', '::1', '2026-12-09 22:03:56'),
(155, 1, 'Mùa A Chạu', 'XOA_MEM', 'vung_trong', '8', 'Chuyển vùng trồng vào thùng rác', '::1', '2026-12-09 22:17:42'),
(156, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'vung_trong', '8', 'Khôi phục vùng trồng từ thùng rác', '::1', '2026-12-09 22:17:53'),
(157, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-09 22:18:00'),
(158, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-09 22:18:11'),
(159, 1, 'Mùa A Chạu', 'CAP_NHAT', 'don_hang_dau_moi', '1', 'Cập nhật đơn hàng DH001', '::1', '2026-12-09 22:22:14'),
(160, 1, 'Mùa A Chạu', 'THEM_MOI', 'don_hang_tu_do', '2', 'Tạo đơn hàng tự do DH003', '::1', '2026-12-09 22:56:26'),
(161, 1, 'Mùa A Chạu', 'CAP_NHAT', 'don_hang_tu_do', '2', 'Cập nhật đơn hàng tự do DH003', '::1', '2026-12-09 22:56:49'),
(162, 1, 'Mùa A Chạu', 'CAP_NHAT', 'don_hang_tu_do', '2', 'Cập nhật đơn hàng tự do DH003', '::1', '2026-12-09 22:57:21'),
(163, 1, 'Mùa A Chạu', 'XOA_MEM', 'don_hang_tu_do', '2', 'Ẩn đơn hàng tự do', '::1', '2026-12-09 22:59:35'),
(164, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'don_hang_tu_do', '2', 'Khôi phục đơn hàng tự do', '::1', '2026-12-09 22:59:50'),
(165, 1, 'Mùa A Chạu', 'CAP_NHAT', 'don_hang_tu_do', '2', 'Cập nhật đơn hàng tự do DH003', '::1', '2026-12-09 23:18:31'),
(166, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-10 07:18:28'),
(167, 1, 'Mùa A Chạu', 'CAP_NHAT', 'don_hang_tu_do', '2', 'Cập nhật đơn hàng tự do DH003', '::1', '2026-12-10 07:26:31'),
(168, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '5', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 07:35:04'),
(169, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham_vung_trong', '5', 'Cập nhật liên kết sản phẩm và vùng trồng', '::1', '2026-12-10 07:35:32'),
(170, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham_vung_trong', '5', 'Cập nhật liên kết sản phẩm và vùng trồng', '::1', '2026-12-10 07:35:49'),
(171, 1, 'Mùa A Chạu', 'CAP_NHAT', 'san_pham_vung_trong', '5', 'Cập nhật liên kết sản phẩm và vùng trồng', '::1', '2026-12-10 07:36:01'),
(172, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '6', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 07:37:49'),
(173, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '7', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 07:39:21'),
(174, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '8', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 07:41:15'),
(175, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '9', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 07:42:18'),
(176, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'VT010', 'Thêm vùng trồng mới', '::1', '2026-12-10 07:45:41'),
(177, 1, 'Mùa A Chạu', 'THEM_MOI', 'san_pham_vung_trong', '10', 'Thêm liên kết sản phẩm, vùng trồng và mùa vụ', '::1', '2026-12-10 08:01:13'),
(178, 1, 'Mùa A Chạu', 'XOA_MEM', 'san_pham', '13', 'Chuyển sản phẩm vào thùng rác', '::1', '2026-12-10 08:15:26'),
(179, 1, 'Mùa A Chạu', 'KHOI_PHUC', 'san_pham', '13', 'Khôi phục sản phẩm từ thùng rác', '::1', '2026-12-10 08:15:31'),
(180, 1, 'Mùa A Chạu', 'CAP_NHAT', 'gia_nong_san', '5', 'Cập nhật giá nông sản', '::1', '2026-12-10 08:31:21'),
(181, 1, 'Mùa A Chạu', 'CAP_NHAT', 'gia_nong_san', '5', 'Cập nhật giá nông sản', '::1', '2026-12-10 08:31:28'),
(182, 1, 'Mùa A Chạu', 'THEM_MOI', 'gia_nong_san', '6', 'Thêm giá nông sản mới', '::1', '2026-12-10 08:32:14'),
(183, 1, 'Mùa A Chạu', 'CAP_NHAT', 'dau_moi', '3', 'Cập nhật đầu mối DM003', '::1', '2026-12-10 08:39:47'),
(184, 1, 'Mùa A Chạu', 'THEM_MOI', 'dau_moi', 'DM005', 'Thêm đầu mối Hộ kinh doanh sản xuất Tuấn Anh', '::1', '2026-12-10 08:42:15'),
(185, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-10 08:53:26'),
(186, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-10 08:53:28'),
(187, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-10 11:05:45'),
(188, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-10 14:51:51'),
(189, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'EXPORT_CSV', 'Xuất danh sách 8 vùng trồng ra tệp CSV UTF-8', '::1', '2026-12-10 15:12:40'),
(190, 1, 'Mùa A Chạu', 'THEM_MOI', 'vung_trong', 'IMPORT_CSV', 'Nhập thành công 1 vùng trồng từ tệp CSV', '::1', '2026-12-10 15:13:35'),
(191, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 08:44:25'),
(192, 1, 'Mùa A Chạu', 'XOA_MEM', 'don_hang_tu_do', '2', 'Chuyển đơn hàng tự do vào lịch sử', '::1', '2026-12-14 09:06:45'),
(193, 1, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:37:33'),
(194, 1, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:37:51'),
(195, 1, 'Admin', 'CAP_NHAT', 'tai_khoan', '1', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-14 09:38:34'),
(196, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:38:43'),
(197, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:38:53'),
(198, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:38:58'),
(199, NULL, 'Hệ thống', 'CAP_NHAT', 'tai_khoan', '5', 'Đặt lại mật khẩu qua email', '::1', '2026-12-14 09:39:42'),
(200, 5, 'Mùa A Chạu A', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:39:58'),
(201, 5, 'Mùa A Chạu', 'CAP_NHAT', 'tai_khoan', '5', 'Cập nhật hồ sơ cá nhân', '::1', '2026-12-14 09:40:12'),
(202, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:41:25'),
(203, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:41:28'),
(204, 1, 'Admin', 'CAP_NHAT', 'tai_khoan', '5', 'Cập nhật tài khoản chauma123', '::1', '2026-12-14 09:41:39'),
(205, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:41:45'),
(206, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:41:48'),
(207, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:41:51'),
(208, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:41:57'),
(209, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:42:02'),
(210, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:42:10'),
(211, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:42:32'),
(212, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:42:40'),
(213, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:42:53'),
(214, NULL, 'Hệ thống', 'CAP_NHAT', 'tai_khoan', '5', 'Đặt lại mật khẩu qua email', '::1', '2026-12-14 09:43:43'),
(215, 5, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:43:53'),
(216, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:43:56'),
(217, 5, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:43:58'),
(218, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:43:59'),
(219, 5, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:44:00'),
(220, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:44:04'),
(221, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:44:06'),
(222, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:44:08'),
(223, 5, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:44:12'),
(224, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:44:13'),
(225, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:44:17'),
(226, 1, 'Admin', 'CAP_NHAT', 'tai_khoan', '5', 'Cập nhật tài khoản chauma123', '::1', '2026-12-14 09:44:28'),
(227, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:54:54'),
(228, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:55:06'),
(229, NULL, 'Hệ thống', 'CAP_NHAT', 'tai_khoan', '5', 'Đặt lại mật khẩu qua email', '::1', '2026-12-14 09:55:47'),
(230, 5, 'Mùa A Chạu', 'DANG_NHAP', 'tai_khoan', 'chauma123', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:55:54'),
(231, 5, 'Mùa A Chạu', 'DANG_XUAT', 'tai_khoan', 'chauma123', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:55:57'),
(232, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:56:00'),
(233, 1, 'Admin', 'CAP_NHAT', 'tai_khoan', '5', 'Cập nhật tài khoản chauma123', '::1', '2026-12-14 09:56:36'),
(234, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 09:56:45'),
(235, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 09:56:49'),
(236, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 09:56:57'),
(237, 1, 'Admin', 'DANG_XUAT', 'tai_khoan', 'admin', 'Đăng xuất khỏi hệ thống quản trị', '::1', '2026-12-14 10:08:05'),
(238, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 10:08:12'),
(239, NULL, 'Hệ thống', 'DANG_NHAP', 'tai_khoan', 'Chauma123', 'Đăng nhập thất bại', '::1', '2026-12-14 10:08:18'),
(240, 1, 'Admin', 'DANG_NHAP', 'tai_khoan', 'admin', 'Đăng nhập vào hệ thống quản trị', '::1', '2026-12-14 10:08:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_codes`
--

CREATE TABLE `password_reset_codes` (
  `id_reset_code` bigint(20) UNSIGNED NOT NULL,
  `id_tai_khoan` int(11) NOT NULL,
  `code_hash` varchar(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `attempt_count` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id_reset` bigint(20) UNSIGNED NOT NULL,
  `id_tai_khoan` int(11) NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

CREATE TABLE `san_pham` (
  `id_san_pham` int(11) NOT NULL,
  `ma_san_pham` varchar(30) NOT NULL,
  `ten_san_pham` varchar(150) NOT NULL,
  `loai_nong_san` varchar(100) NOT NULL,
  `don_vi_tinh` varchar(30) NOT NULL,
  `gia_ban` decimal(12,2) NOT NULL DEFAULT 0.00,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `mo_ta` text NOT NULL,
  `trang_thai` tinyint(4) DEFAULT 1 COMMENT '1: đang hiển thị; 0: ngừng hiển thị'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`id_san_pham`, `ma_san_pham`, `ten_san_pham`, `loai_nong_san`, `don_vi_tinh`, `gia_ban`, `anh_dai_dien`, `mo_ta`, `trang_thai`) VALUES
(1, 'SP001', 'Xoài tròn Yên Châu', 'Trái cây', 'Kg', 0.00, 'uploads/san_pham/sp_main_1796714627_46bc6ee6.jpg', 'Xoài đặc sản quả nhỏ, vị ngọt đậm, thơm đặc trưng vùng Yên Châu.', 1),
(2, 'SP002', 'Mận hậu Mộc Châu', 'Trái cây', 'Kg', 50000.00, 'uploads/san_pham/sp_main_1796714583_ebdeacf2.jpg', 'Mận hậu giòn, ngọt thanh, thu hoạch chính vụ từ tháng 5 đến tháng 6.', 1),
(3, 'SP003', 'Cà phê nhân Arabica', 'Cây công nghiệp', 'Kg', 30000.00, 'uploads/san_pham/sp_main_1796714558_8a89add9.jpg', 'Cà phê chè chất lượng cao trồng tại vùng cao Sơn La.', 1),
(4, 'SP004', 'Nhãn lồng Sông Mã', 'Trái cây', 'Kg', 35000.00, 'uploads/san_pham/sp_main_1796714180_51b2df46.jpg', 'Nhãn cùi dày, hạt nhỏ, đạt tiêu chuẩn VietGAP.', 1),
(5, 'SP005', 'Chè Shan tuyết Tà Xùa', 'Cây công nghiệp 132', 'Kg', 50000.00, 'uploads/san_pham/sp_main_1796714060_30c6872b.jpg', 'Chè cổ thụ vùng cao, búp trắng tuyết, hương thơm tự nhiên.', 1),
(7, 'SP007', 'Táo mèo', 'Trái cây', 'Kg', 15000.00, 'uploads/san_pham/sp_main_1796713570_fce4145c.jpg', 'táo ăn ngay, ngâm rượu, hoặc làm quà tặng', 1),
(10, 'SP009', 'Thảo quả khô', 'Dược liệu, gia vị', 'Kg', 130000.00, 'uploads/san_pham/sp_main_1796715040_3775d75b.jpg', 'Thảo quả tây bắc nguyên chất, dùng làm gia vị nhà hàng, dược diệu quý', 1),
(11, 'SP010', 'Đào tây bắc', 'Trái cây', 'Kg', 25000.00, 'uploads/san_pham/sp_main_1796717137_d85407ec.jpg', 'Quả ăn ngay, mộng nước, vị ngọt thanh mát của núi rừng tây bắc', 1),
(12, 'SP011', 'Dứa Mường La', 'Trái cây', 'Kg', 30000.00, 'uploads/san_pham/sp_main_1796717275_f2cfd5fd.jpg', 'Quả ăn ngay', 1),
(13, 'SP012', 'Quả Hồng Sông Mã', 'Trái cây', 'Kg', 75000.00, 'uploads/san_pham/sp_main_1796717389_6c3c0090.jpg', 'Quả ăn ngay, cây công nghiệp1', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham_hinh_anh`
--

CREATE TABLE `san_pham_hinh_anh` (
  `id_hinh_anh` int(11) NOT NULL,
  `id_san_pham` int(11) NOT NULL,
  `duong_dan` varchar(255) NOT NULL,
  `thu_tu` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham_hinh_anh`
--

INSERT INTO `san_pham_hinh_anh` (`id_hinh_anh`, `id_san_pham`, `duong_dan`, `thu_tu`) VALUES
(1, 7, 'uploads/san_pham/sp_sub_1796713570_0_d2078f.jpg', 1),
(2, 5, 'uploads/san_pham/sp_sub_1796714060_0_86fb21.jpg', 1),
(3, 4, 'uploads/san_pham/sp_sub_1796714180_0_d129b9.jpg', 1),
(4, 3, 'uploads/san_pham/sp_sub_1796714558_0_c9613a.jpg', 1),
(5, 2, 'uploads/san_pham/sp_sub_1796714583_0_d6449f.jpg', 1),
(6, 1, 'uploads/san_pham/sp_sub_1796714627_0_577c83.jpg', 1),
(7, 10, 'uploads/san_pham/sp_sub_1796715040_0_77851e.jpg', 1),
(8, 11, 'uploads/san_pham/sp_sub_1796717137_0_c590bd.jpg', 1),
(10, 7, 'uploads/san_pham/sp_sub_1796717219_1_d7abf7.jpg', 2),
(11, 7, 'uploads/san_pham/sp_sub_1796717219_2_bfe4f8.jpg', 3),
(12, 7, 'uploads/san_pham/sp_sub_1796717219_3_2532ef.jpg', 4),
(13, 12, 'uploads/san_pham/sp_sub_1796717275_0_443fc3.jpg', 1),
(14, 13, 'uploads/san_pham/sp_sub_1796717389_0_17fd13.jpg', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham_vung_trong`
--

CREATE TABLE `san_pham_vung_trong` (
  `id_sp_vung_trong` int(11) NOT NULL,
  `id_san_pham` int(11) NOT NULL,
  `id_vung_trong` int(11) NOT NULL,
  `mua_vu` varchar(100) NOT NULL,
  `san_luong_du_kien` decimal(12,2) NOT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham_vung_trong`
--

INSERT INTO `san_pham_vung_trong` (`id_sp_vung_trong`, `id_san_pham`, `id_vung_trong`, `mua_vu`, `san_luong_du_kien`, `ghi_chu`) VALUES
(1, 1, 1, 'Vụ Hè (Tháng 5 - Tháng 7)', 450.50, 'Đạt chứng nhận mã số vùng trồng xuất khẩu'),
(2, 2, 2, 'Chính vụ (Tháng 5 - Tháng 6)', 1200.00, 'Sản lượng ổn định, phục vụ tiêu thụ nội địa và du lịch'),
(3, 3, 3, 'Vụ Thu Đông (Tháng 10 - Tháng 1)', 850.00, 'Thu hái quả chín đạt tỷ lệ trên 90%'),
(4, 4, 4, 'Vụ Hè Thu (Tháng 7 - Tháng 8)', 620.75, 'Đã ký bao tiêu một phần với doanh nghiệp'),
(5, 12, 7, 'Chính vụ', 10000.00, 'Đạt chuẩn chất lượng cao'),
(6, 11, 8, 'Vụ Hè Xuân (Tháng 4 - Tháng 7)', 1500.00, 'Đào không thối trong lõi'),
(7, 13, 6, 'Vụ Đông (Tháng 10 - Tháng 12)', 2000.00, 'Hàng đạt chuẩn quốc tế'),
(8, 7, 7, 'Vụ Thu Đông (Tháng 8 - Tháng 11)', 5000.00, 'Được chăm sóc trên núi rừng nên không có vị chát'),
(9, 10, 8, 'Vụ Đông (Tháng 10 - Tháng 12)', 5000.00, 'Thảo quả đã sáy khô tự nhiên, đạt chuẩn quốc tế'),
(10, 5, 9, 'Chính vụ', 1050.00, 'Chè củ thụ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tai_khoan`
--

CREATE TABLE `tai_khoan` (
  `id_tai_khoan` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `anh_dai_dien` varchar(255) DEFAULT NULL,
  `vai_tro` varchar(30) NOT NULL,
  `trang_thai` tinyint(4) DEFAULT 1 COMMENT '1: hoạt động; 0: khóa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tai_khoan`
--

INSERT INTO `tai_khoan` (`id_tai_khoan`, `ten_dang_nhap`, `mat_khau`, `ho_ten`, `email`, `so_dien_thoai`, `anh_dai_dien`, `vai_tro`, `trang_thai`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'muaachau2004@gmail.com', '0842892085', 'uploads/avatars/4ddf311463c1b36281cd53149fcc8155.png', 'Admin', 1),
(2, 'anaitong04', '$2y$10$6gyxliGh7eqedYDPVG3Gte6czvcEhuhkcqcS0tZnd./rO9tVLLDVm', 'Anai Tông Dia Va', 'hoalt@nongsan.vn', '0987654321', NULL, 'NhanVien', 1),
(3, 'thanhngoc03', '$2y$10$U7kKrXf5bn.klrPGDdqfP.wQddYylhe7qDNSljlNoQFeRsqeqAOjS', 'Tòng Thị Thanh Ngọc', 'namqv@nongsan.vn', '0977112233', NULL, 'NhanVien', 1),
(4, 'tuananh02', '$2y$10$lAQAGDzOc.ize6L4tzV7iOOA9jdvj7QN4bkYCVZC7./LeH.j6x9h6', 'Lò Tuấn Anh12', 'lotuananh@gmail.com', '0842892099', 'uploads/avatars/953c438905bc48da7038ca572f830a6a.webp', 'NhanVien', 1),
(5, 'chauma123', '$2y$10$UH.tyIY/SgD6b0akGUENR.UAWbHvMW1cMZlQMHo1O0JoSbQu8h6t.', 'Mùa A Chạu', 'chaumua8386@gmail.com', '0842892085', 'uploads/avatars/5517d1f08b6a28e27da7dcbe4a41dde3.jpg', 'Admin', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vung_trong`
--

CREATE TABLE `vung_trong` (
  `id_vung_trong` int(11) NOT NULL,
  `ma_vung_trong` varchar(30) NOT NULL,
  `ten_vung_trong` varchar(150) NOT NULL,
  `ban` varchar(100) NOT NULL,
  `xa` varchar(100) NOT NULL,
  `tinh` varchar(100) NOT NULL,
  `mo_ta` text NOT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vung_trong`
--

INSERT INTO `vung_trong` (`id_vung_trong`, `ma_vung_trong`, `ten_vung_trong`, `ban`, `xa`, `tinh`, `mo_ta`, `trang_thai`) VALUES
(1, 'VT001', 'Vùng chuyên canh Xoài Chiềng Pằn', 'Bản Khoóng', 'Chiềng Pằn', 'Sơn La', 'Vùng trồng xoài tròn lâu năm đạt chuẩn VietGAP.', 1),
(2, 'VT002', 'Vùng trồng Mận thung lũng Nà Ka', 'Tiểu khu Pa Khen', 'Tân Lập', 'Sơn La', 'Thung lũng trồng mận hậu tập trung quy mô lớn.', 1),
(3, 'VT003', 'Vùng cà phê Chiềng Ban', 'Bản Tòng', 'Chiềng Ban', 'Sơn La', 'Vùng nguyên liệu cà phê Arabica xuất khẩu.', 1),
(4, 'VT004', 'Vùng nhãn dọc sông Mã', 'Bản Hùn', 'Chiềng Khoong', 'Sơn La', 'Vùng trồng nhãn tập trung ven sông.', 1),
(5, 'VT005', 'abc', 'Tảo Ván', 'Chiềng Hoa', 'Sơn La', 'Rèng', 0),
(6, 'VT007', 'Vùng đồi trọc Sông Mã', 'Bản Tông Tải', 'Sông Mã', 'Sơn La', 'Vùng trồng dứa tập trung ven đồi.', 1),
(7, 'VT008', 'Vùng đất đen Mường La', 'Bản Pú Luông', 'Mường La', 'Sơn La', 'Vùng đất màu mớ .', 1),
(8, 'VT009', 'Vùng trồng đào ôn đới Chiềng Hoa', 'Bản Tả', 'Chiềng Hoa', 'Sơn La', 'Thung lũng trồng đào tập trung quy mô lớn.', 1),
(9, 'VT010', 'Vùng đồi chè củ thụ', 'Bản Phiên Hạnh', 'Tà Xùa', 'Sơn La', 'Vùng được xác nhận di sản văn hóa thế giới', 1),
(10, 'VT0013', 'Vùng chuyên canh Xoài Chiềng Pằn 2', 'Bản Khoóng', 'Chiềng Pằn', 'Sơn La', 'Vùng trồng xoài tròn lâu năm đạt chuẩn VietGAP.', 1);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `dau_moi`
--
ALTER TABLE `dau_moi`
  ADD PRIMARY KEY (`id_dau_moi`),
  ADD UNIQUE KEY `uq_ma_dau_moi` (`ma_dau_moi`),
  ADD KEY `id_san_pham` (`id_san_pham`);

--
-- Chỉ mục cho bảng `don_hang_dau_moi`
--
ALTER TABLE `don_hang_dau_moi`
  ADD PRIMARY KEY (`id_don_hang`),
  ADD UNIQUE KEY `uq_ma_don_hang` (`ma_don`),
  ADD KEY `fk_dh_dau_moi` (`id_dau_moi`),
  ADD KEY `fk_dh_san_pham` (`id_san_pham`);

--
-- Chỉ mục cho bảng `don_hang_tu_do`
--
ALTER TABLE `don_hang_tu_do`
  ADD PRIMARY KEY (`id_don_hang_tu_do`),
  ADD UNIQUE KEY `uq_ma_don_tu_do` (`ma_don`),
  ADD KEY `fk_dh_tu_do_san_pham` (`id_san_pham`);

--
-- Chỉ mục cho bảng `gia_nong_san`
--
ALTER TABLE `gia_nong_san`
  ADD PRIMARY KEY (`id_gia`),
  ADD KEY `id_san_pham` (`id_san_pham`),
  ADD KEY `id_tai_khoan` (`id_tai_khoan`);

--
-- Chỉ mục cho bảng `ho_kinh_doanh`
--
ALTER TABLE `ho_kinh_doanh`
  ADD PRIMARY KEY (`id_ho`),
  ADD UNIQUE KEY `uq_ma_ho` (`ma_ho`),
  ADD KEY `id_vung_trong` (`id_vung_trong`);

--
-- Chỉ mục cho bảng `lien_he_tu_van`
--
ALTER TABLE `lien_he_tu_van`
  ADD PRIMARY KEY (`id_lien_he`),
  ADD KEY `idx_lien_he_thoi_gian` (`thoi_gian`);

--
-- Chỉ mục cho bảng `nhat_ky_he_thong`
--
ALTER TABLE `nhat_ky_he_thong`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `idx_thoi_gian` (`thoi_gian`),
  ADD KEY `idx_bang_tac_dong` (`bang_tac_dong`);

--
-- Chỉ mục cho bảng `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD PRIMARY KEY (`id_reset_code`),
  ADD UNIQUE KEY `uq_password_reset_codes_account` (`id_tai_khoan`);

--
-- Chỉ mục cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id_reset`),
  ADD UNIQUE KEY `uq_password_reset_token_hash` (`token_hash`),
  ADD KEY `idx_password_reset_account_created` (`id_tai_khoan`,`created_at`);

--
-- Chỉ mục cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`id_san_pham`),
  ADD UNIQUE KEY `uq_ma_san_pham` (`ma_san_pham`);

--
-- Chỉ mục cho bảng `san_pham_hinh_anh`
--
ALTER TABLE `san_pham_hinh_anh`
  ADD PRIMARY KEY (`id_hinh_anh`),
  ADD KEY `fk_sp_hinh_anh` (`id_san_pham`);

--
-- Chỉ mục cho bảng `san_pham_vung_trong`
--
ALTER TABLE `san_pham_vung_trong`
  ADD PRIMARY KEY (`id_sp_vung_trong`),
  ADD UNIQUE KEY `uq_sp_vung_muavu` (`id_san_pham`,`id_vung_trong`,`mua_vu`),
  ADD KEY `id_san_pham` (`id_san_pham`),
  ADD KEY `id_vung_trong` (`id_vung_trong`);

--
-- Chỉ mục cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  ADD PRIMARY KEY (`id_tai_khoan`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `vung_trong`
--
ALTER TABLE `vung_trong`
  ADD PRIMARY KEY (`id_vung_trong`),
  ADD UNIQUE KEY `uq_ma_vung_trong` (`ma_vung_trong`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `dau_moi`
--
ALTER TABLE `dau_moi`
  MODIFY `id_dau_moi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `don_hang_dau_moi`
--
ALTER TABLE `don_hang_dau_moi`
  MODIFY `id_don_hang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `don_hang_tu_do`
--
ALTER TABLE `don_hang_tu_do`
  MODIFY `id_don_hang_tu_do` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `gia_nong_san`
--
ALTER TABLE `gia_nong_san`
  MODIFY `id_gia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `ho_kinh_doanh`
--
ALTER TABLE `ho_kinh_doanh`
  MODIFY `id_ho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `lien_he_tu_van`
--
ALTER TABLE `lien_he_tu_van`
  MODIFY `id_lien_he` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nhat_ky_he_thong`
--
ALTER TABLE `nhat_ky_he_thong`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT cho bảng `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  MODIFY `id_reset_code` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id_reset` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `id_san_pham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `san_pham_hinh_anh`
--
ALTER TABLE `san_pham_hinh_anh`
  MODIFY `id_hinh_anh` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `san_pham_vung_trong`
--
ALTER TABLE `san_pham_vung_trong`
  MODIFY `id_sp_vung_trong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `tai_khoan`
--
ALTER TABLE `tai_khoan`
  MODIFY `id_tai_khoan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `vung_trong`
--
ALTER TABLE `vung_trong`
  MODIFY `id_vung_trong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `dau_moi`
--
ALTER TABLE `dau_moi`
  ADD CONSTRAINT `dau_moi_ibfk_1` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`);

--
-- Các ràng buộc cho bảng `don_hang_dau_moi`
--
ALTER TABLE `don_hang_dau_moi`
  ADD CONSTRAINT `fk_dh_dau_moi` FOREIGN KEY (`id_dau_moi`) REFERENCES `dau_moi` (`id_dau_moi`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dh_san_pham` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `don_hang_tu_do`
--
ALTER TABLE `don_hang_tu_do`
  ADD CONSTRAINT `fk_dh_tu_do_san_pham` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `gia_nong_san`
--
ALTER TABLE `gia_nong_san`
  ADD CONSTRAINT `gia_nong_san_ibfk_1` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`),
  ADD CONSTRAINT `gia_nong_san_ibfk_2` FOREIGN KEY (`id_tai_khoan`) REFERENCES `tai_khoan` (`id_tai_khoan`);

--
-- Các ràng buộc cho bảng `ho_kinh_doanh`
--
ALTER TABLE `ho_kinh_doanh`
  ADD CONSTRAINT `ho_kinh_doanh_ibfk_1` FOREIGN KEY (`id_vung_trong`) REFERENCES `vung_trong` (`id_vung_trong`);

--
-- Các ràng buộc cho bảng `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD CONSTRAINT `fk_password_reset_codes_tai_khoan` FOREIGN KEY (`id_tai_khoan`) REFERENCES `tai_khoan` (`id_tai_khoan`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `fk_password_reset_tai_khoan` FOREIGN KEY (`id_tai_khoan`) REFERENCES `tai_khoan` (`id_tai_khoan`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `san_pham_hinh_anh`
--
ALTER TABLE `san_pham_hinh_anh`
  ADD CONSTRAINT `fk_sp_hinh_anh` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `san_pham_vung_trong`
--
ALTER TABLE `san_pham_vung_trong`
  ADD CONSTRAINT `san_pham_vung_trong_ibfk_1` FOREIGN KEY (`id_san_pham`) REFERENCES `san_pham` (`id_san_pham`),
  ADD CONSTRAINT `san_pham_vung_trong_ibfk_2` FOREIGN KEY (`id_vung_trong`) REFERENCES `vung_trong` (`id_vung_trong`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
