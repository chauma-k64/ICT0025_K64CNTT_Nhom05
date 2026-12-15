<?php
require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin']);
$csrf_token = tao_csrf_token();

$stmt = $pdo->prepare(
    'SELECT id_tai_khoan, ten_dang_nhap, ho_ten, email, so_dien_thoai, vai_tro, trang_thai
     FROM tai_khoan
     ORDER BY id_tai_khoan ASC'
);
$stmt->execute();
$ds_tai_khoan = $stmt->fetchAll();
$current_admin_id = (int)$_SESSION['user']['id_tai_khoan'];

$escape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$page_title = 'Quản lý Tài khoản';
$active_menu = 'tai_khoan';
require_once __DIR__ . '/../../includes/admin_header.php';
?>

<div class="page-header">
    <h2>Danh sách Tài khoản &amp; Phân quyền</h2>
    <button type="button" class="btn btn-primary" onclick="moModal('modalThem')">+ Thêm tài khoản</button>
</div>

<?php if ($ds_tai_khoan === []): ?>
    <div class="empty">Chưa có tài khoản nào trong hệ thống.</div>
<?php else: ?>
    <div class="card-panel table-scroll-panel">
        <table>
            <thead>
                <tr>
                    <th data-css="u-width-55px-38b61d">STT</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th data-css="u-width-160px-text-align-center-05cde0">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ds_tai_khoan as $stt => $row): ?>
                <?php $is_current = (int)$row['id_tai_khoan'] === $current_admin_id; ?>
                <tr>
                    <td><?= $stt + 1 ?></td>
                    <td><strong><?= $escape($row['ten_dang_nhap']) ?></strong><?= $is_current ? ' <span data-css="u-color-15803d-576d1f">(Bạn)</span>' : '' ?></td>
                    <td><?= $escape($row['ho_ten']) ?></td>
                    <td><?= $escape($row['email']) ?></td>
                    <td><?= $escape($row['so_dien_thoai']) ?></td>
                    <td><?= $escape($row['vai_tro']) ?></td>
                    <td>
                        <?php if ((int)$row['trang_thai'] === 1): ?>
                            <span data-css="u-color-15803d-font-weight-600-70ee6f">Hoạt động</span>
                        <?php else: ?>
                            <span data-css="u-color-dc2626-font-weight-600-226ac5">Bị khóa</span>
                        <?php endif; ?>
                    </td>
                    <td data-css="u-text-align-center-539b04">
                        <?php if (!$is_current): ?>
                            <button type="button"
                                data-css="u-color-1d4ed8-cursor-pointer-background-none-bord-ff3da8"
                                data-id="<?= (int)$row['id_tai_khoan'] ?>"
                                data-user="<?= $escape($row['ten_dang_nhap']) ?>"
                                data-name="<?= $escape($row['ho_ten']) ?>"
                                data-email="<?= $escape($row['email']) ?>"
                                data-phone="<?= $escape($row['so_dien_thoai']) ?>"
                                data-role="<?= $escape($row['vai_tro']) ?>"
                                onclick="moModalSua(this)">Sửa</button>

                            <form method="post" action="delete.php" data-css="u-display-inline-margin-left-8px-baef8e"
                                data-confirm="<?= (int)$row['trang_thai'] === 1 ? 'Khóa tài khoản này?' : 'Mở khóa tài khoản này?' ?>"
                                data-confirm-title="<?= (int)$row['trang_thai'] === 1 ? 'Xác nhận khóa tài khoản' : 'Xác nhận mở khóa tài khoản' ?>"
                                data-confirm-button="<?= (int)$row['trang_thai'] === 1 ? 'Khóa tài khoản' : 'Mở khóa' ?>"
                                data-confirm-tone="<?= (int)$row['trang_thai'] === 1 ? 'danger' : 'success' ?>">
                                <input type="hidden" name="id_tai_khoan" value="<?= (int)$row['id_tai_khoan'] ?>">
                                <input type="hidden" name="trang_thai" value="<?= (int)$row['trang_thai'] === 1 ? '0' : '1' ?>">
                                <button type="submit"
                                    class="account-status-action <?= (int)$row['trang_thai'] === 1 ? 'account-status-action--locked' : 'account-status-action--active' ?>">
                                    <?= (int)$row['trang_thai'] === 1 ? 'Khóa' : 'Mở khóa' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <span data-css="u-color-64748b-font-size-13px-7101fe">Tài khoản đang đăng nhập</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div id="modalThem" class="modal-overlay" onclick="if(event.target === this) dongModal('modalThem')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Thêm tài khoản mới</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalThem')">&times;</button>
        </div>
        <form method="post" action="insert.php" onsubmit="return guiForm(event, this, 'loi_them')">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
            <div class="modal-body">
                <div id="loi_them" class="alert alert-error" data-css="u-display-none-93b8ea"></div>
                <div class="form-group"><label>Tên đăng nhập (*):</label><input type="text" name="ten_dang_nhap" maxlength="50" required></div>
                <div class="form-group"><label>Mật khẩu (*):</label><input type="password" name="mat_khau" minlength="6" maxlength="255" required></div>
                <div class="form-group"><label>Họ tên (*):</label><input type="text" name="ho_ten" maxlength="100" required></div>
                <div class="form-group"><label>Email (*):</label><input type="email" name="email" maxlength="100" required></div>
                <div class="form-group"><label>Số điện thoại (*):</label><input type="tel" name="so_dien_thoai"
                        maxlength="10" pattern="0[35789][0-9]{8}" required></div>
                <div class="form-group">
                    <label>Vai trò (*):</label>
                    <select name="vai_tro" required>
                        <option value="NhanVien">Nhân viên</option>
                        <option value="Admin">Quản trị viên</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalThem')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<div id="modalSua" class="modal-overlay" onclick="if(event.target === this) dongModal('modalSua')">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Sửa tài khoản</h3>
            <button type="button" class="modal-close" onclick="dongModal('modalSua')">&times;</button>
        </div>
        <form method="post" action="update.php" onsubmit="return guiForm(event, this, 'loi_sua')">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
            <input type="hidden" name="id_tai_khoan" id="sua_id">
            <div class="modal-body">
                <div id="loi_sua" class="alert alert-error" data-css="u-display-none-93b8ea"></div>
                <div class="form-group"><label>Tên đăng nhập (*):</label><input type="text" name="ten_dang_nhap" id="sua_user" maxlength="50" required></div>
                <div class="form-group"><label>Mật khẩu mới:</label><input type="password" name="mat_khau" minlength="6" maxlength="255" placeholder="Bỏ trống nếu không đổi"></div>
                <div class="form-group"><label>Họ tên (*):</label><input type="text" name="ho_ten" id="sua_name" maxlength="100" required></div>
                <div class="form-group"><label>Email (*):</label><input type="email" name="email" id="sua_email" maxlength="100" required></div>
                <div class="form-group"><label>Số điện thoại (*):</label><input type="tel" name="so_dien_thoai"
                        id="sua_phone" maxlength="10" pattern="0[35789][0-9]{8}" required></div>
                <div class="form-group">
                    <label>Vai trò (*):</label>
                    <select name="vai_tro" id="sua_role" required>
                        <option value="NhanVien">Nhân viên</option>
                        <option value="Admin">Quản trị viên</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="dongModal('modalSua')">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<script>
function moModal(id) { document.getElementById(id).classList.add('show'); }
function dongModal(id) { document.getElementById(id).classList.remove('show'); }
function moModalSua(button) {
    document.getElementById('loi_sua').style.display = 'none';
    document.getElementById('sua_id').value = button.dataset.id;
    document.getElementById('sua_user').value = button.dataset.user;
    document.getElementById('sua_name').value = button.dataset.name;
    document.getElementById('sua_email').value = button.dataset.email;
    document.getElementById('sua_phone').value = button.dataset.phone;
    document.getElementById('sua_role').value = button.dataset.role;
    moModal('modalSua');
}
async function guiForm(event, form, errorId) {
    event.preventDefault();
    const box = document.getElementById(errorId);
    try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
        const data = await response.json();
        if (!data.ok) {
            box.innerHTML = '<ul data-css="u-margin-left-18px-6806e6">' +
                data.errors.map(function(error) {
                    const li = document.createElement('li');
                    li.textContent = error;
                    return li.outerHTML;
                }).join('') + '</ul>';
            box.style.display = 'block';
        } else {
            window.location.href = 'index.php';
        }
    } catch (error) {
        box.textContent = 'Không thể kết nối máy chủ.';
        box.style.display = 'block';
    }
    return false;
}
</script>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
