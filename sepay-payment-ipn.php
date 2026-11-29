<?php
/**
 * Tiếp nhận IPN SePay, xác minh giao dịch và cập nhật trạng thái thanh toán/đơn hàng.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sepay-config.php';
require_once __DIR__ . '/notification-helper.php';

header('Content-Type: application/json; charset=utf-8');

function lm_sepay_ipn_log(string $stage, array $data = []): void
{
    $logFile = __DIR__ . '/sepay-test-log.txt';
    $entry = [
        'time' => date(DATE_ATOM),
        'channel' => 'payment_gateway_ipn',
        'stage' => $stage,
        'data' => $data,
    ];
    $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($line === false || file_put_contents($logFile, $line . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
        error_log('[La Muse SePay IPN] Unable to write sepay-test-log.txt at stage ' . $stage);
    }
}

function lm_sepay_ipn_cents(mixed $amount): ?int
{
    if (!is_string($amount) && !is_int($amount) && !is_float($amount)) {
        return null;
    }
    $value = trim((string) $amount);
    if (!preg_match('/^(0|[1-9][0-9]*)(?:\.([0-9]{1,2}))?$/', $value, $matches)) {
        return null;
    }
    $whole = (int) $matches[1];
    $fraction = (int) str_pad($matches[2] ?? '', 2, '0');
    return $whole * 100 + $fraction;
}

function lm_sepay_ipn_respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    lm_sepay_ipn_log('rejected_method', ['method' => $_SERVER['REQUEST_METHOD'] ?? '']);
    lm_sepay_ipn_respond(405, ['success' => false, 'message' => 'Method not allowed']);
}

$rawBody = file_get_contents('php://input');
$payload = is_string($rawBody) ? json_decode($rawBody, true) : null;
$payloadForLog = is_array($payload) ? $payload : ['body_sha256' => hash('sha256', (string) $rawBody)];
if (is_array($payloadForLog['transaction'] ?? null)) {
    foreach (['card_number', 'card_holder_name', 'card_expiry'] as $sensitiveField) {
        unset($payloadForLog['transaction'][$sensitiveField]);
    }
}
unset($payloadForLog['customer'], $payloadForLog['user_agent'], $payloadForLog['ip_address']);
lm_sepay_ipn_log('request_received', $payloadForLog);

try {
    $sepay = lm_sepay_config();
} catch (Throwable $e) {
    error_log('[La Muse SePay IPN] Configuration error: ' . $e->getMessage());
    lm_sepay_ipn_log('configuration_error');
    lm_sepay_ipn_respond(503, ['success' => false, 'message' => 'IPN is not configured']);
}

$receivedSecret = (string) ($_SERVER['HTTP_X_SECRET_KEY'] ?? '');
if ($sepay['ipn_secret'] === '' || $receivedSecret === '' || !hash_equals($sepay['ipn_secret'], $receivedSecret)) {
    lm_sepay_ipn_log('rejected_authentication');
    lm_sepay_ipn_respond(401, ['success' => false, 'message' => 'Unauthorized']);
}

if (!is_array($payload)) {
    lm_sepay_ipn_log('rejected_json');
    lm_sepay_ipn_respond(400, ['success' => false, 'message' => 'Invalid JSON']);
}

if (($payload['notification_type'] ?? '') === 'TRANSACTION_VOID') {
    // A void notification must never downgrade a paid order.
    lm_sepay_ipn_log('ignored_transaction_void');
    lm_sepay_ipn_respond(200, ['success' => true, 'message' => 'Notification acknowledged']);
}

$orderData = $payload['order'] ?? null;
$transactionData = $payload['transaction'] ?? null;
if (
    ($payload['notification_type'] ?? '') !== 'ORDER_PAID'
    || !is_array($orderData)
    || !is_array($transactionData)
    || trim((string) ($orderData['order_invoice_number'] ?? '')) === ''
    || trim((string) ($transactionData['id'] ?? '')) === ''
) {
    lm_sepay_ipn_log('rejected_payload_shape');
    lm_sepay_ipn_respond(400, ['success' => false, 'message' => 'Invalid payment notification']);
}

$invoiceNumber = trim((string) $orderData['order_invoice_number']);
$transactionId = 'pg-' . trim((string) $transactionData['id']);
$orderAmountCents = lm_sepay_ipn_cents($orderData['order_amount'] ?? null);
$transactionAmountCents = lm_sepay_ipn_cents($transactionData['transaction_amount'] ?? null);
if (
    $orderAmountCents === null
    || $transactionAmountCents === null
    || $orderAmountCents !== $transactionAmountCents
    || strtoupper((string) ($orderData['order_currency'] ?? '')) !== 'VND'
    || strtoupper((string) ($transactionData['transaction_currency'] ?? '')) !== 'VND'
    || strtoupper((string) ($orderData['order_status'] ?? '')) !== 'CAPTURED'
    || strtoupper((string) ($transactionData['transaction_status'] ?? '')) !== 'APPROVED'
) {
    lm_sepay_ipn_log('rejected_payment_values', [
        'invoice_number' => $invoiceNumber,
        'transaction_id' => $transactionId,
    ]);
    lm_sepay_ipn_respond(400, ['success' => false, 'message' => 'Payment values do not confirm a successful VND payment']);
}

$transactionDate = trim((string) ($transactionData['transaction_date'] ?? ''));
if ($transactionDate !== '' && strtotime($transactionDate) === false) {
    $transactionDate = '';
}
$rawPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($rawPayload === false) {
    lm_sepay_ipn_log('rejected_payload_encoding');
    lm_sepay_ipn_respond(400, ['success' => false, 'message' => 'Invalid payload encoding']);
}

try {
    $pdo->beginTransaction();

    $existingStmt = $pdo->prepare('SELECT id FROM sepay_transactions WHERE transaction_id = :transaction_id LIMIT 1 FOR UPDATE');
    $existingStmt->execute(['transaction_id' => $transactionId]);
    if ($existingStmt->fetchColumn()) {
        $pdo->commit();
        lm_sepay_ipn_log('duplicate_acknowledged', ['transaction_id' => $transactionId]);
        lm_sepay_ipn_respond(200, ['success' => true, 'message' => 'Duplicate notification acknowledged']);
    }

    $attemptStmt = $pdo->prepare("
        SELECT a.id AS attempt_id, a.order_id, a.amount AS attempt_amount,
               a.currency, a.status AS attempt_status,
               d.ma_don_hang, d.user_id, d.thanh_tien,
               d.phuong_thuc_thanh_toan, d.trang_thai_thanh_toan,
               d.trang_thai_don_hang
        FROM sepay_payment_attempts a
        JOIN don_hang d ON d.id = a.order_id
        WHERE a.invoice_number = :invoice_number
        LIMIT 1
        FOR UPDATE
    ");
    $attemptStmt->execute(['invoice_number' => $invoiceNumber]);
    $attempt = $attemptStmt->fetch();

    $matched = false;
    if ($attempt) {
        $matched =
            $attempt['currency'] === 'VND'
            && lm_sepay_ipn_cents($attempt['attempt_amount']) === $orderAmountCents
            && lm_sepay_ipn_cents($attempt['attempt_amount']) === lm_sepay_ipn_cents($attempt['thanh_tien'])
            && $attempt['phuong_thuc_thanh_toan'] === 'bank_transfer'
            && $attempt['trang_thai_thanh_toan'] === 'unpaid'
            && $attempt['trang_thai_don_hang'] !== 'cancelled'
            && $attempt['attempt_status'] === 'created';
    }

    $insertStmt = $pdo->prepare("
        INSERT INTO sepay_transactions (
            transaction_id, order_id, order_code, amount, transfer_content,
            account_number, bank_code, transaction_type, transaction_date,
            raw_payload, status
        ) VALUES (
            :transaction_id, :order_id, :order_code, :amount, :transfer_content,
            NULL, 'SEPAY_GATEWAY', 'PAYMENT_GATEWAY', :transaction_date,
            :raw_payload, :status
        )
    ");
    $insertStmt->execute([
        'transaction_id' => $transactionId,
        'order_id' => $attempt ? (int) $attempt['order_id'] : null,
        'order_code' => $attempt ? (string) $attempt['ma_don_hang'] : $invoiceNumber,
        'amount' => number_format($transactionAmountCents / 100, 2, '.', ''),
        'transfer_content' => $invoiceNumber,
        'transaction_date' => $transactionDate !== '' ? $transactionDate : null,
        'raw_payload' => $rawPayload,
        'status' => $matched ? 'matched' : ($attempt ? 'invalid' : 'unmatched'),
    ]);

    if ($matched) {
        $updateAttempt = $pdo->prepare("UPDATE sepay_payment_attempts SET status = 'paid' WHERE id = :id AND status = 'created'");
        $updateAttempt->execute(['id' => (int) $attempt['attempt_id']]);
        $updateOrder = $pdo->prepare("
            UPDATE don_hang
            SET trang_thai_thanh_toan = 'paid', nguon_thanh_toan = :source
            WHERE id = :id
              AND trang_thai_thanh_toan = 'unpaid'
              AND trang_thai_don_hang <> 'cancelled'
        ");
        $updateOrder->execute(['source' => $sepay['payment_source'], 'id' => (int) $attempt['order_id']]);
        if ($updateOrder->rowCount() !== 1) {
            throw new RuntimeException('Order state changed before the payment update completed.');
        }

        lm_create_notification(
            $pdo,
            (int) $attempt['user_id'],
            'customer',
            'Thanh toán thành công · ' . $attempt['ma_don_hang'],
            'SePay đã xác nhận thanh toán đơn hàng ' . $attempt['ma_don_hang'] . '.',
            'payment_success',
            'thanhtoan.php?order=' . (int) $attempt['order_id']
        );
    }

    $pdo->commit();
    lm_sepay_ipn_log($matched ? 'database_committed_paid' : 'database_committed_unmatched', [
        'transaction_id' => $transactionId,
        'invoice_number' => $invoiceNumber,
    ]);
    lm_sepay_ipn_respond(200, ['success' => true, 'message' => $matched ? 'Payment recorded' : 'Notification recorded for review']);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($e->getCode() === '23000') {
        $duplicateCheck = $pdo->prepare('SELECT id FROM sepay_transactions WHERE transaction_id = :transaction_id LIMIT 1');
        $duplicateCheck->execute(['transaction_id' => $transactionId]);
        if ($duplicateCheck->fetchColumn()) {
            lm_sepay_ipn_log('duplicate_race_acknowledged', ['transaction_id' => $transactionId]);
            lm_sepay_ipn_respond(200, ['success' => true, 'message' => 'Duplicate notification acknowledged']);
        }
    }
    error_log('[La Muse SePay IPN] Database error: ' . $e->getMessage());
    lm_sepay_ipn_log('database_error', ['transaction_id' => $transactionId]);
    lm_sepay_ipn_respond(500, ['success' => false, 'message' => 'Unable to record payment notification']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[La Muse SePay IPN] Processing error: ' . $e->getMessage());
    lm_sepay_ipn_log('processing_error', ['transaction_id' => $transactionId]);
    lm_sepay_ipn_respond(500, ['success' => false, 'message' => 'Unable to process payment notification']);
}
