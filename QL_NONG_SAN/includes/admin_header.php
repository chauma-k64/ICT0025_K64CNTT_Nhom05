<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/auth.php';

$page_title  = $page_title  ?? 'Quản trị Hệ thống Nông sản';
$active_menu = $active_menu ?? 'tong_quan';

$rac_san_pham   = (int)$pdo->query("SELECT COUNT(*) FROM san_pham WHERE trang_thai = 0")->fetchColumn();
$rac_vung_trong = (int)$pdo->query("SELECT COUNT(*) FROM vung_trong WHERE trang_thai = 0")->fetchColumn();
$rac_ho_kd      = (int)$pdo->query("SELECT COUNT(*) FROM ho_kinh_doanh WHERE trang_thai = 0")->fetchColumn();
$rac_dau_moi    = (int)$pdo->query("SELECT COUNT(*) FROM dau_moi WHERE trang_thai = 0")->fetchColumn();
$tong_thung_rac = $rac_san_pham + $rac_vung_trong + $rac_ho_kd + $rac_dau_moi;
$so_yeu_cau_tu_van = (int)$pdo->query("SELECT COUNT(*) FROM lien_he_tu_van")->fetchColumn();
$avatar_path = $_SESSION['user']['anh_dai_dien'] ?? null;
$is_valid_avatar_path = static function ($path): bool {
    return is_string($path)
        && (preg_match('#^uploads/avatars/[a-f0-9]{32}\.(?:jpg|png|webp)$#D', $path) === 1
            || $path === 'uploads/avatars/avatar.jpg');
};
$avatar_file = static function (string $path): string {
    return dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
};
if (!$is_valid_avatar_path($avatar_path) || !is_file($avatar_file((string)$avatar_path))) {
    $avatar_stmt = $pdo->prepare('SELECT anh_dai_dien FROM tai_khoan WHERE id_tai_khoan = :id AND trang_thai = 1');
    $avatar_stmt->execute([':id' => (int)($_SESSION['user']['id_tai_khoan'] ?? 0)]);
    $avatar_path = $avatar_stmt->fetchColumn();
    $_SESSION['user']['anh_dai_dien'] = $avatar_path;
}
if (!$is_valid_avatar_path($avatar_path) || !is_file($avatar_file((string)$avatar_path))) {
    $avatar_path = null;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?> -
        <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/admin.css?v=<?= (int)filemtime(__DIR__ . '/../assets/css/admin.css') ?>">
    <?php if (isset($page_stylesheet) && is_string($page_stylesheet) && preg_match('#^[a-z0-9/-]+\.css$#', $page_stylesheet) === 1 && is_file(__DIR__ . '/../assets/css/' . $page_stylesheet)): ?>
    <link rel="stylesheet"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/<?= htmlspecialchars($page_stylesheet, ENT_QUOTES, 'UTF-8') ?>?v=<?= (int)filemtime(__DIR__ . '/../assets/css/' . $page_stylesheet) ?>">
    <?php endif; ?>
    <link rel="stylesheet"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/../assets/css/utilities.css') ?>">
</head>

<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand">
                <img src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png"
                    alt="Logo Hợp tác xã Nhóm 5">
                <div class="brand-text">
                    <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
            <small class="sidebar-caption">Hệ thống quản lý nông sản địa phương</small>
        </div>
        <nav class="menu">
            <div class="menu-group">Điều hành</div>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/admin.php"
                class="<?= $active_menu === 'tong_quan' ? 'active' : '' ?>">Tổng quan</a>

            <div class="menu-group">Nghiệp vụ nông sản</div>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/san_pham/index.php"
                class="<?= $active_menu === 'san_pham' ? 'active' : '' ?>">Sản phẩm nông sản</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/vung_trong/index.php"
                class="<?= $active_menu === 'vung_trong' ? 'active' : '' ?>">Vùng trồng</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/ho_kinh_doanh/index.php"
                class="<?= $active_menu === 'ho_kinh_doanh' ? 'active' : '' ?>">Hộ kinh doanh</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/gia_nong_san/index.php"
                class="<?= $active_menu === 'gia_nong_san' ? 'active' : '' ?>">Giá nông sản tham khảo</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/dau_moi/index.php"
                class="<?= $active_menu === 'dau_moi' ? 'active' : '' ?>">Đầu mối</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/lien_he/index.php"
                class="<?= $active_menu === 'lien_he' ? 'active' : '' ?>">
                <span>Yêu cầu tư vấn từ khách hàng</span>
                <?php if ($so_yeu_cau_tu_van > 0): ?>
                <span
                    class="badge-count"><?= htmlspecialchars((string)$so_yeu_cau_tu_van, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/san_pham_vung_trong/index.php"
                class="<?= $active_menu === 'san_pham_vung_trong' ? 'active' : '' ?>">Sản phẩm vùng trồng</a>

            <div class="menu-group">Giao dịch &amp; công nợ</div>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/don_hang_dau_moi/index.php"
                class="<?= $active_menu === 'don_hang_dau_moi' ? 'active' : '' ?>">Đơn hàng đầu mối</a>

            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/don_hang_tu_do/index.php"
                class="<?= $active_menu === 'don_hang_tu_do' ? 'active' : '' ?>">Đơn hàng tự do</a>


            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/thung_rac.php"
                class="<?= $active_menu === 'thung_rac' ? 'active' : '' ?>">
                Thùng rác
            </a>

            <?php if (co_quyen(['Admin'])): ?>
            <div class="menu-group">Hệ thống (Admin)</div>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/tai_khoan/index.php"
                class="<?= $active_menu === 'tai_khoan' ? 'active' : '' ?>">Quản lý tài khoản</a>
            <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/Log/index.php"
                class="<?= $active_menu === 'log' ? 'active' : '' ?>">Nhật ký hệ thống</a>
            <?php endif; ?>
        </nav>

    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-breadcrumb">
                Quản trị / <strong><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
            <div class="topbar-actions">
                <span class="topbar-greeting">
                    Xin chào,
                    <strong><?= htmlspecialchars($_SESSION['user']['ho_ten'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= htmlspecialchars($_SESSION['user']['vai_tro'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
                </span>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/profile/index.php"
                    class="topbar-profile">
                    <?php if ($avatar_path !== null): ?>
                    <img width="28" height="28"
                        src="<?= htmlspecialchars(BASE_URL . '/' . $avatar_path, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Ảnh đại diện" class="topbar-avatar">
                    <?php endif; ?>
                    Hồ sơ cá nhân
                </a>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/index.php"
                    class="topbar-link topbar-link-guest">Xem trang khách</a>
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/logout.php"
                    class="topbar-link topbar-link-logout">Đăng xuất</a>
            </div>
        </header>

        <main class="content">
