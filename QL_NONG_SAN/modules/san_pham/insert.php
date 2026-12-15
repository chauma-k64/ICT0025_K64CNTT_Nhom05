<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/input_validation.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);
yeu_cau_csrf_token();

header('Content-Type: application/json; charset=utf-8');

$ma_san_pham  = strtoupper(trim((string)($_POST['ma_san_pham'] ?? '')));
$ten_san_pham = trim((string)($_POST['ten_san_pham'] ?? ''));
$loai_nong_san = trim((string)($_POST['loai_nong_san'] ?? ''));
$don_vi_tinh  = trim((string)($_POST['don_vi_tinh'] ?? ''));
$gia_ban      = (float)($_POST['gia_ban'] ?? 0);
$mo_ta        = trim((string)($_POST['mo_ta'] ?? ''));

$errors = [];
if ($ma_san_pham === '') {
    $errors[] = 'Mã sản phẩm không được để trống.';
}
if ($ten_san_pham === '') {
    $errors[] = 'Tên sản phẩm không được để trống.';
}
if (!du_lieu_text_hop_le($loai_nong_san, 100)) {
    $errors[] = 'Loại nông sản không được để trống hoặc vượt quá 100 ký tự.';
}
if ($don_vi_tinh === '') {
    $errors[] = 'Đơn vị tính không được để trống.';
}
if ($gia_ban < 0) {
    $errors[] = 'Giá bán không được nhỏ hơn 0.';
}

// Kiểm tra trùng mã sản phẩm
if ($ma_san_pham !== '') {
    $stmt_check = $pdo->prepare('SELECT COUNT(*) FROM san_pham WHERE ma_san_pham = ?');
    $stmt_check->execute([$ma_san_pham]);
    if ((int)$stmt_check->fetchColumn() > 0) {
        $errors[] = 'Mã sản phẩm "' . $ma_san_pham . '" đã tồn tại trong hệ thống.';
    }
}

$dinh_dang_hop_le = ['jpg', 'jpeg', 'png', 'webp'];
$kich_thuoc_toi_da = 5 * 1024 * 1024; // 5MB mỗi ảnh

// Kiểm tra hợp lệ file ảnh đại diện (nếu người dùng có chọn)
if (!empty($_FILES['anh_dai_dien']['name'])) {
    if ($_FILES['anh_dai_dien']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Lỗi tải lên ảnh đại diện.';
    } else {
        $ext = strtolower(pathinfo((string)$_FILES['anh_dai_dien']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $dinh_dang_hop_le, true)) {
            $errors[] = 'Ảnh đại diện chỉ chấp nhận định dạng JPG, PNG hoặc WEBP.';
        } elseif ((int)$_FILES['anh_dai_dien']['size'] > $kich_thuoc_toi_da) {
            $errors[] = 'Ảnh đại diện vượt quá dung lượng tối đa 5MB.';
        }
    }
}

// Kiểm tra hợp lệ danh sách nhiều ảnh chi tiết (nếu có)
if (!empty($_FILES['anh_chi_tiet']['name'][0])) {
    foreach ($_FILES['anh_chi_tiet']['name'] as $i => $ten_goc) {
        if ($_FILES['anh_chi_tiet']['error'][$i] !== UPLOAD_ERR_OK) {
            $errors[] = 'Một ảnh chi tiết bị lỗi khi tải lên.';
            break;
        }
        $ext = strtolower(pathinfo((string)$ten_goc, PATHINFO_EXTENSION));
        if (!in_array($ext, $dinh_dang_hop_le, true)) {
            $errors[] = 'Ảnh chi tiết "' . $ten_goc . '" không đúng định dạng JPG/PNG/WEBP.';
            break;
        }
        if ((int)$_FILES['anh_chi_tiet']['size'][$i] > $kich_thuoc_toi_da) {
            $errors[] = 'Ảnh chi tiết "' . $ten_goc . '" vượt quá 5MB.';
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

$ds_file_da_luu = [];

try {
    $pdo->beginTransaction();

    // 1. Lưu ảnh đại diện nếu có
    $anh_dai_dien_db = null;
    if (!empty($_FILES['anh_dai_dien']['name'])) {
        $ext = strtolower(pathinfo((string)$_FILES['anh_dai_dien']['name'], PATHINFO_EXTENSION));
        $ten_file = 'sp_main_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($_FILES['anh_dai_dien']['tmp_name'], $thu_muc_upload . $ten_file)) {
            $anh_dai_dien_db = 'uploads/san_pham/' . $ten_file;
            $ds_file_da_luu[] = $thu_muc_upload . $ten_file;
        }
    }

    // 2. Thêm bản ghi vào bảng san_pham
    $sql = 'INSERT INTO san_pham (ma_san_pham, ten_san_pham, loai_nong_san, don_vi_tinh, gia_ban, anh_dai_dien, mo_ta, trang_thai)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $ma_san_pham,
        $ten_san_pham,
        $loai_nong_san,
        $don_vi_tinh,
        $gia_ban,
        $anh_dai_dien_db,
        $mo_ta !== '' ? $mo_ta : null,
    ]);

    $id_san_pham = (int)$pdo->lastInsertId();

    // 3. Lưu nhiều ảnh chi tiết vào bảng san_pham_hinh_anh
    if (!empty($_FILES['anh_chi_tiet']['name'][0])) {
        $stmt_img = $pdo->prepare('INSERT INTO san_pham_hinh_anh (id_san_pham, duong_dan, thu_tu) VALUES (?, ?, ?)');
        foreach ($_FILES['anh_chi_tiet']['name'] as $i => $ten_goc) {
            $ext = strtolower(pathinfo((string)$ten_goc, PATHINFO_EXTENSION));
            $ten_file = 'sp_sub_' . time() . '_' . $i . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            if (move_uploaded_file($_FILES['anh_chi_tiet']['tmp_name'][$i], $thu_muc_upload . $ten_file)) {
                $ds_file_da_luu[] = $thu_muc_upload . $ten_file;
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
        throw new RuntimeException('Không thể tải lại sản phẩm vừa thêm.');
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

    if (function_exists('ghi_log')) {
        ghi_log($pdo, 'THEM_MOI', 'san_pham', $ma_san_pham, "Thêm mới sản phẩm {$ten_san_pham} ({$ma_san_pham})");
    }

    echo json_encode(['ok' => true, 'product' => $product], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    foreach ($ds_file_da_luu as $file_path) {
        if (is_file($file_path)) {
            @unlink($file_path);
        }
    }
    echo json_encode(['ok' => false, 'errors' => ['Lỗi hệ thống khi thêm sản phẩm: ' . $e->getMessage()]], JSON_UNESCAPED_UNICODE);
}