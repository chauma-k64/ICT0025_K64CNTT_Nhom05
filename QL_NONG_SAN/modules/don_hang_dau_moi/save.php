<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Phương thức không được hỗ trợ.');
}
yeu_cau_csrf_token();

$action = (string)($_POST['action'] ?? 'save');
$id = filter_input(INPUT_POST, 'id_don_hang', FILTER_VALIDATE_INT);
if ($action === 'archive') {
    if (!$id || $id <= 0) {
        chung_tu_flash('error', 'Mã đơn hàng không hợp lệ.');
    } else {
        $stmt = $pdo->prepare('UPDATE don_hang_dau_moi SET trang_thai = 0 WHERE id_don_hang = :id AND trang_thai = 1');
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() === 1) {
            ghi_log($pdo, 'XOA_MEM', 'don_hang_dau_moi', (string)$id, 'Chuyển đơn hàng đầu mối vào lịch sử');
        }
        chung_tu_flash(
            $stmt->rowCount() === 1 ? 'success' : 'error',
            $stmt->rowCount() === 1
                ? 'Đã chuyển đơn hàng vào lịch sử.'
                : 'Đơn hàng không tồn tại hoặc trạng thái đã thay đổi.'
        );
    }
    header('Location: index.php');
    exit;
}
if ($action !== 'save') {
    http_response_code(400);
    exit('Thao tác không hợp lệ.');
}

$ma_don = strtoupper(du_lieu_chuoi_post('ma_don'));
$loai_don = du_lieu_chuoi_post('loai_don');
$id_dau_moi = filter_input(INPUT_POST, 'id_dau_moi', FILTER_VALIDATE_INT);
$id_san_pham = filter_input(INPUT_POST, 'id_san_pham', FILTER_VALIDATE_INT);
$so_luong = chung_tu_so_thap_phan($_POST['so_luong'] ?? '', 8, true);
$don_gia = chung_tu_so_thap_phan($_POST['don_gia'] ?? '', 10);
$da_thanh_toan = chung_tu_so_thap_phan($_POST['da_thanh_toan'] ?? '0', 12);
$ngay_dat = du_lieu_chuoi_post('ngay_dat');
$ngay_giao = du_lieu_chuoi_post('ngay_giao_du_kien');
$tien_do = du_lieu_chuoi_post('tien_do');
$ghi_chu = du_lieu_chuoi_post('ghi_chu');
$form_id = $id && $id > 0 ? '?id=' . $id : '';

if ($id && $id > 0) {
    $exists = $pdo->prepare('SELECT 1 FROM don_hang_dau_moi WHERE id_don_hang = :id AND trang_thai = 1');
    $exists->execute([':id' => $id]);
    if (!$exists->fetchColumn()) {
        chung_tu_flash('error', 'Đơn hàng không tồn tại hoặc đã được ẩn khỏi danh sách.');
        header('Location: index.php');
        exit;
    }
}

if (preg_match('/^[A-Z0-9_-]{1,30}$/', $ma_don) !== 1) {
    chung_tu_flash('error', 'Mã đơn chỉ được chứa chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới (tối đa 30 ký tự).');
} elseif (!in_array($loai_don, ['XUAT_BAN', 'MUA_VE'], true)) {
    chung_tu_flash('error', 'Loại đơn không hợp lệ.');
} elseif (!$id_dau_moi || $id_dau_moi <= 0 || !$id_san_pham || $id_san_pham <= 0) {
    chung_tu_flash('error', 'Vui lòng chọn đầu mối và sản phẩm hợp lệ.');
} elseif ($so_luong === null || $don_gia === null || $da_thanh_toan === null) {
    chung_tu_flash('error', 'Số lượng, đơn giá hoặc số tiền đã thanh toán không hợp lệ. Chỉ nhập số, tối đa 2 chữ số thập phân.');
} elseif (!chung_tu_ngay_hop_le($ngay_dat)) {
    chung_tu_flash('error', 'Ngày đặt không hợp lệ.');
} elseif ($ngay_giao !== '' && (!chung_tu_ngay_hop_le($ngay_giao) || $ngay_giao < $ngay_dat)) {
    chung_tu_flash('error', 'Ngày giao/nhận dự kiến phải hợp lệ và không trước ngày đặt.');
} elseif (!in_array($tien_do, ['CHO_XAC_NHAN', 'DANG_GIAO_NHAN', 'HOAN_THANH', 'DA_HUY'], true)) {
    chung_tu_flash('error', 'Tiến độ đơn hàng không hợp lệ.');
} elseif (!du_lieu_text_hop_le($ghi_chu, 5000, false)) {
    chung_tu_flash('error', 'Ghi chú không hợp lệ hoặc vượt quá 5.000 ký tự.');
} else {
    try {
        $contact_check = $pdo->prepare('SELECT loai_dau_moi FROM dau_moi WHERE id_dau_moi = :id AND trang_thai = 1');
        $contact_check->execute([':id' => $id_dau_moi]);
        $contact_kind = $contact_check->fetchColumn();
        $product_check = $pdo->prepare('SELECT 1 FROM san_pham WHERE id_san_pham = :id AND trang_thai = 1');
        $product_check->execute([':id' => $id_san_pham]);
        $expected_kind = $loai_don === 'XUAT_BAN' ? 'XUAT_BAN' : 'THU_MUA';

        if ($contact_kind !== $expected_kind || !$product_check->fetchColumn()) {
            chung_tu_flash('error', 'Đầu mối không đúng loại đơn hoặc sản phẩm đã ngừng hoạt động.');
        } else {
            $total = chung_tu_tinh_thanh_tien($pdo, $so_luong, $don_gia);
            if (chung_tu_tien_sang_xu($da_thanh_toan) > chung_tu_tien_sang_xu($total)) {
                chung_tu_flash('error', 'Số tiền đã thanh toán không được lớn hơn thành tiền.');
            } else {
                $payment_status = chung_tu_trang_thai_thanh_toan($total, $da_thanh_toan);
                $check = $pdo->prepare('SELECT 1 FROM don_hang_dau_moi WHERE ma_don = :code AND id_don_hang <> :id LIMIT 1');
                $check->execute([':code' => $ma_don, ':id' => $id ?: 0]);

                if ($check->fetchColumn()) {
                    chung_tu_flash('error', 'Mã đơn đã tồn tại. Vui lòng dùng mã khác.');
                } elseif ($id && $id > 0) {
                    $stmt = $pdo->prepare(
                        'UPDATE don_hang_dau_moi
                         SET ma_don = :code, loai_don = :order_type, id_dau_moi = :contact,
                             id_san_pham = :product, so_luong = :quantity, don_gia = :unit_price,
                             thanh_tien = :total, da_thanh_toan = :paid, trang_thai_tt = :payment_status,
                             tien_do = :progress, ngay_dat = :order_date, ngay_giao_du_kien = :delivery_date,
                             ghi_chu = :note
                         WHERE id_don_hang = :id AND trang_thai = 1'
                    );
                    $stmt->execute([
                        ':code' => $ma_don, ':order_type' => $loai_don, ':contact' => $id_dau_moi,
                        ':product' => $id_san_pham, ':quantity' => $so_luong, ':unit_price' => $don_gia,
                        ':total' => $total, ':paid' => $da_thanh_toan, ':payment_status' => $payment_status,
                        ':progress' => $tien_do, ':order_date' => $ngay_dat,
                        ':delivery_date' => $ngay_giao !== '' ? $ngay_giao : null,
                        ':note' => $ghi_chu !== '' ? $ghi_chu : null, ':id' => $id,
                    ]);
                    ghi_log($pdo, 'CAP_NHAT', 'don_hang_dau_moi', (string)$id, 'Cập nhật đơn hàng ' . $ma_don);
                    chung_tu_flash('success', 'Đã cập nhật đơn hàng.');
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO don_hang_dau_moi
                         (ma_don, loai_don, id_dau_moi, id_san_pham, so_luong, don_gia, thanh_tien,
                          da_thanh_toan, trang_thai_tt, tien_do, ngay_dat, ngay_giao_du_kien, ghi_chu, trang_thai)
                         VALUES (:code, :order_type, :contact, :product, :quantity, :unit_price, :total,
                                 :paid, :payment_status, :progress, :order_date, :delivery_date, :note, 1)'
                    );
                    $stmt->execute([
                        ':code' => $ma_don, ':order_type' => $loai_don, ':contact' => $id_dau_moi,
                        ':product' => $id_san_pham, ':quantity' => $so_luong, ':unit_price' => $don_gia,
                        ':total' => $total, ':paid' => $da_thanh_toan, ':payment_status' => $payment_status,
                        ':progress' => $tien_do, ':order_date' => $ngay_dat,
                        ':delivery_date' => $ngay_giao !== '' ? $ngay_giao : null,
                        ':note' => $ghi_chu !== '' ? $ghi_chu : null,
                    ]);
                    ghi_log($pdo, 'THEM_MOI', 'don_hang_dau_moi', (string)$pdo->lastInsertId(), 'Tạo đơn hàng ' . $ma_don);
                    chung_tu_flash('success', 'Đã tạo đơn hàng.');
                }

                header('Location: index.php');
                exit;
            }
        }
    } catch (RuntimeException $e) {
        chung_tu_flash('error', $e->getMessage());
    } catch (PDOException $e) {
        error_log($e->getMessage());
        chung_tu_flash('error', 'Không thể lưu đơn hàng. Kiểm tra mã đơn và dữ liệu liên quan rồi thử lại.');
    }
}

header('Location: form.php' . $form_id);
exit;
