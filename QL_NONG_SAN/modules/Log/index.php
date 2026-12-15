<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin']);

$page_title = 'Nhật ký hệ thống';
$active_menu = 'log';
$per_page = 25;
$page = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
$keyword = trim((string)($_GET['q'] ?? ''));
$action = trim((string)($_GET['action'] ?? ''));
$table = trim((string)($_GET['table'] ?? ''));
$date_from = trim((string)($_GET['from'] ?? ''));
$date_to = trim((string)($_GET['to'] ?? ''));
$actions = ['DANG_NHAP', 'DANG_XUAT', 'THEM_MOI', 'CAP_NHAT', 'XOA_MEM', 'KHOI_PHUC', 'XOA_VINH_VIEN'];
$tables = [
    'tai_khoan', 'san_pham', 'vung_trong', 'ho_kinh_doanh', 'gia_nong_san',
    'dau_moi', 'san_pham_vung_trong', 'phieu_thu_mua', 'phieu_cung_ung',
    'don_hang_dau_moi', 'don_hang_tu_do',
];
$errors = [];
$is_valid_date = static function (string $value): bool {
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    $date_errors = DateTime::getLastErrors();

    return $date !== false
        && ($date_errors === false || ($date_errors['warning_count'] === 0 && $date_errors['error_count'] === 0))
        && $date->format('Y-m-d') === $value;
};

if ($date_from !== '' && !$is_valid_date($date_from)) {
    $errors[] = 'Ngày bắt đầu không hợp lệ.';
}
if ($date_to !== '' && !$is_valid_date($date_to)) {
    $errors[] = 'Ngày kết thúc không hợp lệ.';
}
if ($date_from !== '' && $date_to !== '' && $date_from > $date_to) {
    $errors[] = 'Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.';
}
if ($action !== '' && !in_array($action, $actions, true)) {
    $errors[] = 'Loại thao tác không hợp lệ.';
}
if ($table !== '' && !in_array($table, $tables, true)) {
    $errors[] = 'Bảng tác động không hợp lệ.';
}

$conditions = [];
$params = [];
if ($keyword !== '') {
    $conditions[] = '(ten_nguoi_thuc_hien LIKE :keyword_user OR hanh_dong LIKE :keyword_action OR bang_tac_dong LIKE :keyword_table OR ma_doi_tuong LIKE :keyword_object OR noi_dung LIKE :keyword_content OR dia_chi_ip LIKE :keyword_ip)';
    $search = '%' . $keyword . '%';
    $params[':keyword_user'] = $search;
    $params[':keyword_action'] = $search;
    $params[':keyword_table'] = $search;
    $params[':keyword_object'] = $search;
    $params[':keyword_content'] = $search;
    $params[':keyword_ip'] = $search;
}
if ($action !== '' && in_array($action, $actions, true)) {
    $conditions[] = 'hanh_dong = :action';
    $params[':action'] = $action;
}
if ($table !== '' && in_array($table, $tables, true)) {
    $conditions[] = 'bang_tac_dong = :table';
    $params[':table'] = $table;
}
if ($date_from !== '' && $is_valid_date($date_from)) {
    $conditions[] = 'thoi_gian >= :date_from';
    $params[':date_from'] = $date_from . ' 00:00:00';
}
if ($date_to !== '' && $is_valid_date($date_to)) {
    $conditions[] = 'thoi_gian <= :date_to';
    $params[':date_to'] = $date_to . ' 23:59:59';
}

$where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
$count_stmt = $pdo->prepare('SELECT COUNT(*) FROM nhat_ky_he_thong' . $where);
$count_stmt->execute($params);
$total = (int)$count_stmt->fetchColumn();
$total_pages = max(1, (int)ceil($total / $per_page));
$page = min($page, $total_pages);
$offset = ($page - 1) * $per_page;
$logs_stmt = $pdo->prepare(
    'SELECT thoi_gian, ten_nguoi_thuc_hien, hanh_dong, bang_tac_dong, ma_doi_tuong, noi_dung, dia_chi_ip
     FROM nhat_ky_he_thong' . $where . '
     ORDER BY thoi_gian DESC, id_log DESC
     LIMIT :limit OFFSET :offset'
);
foreach ($params as $name => $value) {
    $logs_stmt->bindValue($name, $value);
}
$logs_stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$logs_stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$logs_stmt->execute();
$logs = $logs_stmt->fetchAll();

$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$action_labels = [
    'DANG_NHAP' => 'Đăng nhập',
    'DANG_XUAT' => 'Đăng xuất',
    'THEM_MOI' => 'Thêm mới',
    'CAP_NHAT' => 'Cập nhật',
    'XOA_MEM' => 'Xóa mềm',
    'KHOI_PHUC' => 'Khôi phục',
    'XOA_VINH_VIEN' => 'Xóa vĩnh viễn',
];
$query_params = $_GET;
unset($query_params['page']);
$page_url = static function (int $number) use ($query_params): string {
    return '?' . http_build_query($query_params + ['page' => $number]);
};

require_once __DIR__ . '/../../includes/admin_header.php';
?>
<div class="page-header">
    <h2>Nhật ký hệ thống</h2>
    <span class="status-pill">Tổng <?= $total ?> lượt ghi nhận</span>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error"><?= $escape(implode(' ', $errors)) ?></div>
<?php endif; ?>

<div class="card-panel">
    <form class="filter-bar" method="get">
        <div class="form-group">
            <label for="q">Tìm kiếm</label>
            <input id="q" name="q" type="search" value="<?= $escape($keyword) ?>" placeholder="Người dùng, nội dung, IP...">
        </div>
        <div class="form-group">
            <label for="action">Thao tác</label>
            <select id="action" name="action">
                <option value="">Tất cả thao tác</option>
                <?php foreach ($actions as $item): ?>
                    <option value="<?= $escape($item) ?>" <?= $action === $item ? 'selected' : '' ?>>
                        <?= $escape($action_labels[$item]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="table">Bảng dữ liệu</label>
            <select id="table" name="table">
                <option value="">Tất cả bảng</option>
                <?php foreach ($tables as $item): ?>
                    <option value="<?= $escape($item) ?>" <?= $table === $item ? 'selected' : '' ?>>
                        <?= $escape($item) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="from">Từ ngày</label>
            <input id="from" name="from" type="date" value="<?= $escape($date_from) ?>">
        </div>
        <div class="form-group">
            <label for="to">Đến ngày</label>
            <input id="to" name="to" type="date" value="<?= $escape($date_to) ?>">
        </div>
        <button class="btn btn-primary" type="submit">Lọc</button>
        <a class="btn btn-secondary" href="index.php">Xóa lọc</a>
    </form>

    <?php if (!$logs): ?>
        <div class="empty">Không tìm thấy nhật ký phù hợp.</div>
    <?php else: ?>
        <div class="admin-table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Người thực hiện</th>
                    <th>Thao tác</th>
                    <th>Bảng</th>
                    <th>Mã đối tượng</th>
                    <th>Nội dung</th>
                    <th>Địa chỉ IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= $escape($log['thoi_gian']) ?></td>
                        <td><?= $escape($log['ten_nguoi_thuc_hien']) ?></td>
                        <td><span class="status-pill"><?= $escape($action_labels[$log['hanh_dong']] ?? $log['hanh_dong']) ?></span></td>
                        <td><?= $escape($log['bang_tac_dong']) ?></td>
                        <td><?= $escape($log['ma_doi_tuong'] ?? '-') ?></td>
                        <td><?= nl2br($escape($log['noi_dung'])) ?></td>
                        <td><?= $escape($log['dia_chi_ip'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <div class="filter-bar" data-css="u-justify-content-space-between-margin-16px-0-0-fd1617">
            <span>Trang <?= $page ?> / <?= $total_pages ?></span>
            <div>
                <?php if ($page > 1): ?>
                    <a class="btn btn-secondary" href="<?= $escape($page_url($page - 1)) ?>">Trước</a>
                <?php endif; ?>
                <?php if ($page < $total_pages): ?>
                    <a class="btn btn-primary" href="<?= $escape($page_url($page + 1)) ?>">Sau</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
