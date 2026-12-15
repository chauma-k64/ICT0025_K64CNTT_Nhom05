<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/includes/chung_tu_helpers.php';

$tu_khoa = trim((string)($_GET['q'] ?? ''));
$loc_vung = (int)($_GET['vung'] ?? 0);
$sdt_mua_hang = '0842892085';
$so_san_pham_moi_trang = 8;
$trang_hien_tai = max(1, (int)($_GET['trang'] ?? 1));

$ds_vung = $pdo->query('SELECT * FROM vung_trong WHERE trang_thai = 1 ORDER BY ten_vung_trong ASC')->fetchAll();

$where = ['sp.trang_thai = 1'];
$params = [];

if ($tu_khoa !== '') {
    $where[] = '(sp.ten_san_pham LIKE ? OR sp.ma_san_pham LIKE ? OR sp.mo_ta LIKE ?)';
    $kw = '%' . $tu_khoa . '%';
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
}

if ($loc_vung > 0) {
    $where[] = 'EXISTS (
        SELECT 1
        FROM san_pham_vung_trong spvt
        INNER JOIN vung_trong v ON v.id_vung_trong = spvt.id_vung_trong
        WHERE spvt.id_san_pham = sp.id_san_pham
            AND spvt.id_vung_trong = ?
            AND v.trang_thai = 1
    )';
    $params[] = $loc_vung;
}

$count_stmt = $pdo->prepare('SELECT COUNT(*) FROM san_pham sp WHERE ' . implode(' AND ', $where));
$count_stmt->execute($params);
$tong_san_pham = (int)$count_stmt->fetchColumn();
$tong_so_trang = max(1, (int)ceil($tong_san_pham / $so_san_pham_moi_trang));
$trang_hien_tai = min($trang_hien_tai, $tong_so_trang);
$offset = ($trang_hien_tai - 1) * $so_san_pham_moi_trang;

$sql = 'SELECT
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
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY sp.id_san_pham DESC
        LIMIT ? OFFSET ?';

$stmt = $pdo->prepare($sql);
foreach ($params as $index => $param) {
    $stmt->bindValue($index + 1, $param);
}
$stmt->bindValue(count($params) + 1, $so_san_pham_moi_trang, PDO::PARAM_INT);
$stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$stmt->execute();
$ds_san_pham = $stmt->fetchAll();

$tham_so_trang = [];
if ($tu_khoa !== '') {
    $tham_so_trang['q'] = $tu_khoa;
}
if ($loc_vung > 0) {
    $tham_so_trang['vung'] = $loc_vung;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> - Sản phẩm nông sản</title>
    <link rel="icon" type="image/png"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/pages/san-pham.css?v=<?= (int)filemtime(__DIR__ . '/assets/css/pages/san-pham.css') ?>">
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

            <div class="cat-dropdown">
                <button type="button" class="btn-cat" aria-expanded="false"
                    aria-controls="menu-vung-trong" aria-haspopup="true">
                    ☰ Vùng trồng <span aria-hidden="true">⌄</span>
                </button>
                <div class="cat-menu" id="menu-vung-trong">
                    <a href="san_pham.php">Tất cả vùng trồng</a>
                    <?php foreach ($ds_vung as $v): ?>
                    <a href="san_pham.php?vung=<?= (int)$v['id_vung_trong'] ?>">
                        <?= htmlspecialchars($v['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <form method="GET" action="san_pham.php" class="search-bar">
                <?php if ($loc_vung > 0): ?>
                <input type="hidden" name="vung" value="<?= $loc_vung ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= htmlspecialchars($tu_khoa, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Tìm sản phẩm nông sản HTX...">
                <button type="submit" title="Tìm kiếm">🔍</button>
            </form>

            <div class="header-actions">
                <?php if (da_dang_nhap()): ?>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/admin.php" class="btn-pill">⚙ Trang quản
                    trị</a>
                <?php else: ?>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/login.php" class="btn-pill">👤 Đăng
                    nhập</a>
                <?php endif; ?>
            </div>
        </div>

        <nav class="sub-nav">
            <div class="sub-nav-inner">
                <a href="index.php" data-nav="home">Trang chủ</a>
                <a href="san_pham.php#san-pham" data-nav="products">Sản phẩm nông sản</a>
                <a href="gioi_thieu.php" data-nav="introduction">Giới thiệu</a>
                <a href="lien_he.php#lien-he" data-nav="contact">Liên hệ</a>
            </div>
        </nav>
    </header>

    <main class="container" id="san-pham">
        <div class="filter-status">
            <div>
                Tổng mặt hàng đang cung ứng là: <strong><?= $tong_san_pham ?></strong>
                <?php if ($tu_khoa !== '' || $loc_vung > 0): ?>
                — <a href="san_pham.php" data-css="u-color-15803d-font-weight-600-7c4877">Xóa bộ lọc</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($ds_san_pham)): ?>
        <div data-css="u-background-fff-padding-48px-border-radius-12px-t-fb08be">
            Hiện chưa có sản phẩm nào phù hợp.
        </div>
        <?php else: ?>
        <div class="product-grid">
            <?php foreach ($ds_san_pham as $sp): ?>
            <?php
                $anh_chinh = !empty($sp['anh_dai_dien'])
                    ? BASE_URL . '/' . ltrim($sp['anh_dai_dien'], '/')
                    : BASE_URL . '/assets/images/logo_nhom05.png';
                $san_luong_da_ban = (float)$sp['tong_da_ban'];
                $san_luong_du_kien = (float)$sp['tong_du_kien'];
                $san_luong_con_trong_kho = max(0, $san_luong_du_kien - $san_luong_da_ban);
                ?>
            <a href="chi_tiet_san_pham.php?id=<?= (int)$sp['id_san_pham'] ?>" class="card">
                <div class="card-thumb">
                    <img src="<?= htmlspecialchars($anh_chinh, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="card-body">
                    <h3 class="card-title">
                        <?= htmlspecialchars($sp['ten_san_pham'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>
                    <div>
                        <div class="card-price">
                            <?= (float)$sp['gia_ban'] > 0
                                ? number_format((float)$sp['gia_ban'], 0, ',', '.') . 'đ / ' . htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8')
                                : 'Liên hệ báo giá / ' . htmlspecialchars($sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="card-sold">
                            Sản lượng dự kiến còn trong kho:
                            <?= htmlspecialchars(chung_tu_hien_thi_so_luong($san_luong_con_trong_kho) . ' ' . $sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="card-sold">
                            Sản lượng đã bán:
                            <?= htmlspecialchars(chung_tu_hien_thi_so_luong($san_luong_da_ban) . ' ' . $sp['don_vi_tinh'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($tong_so_trang > 1): ?>
        <nav class="pagination" aria-label="Phân trang sản phẩm">
            <?php if ($trang_hien_tai > 1): ?>
            <?php $tham_so_trang['trang'] = $trang_hien_tai - 1; ?>
            <a href="san_pham.php?<?= htmlspecialchars(http_build_query($tham_so_trang), ENT_QUOTES, 'UTF-8') ?>"
                aria-label="Trang trước">‹ Trước</a>
            <?php else: ?>
            <span class="disabled-page" aria-disabled="true">‹ Trước</span>
            <?php endif; ?>

            <?php for ($so_trang = 1; $so_trang <= $tong_so_trang; $so_trang++): ?>
            <?php $tham_so_trang['trang'] = $so_trang; ?>
            <?php if ($so_trang === $trang_hien_tai): ?>
            <span class="current-page" aria-current="page"><?= $so_trang ?></span>
            <?php else: ?>
            <a href="san_pham.php?<?= htmlspecialchars(http_build_query($tham_so_trang), ENT_QUOTES, 'UTF-8') ?>"
                aria-label="Trang <?= $so_trang ?>"><?= $so_trang ?></a>
            <?php endif; ?>
            <?php endfor; ?>

            <?php if ($trang_hien_tai < $tong_so_trang): ?>
            <?php $tham_so_trang['trang'] = $trang_hien_tai + 1; ?>
            <a href="san_pham.php?<?= htmlspecialchars(http_build_query($tham_so_trang), ENT_QUOTES, 'UTF-8') ?>"
                aria-label="Trang sau">Sau ›</a>
            <?php else: ?>
            <span class="disabled-page" aria-disabled="true">Sau ›</span>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </main>

    <a href="tel:<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>" class="float-hotline">
        <div class="phone-circle">📞</div>
        <div class="hotline-nums">
            <div><?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?></div>
            <div>Phản ánh chất lượng sản phẩm</div>
        </div>
    </a>

    <div class="float-order-support" aria-label="Hỗ trợ đặt hàng">
        <a href="https://zalo.me/<?= htmlspecialchars($sdt_mua_hang, ENT_QUOTES, 'UTF-8') ?>"
            target="_blank" rel="noopener noreferrer" class="support-link support-link-zalo">
            <span class="support-icon" aria-hidden="true">Zalo</span>
            <span>Đặt hàng qua Zalo</span>
        </a>
        <a href="https://m.me/Chaucoder" target="_blank" rel="noopener noreferrer"
            class="support-link support-link-messenger">
            <span class="support-icon" aria-hidden="true">M</span>
            <span>Đặt hàng qua Messenger</span>
        </a>
    </div>

    <footer>
        © <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> — Nông sản sạch từ vùng trồng chuyên
        canh.
    </footer>
    <script>
    (function() {
        const navLinks = document.querySelectorAll('.sub-nav-inner a[data-nav]');

        function updateActiveNav() {
            const currentFile = window.location.pathname.split('/').pop().toLowerCase();
            let activeTab = currentFile === 'san_pham.php' ? 'products' : 'home';

            navLinks.forEach(function(link) {
                const isActive = link.dataset.nav === activeTab;
                link.classList.toggle('active', isActive);
                if (isActive) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        updateActiveNav();
        window.addEventListener('hashchange', updateActiveNav);
    })();

    (function() {
        const dropdown = document.querySelector('.cat-dropdown');
        const button = dropdown.querySelector('.btn-cat');

        function setOpen(isOpen) {
            dropdown.classList.toggle('is-open', isOpen);
            button.setAttribute('aria-expanded', String(isOpen));
        }

        button.addEventListener('click', function() {
            setOpen(button.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('click', function(event) {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                setOpen(false);
                button.focus();
            }
        });
    })();
    </script>
</body>

</html>
