<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$trang_thai_tt = (string)($_GET['trang_thai_tt'] ?? '');
$tien_do = (string)($_GET['tien_do'] ?? '');
$tu_khoa = trim((string)($_GET['q'] ?? ''));
$where = [];
$params = [];

$where[] = 'dh.trang_thai = 1';
if (in_array($trang_thai_tt, ['CHUA_THANH_TOAN', 'THANH_TOAN_MOT_PHAN', 'DA_THANH_TOAN'], true)) {
    $where[] = 'dh.trang_thai_tt = :trang_thai_tt';
    $params[':trang_thai_tt'] = $trang_thai_tt;
}
if (in_array($tien_do, ['CHO_XAC_NHAN', 'DANG_GIAO_NHAN', 'HOAN_THANH', 'DA_HUY'], true)) {
    $where[] = 'dh.tien_do = :tien_do';
    $params[':tien_do'] = $tien_do;
}
if ($tu_khoa !== '') {
    $where[] = '(dh.ma_don LIKE :q_code OR dh.ten_khach_hang LIKE :q_name OR dh.so_dien_thoai LIKE :q_phone OR sp.ten_san_pham LIKE :q_product)';
    $keyword = '%' . $tu_khoa . '%';
    $params[':q_code'] = $keyword;
    $params[':q_name'] = $keyword;
    $params[':q_phone'] = $keyword;
    $params[':q_product'] = $keyword;
}

$sql = 'SELECT dh.*, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh
        FROM don_hang_tu_do dh
        JOIN san_pham sp ON sp.id_san_pham = dh.id_san_pham';
if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY dh.ngay_dat DESC, dh.id_don_hang_tu_do DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds_don_hang = $stmt->fetchAll();

$page_title = 'Đơn hàng tự do';
$active_menu = 'don_hang_tu_do';
$flash = chung_tu_lay_flash();
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Đơn hàng tự do</h2>
    <div>
        <a class="btn btn-secondary" href="lich_su.php">Lịch sử đơn hàng</a>
        <a class="btn btn-primary" href="form.php">+ Tạo đơn hàng</a>
    </div>
</div>
<?php if ($flash !== null): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= chung_tu_esc($flash['message']) ?>
    </div>
<?php endif; ?>
<div class="alert alert-success">
    Dùng cho đơn bán trực tiếp cho khách lẻ; không cần tạo khách hàng trong danh mục đầu mối.
    Mỗi đơn ghi nhận một sản phẩm.
</div>
<form class="filter-bar" method="get">
    <div class="form-group">
        <label for="q">Tìm mã đơn, khách hàng, số điện thoại hoặc sản phẩm</label>
        <input id="q" name="q" value="<?= chung_tu_esc($tu_khoa) ?>" placeholder="Nhập từ khóa">
    </div>
    <div class="form-group">
        <label for="tien_do">Tiến độ</label>
        <select id="tien_do" name="tien_do">
            <option value="">Tất cả</option>
            <option value="CHO_XAC_NHAN" <?= $tien_do === 'CHO_XAC_NHAN' ? 'selected' : '' ?>>Chờ xác nhận</option>
            <option value="DANG_GIAO_NHAN" <?= $tien_do === 'DANG_GIAO_NHAN' ? 'selected' : '' ?>>Đang giao/nhận</option>
            <option value="HOAN_THANH" <?= $tien_do === 'HOAN_THANH' ? 'selected' : '' ?>>Hoàn thành</option>
            <option value="DA_HUY" <?= $tien_do === 'DA_HUY' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
    </div>
    <div class="form-group">
        <label for="trang_thai_tt">Thanh toán</label>
        <select id="trang_thai_tt" name="trang_thai_tt">
            <option value="">Tất cả</option>
            <option value="CHUA_THANH_TOAN" <?= $trang_thai_tt === 'CHUA_THANH_TOAN' ? 'selected' : '' ?>>Chưa thanh toán</option>
            <option value="THANH_TOAN_MOT_PHAN" <?= $trang_thai_tt === 'THANH_TOAN_MOT_PHAN' ? 'selected' : '' ?>>Thanh toán một phần</option>
            <option value="DA_THANH_TOAN" <?= $trang_thai_tt === 'DA_THANH_TOAN' ? 'selected' : '' ?>>Đã thanh toán</option>
        </select>
    </div>
    <button class="btn btn-secondary" type="submit">Lọc</button>
</form>

<?php if ($ds_don_hang === []): ?>
    <div class="empty">Không tìm thấy đơn hàng phù hợp.</div>
<?php else: ?>
    <div class="card-panel table-scroll-panel">
        <table class="order-table">
            <thead>
                <tr>
                    <th>Mã đơn</th><th>Ngày đặt</th><th>Ngày giao/nhận dự kiến</th>
                    <th>Khách hàng</th><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th>
                    <th>Thành tiền</th><th>Đã thanh toán</th><th>Còn lại</th>
                    <th>Thanh toán</th><th>Tiến độ</th><th>Ghi chú</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ds_don_hang as $row): ?>
                <?php
                    $con_no = max(0, (float)$row['thanh_tien'] - (float)$row['da_thanh_toan']);
                    $payment_class = $row['trang_thai_tt'] === 'DA_THANH_TOAN'
                        ? 'status-paid'
                        : ($row['trang_thai_tt'] === 'THANH_TOAN_MOT_PHAN' ? 'status-partial' : 'status-unpaid');
                    $payment_label = $row['trang_thai_tt'] === 'DA_THANH_TOAN'
                        ? 'Đã thanh toán'
                        : ($row['trang_thai_tt'] === 'THANH_TOAN_MOT_PHAN' ? 'Thanh toán một phần' : 'Chưa thanh toán');
                    $progress_labels = [
                        'CHO_XAC_NHAN' => 'Chờ xác nhận',
                        'DANG_GIAO_NHAN' => 'Đang giao/nhận',
                        'HOAN_THANH' => 'Hoàn thành',
                        'DA_HUY' => 'Đã hủy',
                    ];
                    $order_note = trim((string)($row['ghi_chu'] ?? ''));
                ?>
                <tr>
                    <td><?= chung_tu_esc($row['ma_don']) ?></td>
                    <td><?= chung_tu_esc($row['ngay_dat']) ?></td>
                    <td><?= chung_tu_esc($row['ngay_giao_du_kien'] ?? '') ?: '—' ?></td>
                    <td class="order-contact-cell">
                        <strong><?= chung_tu_esc($row['ten_khach_hang']) ?></strong><br>
                        <small>Điện thoại: <?= chung_tu_esc($row['so_dien_thoai']) ?></small><br>
                        <small>Địa chỉ: <?= chung_tu_esc($row['dia_chi'] ?? '') ?: '—' ?></small>
                    </td>
                    <td><?= chung_tu_esc($row['ma_san_pham'] . ' - ' . $row['ten_san_pham'] . ' (' . $row['don_vi_tinh'] . ')') ?></td>
                    <td><?= chung_tu_esc(chung_tu_hien_thi_so_luong($row['so_luong']) . ' ' . $row['don_vi_tinh']) ?></td>
                    <td><?= chung_tu_hien_thi_tien($row['don_gia']) ?></td>
                    <td><?= chung_tu_hien_thi_tien($row['thanh_tien']) ?></td>
                    <td><?= chung_tu_hien_thi_tien($row['da_thanh_toan']) ?></td>
                    <td><?= chung_tu_hien_thi_tien($con_no) ?></td>
                    <td><span class="status-pill <?= $payment_class ?>"><?= $payment_label ?></span></td>
                    <td><span class="status-pill status-progress"><?= chung_tu_esc($progress_labels[$row['tien_do']] ?? $row['tien_do']) ?></span></td>
                    <td class="order-note-cell"><?= $order_note !== '' ? nl2br(chung_tu_esc($order_note)) : '—' ?></td>
                    <td class="action-cell">
                        <a class="link-edit" href="form.php?id=<?= (int)$row['id_don_hang_tu_do'] ?>">Sửa</a>
                        <a class="link-edit" href="hoa_don.php?id=<?= (int)$row['id_don_hang_tu_do'] ?>">In hóa đơn</a>
                        <form class="action-form" method="post" action="save.php"
                              data-confirm="Ẩn đơn hàng này và chuyển vào lịch sử? Đơn trong lịch sử không thể khôi phục hoặc xóa vĩnh viễn."
                              data-confirm-title="Xác nhận chuyển đơn vào lịch sử" data-confirm-button="Ẩn đơn hàng">
                            <input type="hidden" name="csrf_token" value="<?= chung_tu_esc(tao_csrf_token()) ?>">
                            <input type="hidden" name="action" value="archive">
                            <input type="hidden" name="id_don_hang_tu_do" value="<?= (int)$row['id_don_hang_tu_do'] ?>">
                            <button class="link-button link-archive" type="submit">Ẩn</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
