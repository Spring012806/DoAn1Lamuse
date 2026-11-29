<?php
/**
 * Tạo và chuyển tiếp phiên thanh toán SePay cho đơn hàng đã được ứng dụng chuẩn bị.
 */
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sepay-config.php';

if (!lm_is_logged_in()) {
    $_SESSION['lm_after_login'] = 'thanhtoan.php';
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed');
}

$orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
$postedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['lm_checkout_csrf'] ?? '';

if (
    $orderId === false || $orderId < 1
    || !is_string($postedToken) || !is_string($sessionToken)
    || $sessionToken === '' || !hash_equals($sessionToken, $postedToken)
) {
    http_response_code(400);
    exit('Yêu cầu thanh toán không hợp lệ. Vui lòng tải lại trang.');
}

try {
    $sepay = lm_sepay_config();
    if (
        $sepay['merchant_id'] === ''
        || $sepay['merchant_secret'] === ''
        || $sepay['public_base_url'] === ''
    ) {
        throw new RuntimeException('Thiếu cấu hình SePay Sandbox hoặc URL HTTPS công khai.');
    }

    $pdo->beginTransaction();
    $orderStmt = $pdo->prepare("
        SELECT id, ma_don_hang, user_id, thanh_tien,
               phuong_thuc_thanh_toan, trang_thai_thanh_toan, trang_thai_don_hang
        FROM don_hang
        WHERE id = :id AND user_id = :user_id
        FOR UPDATE
    ");
    $orderStmt->execute(['id' => $orderId, 'user_id' => (int) $_SESSION['user_id']]);
    $order = $orderStmt->fetch();

    if (
        !$order
        || $order['phuong_thuc_thanh_toan'] !== 'bank_transfer'
        || $order['trang_thai_thanh_toan'] !== 'unpaid'
        || $order['trang_thai_don_hang'] === 'cancelled'
    ) {
        throw new RuntimeException('Đơn hàng không còn đủ điều kiện thanh toán.');
    }

    $amount = (float) $order['thanh_tien'];
    if ($amount <= 0 || floor($amount) !== $amount) {
        throw new RuntimeException('Số tiền đơn hàng không hợp lệ cho thanh toán VND.');
    }

    $invoiceNumber = 'LM' . (int) $order['id'] . '-' . strtoupper(bin2hex(random_bytes(8)));
    $attemptStmt = $pdo->prepare("
        INSERT INTO sepay_payment_attempts (order_id, invoice_number, amount, currency, status)
        VALUES (:order_id, :invoice_number, :amount, 'VND', 'created')
    ");
    $attemptStmt->execute([
        'order_id' => (int) $order['id'],
        'invoice_number' => $invoiceNumber,
        'amount' => number_format($amount, 2, '.', ''),
    ]);
    $pdo->commit();

    $base = $sepay['public_base_url'];
    $orderPage = $base . '/thanhtoan.php?order=' . (int) $order['id'];
    $fields = [
        'order_amount' => (string) (int) $amount,
        'merchant' => $sepay['merchant_id'],
        'currency' => 'VND',
        'operation' => 'PURCHASE',
        'order_description' => 'Thanh toan don hang ' . $order['ma_don_hang'],
        'order_invoice_number' => $invoiceNumber,
        'payment_method' => 'BANK_TRANSFER',
        'success_url' => $orderPage . '&gateway_return=success',
        'error_url' => $orderPage . '&gateway_return=error',
        'cancel_url' => $orderPage . '&gateway_return=cancel',
        'lang' => 'vi',
    ];
    $fields['signature'] = lm_sepay_sign_checkout_fields($fields, $sepay['merchant_secret']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[La Muse SePay Checkout] ' . $e->getMessage());
    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><p>Chưa thể khởi tạo thanh toán SePay. '
        . '<a href="thanhtoan.php?order=' . (int) $orderId . '">Quay lại đơn hàng</a></p>';
    exit;
}

header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="vi"><head><meta charset="utf-8"><title>Đang chuyển đến SePay</title></head>
<body><p>Đang chuyển đến trang thanh toán SePay…</p>
<form id="sepay-checkout" method="post" action="<?= htmlspecialchars($sepay['checkout_url'], ENT_QUOTES, 'UTF-8') ?>">
<?php foreach ($fields as $name => $value): ?>
    <input type="hidden" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>">
<?php endforeach; ?>
<button type="submit">Tiếp tục thanh toán</button>
</form><script>document.getElementById('sepay-checkout').submit();</script>
</body></html>
