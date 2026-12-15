<?php
// 1. Nạp kết nối PDO và kiểm tra quyền
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

// 2. Xử lý hành động Khôi phục hoặc Xóa vĩnh viễn qua POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_dau_moi'], $_POST['hanh_dong'])) {
    $id_dau_moi = (int)$_POST['id_dau_moi'];
    $hanh_dong  = $_POST['hanh_dong'];

    if ($hanh_dong === 'khoi_phuc') {
        // Khôi phục bản ghi về danh sách chính (trang_thai = 1)
        $sql  = "UPDATE dau_moi SET trang_thai = 1 WHERE id_dau_moi = :id_dau_moi";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_dau_moi' => $id_dau_moi]);
        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'KHOI_PHUC', 'dau_moi', (string)$id_dau_moi, 'Khôi phục đầu mối từ thùng rác');
        }
    } elseif ($hanh_dong === 'xoa_vinh_vien') {
        // CHỐT CHẶN AN TOÀN: Chỉ cho phép xóa cứng bản ghi đang nằm trong thùng rác (trang_thai = 0)
        $sql  = "DELETE FROM dau_moi WHERE id_dau_moi = :id_dau_moi AND trang_thai = 0";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_dau_moi' => $id_dau_moi]);
        if ($stmt->rowCount() > 0) {
            ghi_log($pdo, 'XOA_VINH_VIEN', 'dau_moi', (string)$id_dau_moi, 'Xóa vĩnh viễn đầu mối');
        }
    }

    header('Location: thung_rac.php');
    exit;
}

// 3. Truy vấn danh sách đầu mối đã xóa mềm (trang_thai = 0)
$sql = "SELECT dm.*, sp.ten_san_pham
        FROM dau_moi dm
        LEFT JOIN san_pham sp ON dm.id_san_pham = sp.id_san_pham
        WHERE dm.trang_thai = 0
        ORDER BY dm.id_dau_moi DESC";
$stmt = $pdo->query($sql);
$ds_thung_rac = $stmt->fetchAll();
$stt = 1;

$page_title  = 'Thùng rác - Đầu mối Thu mua & Xuất bán';
$active_menu = 'thung_rac';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Thùng rác - Đầu mối đã xóa</h2>
    <a href="index.php" class="btn btn-secondary">← Quay lại danh sách chính</a>
</div>

<?php if (count($ds_thung_rac) === 0): ?>
<div class="empty">Thùng rác hiện đang trống.</div>
<?php else: ?>
<div class="card-panel table-scroll-panel">
    <table>
        <thead>
            <tr>
                <th data-css="u-width-50px-ae1f13">STT</th>
                <th>Mã đầu mối</th>
                <th>Tên đầu mối</th>
                <th data-css="u-width-105px-620196">Loại</th>
                <th>Người liên hệ</th>
                <th data-css="u-width-115px-ba3a98">Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Sản phẩm quan tâm</th>
                <th>Ghi chú</th>
                <th class="action-column" data-css="u-width-185px-845ce5">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ds_thung_rac as $row): ?>
            <tr>
                <td><?= $stt++ ?></td>
                <td><?= htmlspecialchars((string)$row['ma_dau_moi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['ten_dau_moi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $row['loai_dau_moi'] === 'THU_MUA' ? 'Thu mua' : 'Xuất bán' ?></td>
                <td><?= htmlspecialchars($row['nguoi_lien_he'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['so_dien_thoai'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['dia_chi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?= $row['id_san_pham'] !== null
                                ? htmlspecialchars($row['ten_san_pham'] ?? ('Mã #' . $row['id_san_pham']), ENT_QUOTES, 'UTF-8')
                                : 'Chưa gắn' ?>
                </td>
                <td><?= htmlspecialchars((string)$row['ghi_chu'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="action-cell">
                    <!-- Nút Khôi phục -->
                    <form method="POST" action="thung_rac.php" data-css="u-display-inline-5f8f4a"
                        data-confirm="Khôi phục đầu mối này về danh sách chính?"
                        data-confirm-title="Xác nhận khôi phục đầu mối" data-confirm-button="Khôi phục"
                        data-confirm-tone="success">
                        <input type="hidden" name="id_dau_moi"
                            value="<?= htmlspecialchars((string)$row['id_dau_moi'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="hanh_dong" value="khoi_phuc">
                        <button type="submit" class="link-restore">Khôi
                            phục</button>
                    </form>

                    <!-- Nút Xóa vĩnh viễn -->
                    <form method="POST" action="thung_rac.php" data-css="u-display-inline-5f8f4a"
                        data-confirm="Cảnh báo: dữ liệu sẽ bị xóa vĩnh viễn khỏi cơ sở dữ liệu. Bạn chắc chắn chứ?"
                        data-confirm-title="Xác nhận xóa vĩnh viễn" data-confirm-button="Xóa vĩnh viễn">
                        <input type="hidden" name="id_dau_moi"
                            value="<?= htmlspecialchars((string)$row['id_dau_moi'], ENT_QUOTES, 'UTF-8') ?>">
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