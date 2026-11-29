<?php
/**
 * Tiếp nhận webhook giao dịch ngân hàng, xác thực dữ liệu và xử lý tiền vào.
 */
declare(strict_types=1);

/**
 * La Muse - SePay Webhook
 * GIAI ĐOẠN KIỂM THỬ SANDBOX
 *
 * Chức năng:
 * 1. Nhận webhook từ SePay.
 * 2. Ghi dữ liệu vào sepay-test-log.txt.
 * 3. Lưu giao dịch vào sepay_transactions.
 * 4. Tự động đối chiếu mã đơn hàng và số tiền.
 * 5. Không tự động cập nhật đơn hàng thành paid.
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$sepayEnvironment = 'sandbox';
$logFile = __DIR__ . '/sepay-test-log.txt';

/**
 * Ghi log hoạt động của Bank Webhook.
 */
function lm_sepay_bank_log(string $stage, array $details = []): void
{
    $entry = [
        'time' => date(DATE_ATOM),
        'channel' => 'bank_webhook',
        'stage' => $stage,
        'data' => $details,
    ];

    $line = json_encode(
        $entry,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if (
        $line === false ||
        file_put_contents(
            __DIR__ . '/sepay-test-log.txt',
            $line . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) === false
    ) {
        error_log('[La Muse SePay Bank Webhook] Cannot write sepay-test-log.txt.');
    }
}

// ==========================================
// 1. CHỈ NHẬN POST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    lm_sepay_bank_log('rejected_method', [
        'method' => $_SERVER['REQUEST_METHOD'] ?? ''
    ]);

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);

    exit;
}

// ==========================================
// 2. ĐỌC VÀ KIỂM TRA JSON
// ==========================================

$rawData = file_get_contents('php://input');

if ($rawData === false || $rawData === '') {
    lm_sepay_bank_log('rejected_empty_request');

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Empty request'
    ]);

    exit;
}

// ==========================================
// 3. XÁC THỰC BANK WEBHOOK
// ==========================================

// SePay Sandbox hiện tại đang cấu hình No_Authen.
//
// Nếu chưa khai báo biến môi trường xác thực,
// chỉ Sandbox mới mặc định sử dụng chế độ none.
//
// Khi chạy Live, bắt buộc cấu hình api_key
// hoặc hmac_sha256.

$bankAuthType = strtolower(trim(
    (string) (getenv('SEPAY_BANK_WEBHOOK_AUTH_TYPE') ?: '')
));

// Mặc định No_Authen chỉ dành cho Sandbox.
if ($bankAuthType === '' && $sepayEnvironment === 'sandbox') {
    $bankAuthType = 'none';
}

$authenticated = false;

// 3.1. Không xác thực: chỉ cho phép Sandbox.
if (
    $sepayEnvironment === 'sandbox' &&
    $bankAuthType === 'none'
) {
    $authenticated = true;
}

// 3.2. Xác thực bằng API Key.
elseif ($bankAuthType === 'api_key') {
    $expectedApiKey = trim(
        (string) (getenv('SEPAY_BANK_WEBHOOK_API_KEY') ?: '')
    );

    $authorization = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? '');

    $providedApiKey = str_starts_with($authorization, 'Apikey ')
        ? trim(substr($authorization, 7))
        : '';

    $authenticated = $expectedApiKey !== ''
        && $providedApiKey !== ''
        && hash_equals($expectedApiKey, $providedApiKey);
}

// 3.3. Xác thực bằng HMAC SHA256.
elseif ($bankAuthType === 'hmac_sha256') {
    $webhookSecret = trim(
        (string) (getenv('SEPAY_WEBHOOK_SECRET') ?: '')
    );

    $signature = (string) ($_SERVER['HTTP_X_SEPAY_SIGNATURE'] ?? '');
    $timestamp = (string) ($_SERVER['HTTP_X_SEPAY_TIMESTAMP'] ?? '');

    $timestampValue = ctype_digit($timestamp)
        ? (int) $timestamp
        : 0;

    $expectedSignature = $webhookSecret !== '' && $timestampValue > 0
        ? 'sha256=' . hash_hmac(
            'sha256',
            $timestamp . '.' . $rawData,
            $webhookSecret
        )
        : '';

    $authenticated = $expectedSignature !== ''
        && abs(time() - $timestampValue) <= 300
        && hash_equals($expectedSignature, $signature);
}

// 3.4. Từ chối nếu xác thực thất bại.
if (!$authenticated) {
    error_log('[La Muse SePay Bank Webhook] Authentication rejected.');

    lm_sepay_bank_log('rejected_authentication', [
        'environment' => $sepayEnvironment,
        'auth_type' => $bankAuthType !== '' ? $bankAuthType : 'not_set',
    ]);

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// ==========================================
// 4. GIẢI MÃ VÀ KIỂM TRA DỮ LIỆU
// ==========================================

$data = json_decode($rawData, true);

if (!is_array($data)) {
    lm_sepay_bank_log('rejected_json');

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON'
    ]);

    exit;
}

// Chỉ xử lý tiền vào.
if (($data['transferType'] ?? '') !== 'in') {
    lm_sepay_bank_log('ignored_non_incoming', [
        'transaction_id' => $data['id'] ?? null
    ]);

    http_response_code(200);

    echo json_encode([
        'success' => true,
        'message' => 'Ignored non-incoming transaction'
    ]);

    exit;
}

try {

    // ==========================================
    // 5. LẤY THÔNG TIN GIAO DỊCH
    // ==========================================

    $sepayId = trim((string) ($data['id'] ?? ''));

    $referenceCode = trim(
        (string) ($data['referenceCode'] ?? '')
    );

    $transactionId = 'sandbox-' . (
        $sepayId !== '' ? $sepayId : $referenceCode
    );

    $amountRaw = $data['transferAmount'] ?? null;

    if (
        !is_numeric($amountRaw) ||
        (float) $amountRaw <= 0
    ) {
        throw new RuntimeException('Invalid transfer amount');
    }

    // Chuẩn hóa số tiền thành chuỗi 2 chữ số thập phân.
    $amount = number_format(
        (float) $amountRaw,
        2,
        '.',
        ''
    );

    $content = trim((string) (
        $data['content'] ?? $data['description'] ?? ''
    ));

    $accountNumber = trim(
        (string) ($data['accountNumber'] ?? '')
    );

    $bankCode = trim(
        (string) ($data['gateway'] ?? '')
    );

    $transactionType = trim(
        (string) ($data['transferType'] ?? '')
    );

    $transactionDate = $data['transactionDate'] ?? null;

    if (
        $transactionId === 'sandbox-' ||
        $accountNumber === '' ||
        $bankCode === ''
    ) {
        throw new RuntimeException('Missing transaction data');
    }

    // ==========================================
    // 6. GHI DỮ LIỆU GIAO DỊCH VÀO FILE LOG
    // ==========================================

    $logContent =
        date('Y-m-d H:i:s')
        . ' | '
        . json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        )
        . PHP_EOL;

    if (
        file_put_contents(
            $logFile,
            $logContent,
            FILE_APPEND | LOCK_EX
        ) === false
    ) {
        throw new RuntimeException('Cannot write log file');
    }

    // ==========================================
    // 7. BẮT ĐẦU GIAO DỊCH DATABASE
    // ==========================================

    $pdo->beginTransaction();

    // Kiểm tra giao dịch đã tồn tại chưa.
    $checkTransaction = $pdo->prepare("
        SELECT id
        FROM sepay_transactions
        WHERE transaction_id = :transaction_id
        FOR UPDATE
    ");

    $checkTransaction->execute([
        ':transaction_id' => $transactionId
    ]);

    $existingTransaction = $checkTransaction->fetch();

    // ==========================================
    // 8. TÌM ĐƠN HÀNG THEO NỘI DUNG CHUYỂN KHOẢN
    // ==========================================

    $matchedOrder = null;
    $newStatus = 'unmatched';

    if ($content !== '') {

        $orderQuery = $pdo->prepare("
            SELECT
                id,
                ma_don_hang,
                thanh_tien,
                phuong_thuc_thanh_toan,
                trang_thai_thanh_toan,
                trang_thai_don_hang
            FROM don_hang
            WHERE ma_don_hang = :order_code
            LIMIT 1
            FOR UPDATE
        ");

        $orderQuery->execute([
            ':order_code' => $content
        ]);

        $order = $orderQuery->fetch();

        if ($order !== false) {

            // Chỉ ghép đơn chuyển khoản,
            // chưa thanh toán và chưa bị hủy.

            $isValidOrder =
                $order['phuong_thuc_thanh_toan'] === 'bank_transfer'
                && $order['trang_thai_thanh_toan'] === 'unpaid'
                && $order['trang_thai_don_hang'] !== 'cancelled';

            // So sánh chính xác số tiền.
            $orderAmount = number_format(
                (float) $order['thanh_tien'],
                2,
                '.',
                ''
            );

            if (
                $isValidOrder &&
                $amount === $orderAmount
            ) {
                $matchedOrder = $order;
                $newStatus = 'matched';
            }
        }
    }

    // ==========================================
    // 9. LƯU HOẶC CẬP NHẬT GIAO DỊCH
    // ==========================================

    if ($existingTransaction !== false) {

        // Giao dịch đã tồn tại:
        // Cập nhật lại để hỗ trợ đối chiếu giao dịch cũ.

        $updateTransaction = $pdo->prepare("
            UPDATE sepay_transactions
            SET
                order_id = :order_id,
                order_code = :order_code,
                amount = :amount,
                transfer_content = :transfer_content,
                account_number = :account_number,
                bank_code = :bank_code,
                transaction_type = :transaction_type,
                transaction_date = :transaction_date,
                raw_payload = :raw_payload,
                status = :status
            WHERE transaction_id = :transaction_id
        ");

        $updateTransaction->execute([
            ':order_id' => $matchedOrder['id'] ?? null,
            ':order_code' => $matchedOrder['ma_don_hang'] ?? null,
            ':amount' => $amount,
            ':transfer_content' => $content,
            ':account_number' => $accountNumber,
            ':bank_code' => $bankCode,
            ':transaction_type' => $transactionType,
            ':transaction_date' => $transactionDate,
            ':raw_payload' => json_encode(
                $data,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            ),
            ':status' => $newStatus,
            ':transaction_id' => $transactionId
        ]);

    } else {

        // Giao dịch mới:
        // Thêm bản ghi vào database.

        $insertTransaction = $pdo->prepare("
            INSERT INTO sepay_transactions (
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
            ) VALUES (
                :transaction_id,
                :order_id,
                :order_code,
                :amount,
                :transfer_content,
                :account_number,
                :bank_code,
                :transaction_type,
                :transaction_date,
                :raw_payload,
                :status
            )
        ");

        $insertTransaction->execute([
            ':transaction_id' => $transactionId,
            ':order_id' => $matchedOrder['id'] ?? null,
            ':order_code' => $matchedOrder['ma_don_hang'] ?? null,
            ':amount' => $amount,
            ':transfer_content' => $content,
            ':account_number' => $accountNumber,
            ':bank_code' => $bankCode,
            ':transaction_type' => $transactionType,
            ':transaction_date' => $transactionDate,
            ':raw_payload' => json_encode(
                $data,
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            ),
            ':status' => $newStatus
        ]);
    }

    // ==========================================
    // 10. HOÀN TẤT DATABASE
    // ==========================================

    $pdo->commit();

    lm_sepay_bank_log('database_committed', [
        'transaction_id' => $transactionId,
        'status' => $newStatus,
        'order_code' => $matchedOrder['ma_don_hang'] ?? null,
    ]);

    // ==========================================
    // 11. TRẢ KẾT QUẢ CHO SEPAY
    // ==========================================

    http_response_code(200);

    echo json_encode([
        'success' => true,
        'environment' => $sepayEnvironment,
        'transaction_id' => $transactionId,
        'transaction_status' => $newStatus,
        'order_matched' => $matchedOrder !== null,
        'order_code' => $matchedOrder['ma_don_hang'] ?? null,
        'order_id' => $matchedOrder['id'] ?? null,
        'order_updated' => false,
        'message' => $matchedOrder !== null
            ? 'Sandbox transaction matched successfully'
            : 'Transaction received but not matched'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    // Nếu xảy ra lỗi, hoàn tác database.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        'SePay webhook error: ' . $e->getMessage()
    );

    lm_sepay_bank_log('database_or_processing_error', [
        'message' => $e->getMessage()
    ]);

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Internal server error'
    ], JSON_UNESCAPED_UNICODE);
}
