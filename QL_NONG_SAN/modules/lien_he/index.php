<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    yeu_cau_csrf_token();
    $id_lien_he = filter_var($_POST['id_lien_he'] ?? '', FILTER_VALIDATE_INT);

    if ($id_lien_he === false || $id_lien_he <= 0) {
        http_response_code(400);
        exit('Mã yêu cầu tư vấn không hợp lệ.');
    }

    try {
        $delete = $pdo->prepare('DELETE FROM lien_he_tu_van WHERE id_lien_he = :id');
        $delete->execute([':id' => $id_lien_he]);

        if ($delete->rowCount() > 0) {
            ghi_log(
                $pdo,
                'XOA_VINH_VIEN',
                'lien_he_tu_van',
                (string)$id_lien_he,
                'Xóa yêu cầu tư vấn sau khi đã liên hệ khách hàng'
            );
            header('Location: index.php?status=deleted', true, 303);
        } else {
            header('Location: index.php?status=not_found', true, 303);
        }
        exit;
    } catch (PDOException $e) {
        error_log('Không thể xóa yêu cầu tư vấn: ' . $e->getMessage());
        http_response_code(500);
        exit('Không thể xóa yêu cầu tư vấn. Vui lòng thử lại.');
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Phương thức không hợp lệ.');
}

$csrf_token = tao_csrf_token();
$stmt = $pdo->query(
    'SELECT id_lien_he, ho_ten, so_dien_thoai, noi_dung, thoi_gian
     FROM lien_he_tu_van
     ORDER BY thoi_gian DESC, id_lien_he DESC'
);
$ds_lien_he = $stmt->fetchAll();

$page_title = 'Yêu cầu tư vấn';
$active_menu = 'lien_he';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Yêu cầu tư vấn từ khách hàng (<?= count($ds_lien_he) ?>)</h2>
</div>

<?php if (($_GET['status'] ?? '') === 'deleted'): ?>
<div class="alert alert-success" role="status">Đã xóa yêu cầu tư vấn.</div>
<?php elseif (($_GET['status'] ?? '') === 'not_found'): ?>
<div class="alert alert-error" role="alert">Yêu cầu này không còn tồn tại.</div>
<?php endif; ?>

<?php if ($ds_lien_he === []): ?>
<div class="empty">Chưa có yêu cầu tư vấn nào.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th>Thời gian</th>
                <th>Họ và tên</th>
                <th>Số điện thoại</th>
                <th>Nội dung lời nhắn</th>
                <th class="action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ds_lien_he as $row): ?>
            <tr>
                <td><?= htmlspecialchars((string)$row['thoi_gian'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['ho_ten'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="tel:<?= htmlspecialchars($row['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($row['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </td>
                <td data-css="u-white-space-pre-wrap-min-width-240px-efa81d"><?= htmlspecialchars($row['noi_dung'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="action-cell">
                    <form
                        class="action-form"
                        method="post"
                        action="index.php"
                        data-confirm="Đã tư vấn xong và muốn xóa yêu cầu này vĩnh viễn?"
                        data-confirm-title="Xác nhận xóa yêu cầu tư vấn"
                        data-confirm-button="Đã tư vấn - xóa">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id_lien_he" value="<?= (int)$row['id_lien_he'] ?>">
                        <button type="submit" class="link-delete">Đã tư vấn - xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
