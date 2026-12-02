<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sepay-config.php';
require_once __DIR__ . '/notification-helper.php';

header('Content-Type: application/json; charset=utf-8');

// ============================================================
// 1. HÀM GHI LOG
// ============================================================

function lm_sepay_ipn_log(string $stage, array $data = []): void
{
    $logFile = __DIR__ . '/sepay_test_log.txt';

    $entry = [
        'time' => date(DATE_ATOM),
        'channel' => 'payment_gateway_ipn',
        'stage' => $stage,
        'data' => $data,
    ];

    $line = json_encode(
        $entry,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if (
        $line === false
        || file_put_contents(
            $logFile,
            $line . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) === false
    ) {
        error_log(
            '[La Muse SePay IPN] Unable to write IPN log: ' . $stage
        );
    }
}

// ============================================================
// 2. HÀM PHẢN HỒI JSON
// ============================================================

function lm_sepay_ipn_respond(int $status, array $body): never
{
    http_response_code($status);

    echo json_encode(
        $body,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

// ============================================================
// 3. CHUYỂN SỐ TIỀN THÀNH CENTS
// ============================================================

function lm_sepay_ipn_cents(mixed $amount): ?int
{
    if (
        !is_string($amount)
        && !is_int($amount)
        && !is_float($amount)
    ) {
        return null;
    }

    if (is_float($amount)) {
        if (
            !is_finite($amount)
            || $amount < 0
            || $amount > 9007199254740991
            || floor($amount) !== $amount
        ) {
            return null;
        }

        $value = sprintf('%.0f', $amount);
    } else {
        $value = trim((string) $amount);
    }

    if (
        !preg_match(
            '/^(0|[1-9][0-9]*)(?:\.([0-9]{1,2}))?$/',
            $value,
            $matches
        )
    ) {
        return null;
    }

    $wholeString = $matches[1];

    $fractionString = str_pad(
        $matches[2] ?? '',
        2,
        '0'
    );

    if (strlen($wholeString) > 14) {
        return null;
    }

    $whole = (int) $wholeString;
    $fraction = (int) $fractionString;

    if ($whole > intdiv(PHP_INT_MAX - $fraction, 100)) {
        return null;
    }

    return $whole * 100 + $fraction;
}

// ============================================================
// 4. ĐỔI CENTS THÀNH DECIMAL
// ============================================================

function lm_sepay_ipn_decimal(int $cents): string
{
    return intdiv($cents, 100)
        . '.'
        . str_pad(
            (string) ($cents % 100),
            2,
            '0',
            STR_PAD_LEFT
        );
}

// ============================================================
// 5. LỌC PAYLOAD AN TOÀN
// ============================================================

function lm_sepay_ipn_safe_payload(array $payload): array
{
    $safe = [
        'notification_type' => $payload['notification_type'] ?? null,
    ];

    $allowedOrderFields = [
        'order_invoice_number',
        'order_amount',
        'order_currency',
        'order_status',
    ];

    // BỔ SUNG: lưu thêm các trường phục vụ đối soát.
    $allowedTransactionFields = [
        'id',
        'transaction_id',
        'payment_method',
        'transaction_type',
        'transaction_amount',
        'transaction_currency',
        'transaction_status',
        'transaction_date',
    ];

    if (is_array($payload['order'] ?? null)) {
        $safe['order'] = [];

        foreach ($allowedOrderFields as $field) {
            $value = $payload['order'][$field] ?? null;

            if (
                is_string($value)
                || is_int($value)
                || is_float($value)
            ) {
                $safe['order'][$field] = $value;
            }
        }
    }

    if (is_array($payload['transaction'] ?? null)) {
        $safe['transaction'] = [];

        foreach ($allowedTransactionFields as $field) {
            $value = $payload['transaction'][$field] ?? null;

            if (
                is_string($value)
                || is_int($value)
                || is_float($value)
            ) {
                $safe['transaction'][$field] = $value;
            }
        }
    }

    return $safe;
}

// ============================================================
// 6. CHỈ CHẤP NHẬN POST
// ============================================================

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');

    lm_sepay_ipn_log('rejected_method', [
        'method' => $_SERVER['REQUEST_METHOD'] ?? '',
    ]);

    lm_sepay_ipn_respond(405, [
        'success' => false,
        'message' => 'Method not allowed',
    ]);
}

// ============================================================
// 7. ĐỌC REQUEST BODY
// ============================================================

// Giới hạn tối đa 64 KB.
$maxBodySize = 65536;

$contentLengthHeader = $_SERVER['CONTENT_LENGTH'] ?? '';

if ($contentLengthHeader !== '') {

    if (!ctype_digit((string) $contentLengthHeader)) {
        lm_sepay_ipn_log('rejected_invalid_content_length');

        lm_sepay_ipn_respond(400, [
            'success' => false,
            'message' => 'Invalid content length',
        ]);
    }

    if ((int) $contentLengthHeader > $maxBodySize) {
        lm_sepay_ipn_log('rejected_large_request');

        lm_sepay_ipn_respond(413, [
            'success' => false,
            'message' => 'Request too large',
        ]);
    }
}

// BẢO MẬT BỔ SUNG:
// Chỉ đọc tối đa 65.537 byte để phát hiện request vượt giới hạn,
// kể cả khi Content-Length không được gửi hoặc không đáng tin cậy.
$rawBody = file_get_contents(
    'php://input',
    false,
    null,
    0,
    $maxBodySize + 1
);

if (!is_string($rawBody) || $rawBody === '') {
    lm_sepay_ipn_log('rejected_empty_body');

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Empty request body',
    ]);
}

if (strlen($rawBody) > $maxBodySize) {
    lm_sepay_ipn_log('rejected_large_request_actual');

    lm_sepay_ipn_respond(413, [
        'success' => false,
        'message' => 'Request too large',
    ]);
}

$payload = json_decode($rawBody, true);

if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
    lm_sepay_ipn_log('rejected_json');

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid JSON',
    ]);
}

// ============================================================
// 8. ĐỌC CẤU HÌNH SEPAY
// ============================================================

try {
    $sepay = lm_sepay_config();

} catch (Throwable $e) {

    error_log(
        '[La Muse SePay IPN] Configuration error: '
        . $e->getMessage()
    );

    lm_sepay_ipn_log('configuration_error');

    lm_sepay_ipn_respond(503, [
        'success' => false,
        'message' => 'IPN is not configured',
    ]);
}

// ============================================================
// 9. KIỂM TRA MÔI TRƯỜNG
// ============================================================

$environment = $sepay['environment'] ?? '';

if (!in_array($environment, ['sandbox', 'live'], true)) {
    lm_sepay_ipn_log('rejected_environment');

    lm_sepay_ipn_respond(503, [
        'success' => false,
        'message' => 'Invalid payment environment',
    ]);
}

// ============================================================
// 10. XÁC THỰC IPN SECRET
// ============================================================

$expectedSecret = $sepay['ipn_secret'] ?? '';
$receivedSecret = $_SERVER['HTTP_X_SECRET_KEY'] ?? '';

if (
    !is_string($expectedSecret)
    || $expectedSecret === ''
    || !is_string($receivedSecret)
    || $receivedSecret === ''
    || !hash_equals($expectedSecret, $receivedSecret)
) {
    lm_sepay_ipn_log('rejected_authentication', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(401, [
        'success' => false,
        'message' => 'Unauthorized',
    ]);
}

lm_sepay_ipn_log('request_authenticated', [
    'environment' => $environment,
    'notification_type' => $payload['notification_type'] ?? '',
]);

// ============================================================
// 11. XỬ LÝ TRANSACTION VOID
// ============================================================

if (($payload['notification_type'] ?? '') === 'TRANSACTION_VOID') {

    // Không tự động hạ trạng thái đơn hàng đã thanh toán.
    // Hoàn tiền/đảo giao dịch cần quy trình riêng.

    lm_sepay_ipn_log('ignored_transaction_void', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(200, [
        'success' => true,
        'message' => 'Notification acknowledged',
    ]);
}

// ============================================================
// 12. KIỂM TRA CẤU TRÚC PAYLOAD
// ============================================================

$orderData = $payload['order'] ?? null;
$transactionData = $payload['transaction'] ?? null;

if (
    ($payload['notification_type'] ?? '') !== 'ORDER_PAID'
    || !is_array($orderData)
    || !is_array($transactionData)
) {
    lm_sepay_ipn_log('rejected_payload_shape', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid payment notification',
    ]);
}

// ============================================================
// 13. KIỂM TRA INVOICE NUMBER
// ============================================================

$invoiceValue = $orderData['order_invoice_number'] ?? null;

if (!is_string($invoiceValue)) {
    lm_sepay_ipn_log('rejected_invoice_number', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid invoice number',
    ]);
}

$invoiceNumber = trim($invoiceValue);

// Giới hạn 50 ký tự vì cột order_code của
// sepay_transactions có độ dài VARCHAR(50).
if (
    $invoiceNumber === ''
    || strlen($invoiceNumber) > 50
) {
    lm_sepay_ipn_log('rejected_invoice_number', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid invoice number',
    ]);
}

// ============================================================
// 14. KIỂM TRA TRANSACTION ID
// ============================================================

$transactionIdValue = $transactionData['id'] ?? null;

if (!is_string($transactionIdValue)) {
    lm_sepay_ipn_log('rejected_transaction_id', [
        'environment' => $environment,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid transaction ID',
    ]);
}

$providerTransactionId = trim($transactionIdValue);

if (
    $providerTransactionId === ''
    || strlen($providerTransactionId) > 70
    || !preg_match('/^[A-Za-z0-9_-]+$/', $providerTransactionId)
) {
    lm_sepay_ipn_log('rejected_transaction_id', [
        'environment' => $environment,
        'invoice_number' => $invoiceNumber,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid transaction ID',
    ]);
}

// Phân biệt ID theo môi trường.
$transactionId = 'pg-'
    . $environment
    . '-'
    . $providerTransactionId;

// Nhận diện ID Sandbox cũ.
$legacySandboxTransactionId = 'pg-' . $providerTransactionId;

// ============================================================
// 15. KIỂM TRA PHƯƠNG THỨC VÀ LOẠI GIAO DỊCH
// ============================================================

// BẢO MẬT BỔ SUNG:
// Chỉ nhận giao dịch chuyển khoản thanh toán thực sự.
$paymentMethod = strtoupper(
    trim((string) ($transactionData['payment_method'] ?? ''))
);

$transactionType = strtoupper(
    trim((string) ($transactionData['transaction_type'] ?? ''))
);

if (
    $paymentMethod !== 'BANK_TRANSFER'
    || $transactionType !== 'PAYMENT'
) {
    lm_sepay_ipn_log('rejected_payment_method_or_type', [
        'environment' => $environment,
        'invoice_number' => $invoiceNumber,
        'transaction_id' => $transactionId,
        'payment_method' => $paymentMethod,
        'transaction_type' => $transactionType,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Unsupported payment method or transaction type',
    ]);
}

// ============================================================
// 16. KIỂM TRA SỐ TIỀN VÀ TRẠNG THÁI
// ============================================================

$orderAmountCents = lm_sepay_ipn_cents(
    $orderData['order_amount'] ?? null
);

$transactionAmountCents = lm_sepay_ipn_cents(
    $transactionData['transaction_amount'] ?? null
);

$orderCurrency = strtoupper(
    trim((string) ($orderData['order_currency'] ?? ''))
);

$transactionCurrency = strtoupper(
    trim((string) ($transactionData['transaction_currency'] ?? ''))
);

$orderStatus = strtoupper(
    trim((string) ($orderData['order_status'] ?? ''))
);

$transactionStatus = strtoupper(
    trim((string) ($transactionData['transaction_status'] ?? ''))
);

if (
    $orderAmountCents === null
    || $transactionAmountCents === null
    || $orderAmountCents <= 0
    || $transactionAmountCents <= 0
    || $orderAmountCents % 100 !== 0
    || $transactionAmountCents % 100 !== 0
    || $orderAmountCents !== $transactionAmountCents
    || $orderCurrency !== 'VND'
    || $transactionCurrency !== 'VND'
    || $orderStatus !== 'CAPTURED'
    || $transactionStatus !== 'APPROVED'
) {
    lm_sepay_ipn_log('rejected_payment_values', [
        'environment' => $environment,
        'invoice_number' => $invoiceNumber,
        'transaction_id' => $transactionId,
    ]);

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Payment values do not confirm a successful VND payment',
    ]);
}

// ============================================================
// 17. KIỂM TRA NGÀY GIAO DỊCH
// ============================================================

$transactionDate = trim(
    (string) ($transactionData['transaction_date'] ?? '')
);

if ($transactionDate !== '') {

    $timestamp = strtotime($transactionDate);

    if ($timestamp === false) {
        $transactionDate = '';

    } else {
        $transactionDate = date(
            'Y-m-d H:i:s',
            $timestamp
        );
    }
}

// ============================================================
// 18. CHUẨN BỊ PAYLOAD AN TOÀN
// ============================================================

$safePayload = lm_sepay_ipn_safe_payload($payload);

$safePayload['environment'] = $environment;

$rawPayload = json_encode(
    $safePayload,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($rawPayload === false) {
    lm_sepay_ipn_log('rejected_payload_encoding');

    lm_sepay_ipn_respond(400, [
        'success' => false,
        'message' => 'Invalid payload encoding',
    ]);
}

// ============================================================
// 19. XỬ LÝ DATABASE
// ============================================================

try {

    $pdo->beginTransaction();

    // --------------------------------------------------------
    // 19.1. KIỂM TRA GIAO DỊCH ĐÃ ĐƯỢC GHI NHẬN
    // --------------------------------------------------------

    $existingStmt = $pdo->prepare("
        SELECT id
        FROM sepay_transactions
        WHERE transaction_id = :transaction_id
        LIMIT 1
        FOR UPDATE
    ");

    $existingStmt->execute([
        'transaction_id' => $transactionId,
    ]);

    if ($existingStmt->fetchColumn()) {

        $pdo->commit();

        lm_sepay_ipn_log('duplicate_acknowledged', [
            'environment' => $environment,
            'transaction_id' => $transactionId,
        ]);

        lm_sepay_ipn_respond(200, [
            'success' => true,
            'message' => 'Duplicate notification acknowledged',
        ]);
    }

    // --------------------------------------------------------
    // 19.2. KIỂM TRA ID SANDBOX CŨ
    // --------------------------------------------------------

    if ($environment === 'sandbox') {

        $legacyStmt = $pdo->prepare("
            SELECT id
            FROM sepay_transactions
            WHERE transaction_id = :legacy_transaction_id
            LIMIT 1
            FOR UPDATE
        ");

        $legacyStmt->execute([
            'legacy_transaction_id' => $legacySandboxTransactionId,
        ]);

        if ($legacyStmt->fetchColumn()) {

            $pdo->commit();

            lm_sepay_ipn_log('legacy_duplicate_acknowledged', [
                'environment' => $environment,
                'transaction_id' => $legacySandboxTransactionId,
            ]);

            lm_sepay_ipn_respond(200, [
                'success' => true,
                'message' => 'Legacy duplicate notification acknowledged',
            ]);
        }
    }

    // --------------------------------------------------------
    // 19.3. TÌM PAYMENT ATTEMPT THEO INVOICE VÀ ENVIRONMENT
    // --------------------------------------------------------

    $attemptStmt = $pdo->prepare("
        SELECT
            a.id AS attempt_id,
            a.order_id,
            a.invoice_number,
            a.amount AS attempt_amount,
            a.currency,
            a.environment,
            a.status AS attempt_status,

            d.ma_don_hang,
            d.user_id,
            d.thanh_tien,
            d.phuong_thuc_thanh_toan,
            d.trang_thai_thanh_toan,
            d.trang_thai_don_hang

        FROM sepay_payment_attempts a

        INNER JOIN don_hang d
            ON d.id = a.order_id

        WHERE a.invoice_number = :invoice_number
          AND a.environment = :environment

        LIMIT 1
        FOR UPDATE
    ");

    $attemptStmt->execute([
        'invoice_number' => $invoiceNumber,
        'environment' => $environment,
    ]);

    $attempt = $attemptStmt->fetch(PDO::FETCH_ASSOC);

    // --------------------------------------------------------
    // 19.4. ĐỐI CHIẾU PAYMENT ATTEMPT VÀ ĐƠN HÀNG
    // --------------------------------------------------------

    $matched = false;

    if ($attempt) {

        $attemptAmountCents = lm_sepay_ipn_cents(
            $attempt['attempt_amount']
        );

        $orderDatabaseAmountCents = lm_sepay_ipn_cents(
            $attempt['thanh_tien']
        );

        $matched =
            $attempt['environment'] === $environment
            && $attempt['currency'] === 'VND'
            && $attemptAmountCents !== null
            && $orderDatabaseAmountCents !== null
            && $attemptAmountCents === $orderAmountCents
            && $attemptAmountCents === $transactionAmountCents
            && $attemptAmountCents === $orderDatabaseAmountCents
            && $attempt['phuong_thuc_thanh_toan'] === 'bank_transfer'
            && $attempt['trang_thai_thanh_toan'] === 'unpaid'
            && $attempt['trang_thai_don_hang'] !== 'cancelled'
            && $attempt['attempt_status'] === 'created';
    }

    // --------------------------------------------------------
    // 19.5. GHI NHẬN GIAO DỊCH SEPAY
    // --------------------------------------------------------

    $insertStmt = $pdo->prepare("
        INSERT INTO sepay_transactions
        (
            transaction_id,
            order_id,
            order_code,
            amount,
            transfer_content,
            account_number,
            bank_code,
            transaction_type,
            transaction_date,
            raw_payload,
            status
        )
        VALUES
        (
            :transaction_id,
            :order_id,
            :order_code,
            :amount,
            :transfer_content,
            NULL,
            'SEPAY_GATEWAY',
            'PAYMENT_GATEWAY',
            :transaction_date,
            :raw_payload,
            :status
        )
    ");

    $insertStmt->execute([
        'transaction_id' => $transactionId,

        'order_id' => $attempt
            ? (int) $attempt['order_id']
            : null,

        'order_code' => $attempt
            ? (string) $attempt['ma_don_hang']
            : $invoiceNumber,

        'amount' => lm_sepay_ipn_decimal(
            $transactionAmountCents
        ),

        'transfer_content' => $invoiceNumber,

        'transaction_date' => $transactionDate !== ''
            ? $transactionDate
            : null,

        'raw_payload' => $rawPayload,

        'status' => $matched
            ? 'matched'
            : ($attempt ? 'invalid' : 'unmatched'),
    ]);

    // --------------------------------------------------------
    // 19.6. CHỈ CẬP NHẬT ĐƠN HÀNG KHI MATCH HỢP LỆ
    // --------------------------------------------------------

    if ($matched) {

        // Cập nhật payment attempt.
        $updateAttempt = $pdo->prepare("
            UPDATE sepay_payment_attempts
            SET status = 'paid'
            WHERE id = :id
              AND environment = :environment
              AND status = 'created'
        ");

        $updateAttempt->execute([
            'id' => (int) $attempt['attempt_id'],
            'environment' => $environment,
        ]);

        if ($updateAttempt->rowCount() !== 1) {
            throw new RuntimeException(
                'Payment attempt state changed before update.'
            );
        }

        // Cập nhật trạng thái đơn hàng.
        $updateOrder = $pdo->prepare("
            UPDATE don_hang
            SET
                trang_thai_thanh_toan = 'paid',
                nguon_thanh_toan = :source

            WHERE id = :id
              AND trang_thai_thanh_toan = 'unpaid'
              AND trang_thai_don_hang <> 'cancelled'
        ");

        $updateOrder->execute([
            'source' => $sepay['payment_source'],
            'id' => (int) $attempt['order_id'],
        ]);

        if ($updateOrder->rowCount() !== 1) {
            throw new RuntimeException(
                'Order state changed before payment update.'
            );
        }

        // ----------------------------------------------------
        // 19.7. THÔNG BÁO CHO KHÁCH HÀNG
        // ----------------------------------------------------

        lm_create_notification(
            $pdo,
            (int) $attempt['user_id'],
            'customer',
            'Thanh toán thành công · ' . $attempt['ma_don_hang'],
            'SePay đã xác nhận thanh toán đơn hàng '
                . $attempt['ma_don_hang']
                . '.',
            'payment_success',
            'thanhtoan.php?order=' . (int) $attempt['order_id']
        );
    }

    // --------------------------------------------------------
    // 19.8. COMMIT DATABASE
    // --------------------------------------------------------

    $pdo->commit();

    lm_sepay_ipn_log(
        $matched
            ? 'database_committed_paid'
            : 'database_committed_unmatched',
        [
            'environment' => $environment,
            'transaction_id' => $transactionId,
            'invoice_number' => $invoiceNumber,
        ]
    );

    lm_sepay_ipn_respond(200, [
        'success' => true,
        'message' => $matched
            ? 'Payment recorded'
            : 'Notification recorded for review',
    ]);

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Xử lý IPN trùng khi hai request đến đồng thời.
    if ($e->getCode() === '23000') {

        try {

            $duplicateCheck = $pdo->prepare("
                SELECT id
                FROM sepay_transactions
                WHERE transaction_id = :transaction_id
                LIMIT 1
            ");

            $duplicateCheck->execute([
                'transaction_id' => $transactionId,
            ]);

            if ($duplicateCheck->fetchColumn()) {

                lm_sepay_ipn_log('duplicate_race_acknowledged', [
                    'environment' => $environment,
                    'transaction_id' => $transactionId,
                ]);

                lm_sepay_ipn_respond(200, [
                    'success' => true,
                    'message' => 'Duplicate notification acknowledged',
                ]);
            }

        } catch (Throwable $duplicateError) {

            error_log(
                '[La Muse SePay IPN] Duplicate check error: '
                . $duplicateError->getMessage()
            );
        }
    }

    error_log(
        '[La Muse SePay IPN] Database error: '
        . $e->getMessage()
    );

    lm_sepay_ipn_log('database_error', [
        'environment' => $environment,
        'transaction_id' => $transactionId,
    ]);

    lm_sepay_ipn_respond(500, [
        'success' => false,
        'message' => 'Unable to record payment notification',
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        '[La Muse SePay IPN] Processing error: '
        . $e->getMessage()
    );

    lm_sepay_ipn_log('processing_error', [
        'environment' => $environment,
        'transaction_id' => $transactionId,
    ]);

    lm_sepay_ipn_respond(500, [
        'success' => false,
        'message' => 'Unable to process payment notification',
    ]);
}
