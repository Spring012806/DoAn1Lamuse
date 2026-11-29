<?php
/**
 * Các trang quản trị La Muse: xử lý yêu cầu quản trị, truy vấn dữ liệu và kết xuất giao diện. Các trang dùng bootstrap.php để xác thực, kết nối PDO, CSRF và tiện ích chung.
 */
require_once __DIR__ . '/bootstrap.php';
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
redirect('../login.php');
