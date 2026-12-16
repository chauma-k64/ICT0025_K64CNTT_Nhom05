<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'errors' => ['Phương thức không hợp lệ.']], JSON_UNESCAPED_UNICODE);
    exit;
}
yeu_cau_csrf_token();

$id_san_pham  = filter_var(du_lieu_chuoi_post('id_san_pham'), FILTER_VALIDATE_INT);
$ma_san_pham  = strtoupper(du_lieu_chuoi_post('ma_san_pham'));
$ten_san_pham = du_lieu_chuoi_post('ten_san_pham');
$loai_nong_san = du_lieu_chuoi_post('loai_nong_san');
$don_vi_tinh  = du_lieu_chuoi_post('don_vi_tinh');
$gia_ban_raw  = du_lieu_chuoi_post('gia_ban');
$gia_ban_raw  = $gia_ban_raw === '' ? '0' : $gia_ban_raw;
$mo_ta        = du_lieu_chuoi_post('mo_ta');
$xoa_anh_cu   = $_POST['xoa_anh_cu'] ?? [];

$stmt_old = $pdo->prepare('SELECT * FROM san_pham WHERE id_san_pham = ? AND trang_thai = 1 LIMIT 1');
$stmt_old->execute([$id_san_pham]);
$sp_hien_tai = $stmt_old->fetch();

if ($id_san_pham === false || $id_san_pham <= 0 || !$sp_hien_tai) {
    echo json_encode(['ok' => false, 'errors' => ['Không tìm thấy sản phẩm cần cập nhật.']], JSON_UNESCAPED_UNICODE);
    exit;
}

$errors = [];
if (!du_lieu_ma_hop_le($ma_san_pham)) {
    $errors[] = 'Mã sản phẩm chỉ được chứa chữ cái, chữ số, dấu gạch ngang hoặc dấu gạch dưới, tối đa 30 ký tự.';
}
if (!du_lieu_text_hop_le($ten_san_pham, 150)) {
    $errors[] = 'Tên sản phẩm không được để trống, chỉ chứa ký tự đặc biệt hoặc vượt quá 150 ký tự.';
}
if (!du_lieu_text_hop_le($loai_nong_san, 100)) {
    $errors[] = 'Loại nông sản không được để trống, chỉ chứa ký tự đặc biệt hoặc vượt quá 100 ký tự.';
}
if (!du_lieu_text_hop_le($don_vi_tinh, 30)) {
    $errors[] = 'Đơn vị tính không được để trống, chỉ chứa ký tự đặc biệt hoặc vượt quá 30 ký tự.';
}
if (!du_lieu_so_thap_phan_hop_le($gia_ban_raw, 10)) {
    $errors[] = 'Giá bán phải là số không âm, tối đa 10 chữ số nguyên và 2 chữ số thập phân.';
}
if (!du_lieu_text_hop_le($mo_ta, 5000, false)) {
    $errors[] = 'Mô tả không hợp lệ.';
}
$gia_ban = du_lieu_so_thap_phan_hop_le($gia_ban_raw, 10) ? (float)$gia_ban_raw : 0;

// Kiểm tra trùng mã sản phẩm với bản ghi khác
if ($ma_san_pham !== '') {
    $stmt_check = $pdo->prepare('SELECT COUNT(*) FROM san_pham WHERE ma_san_pham = ? AND id_san_pham <> ?');
    $stmt_check->execute([$ma_san_pham, $id_san_pham]);
    if ((int)$stmt_check->fetchColumn() > 0) {
        $errors[] = 'Mã sản phẩm "' . $ma_san_pham . '" đã được sử dụng cho sản phẩm khác.';
    }
}

$dinh_dang_hop_le = ['jpg', 'jpeg', 'png', 'webp'];
$kich_thuoc_toi_da = 5 * 1024 * 1024;

if (!empty($_FILES['anh_dai_dien']['name'])) {
    if ($_FILES['anh_dai_dien']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Lỗi tải lên ảnh đại diện mới.';
    } else {
        $ext = strtolower(pathinfo((string)$_FILES['anh_dai_dien']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $dinh_dang_hop_le, true)) {
            $errors[] = 'Ảnh đại diện chỉ chấp nhận JPG, PNG hoặc WEBP.';
        } elseif ((int)$_FILES['anh_dai_dien']['size'] > $kich_thuoc_toi_da) {
            $errors[] = 'Ảnh đại diện vượt quá 5MB.';
        }
    }
}

if (!empty($_FILES['anh_chi_tiet']['name'][0])) {
    foreach ($_FILES['anh_chi_tiet']['name'] as $i => $ten_goc) {
        if ($_FILES['anh_chi_tiet']['error'][$i] !== UPLOAD_ERR_OK) {
            $errors[] = 'Một ảnh chi tiết tải lên bị lỗi.';
            break;
        }
        $ext = strtolower(pathinfo((string)$ten_goc, PATHINFO_EXTENSION));
        if (!in_array($ext, $dinh_dang_hop_le, true)) {
            $errors[] = 'Ảnh chi tiết không đúng định dạng JPG/PNG/WEBP.';
            break;
        }
        if ((int)$_FILES['anh_chi_tiet']['size'][$i] > $kich_thuoc_toi_da) {
            $errors[] = 'Ảnh chi tiết vượt quá 5MB.';
            break;
        }
    }
}

if (!empty($errors)) {
    echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

$thu_muc_upload = __DIR__ . '/../../uploads/san_pham/';
if (!is_dir($thu_muc_upload)) {
    mkdir($thu_muc_upload, 0777, true);
}

$ds_file_moi_luu = [];
$ds_file_can_xoa = [];

try {
    $pdo->beginTransaction();

    // 1. Nếu có upload ảnh đại diện mới thì thay thế ảnh cũ
    $anh_dai_dien_db = $sp_hien_tai['anh_dai_dien'];
    if (!empty($_FILES['anh_dai_dien']['name'])) {
        $ext = strtolower(pathinfo((string)$_FILES['anh_dai_dien']['name'], PATHINFO_EXTENSION));
        $ten_file = 'sp_main_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($_FILES['anh_dai_dien']['tmp_name'], $thu_muc_upload . $ten_file)) {
            $anh_dai_dien_db = 'uploads/san_pham/' . $ten_file;
            $ds_file_moi_luu[] = $thu_muc_upload . $ten_file;

            if (!empty($sp_hien_tai['anh_dai_dien'])) {
                $ds_file_can_xoa[] = __DIR__ . '/../../' . ltrim((string)$sp_hien_tai['anh_dai_dien'], '/');
            }
        }
    }

    // 2. Cập nhật thông tin chính trong bảng san_pham
    $sql = 'UPDATE san_pham
            SET ma_san_pham = ?, ten_san_pham = ?, loai_nong_san = ?, don_vi_tinh = ?, gia_ban = ?, anh_dai_dien = ?, mo_ta = ?
            WHERE id_san_pham = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $ma_san_pham,
        $ten_san_pham,
        $loai_nong_san,
        $don_vi_tinh,
        $gia_ban,
        $anh_dai_dien_db,
        $mo_ta !== '' ? $mo_ta : null,
        $id_san_pham,
    ]);

    // 3. Xóa các ảnh chi tiết cũ được người dùng tích chọn xóa
    if (is_array($xoa_anh_cu) && !empty($xoa_anh_cu)) {
        $stmt_get_old = $pdo->prepare('SELECT id_hinh_anh, duong_dan FROM san_pham_hinh_anh WHERE id_hinh_anh = ? AND id_san_pham = ?');
        $stmt_del_old = $pdo->prepare('DELETE FROM san_pham_hinh_anh WHERE id_hinh_anh = ? AND id_san_pham = ?');
        foreach ($xoa_anh_cu as $id_img_raw) {
            $id_img = (int)$id_img_raw;
            $stmt_get_old->execute([$id_img, $id_san_pham]);
            $row_img = $stmt_get_old->fetch();
            if ($row_img) {
                $stmt_del_old->execute([$id_img, $id_san_pham]);
                $ds_file_can_xoa[] = __DIR__ . '/../../' . ltrim((string)$row_img['duong_dan'], '/');
            }
        }
    }

    // 4. Lưu thêm các ảnh chi tiết mới (nếu có)
    if (!empty($_FILES['anh_chi_tiet']['name'][0])) {
        $stmt_img = $pdo->prepare('INSERT INTO san_pham_hinh_anh (id_san_pham, duong_dan, thu_tu) VALUES (?, ?, ?)');
        foreach ($_FILES['anh_chi_tiet']['name'] as $i => $ten_goc) {
            $ext = strtolower(pathinfo((string)$ten_goc, PATHINFO_EXTENSION));
            $ten_file = 'sp_sub_' . time() . '_' . $i . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            if (move_uploaded_file($_FILES['anh_chi_tiet']['tmp_name'][$i], $thu_muc_upload . $ten_file)) {
                $ds_file_moi_luu[] = $thu_muc_upload . $ten_file;
                $stmt_img->execute([$id_san_pham, 'uploads/san_pham/' . $ten_file, $i + 1]);
            }
        }
    }

    $stmt_product = $pdo->prepare(
        'SELECT sp.id_san_pham, sp.ma_san_pham, sp.ten_san_pham, sp.loai_nong_san,
                sp.don_vi_tinh, sp.gia_ban, sp.anh_dai_dien, sp.mo_ta,
                (SELECT COUNT(*) FROM san_pham_hinh_anh ha
                 WHERE ha.id_san_pham = sp.id_san_pham) AS so_anh_phu
         FROM san_pham sp
         WHERE sp.id_san_pham = ?'
    );
    $stmt_product->execute([$id_san_pham]);
    $product = $stmt_product->fetch();
    if (!$product) {
        throw new RuntimeException('Không thể tải lại sản phẩm vừa cập nhật.');
    }

    $stmt_images = $pdo->prepare(
        'SELECT id_hinh_anh, duong_dan
         FROM san_pham_hinh_anh
         WHERE id_san_pham = ?
         ORDER BY thu_tu ASC, id_hinh_anh ASC'
    );
    $stmt_images->execute([$id_san_pham]);
    $product['anh_phu'] = array_map(
        static fn(array $image): array => [
            'id_hinh_anh' => (int)$image['id_hinh_anh'],
            'url' => BASE_URL . '/' . ltrim((string)$image['duong_dan'], '/'),
        ],
        $stmt_images->fetchAll()
    );
    $product['id_san_pham'] = (int)$product['id_san_pham'];
    $product['gia_ban'] = (float)$product['gia_ban'];
    $product['so_anh_phu'] = (int)$product['so_anh_phu'];
    $product['mo_ta'] = (string)($product['mo_ta'] ?? '');
    $product['anh_dai_dien'] = !empty($product['anh_dai_dien'])
        ? BASE_URL . '/' . ltrim((string)$product['anh_dai_dien'], '/')
        : BASE_URL . '/assets/images/logo_nhom05.png';

    $pdo->commit();

    // Chỉ xóa file vật lý cũ trên ổ đĩa sau khi giao dịch CSDL đã commit thành công
    foreach ($ds_file_can_xoa as $old_path) {
        if (is_file($old_path)) {
            @unlink($old_path);
        }
    }

    if (function_exists('ghi_log')) {
        ghi_log($pdo, 'CAP_NHAT', 'san_pham', $ma_san_pham, "Cập nhật thông tin & hình ảnh sản phẩm {$ten_san_pham} ({$ma_san_pham})");
    }

    echo json_encode(['ok' => true, 'product' => $product], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($ds_file_moi_luu as $new_path) {
        if (is_file($new_path)) {
            @unlink($new_path);
        }
    }
    error_log('Không thể cập nhật sản phẩm: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'errors' => ['Không thể cập nhật sản phẩm. Vui lòng kiểm tra dữ liệu và thử lại.']], JSON_UNESCAPED_UNICODE);
}