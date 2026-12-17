<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Thời gian tối đa không thao tác trước khi tự động đăng xuất: 30 phút
const THOI_GIAN_HET_HAN_PHIEN = 1800;

// 1. Khởi tạo phiên làm việc (Session) an toàn nếu chưa được bật
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', (string)THOI_GIAN_HET_HAN_PHIEN);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

// 2. Hàm hủy sạch phiên làm việc hiện tại
function huy_phien_dang_nhap(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

// 3. Kiểm tra người dùng đã đăng nhập VÀ phiên chưa quá 30 phút không thao tác
function da_dang_nhap(): bool
{
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return false;
    }

    $thoi_diem_cuoi = (int)($_SESSION['last_activity'] ?? 0);
    if ($thoi_diem_cuoi > 0 && (time() - $thoi_diem_cuoi) > THOI_GIAN_HET_HAN_PHIEN) {
        huy_phien_dang_nhap();
        return false;
    }

    // Gia hạn lại mốc thời gian hoạt động mỗi khi người dùng bấm sang trang hoặc thao tác mới
    $_SESSION['last_activity'] = time();
    return true;
}

// 4. Kiểm tra tài khoản hiện tại có nằm trong danh sách vai trò được phép không
function co_quyen(array $cac_vai_tro): bool
{
    if (!da_dang_nhap()) {
        return false;
    }

    $vai_tro_hien_tai = $_SESSION['user']['vai_tro'] ?? '';
    return in_array($vai_tro_hien_tai, $cac_vai_tro, true);
}

// 5. Chốt chặn đầu trang: Chưa đăng nhập hoặc hết hạn 30 phút -> đẩy về login.php
function yeu_cau_vai_tro(array $cac_vai_tro): void
{
    if (!da_dang_nhap()) {
        // Nếu đang gửi form Modal ngầm qua fetch() thì trả JSON báo hết phiên
        $is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

        if ($is_ajax) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'     => false,
                'errors' => ['Phiên đăng nhập đã hết hạn sau 30 phút. Vui lòng tải lại trang để đăng nhập lại.'],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        header('Location: ' . BASE_URL . '/login.php?timeout=1');
        exit;
    }

    if (!co_quyen($cac_vai_tro)) {
        http_response_code(403);
        exit(htmlspecialchars('Bạn không có quyền truy cập chức năng này.', ENT_QUOTES, 'UTF-8'));
    }
}

function tao_csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function yeu_cau_csrf_token(): void
{
    $token = $_POST['csrf_token'] ?? '';
    $stored_token = $_SESSION['csrf_token'] ?? null;

    if (!is_string($token) || !is_string($stored_token) || !hash_equals($stored_token, $token)) {
        http_response_code(403);

        $is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
        if ($is_ajax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'     => false,
                'errors' => ['Yêu cầu không hợp lệ hoặc phiên đã hết hạn. Vui lòng tải lại trang và thử lại.'],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        exit('Yêu cầu không hợp lệ hoặc phiên đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}
// 6. Hàm ghi nhật ký thao tác hệ thống (Audit Log)
function ghi_log(
    PDO $pdo,
    string $hanh_dong,
    string $bang_tac_dong,
    ?string $ma_doi_tuong,
    string $noi_dung,
    ?array $user_override = null
): void {
    try {
        $user = $user_override ?? ($_SESSION['user'] ?? null);
        $id_tai_khoan = isset($user['id_tai_khoan']) ? (int)$user['id_tai_khoan'] : null;
        $ten_nguoi_thuc_hien = $user['ho_ten'] ?? ($user['ten_dang_nhap'] ?? 'Hệ thống');
        $dia_chi_ip = $_SERVER['REMOTE_ADDR'] ?? null;

        $sql = 'INSERT INTO nhat_ky_he_thong 
                (id_tai_khoan, ten_nguoi_thuc_hien, hanh_dong, bang_tac_dong, ma_doi_tuong, noi_dung, dia_chi_ip) 
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $id_tai_khoan,
            $ten_nguoi_thuc_hien,
            $hanh_dong,
            $bang_tac_dong,
            $ma_doi_tuong,
            $noi_dung,
            $dia_chi_ip,
        ]);
    } catch (Throwable $e) {
        error_log('Không thể ghi nhật ký hệ thống: ' . $e->getMessage());
    }
}