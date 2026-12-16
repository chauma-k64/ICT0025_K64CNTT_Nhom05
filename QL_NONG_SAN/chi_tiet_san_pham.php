<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/chung_tu_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$sdt_mua_hang = '0842892085';

// 1. Lấy thông tin sản phẩm đang hoạt động (trang_thai = 1)
$sql_sp = 'SELECT 
               sp.*,
               COALESCE((
                   SELECT SUM(dh.so_luong) 
                   FROM don_hang_dau_moi dh 
                   WHERE dh.id_san_pham = sp.id_san_pham
                       AND dh.loai_don = "XUAT_BAN"
                       AND dh.trang_thai = 1
                       AND dh.tien_do <> "DA_HUY"
               ), 0) + COALESCE((
                   SELECT SUM(dd.so_luong)
                   FROM don_hang_tu_do dd
                   WHERE dd.id_san_pham = sp.id_san_pham
                       AND dd.trang_thai = 1
                       AND dd.tien_do <> "DA_HUY"
               ), 0) AS tong_da_ban,
               COALESCE((
                   SELECT SUM(spvt.san_luong_du_kien)
                   FROM san_pham_vung_trong spvt
                   WHERE spvt.id_san_pham = sp.id_san_pham
               ), 0) AS tong_du_kien
           FROM san_pham sp 
           WHERE sp.id_san_pham = ? AND sp.trang_thai = 1 
           LIMIT 1';
$stmt = $pdo->prepare($sql_sp);
$stmt->execute([$id]);
$sp = $stmt->fetch();

if (!$sp) {
    http_response_code(404);
        $utility_css = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8')
        . '/assets/css/utilities.css?v=' . (int)filemtime(__DIR__ . '/assets/css/utilities.css');
    exit('<!doctype html><html lang="vi"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<link rel="stylesheet" href="' . $utility_css . '"></head><body>'
        . '<div data-css="u-font-family-segoe-ui-arial-sans-serif-text-align-878c06">
            <h2 data-css="u-color-14532d-margin-bottom-12px-1a37f1">Sản phẩm không tồn tại hoặc đã ngừng cung ứng.</h2>
            <a href="index.php" data-css="u-color-16a34a-font-weight-600-text-decoration-non-c6544c">← Quay lại trang chủ</a>
          </div></body></html>');
}
$san_luong_da_ban = (float)$sp['tong_da_ban'];
$san_luong_du_kien = (float)$sp['tong_du_kien'];
$san_luong_con_trong_kho = max(0, $san_luong_du_kien - $san_luong_da_ban);

// 2. Lấy toàn bộ hình ảnh chi tiết từ bảng san_pham_hinh_anh
$stmt_img = $pdo->prepare('SELECT duong_dan FROM san_pham_hinh_anh WHERE id_san_pham = ? ORDER BY thu_tu ASC, id_hinh_anh ASC');
$stmt_img->execute([$id]);
$ds_anh_phu = $stmt_img->fetchAll(PDO::FETCH_COLUMN);

$tat_ca_anh = [];
if (!empty($sp['anh_dai_dien'])) {
    $tat_ca_anh[] = BASE_URL . '/' . ltrim((string)$sp['anh_dai_dien'], '/');
}
foreach ($ds_anh_phu as $path) {
    $tat_ca_anh[] = BASE_URL . '/' . ltrim((string)$path, '/');
}
if (empty($tat_ca_anh)) {
    $tat_ca_anh[] = BASE_URL . '/assets/images/logo_nhom05.png';
}

// 3. Lấy danh sách vùng trồng có thu mua sản phẩm này qua bảng phieu_thu_mua
$ds_vung_sp = [];
try {
    $stmt_vung = $pdo->prepare('
        SELECT DISTINCT v.ten_vung_trong, v.ban, v.xa, v.tinh
        FROM san_pham_vung_trong spvt
        INNER JOIN vung_trong v ON v.id_vung_trong = spvt.id_vung_trong
        WHERE spvt.id_san_pham = :id_san_pham
            AND v.trang_thai = 1
        ORDER BY v.ten_vung_trong, v.xa
    ');
    $stmt_vung->execute([':id_san_pham' => $id]);
    $ds_vung_sp = $stmt_vung->fetchAll();
} catch (Throwable $e) {
    error_log('Could not load product growing regions: ' . $e->getMessage());
    $ds_vung_sp = [];
}
// 4. Lấy tối đa 4 sản phẩm khác của HTX đang hoạt động
$stmt_lq = $pdo->prepare('SELECT * FROM san_pham WHERE trang_thai = 1 AND id_san_pham <> ? ORDER BY id_san_pham DESC LIMIT 4');
$stmt_lq->execute([$id]);
$ds_lien_quan = $stmt_lq->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?> -
        <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/chi-tiet-san-pham.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/pages/chi-tiet-san-pham.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/utilities.css') ?>">
</head>

<body>

    <header class="top-header">
        <div class="header-main">
            <a href="index.php" class="logo-box">
                <img src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png"
                    alt="Logo">
                <span><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></span>
            </a>

            <div data-css="u-display-flex-gap-10px-align-items-center-fe94b5">
                <a href="index.php" class="btn-pill">← Danh sách nông sản</a>
                <?php if (da_dang_nhap()): ?>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/admin.php" class="btn-pill">⚙ Trang quản
                    trị</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="index.php">Trang chủ</a> /
            <span><?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <div class="detail-box">
            <div>
                <div class="main-img-wrap" onclick="moLightbox()" title="Bấm vào ảnh để phóng to">
                    <img id="anhChinhHienTai" src="<?= htmlspecialchars($tat_ca_anh[0], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <?php if (count($tat_ca_anh) > 1): ?>
                <div class="thumb-list">
                    <?php foreach ($tat_ca_anh as $idx => $url): ?>
                    <div class="thumb-item <?= $idx === 0 ? 'active' : '' ?>"
                        onclick="doiAnhChinh(this, '<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>')">
                        <img src="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Ảnh chi tiết <?= $idx + 1 ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div>
                <span class="badge-ma">Mã SP: <?= htmlspecialchars($sp['ma_san_pham'], ENT_QUOTES, 'UTF-8') ?></span>
                <h1>
                    <?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <div class="price-box">
                    <div data-css="u-font-size-13px-color-166534-ab1458">Giá bán tham khảo:</div>
                    <div class="price-val">
                        <?= (float)$sp['gia_ban'] > 0
                            ? number_format((float)$sp['gia_ban'], 0, ',', '.') . 'đ / ' . htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8')
                            : 'Liên hệ trực tiếp nhân viên HTX / ' . htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>

                <ul class="spec-list">
                    <li>
                        <span>Đơn vị tính:</span>
                        <strong><?= htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </li>
                    <li>
                        <span>Sản lượng dự kiến còn trong kho:</span>
                        <strong><?= htmlspecialchars(chung_tu_hien_thi_so_luong($san_luong_con_trong_kho) . ' ' . $sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </li>
                    <li>
                        <span>Sản lượng đã bán:</span>
                        <strong><?= htmlspecialchars(chung_tu_hien_thi_so_luong($san_luong_da_ban) . ' ' . $sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </li>
                    <li>
                        <span>Vùng trồng liên kết:</span>
                        <strong data-css="u-text-align-right-08a0ed">
                            <?php if (empty($ds_vung_sp)): ?>
                            Ch&#432;a c&#243; v&#249;ng tr&#7891;ng li&#234;n k&#7871;t
                            <?php else: ?>
                            <?php
                                $ten_cac_vung = array_map(
                                    static fn($v) => $v['ten_vung_trong'] . ' (' . $v['xa'] . ')',
                                    $ds_vung_sp
                                );
                                echo htmlspecialchars(implode(', ', $ten_cac_vung), ENT_QUOTES, 'UTF-8');
                                ?>
                            <?php endif; ?>
                        </strong>
                    </li>
                </ul>

                <div class="contact-card">
                    <h3>Liên hệ trực tiếp nhân viên phụ trách mua hàng:</h3>
                    <div class="staff-row">
                        Văn phòng Hợp tác xã — Hotline:
                        <a href="tel:<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>"
                            data-css="u-color-dc2626-font-weight-700-6bb545">
                            <?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </div>
                </div>

                <div class="contact-btns">
                    <a href="tel:<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>" class="btn-call">
                        📞 Gọi điện: <?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <a href="https://zalo.me/<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank" rel="noopener" class="btn-zalo">
                        💬 Nhắn Zalo tư vấn
                    </a>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Mô tả chi tiết sản phẩm</h2>
            <div class="desc-content">
                <?= htmlspecialchars($sp['mo_ta'] ?: 'Sản phẩm nông sản sạch được Hợp tác xã tổ chức sản xuất, kiểm soát chất lượng chặt chẽ tại vùng trồng chuyên canh.', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <?php if (!empty($ds_lien_quan)): ?>
        <div class="panel">
            <h2>Nông sản khác đang cung ứng</h2>
            <div class="related-grid">
                <?php foreach ($ds_lien_quan as $lq): ?>
                <?php
                        $lq_img = !empty($lq['anh_dai_dien'])
                            ? BASE_URL . '/' . ltrim((string)$lq['anh_dai_dien'], '/')
                            : BASE_URL . '/assets/images/logo_nhom05.png';
                        ?>
                <a href="chi_tiet_san_pham.php?id=<?= (int)$lq['id_san_pham'] ?>" class="rel-card">
                    <img src="<?= htmlspecialchars($lq_img, ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <div class="rel-body">
                        <div class="rel-title"><?= htmlspecialchars($lq['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="rel-price">
                            <?= (float)$lq['gia_ban'] > 0 ? number_format((float)$lq['gia_ban']) . 'đ' : 'Liên hệ báo giá' ?>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <div id="lightboxModal" class="lightbox" onclick="this.classList.remove('open')">
        <img id="lightboxImg" src="" alt="Phóng to ảnh">
    </div>

    <footer>
        © <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> — Nông sản sạch từ vùng trồng chuyên
        canh.
    </footer>

    <script>
    function doiAnhChinh(el, url) {
        document.getElementById('anhChinhHienTai').src = url;
        document.querySelectorAll('.thumb-item').forEach(item => item.classList.remove('active'));
        el.classList.add('active');
    }

    function moLightbox() {
        document.getElementById('lightboxImg').src = document.getElementById('anhChinhHienTai').src;
        document.getElementById('lightboxModal').classList.add('open');
    }
    </script>

</body>

</html>