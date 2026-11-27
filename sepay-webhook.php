<?php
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

// ==========================================
// 1. CHỈ NHẬN POST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Empty request'
    ]);

    exit;
}

$data = json_decode($rawData, true);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON'
    ]);

    exit;
}

// Chỉ xử lý tiền vào.
if (($data['transferType'] ?? '') !== 'in') {
    http_response_code(200);

    echo json_encode([
        'success' => true,
        'message' => 'Ignored non-incoming transaction'
    ]);

    exit;
}

try {

    // ==========================================
    // 3. LẤY THÔNG TIN GIAO DỊCH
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
    // 4. GHI FILE LOG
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
    // 5. BẮT ĐẦU GIAO DỊCH DATABASE
    // ==========================================

    $pdo->beginTransaction();

    // Kiểm tra giao dịch đã tồn tại chưa.
    // FOR UPDATE giúp khóa bản ghi khi xử lý đồng thời.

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
    // 6. TÌM ĐƠN HÀNG THEO NỘI DUNG CHUYỂN KHOẢN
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
    // 7. LƯU HOẶC CẬP NHẬT GIAO DỊCH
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
    // 8. HOÀN TẤT DATABASE
    // ==========================================

    $pdo->commit();

    // ==========================================
    // 9. TRẢ KẾT QUẢ CHO SEPAY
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

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Internal server error'
    ], JSON_UNESCAPED_UNICODE);
}
