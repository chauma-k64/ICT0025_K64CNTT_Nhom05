<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_ho = (int)($_POST['id_ho'] ?? 0);
    $hanh_dong = $_POST['hanh_dong'] ?? '';

    if ($id_ho > 0 && $hanh_dong === 'khoi_phuc') {
        $stmt = $pdo->prepare(
            'UPDATE ho_kinh_doanh
             SET trang_thai = 1
             WHERE id_ho = :id'
        );
        $stmt->execute([':id' => $id_ho]);

        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'KHOI_PHUC', 'ho_kinh_doanh', (string)$id_ho, 'Khôi phục hộ kinh doanh');
        }
    } elseif ($id_ho > 0 && $hanh_dong === 'xoa_vinh_vien') {
        $stmt = $pdo->prepare(
            'DELETE FROM ho_kinh_doanh
             WHERE id_ho = :id AND trang_thai = 0'
        );
        $stmt->execute([':id' => $id_ho]);

        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'XOA_VINH_VIEN', 'ho_kinh_doanh', (string)$id_ho, 'Xóa vĩnh viễn hộ kinh doanh');
        }
    }

    header('Location: thung_rac.php');
    exit;
}

$ho_list = $pdo->query(
    'SELECT h.*, v.ten_vung_trong
     FROM ho_kinh_doanh h
     JOIN vung_trong v ON v.id_vung_trong = h.id_vung_trong
     WHERE h.trang_thai = 0
     ORDER BY h.id_ho DESC'
)->fetchAll();

$e = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$page_title = 'Thùng rác - Hộ kinh doanh';
$active_menu = 'ho_kinh_doanh';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Thùng rác - Hộ kinh doanh</h2>
    <a class="btn btn-secondary" href="index.php">← Quay lại</a>
</div>

<?php if (empty($ho_list)): ?>
    <div class="empty">Thùng rác trống.</div>
<?php else: ?>
    <div class="card-panel table-scroll-panel">
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã hộ</th>
                    <th>Tên hộ</th>
                    <th>Chủ hộ</th>
                    <th>Vùng trồng</th>
                    <th class="action-column" data-css="u-width-220px-69e683">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ho_list as $index => $ho): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $e($ho['ma_ho']) ?></td>
                        <td><?= $e($ho['ten_ho']) ?></td>
                        <td><?= $e($ho['ten_chu_ho']) ?></td>
                        <td><?= $e($ho['ten_vung_trong']) ?></td>
                        <td class="action-cell">
                            <form class="action-form" method="post"
                                data-confirm="Khôi phục hộ kinh doanh này về danh sách chính?"
                                data-confirm-title="Xác nhận khôi phục hộ kinh doanh"
                                data-confirm-button="Khôi phục" data-confirm-tone="success">
                                <input type="hidden" name="id_ho" value="<?= (int)$ho['id_ho'] ?>">
                                <input type="hidden" name="hanh_dong" value="khoi_phuc">
                                <button type="submit" class="link-restore">Khôi phục</button>
                            </form>
                            <form class="action-form" method="post"
                                data-confirm="Dữ liệu sẽ bị xóa vĩnh viễn khỏi cơ sở dữ liệu. Bạn chắc chắn chứ?"
                                data-confirm-title="Xác nhận xóa vĩnh viễn"
                                data-confirm-button="Xóa vĩnh viễn">
                                <input type="hidden" name="id_ho" value="<?= (int)$ho['id_ho'] ?>">
                                <input type="hidden" name="hanh_dong" value="xoa_vinh_vien">
                                <button type="submit" class="link-permanent">Xóa vĩnh viễn</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
