<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../config/auth.php';

$sdt_mua_hang = $sdt_mua_hang ?? '0842892085';
$page_title = $page_title ?? '';
if (!isset($ds_vung)) {
    $ds_vung = $pdo->query('SELECT * FROM vung_trong WHERE trang_thai = 1 ORDER BY ten_vung_trong ASC')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $page_title !== '' ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . ' - ' : '' ?><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
        - Nông sản sạch Sơn La</title>
    <link rel="icon" type="image/png"
        href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/images/logo_nhom05.png">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/site.css?v=<?= (int)filemtime(__DIR__ . '/../assets/css/site.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/css/utilities.css?v=<?= (int)filemtime(__DIR__ . '/../assets/css/utilities.css') ?>">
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
                <button type="button" class="btn-cat" aria-expanded="false" aria-controls="menu-vung-trong"
                    aria-haspopup="true">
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
                <input type="text" name="q" placeholder="Tìm sản phẩm nông sản HTX...">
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
                <a href="san_pham.php" data-nav="products">Sản phẩm nông sản</a>
                <a href="gioi_thieu.php" data-nav="introduction">Giới thiệu</a>
                <a href="lien_he.php" data-nav="contact">Liên hệ</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="home-page">
