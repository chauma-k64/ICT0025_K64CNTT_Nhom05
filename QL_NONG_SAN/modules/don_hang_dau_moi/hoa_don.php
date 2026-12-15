<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng.');
}

$stmt = $pdo->prepare(
    'SELECT dh.*, dm.ma_dau_moi, dm.ten_dau_moi, dm.nguoi_lien_he,
            dm.so_dien_thoai, dm.dia_chi,
            sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh
     FROM don_hang_dau_moi dh
     JOIN dau_moi dm ON dm.id_dau_moi = dh.id_dau_moi
     JOIN san_pham sp ON sp.id_san_pham = dh.id_san_pham
     WHERE dh.id_don_hang = :id'
);
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if (!$row) {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng.');
}

$con_no = max(0, (float)$row['thanh_tien'] - (float)$row['da_thanh_toan']);
$payment_label = $row['trang_thai_tt'] === 'DA_THANH_TOAN'
    ? 'Đã thanh toán'
    : ($row['trang_thai_tt'] === 'THANH_TOAN_MOT_PHAN' ? 'Thanh toán một phần' : 'Chưa thanh toán');
$progress_labels = [
    'CHO_XAC_NHAN' => 'Chờ xác nhận',
    'DANG_GIAO_NHAN' => 'Đang giao/nhận',
    'HOAN_THANH' => 'Hoàn thành',
    'DA_HUY' => 'Đã hủy',
];
$loai_don = $row['loai_don'] === 'XUAT_BAN' ? 'Hóa đơn xuất bán' : 'Phiếu thu mua';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= chung_tu_esc($loai_don . ' - ' . $row['ma_don']) ?></title>
    <link rel="icon" type="image/png" href="<?= chung_tu_esc(BASE_URL) ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/hoa-don.css?v=<?= (int)filemtime(__DIR__ . '/../../assets/css/pages/hoa-don.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/../../assets/css/utilities.css') ?>">
</head>

<body>
    <div class="print-actions">
        <button class="print-button" type="button" onclick="window.print()">In / lưu PDF</button>
        <a class="back-button" href="<?= $row['trang_thai'] === 0 ? 'lich_su.php' : 'index.php' ?>"
            onclick="if (document.referrer && new URL(document.referrer).origin === window.location.origin) { window.history.back(); return false; }">Quay lại</a>
    </div>
    <main class="invoice">
        <header class="invoice-header">
            <h1><?= chung_tu_esc($loai_don) ?></h1>
            <div>Mã đơn: <strong><?= chung_tu_esc($row['ma_don']) ?></strong></div>
        </header>
        <section class="invoice-meta">
            <div>
                <p><strong>Đầu mối:</strong> <?= chung_tu_esc($row['ma_dau_moi'] . ' - ' . $row['ten_dau_moi']) ?></p>
                <p><strong>Người liên hệ:</strong> <?= chung_tu_esc($row['nguoi_lien_he']) ?></p>
                <p><strong>Điện thoại:</strong> <?= chung_tu_esc($row['so_dien_thoai']) ?></p>
                <p><strong>Địa chỉ:</strong> <?= chung_tu_esc($row['dia_chi']) ?></p>
            </div>
            <div>
                <p><strong>Ngày đặt:</strong> <?= chung_tu_esc($row['ngay_dat']) ?></p>
                <p><strong>Ngày giao/nhận dự kiến:</strong> <?= chung_tu_esc($row['ngay_giao_du_kien'] ?? '') ?: '—' ?>
                </p>
                <p><strong>Tiến độ:</strong> <?= chung_tu_esc($progress_labels[$row['tien_do']] ?? $row['tien_do']) ?>
                </p>
                <p><strong>Thanh toán:</strong> <?= chung_tu_esc($payment_label) ?></p>
            </div>
        </section>
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= chung_tu_esc($row['ma_san_pham'] . ' - ' . $row['ten_san_pham']) ?></td>
                    <td><?= chung_tu_esc(chung_tu_hien_thi_so_luong($row['so_luong']) . ' ' . $row['don_vi_tinh']) ?>
                    </td>
                    <td><?= chung_tu_hien_thi_tien($row['don_gia']) ?></td>
                    <td><?= chung_tu_hien_thi_tien($row['thanh_tien']) ?></td>
                </tr>
            </tbody>
        </table>
        <table class="totals">
            <tr>
                <td>Thành tiền</td>
                <td><?= chung_tu_hien_thi_tien($row['thanh_tien']) ?></td>
            </tr>
            <tr>
                <td>Đã thanh toán</td>
                <td><?= chung_tu_hien_thi_tien($row['da_thanh_toan']) ?></td>
            </tr>
            <tr>
                <td>Còn lại</td>
                <td><?= chung_tu_hien_thi_tien($con_no) ?></td>
            </tr>
        </table>
        <div class="note"><strong>Ghi chú:</strong> <?= $row['ghi_chu'] ? nl2br(chung_tu_esc($row['ghi_chu'])) : '—' ?>
        </div>
    </main>
</body>

</html>