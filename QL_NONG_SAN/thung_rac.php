<?php
declare(strict_types=1);

require_once __DIR__ . '/config/connect.php';
require_once __DIR__ . '/config/auth.php';

// 1. Chốt chặn bảo mật: Chỉ cho phép Admin hoặc Nhân viên truy cập
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. Truy vấn 4 chỉ số thống kê tổng quan
$tong_san_pham   = (int)$pdo->query("SELECT COUNT(*) FROM san_pham WHERE trang_thai = 0")->fetchColumn();
$tong_vung_trong = (int)$pdo->query("SELECT COUNT(*) FROM vung_trong WHERE trang_thai = 0")->fetchColumn();
$tong_ho_kd      = (int)$pdo->query("SELECT COUNT(*) FROM ho_kinh_doanh WHERE trang_thai = 0")->fetchColumn();
$tong_dau_moi    = (int)$pdo->query("SELECT COUNT(*) FROM dau_moi WHERE trang_thai = 0")->fetchColumn();
$tong_thung_rac   = $tong_san_pham + $tong_vung_trong + $tong_ho_kd + $tong_dau_moi;
// 3. Khai báo tiêu đề trang & mục menu đang chọn trước khi nhúng header
$page_title  = 'Thùng rác hệ thống';
$active_menu = 'thung_rac';

require_once __DIR__ . '/includes/admin_header.php';
?>
<div class="stats-grid">
    <div class="stat-card bg-green">
        <div class="stat-body">
            <div class="stat-num"><?= htmlspecialchars((string)$tong_san_pham, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Sản phẩm nông sản</div>
        </div>
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/san_pham/thung_rac.php"
            class="stat-footer">Xem chi tiết →</a>
    </div>
    <div class="stat-card bg-teal">
        <div class="stat-body">
            <div class="stat-num"><?= htmlspecialchars((string)$tong_vung_trong, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Vùng trồng chuyên canh</div>
        </div>
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/vung_trong/thung_rac.php"
            class="stat-footer">Xem chi tiết →</a>
    </div>
    <div class="stat-card bg-amber">
        <div class="stat-body">
            <div class="stat-num"><?= htmlspecialchars((string)$tong_ho_kd, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Hộ tham gia sản xuất kinh doanh</div>
        </div>
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/ho_kinh_doanh/thung_rac.php"
            class="stat-footer">Xem chi tiết →</a>
    </div>
    <div class="stat-card bg-blue">
        <div class="stat-body">
            <div class="stat-num"><?= htmlspecialchars((string)$tong_dau_moi, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Đầu mối thu mua &amp; tiêu thụ</div>
        </div>
        <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/modules/dau_moi/thung_rac.php"
            class="stat-footer">Xem chi tiết →</a>
    </div>
</div>

<div class="card-panel">
    <h3 data-css="u-margin-bottom-8px-b30e2c">Hướng dẫn thao tác nhanh</h3>
    <p data-css="u-color-475569-font-size-14px-line-height-1-6-ec67f0">
        Chọn một danh mục nghiệp vụ ở thanh điều hướng bên trái hoặc bấm <strong>Xem chi tiết</strong> trên từng thẻ
        thống kê để quản lý dữ liệu của <strong><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></strong>.
    </p>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>