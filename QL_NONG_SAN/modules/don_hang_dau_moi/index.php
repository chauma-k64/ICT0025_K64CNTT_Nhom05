<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../includes/chung_tu_helpers.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$trang_thai_tt = (string)($_GET['trang_thai_tt'] ?? '');
$tien_do = (string)($_GET['tien_do'] ?? '');
$loai_don = (string)($_GET['loai_don'] ?? '');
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
if (in_array($loai_don, ['XUAT_BAN', 'THU_MUA'], true)) {
    $where[] = 'dh.loai_don = :loai_don';
    $params[':loai_don'] = $loai_don;
}
if ($tu_khoa !== '') {
    $where[] = '(dh.ma_don LIKE :q_code OR dm.ten_dau_moi LIKE :q_contact OR sp.ten_san_pham LIKE :q_product)';
    $params[':q_code'] = '%' . $tu_khoa . '%';
    $params[':q_contact'] = '%' . $tu_khoa . '%';
    $params[':q_product'] = '%' . $tu_khoa . '%';
}

$sql = 'SELECT dh.*, dm.ma_dau_moi, dm.ten_dau_moi, dm.loai_dau_moi,
               dm.nguoi_lien_he, dm.so_dien_thoai, dm.dia_chi,
               sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh
        FROM don_hang_dau_moi dh
        JOIN dau_moi dm ON dm.id_dau_moi = dh.id_dau_moi
        JOIN san_pham sp ON sp.id_san_pham = dh.id_san_pham';
if ($where !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY dh.ngay_dat DESC, dh.id_don_hang DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$ds_don_hang = $stmt->fetchAll();

$page_title = 'Đơn hàng đầu mối';
$active_menu = 'don_hang_dau_moi';
$flash = chung_tu_lay_flash();
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Đơn hàng với đầu mối</h2>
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
    “Xuất bán” là bán hàng cho đầu mối loại xuất bán; “Mua về” là mua hàng từ đầu mối thu mua.
    Mỗi đơn hiện ghi nhận một sản phẩm, theo đúng cấu trúc bảng hiện tại.
</div>
<form class="filter-bar" method="get">
    <div class="form-group">
        <label for="q">Tìm mã đơn, đầu mối hoặc sản phẩm</label>
        <input id="q" name="q" value="<?= chung_tu_esc($tu_khoa) ?>" placeholder="Nhập từ khóa">
    </div>
    <div class="form-group">
        <label for="loai_don">Loại đơn</label>
        <select id="loai_don" name="loai_don">
            <option value="">Tất cả</option>
            <option value="XUAT_BAN" <?= $loai_don === 'XUAT_BAN' ? 'selected' : '' ?>>Xuất bán</option>
            <option value="THU_MUA" <?= $loai_don === 'THU_MUA' ? 'selected' : '' ?>>Thu mua </option>
        </select>
    </div>
    <div class="form-group">
        <label for="tien_do">Tiến độ</label>
        <select id="tien_do" name="tien_do">
            <option value="">Tất cả</option>
            <option value="CHO_XAC_NHAN" <?= $tien_do === 'CHO_XAC_NHAN' ? 'selected' : '' ?>>Chờ xác nhận</option>
            <option value="DANG_GIAO_NHAN" <?= $tien_do === 'DANG_GIAO_NHAN' ? 'selected' : '' ?>>Đang giao/nhận
            </option>
            <option value="HOAN_THANH" <?= $tien_do === 'HOAN_THANH' ? 'selected' : '' ?>>Hoàn thành</option>
            <option value="DA_HUY" <?= $tien_do === 'DA_HUY' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
    </div>
    <div class="form-group">
        <label for="trang_thai_tt">Thanh toán</label>
        <select id="trang_thai_tt" name="trang_thai_tt">
            <option value="">Tất cả</option>
            <option value="CHUA_THANH_TOAN" <?= $trang_thai_tt === 'CHUA_THANH_TOAN' ? 'selected' : '' ?>>Chưa thanh
                toán</option>
            <option value="THANH_TOAN_MOT_PHAN" <?= $trang_thai_tt === 'THANH_TOAN_MOT_PHAN' ? 'selected' : '' ?>>Thanh
                toán một phần</option>
            <option value="DA_THANH_TOAN" <?= $trang_thai_tt === 'DA_THANH_TOAN' ? 'selected' : '' ?>>Đã thanh toán
            </option>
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
                <th>Mã đơn</th>
                <th>Loại đơn</th>
                <th>Ngày đặt</th>
                <th>Ngày giao/nhận dự kiến</th>
                <th>Đầu mối và liên hệ</th>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
                <th>Đã thanh toán</th>
                <th>Còn lại</th>
                <th>Thanh toán</th>
                <th>Tiến độ</th>
                <th>Ghi chú</th>
                <th>Thao tác</th>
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
                    $contact_kind_label = $row['loai_dau_moi'] === 'XUAT_BAN' ? 'Xuất bán' : 'Thu mua';
                    $order_note = trim((string)($row['ghi_chu'] ?? ''));
                ?>
            <tr>
                <td><?= chung_tu_esc($row['ma_don']) ?></td>
                <td><?= $row['loai_don'] === 'XUAT_BAN' ? 'Xuất bán' : 'Thu mua' ?></td>
                <td><?= chung_tu_esc($row['ngay_dat']) ?></td>
                <td><?= chung_tu_esc($row['ngay_giao_du_kien'] ?? '') ?: '—' ?></td>
                <td class="order-contact-cell">
                    <strong><?= chung_tu_esc($row['ma_dau_moi'] . ' - ' . $row['ten_dau_moi']) ?></strong><br>
                    <small>Liên hệ: <?= chung_tu_esc($row['nguoi_lien_he']) ?></small><br>
                    <small>Điện thoại: <?= chung_tu_esc($row['so_dien_thoai']) ?></small><br>
                    <small>Địa chỉ: <?= chung_tu_esc($row['dia_chi']) ?></small>
                </td>
                <td><?= chung_tu_esc($row['ma_san_pham'] . ' - ' . $row['ten_san_pham'] . ' (' . $row['don_vi_tinh'] . ')') ?>
                </td>
                <td><?= chung_tu_esc(chung_tu_hien_thi_so_luong($row['so_luong']) . ' ' . $row['don_vi_tinh']) ?></td>
                <td><?= chung_tu_hien_thi_tien($row['don_gia']) ?></td>
                <td><?= chung_tu_hien_thi_tien($row['thanh_tien']) ?></td>
                <td><?= chung_tu_hien_thi_tien($row['da_thanh_toan']) ?></td>
                <td><?= chung_tu_hien_thi_tien($con_no) ?></td>
                <td><span class="status-pill <?= $payment_class ?>"><?= $payment_label ?></span></td>
                <td><span
                        class="status-pill status-progress"><?= chung_tu_esc($progress_labels[$row['tien_do']] ?? $row['tien_do']) ?></span>
                </td>
                <td class="order-note-cell"><?= $order_note !== '' ? nl2br(chung_tu_esc($order_note)) : '—' ?></td>
                <td class="action-cell">
                    <a class="link-edit" href="form.php?id=<?= (int)$row['id_don_hang'] ?>">Sửa</a>
                    <a class="link-edit" href="hoa_don.php?id=<?= (int)$row['id_don_hang'] ?>">In hóa đơn</a>
                    <form class="action-form" method="post" action="save.php"
                        data-confirm="Ẩn đơn hàng này và chuyển vào lịch sử? Đơn trong lịch sử không thể khôi phục hoặc xóa vĩnh viễn."
                        data-confirm-title="Xác nhận chuyển đơn vào lịch sử" data-confirm-button="Ẩn đơn hàng">
                        <input type="hidden" name="csrf_token" value="<?= chung_tu_esc(tao_csrf_token()) ?>">
                        <input type="hidden" name="action" value="archive">
                        <input type="hidden" name="id_don_hang" value="<?= (int)$row['id_don_hang'] ?>">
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