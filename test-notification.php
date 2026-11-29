<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/notification-helper.php';

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Kiểm tra tài khoản admin
    $admins = $pdo->query("
        SELECT id, email
        FROM users
        WHERE role = 'admin'
    ")->fetchAll(PDO::FETCH_ASSOC);

    echo '<h3>1. Tài khoản admin</h3>';
    echo '<pre>';
    print_r($admins);
    echo '</pre>';

    if (empty($admins)) {
        exit('Không tìm thấy tài khoản admin.');
    }

    // 2. Gửi thử một thông báo
    lm_notify_all_admins(
        $pdo,
        'TEST thông báo',
        'Đây là thông báo kiểm tra hệ thống.',
        'test',
        null
    );

    // 3. Kiểm tra thông báo vừa lưu
    $stmt = $pdo->query("
        SELECT id, nguoi_nhan_id, tieu_de, created_at
        FROM thong_bao
        WHERE tieu_de = 'TEST thông báo'
        ORDER BY id DESC
    ");

    echo '<h3>2. Kết quả lưu thông báo</h3>';
    echo '<pre>';
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo '</pre>';

} catch (Throwable $e) {
    echo '<h3>Lỗi khi kiểm tra</h3>';
    echo '<pre>' . htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    ) . '</pre>';
}
