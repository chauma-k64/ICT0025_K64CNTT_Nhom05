<?php
// 1. Nạp kết nối PDO và kiểm tra quyền
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. Xử lý Khôi phục hoặc Xóa vĩnh viễn qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_vung_trong'], $_POST['hanh_dong'])) {
    $id_vung_trong = (int)$_POST['id_vung_trong'];
    $hanh_dong     = $_POST['hanh_dong'];

    if ($hanh_dong === 'khoi_phuc') {
        $sql  = "UPDATE vung_trong SET trang_thai = 1 WHERE id_vung_trong = :id_vung_trong";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_vung_trong' => $id_vung_trong]);
        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'KHOI_PHUC', 'vung_trong', (string)$id_vung_trong, 'Khôi phục vùng trồng từ thùng rác');
        }
    } elseif ($hanh_dong === 'xoa_vinh_vien') {
        try {
            // CHỐT CHẶN AN TOÀN: Chỉ cho phép xóa cứng bản ghi đang nằm trong thùng rác (trang_thai = 0)
            $sql  = "DELETE FROM vung_trong WHERE id_vung_trong = :id_vung_trong AND trang_thai = 0";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id_vung_trong' => $id_vung_trong]);
            if ($stmt->rowCount() > 0) {
                ghi_log($pdo, 'XOA_VINH_VIEN', 'vung_trong', (string)$id_vung_trong, 'Xóa vĩnh viễn vùng trồng');
            }
        } catch (PDOException $e) {
            // Bắt lỗi khóa ngoại nếu vùng trồng đã có hộ kinh doanh trực thuộc
            echo "<div class='trash-delete-error'>";
            echo "<h3>Không thể xóa vĩnh viễn:</h3>";
            echo "<p class='trash-delete-error-message'>" . htmlspecialchars("Vùng trồng này đang có hộ kinh doanh trực thuộc nên không thể xóa cứng khỏi cơ sở dữ liệu.", ENT_QUOTES, 'UTF-8') . "</p>";
            echo "<a class='trash-delete-error-link' href='thung_rac.php'>← Quay lại thùng rác</a>";
            echo "</div>";
            exit;
        }
    }

    header('Location: thung_rac.php');
    exit;
}

// 3. Truy vấn danh sách vùng trồng đã xóa mềm (trang_thai = 0)
$sql  = "SELECT id_vung_trong, ma_vung_trong, ten_vung_trong, ban, xa, tinh, mo_ta
         FROM vung_trong
         WHERE trang_thai = 0
         ORDER BY id_vung_trong DESC";
$stmt = $pdo->query($sql);
$ds_thung_rac = $stmt->fetchAll();
$stt = 1;

$page_title  = 'Thùng rác - Vùng trồng nông sản';
$active_menu = 'thung_rac';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Thùng rác - Vùng trồng đã xóa</h2>
    <a href="index.php" class="btn btn-secondary">← Quay lại danh sách chính</a>
</div>

<?php if (count($ds_thung_rac) === 0): ?>
<div class="empty">Thùng rác hiện đang trống.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th class="trash-row-number">STT</th>
                <th>Mã vùng trồng</th>
                <th>Tên vùng trồng</th>
                <th>Bản / Tiểu khu</th>
                <th>Xã / Phường</th>
                <th>Tỉnh</th>
                <th>Mô tả</th>
                <th class="action-column trash-action-column">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ds_thung_rac as $row): ?>
            <tr>
                <td><?= $stt++ ?></td>
                <td><?= htmlspecialchars((string)$row['ma_vung_trong'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['ten_vung_trong'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['ban'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['xa'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['tinh'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['mo_ta'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="action-cell">
                    <form method="POST" action="thung_rac.php" class="trash-action-form"
                        data-confirm="Khôi phục vùng trồng này về danh sách chính?"
                        data-confirm-title="Xác nhận khôi phục vùng trồng" data-confirm-button="Khôi phục"
                        data-confirm-tone="success">
                        <input type="hidden" name="id_vung_trong"
                            value="<?= htmlspecialchars((string)$row['id_vung_trong'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="hanh_dong" value="khoi_phuc">
                        <button type="submit" class="link-restore">Khôi
                            phục</button>
                    </form>

                    <form method="POST" action="thung_rac.php" class="trash-action-form"
                        data-confirm="Cảnh báo: dữ liệu sẽ bị xóa vĩnh viễn khỏi cơ sở dữ liệu. Bạn chắc chắn chứ?"
                        data-confirm-title="Xác nhận xóa vĩnh viễn" data-confirm-button="Xóa vĩnh viễn">
                        <input type="hidden" name="id_vung_trong"
                            value="<?= htmlspecialchars((string)$row['id_vung_trong'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="hanh_dong" value="xoa_vinh_vien">
                        <button type="submit" class="link-permanent">Xóa
                            vĩnh viễn</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
