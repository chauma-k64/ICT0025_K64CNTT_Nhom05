<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/auth.php';
yeu_cau_vai_tro(['Admin', 'NhanVien']);

$flash_error = '';
$csrf_token = tao_csrf_token();
$is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
    }

    yeu_cau_csrf_token();

    $id_san_pham = filter_var($_POST['id_san_pham'] ?? null, FILTER_VALIDATE_INT);
    $hanh_dong = trim((string)($_POST['hanh_dong'] ?? ''));
    $errors = [];
    $status_code = 400;

    if ($id_san_pham === false || $id_san_pham === null || $id_san_pham <= 0) {
        $errors[] = 'Mã sản phẩm không hợp lệ.';
    } elseif (!in_array($hanh_dong, ['khoi_phuc', 'xoa_vinh_vien'], true)) {
        $errors[] = 'Thao tác không hợp lệ.';
    } else {
        try {
            if ($hanh_dong === 'khoi_phuc') {
                $stmt = $pdo->prepare(
                    'UPDATE san_pham SET trang_thai = 1
                     WHERE id_san_pham = :id_san_pham AND trang_thai = 0'
                );
                $stmt->execute([':id_san_pham' => $id_san_pham]);
            } else {
                $stmt = $pdo->prepare(
                    'DELETE FROM san_pham
                     WHERE id_san_pham = :id_san_pham AND trang_thai = 0'
                );
                $stmt->execute([':id_san_pham' => $id_san_pham]);
            }

            if ($stmt->rowCount() === 0) {
                $status_code = 404;
                $errors[] = 'Không tìm thấy sản phẩm trong thùng rác.';
            } elseif ($hanh_dong === 'khoi_phuc') {
                ghi_log($pdo, 'KHOI_PHUC', 'san_pham', (string)$id_san_pham, 'Khôi phục sản phẩm từ thùng rác');
            } else {
                ghi_log($pdo, 'XOA_VINH_VIEN', 'san_pham', (string)$id_san_pham, 'Xóa vĩnh viễn sản phẩm');
            }
        } catch (PDOException $e) {
            error_log('Lỗi thao tác sản phẩm trong thùng rác: ' . $e->getMessage());
            $status_code = 409;
            $errors[] = $hanh_dong === 'xoa_vinh_vien'
                ? 'Sản phẩm đã phát sinh dữ liệu liên quan nên không thể xóa vĩnh viễn.'
                : 'Không thể khôi phục sản phẩm lúc này.';
        }
    }

    if ($is_ajax) {
        if ($errors !== []) {
            http_response_code($status_code);
            echo json_encode(['ok' => false, 'errors' => $errors], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'ok' => true,
                'id_san_pham' => $id_san_pham,
                'hanh_dong' => $hanh_dong,
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($errors === []) {
        header('Location: thung_rac.php');
        exit;
    }

    $flash_error = $errors[0];
}

$stmt = $pdo->prepare(
    'SELECT sp.id_san_pham, sp.ma_san_pham, sp.ten_san_pham, sp.loai_nong_san,
            sp.don_vi_tinh, sp.gia_ban, sp.anh_dai_dien, sp.mo_ta,
            (SELECT COUNT(*) FROM san_pham_hinh_anh ha
             WHERE ha.id_san_pham = sp.id_san_pham) AS so_anh_phu
     FROM san_pham sp
     WHERE sp.trang_thai = 0
     ORDER BY sp.id_san_pham DESC'
);
$stmt->execute();
$ds_thung_rac = $stmt->fetchAll();

$page_title  = 'Thùng rác - Sản phẩm nông sản';
$active_menu = 'thung_rac';
$page_stylesheet = 'pages/admin-san-pham-thung-rac.css';
require_once __DIR__ . '/../../includes/admin_header.php';

$escape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
?>



<div class="page-header">
    <h2>Thùng rác - Sản phẩm đã xóa</h2>
    <a href="index.php" class="btn btn-secondary">← Quay lại danh sách chính</a>
</div>

<?php if ($flash_error !== ''): ?>
    <div class="alert alert-error"><?= $escape($flash_error) ?></div>
<?php endif; ?>

<div id="thungRacContent">
<?php if ($ds_thung_rac === []): ?>
    <div class="empty">Thùng rác hiện đang trống.</div>
<?php else: ?>
    <div class="card-panel table-scroll-panel">
        <table>
            <thead>
                <tr>
                    <th data-css="u-width-60px-aa6b0f">STT</th>
                    <th>Ảnh</th>
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại nông sản</th>
                    <th>Đơn vị tính</th>
                    <th>Giá bán</th>
                    <th>Album ảnh</th>
                    <th>Mô tả</th>
                    <th class="action-column" data-css="u-width-190px-ef3dce">Thao tác</th>
                </tr>
            </thead>
            <tbody id="dsThungRacBody">
            <?php foreach ($ds_thung_rac as $stt => $row): ?>
                <?php
                    $anh_url = !empty($row['anh_dai_dien'])
                        ? BASE_URL . '/' . ltrim((string)$row['anh_dai_dien'], '/')
                        : BASE_URL . '/assets/images/logo_nhom05.png';
                ?>
                <tr id="sanPhamRac-<?= (int)$row['id_san_pham'] ?>" data-thung-rac-row>
                    <td><?= $stt + 1 ?></td>
                    <td>
                        <img src="<?= $escape($anh_url) ?>" alt="Ảnh sản phẩm"
                             class="sp-thumb-cell">
                    </td>
                    <td><?= $escape($row['ma_san_pham']) ?></td>
                    <td><?= $escape($row['ten_san_pham']) ?></td>
                    <td><?= $escape($row['loai_nong_san']) ?></td>
                    <td><?= $escape($row['don_vi_tinh']) ?></td>
                    <td data-css="u-font-weight-600-color-15803d-abb641">
                        <?= (float)$row['gia_ban'] > 0 ? number_format((float)$row['gia_ban']) . ' đ' : 'Liên hệ' ?>
                    </td>
                    <td>
                        <span data-css="u-background-f1f5f9-padding-3px-8px-border-radius-909880">
                            +<?= (int)$row['so_anh_phu'] ?> ảnh chi tiết
                        </span>
                    </td>
                    <td data-css="u-max-width-240px-white-space-nowrap-overflow-hidd-cfade5">
                        <?= $escape($row['mo_ta']) ?>
                    </td>
                    <td class="action-cell">
                        <form method="post" action="thung_rac.php" class="form-thung-rac" data-css="u-display-inline-5f8f4a">
                            <input type="hidden" name="id_san_pham"
                                   value="<?= $escape($row['id_san_pham']) ?>">
                            <input type="hidden" name="hanh_dong" value="khoi_phuc">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
                            <button type="submit" class="link-button link-restore">Khôi phục</button>
                        </form>
                        <form method="post" action="thung_rac.php" class="form-thung-rac" data-css="u-display-inline-5f8f4a">
                            <input type="hidden" name="id_san_pham"
                                   value="<?= $escape($row['id_san_pham']) ?>">
                            <input type="hidden" name="hanh_dong" value="xoa_vinh_vien">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrf_token) ?>">
                            <button type="submit" class="link-button link-permanent">Xóa vĩnh viễn</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</div>

<script>
document.querySelectorAll('.form-thung-rac').forEach(function(form) {
    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const action = this.elements.hanh_dong.value;
        const confirmation = action === 'khoi_phuc'
            ? 'Khôi phục sản phẩm này về danh sách chính?'
            : 'Cảnh báo: dữ liệu sẽ bị xóa vĩnh viễn khỏi CSDL! Bạn chắc chắn chứ?';
        const confirmed = await window.hienThiModalXacNhan({
            title: action === 'khoi_phuc' ? 'Xác nhận khôi phục sản phẩm' : 'Xác nhận xóa vĩnh viễn',
            message: confirmation,
            confirmText: action === 'khoi_phuc' ? 'Khôi phục' : 'Xóa vĩnh viễn',
            tone: action === 'khoi_phuc' ? 'success' : 'danger'
        });
        if (!confirmed) {
            return;
        }

        const button = this.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(this)
            });
            const data = await response.json();

            if (!data.ok) {
                alert((data.errors || ['Không thể thực hiện thao tác.']).join('\n'));
                return;
            }

            const row = document.getElementById('sanPhamRac-' + data.id_san_pham);
            if (!row) {
                alert('Thao tác đã hoàn tất nhưng không tìm thấy dòng sản phẩm để cập nhật. Vui lòng tải lại trang.');
                return;
            }

            row.remove();
            const rows = document.querySelectorAll('#dsThungRacBody [data-thung-rac-row]');
            rows.forEach(function(productRow, index) {
                productRow.cells[0].textContent = index + 1;
            });

            if (rows.length === 0) {
                const emptyState = document.createElement('div');
                emptyState.className = 'empty';
                emptyState.textContent = 'Thùng rác hiện đang trống.';
                document.getElementById('thungRacContent').replaceChildren(emptyState);
            }
        } catch (error) {
            alert('Không thể kết nối máy chủ hoặc máy chủ trả về dữ liệu không hợp lệ.');
        } finally {
            button.disabled = false;
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/admin_footer.php'; ?>
