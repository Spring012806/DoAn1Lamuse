<?php
declare(strict_types=1);

// ============================================================
// 1. NẠP CẤU HÌNH VÀ HÀM THÔNG BÁO
// ============================================================

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/notification-helper.php';

header('Content-Type: application/json; charset=utf-8');

$sepayEnvironment = 'sandbox';


// ============================================================
// 2. HÀM GHI LOG
// ============================================================

function lm_sepay_bank_log(
    string $stage,
    array $details = []
): void {

    $entry = [
        'time' => date(DATE_ATOM),
        'channel' => 'bank_webhook',
        'stage' => $stage,
        'data' => $details
    ];

    $line = json_encode(
        $entry,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    if (
        $line === false ||
        file_put_contents(
            __DIR__ . '/sepay-test-log.txt',
            $line . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) === false
    ) {
        error_log(
            '[La Muse SePay] Cannot write webhook log.'
        );
    }
}


// ============================================================
// 3. HÀM CHUẨN HÓA SỐ TIỀN
// ============================================================

function lm_sepay_format_amount($amount): string
{
    return number_format(
        (float) $amount,
        2,
        '.',
        ''
    );
}


// ============================================================
// 4. HÀM KIỂM TRA NGÀY GIAO DỊCH
// ============================================================

function lm_sepay_valid_datetime($value): ?string
{
    if (!is_string($value) || trim($value) === '') {
        return null;
    }

    $date = DateTime::createFromFormat(
        '!Y-m-d H:i:s',
        trim($value)
    );

    $errors = DateTime::getLastErrors();

    if (
        $date === false ||
        (
            $errors !== false &&
            (
                $errors['warning_count'] > 0 ||
                $errors['error_count'] > 0
            )
        )
    ) {
        return null;
    }

    return $date->format('Y-m-d H:i:s');
}


// ============================================================
// 5. CHỈ NHẬN PHƯƠNG THỨC POST
// ============================================================

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {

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


// ============================================================
// 6. ĐỌC DỮ LIỆU JSON
// ============================================================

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


// ============================================================
// 7. XÁC THỰC BANK WEBHOOK
// ============================================================

// Sandbox mặc định sử dụng No_Authen.
// Khi chạy Live phải cấu hình phương thức xác thực riêng.

$bankAuthType = strtolower(trim(
    (string) (getenv('SEPAY_BANK_WEBHOOK_AUTH_TYPE') ?: '')
));

if (
    $bankAuthType === '' &&
    $sepayEnvironment === 'sandbox'
) {
    $bankAuthType = 'none';
}

$authenticated = false;


// 7.1. Không xác thực - chỉ cho phép Sandbox.

if (
    $sepayEnvironment === 'sandbox' &&
    $bankAuthType === 'none'
) {
    $authenticated = true;
}


// 7.2. Xác thực bằng API Key.

elseif ($bankAuthType === 'api_key') {

    $expectedApiKey = trim(
        (string) (getenv('SEPAY_BANK_WEBHOOK_API_KEY') ?: '')
    );

    $authorization = (string) (
        $_SERVER['HTTP_AUTHORIZATION'] ?? ''
    );

    $providedApiKey = str_starts_with(
        $authorization,
        'Apikey '
    )
        ? trim(substr($authorization, 7))
        : '';

    $authenticated = (
        $expectedApiKey !== '' &&
        $providedApiKey !== '' &&
        hash_equals(
            $expectedApiKey,
            $providedApiKey
        )
    );
}


// 7.3. Xác thực bằng HMAC SHA256.

elseif ($bankAuthType === 'hmac_sha256') {

    $webhookSecret = trim(
        (string) (getenv('SEPAY_WEBHOOK_SECRET') ?: '')
    );

    $signature = (string) (
        $_SERVER['HTTP_X_SEPAY_SIGNATURE'] ?? ''
    );

    $timestamp = (string) (
        $_SERVER['HTTP_X_SEPAY_TIMESTAMP'] ?? ''
    );

    $timestampValue = ctype_digit($timestamp)
        ? (int) $timestamp
        : 0;

    $expectedSignature = (
        $webhookSecret !== '' &&
        $timestampValue > 0
    )
        ? 'sha256=' . hash_hmac(
            'sha256',
            $timestamp . '.' . $rawData,
            $webhookSecret
        )
        : '';

    $authenticated = (
        $expectedSignature !== '' &&
        abs(time() - $timestampValue) <= 300 &&
        hash_equals(
            $expectedSignature,
            $signature
        )
    );
}


// 7.4. Từ chối nếu xác thực thất bại.

if (!$authenticated) {

    lm_sepay_bank_log('rejected_authentication', [
        'environment' => $sepayEnvironment,
        'auth_type' => $bankAuthType
    ]);

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}


// ============================================================
// 8. GIẢI MÃ JSON
// ============================================================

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


// ============================================================
// 9. CHỈ XỬ LÝ TIỀN VÀO
// ============================================================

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


// ============================================================
// 10. XỬ LÝ GIAO DỊCH
// ============================================================

try {

    // --------------------------------------------------------
    // 10.1. LẤY THÔNG TIN GIAO DỊCH
    // --------------------------------------------------------

    $sepayId = trim(
        (string) ($data['id'] ?? '')
    );

    $referenceCode = trim(
        (string) ($data['referenceCode'] ?? '')
    );

    if ($sepayId === '' && $referenceCode === '') {
        throw new RuntimeException(
            'Missing SePay transaction ID'
        );
    }

    // Ưu tiên ID giao dịch SePay.
    $transactionId = 'sandbox-' . (
        $sepayId !== '' ? $sepayId : $referenceCode
    );

    $amountRaw = $data['transferAmount'] ?? null;

    if (
        !is_numeric($amountRaw) ||
        (float) $amountRaw <= 0
    ) {
        throw new RuntimeException(
            'Invalid transfer amount'
        );
    }

    $amount = lm_sepay_format_amount($amountRaw);

    $content = trim((string) (
        $data['content'] ??
        $data['description'] ??
        ''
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

    $transactionDate = lm_sepay_valid_datetime(
        $data['transactionDate'] ?? null
    );

    if (
        $accountNumber === '' ||
        $bankCode === ''
    ) {
        throw new RuntimeException(
            'Missing bank transaction data'
        );
    }

    $rawPayload = json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    if ($rawPayload === false) {
        throw new RuntimeException(
            'Cannot encode transaction payload'
        );
    }


    // --------------------------------------------------------
    // 10.2. GHI LOG GIAO DỊCH
    // --------------------------------------------------------

    $logContent =
        date('Y-m-d H:i:s') .
        ' | ' .
        $rawPayload .
        PHP_EOL;

    if (
        file_put_contents(
            __DIR__ . '/sepay-test-log.txt',
            $logContent,
            FILE_APPEND | LOCK_EX
        ) === false
    ) {
        throw new RuntimeException(
            'Cannot write transaction log'
        );
    }


    // --------------------------------------------------------
    // 10.3. BẮT ĐẦU TRANSACTION DATABASE
    // --------------------------------------------------------

    $pdo->beginTransaction();


    // --------------------------------------------------------
    // 10.4. TẠO BẢN GHI HOẶC LẤY GIAO DỊCH ĐÃ TỒN TẠI
    // --------------------------------------------------------

    // transaction_id có UNIQUE nên một giao dịch chỉ có
    // một bản ghi trong database.
    //
    // Nếu SePay gửi lại cùng ID, không tạo thêm bản ghi.

    $insertTransaction = $pdo->prepare("
        INSERT INTO sepay_transactions (
            transaction_id,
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
            :amount,
            :transfer_content,
            :account_number,
            :bank_code,
            :transaction_type,
            :transaction_date,
            :raw_payload,
            'received'
        )
        ON DUPLICATE KEY UPDATE
            id = LAST_INSERT_ID(id)
    ");

    $insertTransaction->execute([
        ':transaction_id' => $transactionId,
        ':amount' => $amount,
        ':transfer_content' => $content,
        ':account_number' => $accountNumber,
        ':bank_code' => $bankCode,
        ':transaction_type' => $transactionType,
        ':transaction_date' => $transactionDate,
        ':raw_payload' => $rawPayload
    ]);


    // Đọc bản ghi và khóa trong transaction hiện tại.

    $checkTransaction = $pdo->prepare("
        SELECT *
        FROM sepay_transactions
        WHERE transaction_id = :transaction_id
        LIMIT 1
        FOR UPDATE
    ");

    $checkTransaction->execute([
        ':transaction_id' => $transactionId
    ]);

    $existingTransaction = $checkTransaction->fetch(
        PDO::FETCH_ASSOC
    );

    if (!$existingTransaction) {
        throw new RuntimeException(
            'Cannot read transaction record'
        );
    }


    // --------------------------------------------------------
    // 10.5. KIỂM TRA GIAO DỊCH ĐÃ ĐƯỢC XỬ LÝ THÀNH CÔNG
    // --------------------------------------------------------

    if ($existingTransaction['status'] === 'matched') {

        $pdo->commit();

        lm_sepay_bank_log('duplicate_already_matched', [
            'transaction_id' => $transactionId
        ]);

        http_response_code(200);

        echo json_encode([
            'success' => true,
            'duplicate' => true,
            'transaction_id' => $transactionId,
            'transaction_status' => 'matched',
            'order_updated' => false,
            'message' => 'Transaction already processed'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }


    // --------------------------------------------------------
    // 10.6. TÌM MÃ ĐƠN HÀNG TRONG NỘI DUNG CHUYỂN KHOẢN
    // --------------------------------------------------------

    $matchedOrder = null;
    $newStatus = 'unmatched';

    if ($content !== '') {

        // Lấy những đơn hàng có mã xuất hiện trong nội dung.
        $orderQuery = $pdo->prepare("
            SELECT
                id,
                ma_don_hang,
                user_id,
                thanh_tien,
                phuong_thuc_thanh_toan,
                trang_thai_thanh_toan,
                trang_thai_don_hang
            FROM don_hang
            WHERE LOCATE(ma_don_hang, :content) > 0
            FOR UPDATE
        ");

        $orderQuery->execute([
            ':content' => $content
        ]);

        $candidateOrders = $orderQuery->fetchAll(
            PDO::FETCH_ASSOC
        );


        // Kiểm tra ranh giới mã đơn hàng.

        $validCandidates = [];

        foreach ($candidateOrders as $candidate) {

            $orderCode = (string) $candidate['ma_don_hang'];

            $pattern =
                '/(?<![A-Za-z0-9])' .
                preg_quote($orderCode, '/') .
                '(?![A-Za-z0-9])/i';

            if (preg_match($pattern, $content) === 1) {
                $validCandidates[] = $candidate;
            }
        }


        // Chỉ chấp nhận duy nhất một mã đơn hàng.

        if (count($validCandidates) === 1) {

            $matchedOrder = $validCandidates[0];

            $isValidOrder =
                $matchedOrder['phuong_thuc_thanh_toan']
                    === 'bank_transfer'
                &&
                $matchedOrder['trang_thai_thanh_toan']
                    === 'unpaid'
                &&
                $matchedOrder['trang_thai_don_hang']
                    !== 'cancelled';

            $orderAmount = lm_sepay_format_amount(
                $matchedOrder['thanh_tien']
            );


            // Kiểm tra phương thức, trạng thái và số tiền.

            if (
                $isValidOrder &&
                $amount === $orderAmount
            ) {

                // --------------------------------------------
                // 10.7. CẬP NHẬT ĐƠN HÀNG
                // --------------------------------------------

                $updateOrder = $pdo->prepare("
                    UPDATE don_hang
                    SET
                        trang_thai_thanh_toan = 'paid',
                        nguon_thanh_toan = 'sepay_sandbox'
                    WHERE
                        id = :order_id
                        AND phuong_thuc_thanh_toan = 'bank_transfer'
                        AND trang_thai_thanh_toan = 'unpaid'
                        AND trang_thai_don_hang <> 'cancelled'
                ");

                $updateOrder->execute([
                    ':order_id' => $matchedOrder['id']
                ]);


                // Chỉ được coi là thành công nếu cập nhật
                // thực sự tác động đúng một đơn hàng.

                if ($updateOrder->rowCount() === 1) {

                    $newStatus = 'matched';


                    // ----------------------------------------
                    // 10.8. GỬI THÔNG BÁO CHO KHÁCH HÀNG
                    // ----------------------------------------

                    // Lấy thông tin đơn hàng vừa thanh toán.
                    $orderId = (int) $matchedOrder['id'];

                    $orderCode = (string) $matchedOrder['ma_don_hang'];


                    // Tiêu đề thông báo có mã đơn hàng.
                    $notificationTitle =
                        'Thanh toán thành công · ' . $orderCode;


                    // Nội dung thông báo.
                    $notificationMessage =
                        'Đơn hàng ' . $orderCode .
                        ' đã được thanh toán thành công. ' .
                        'La Muse cảm ơn bạn đã lựa chọn chúng tôi!';


                    // Đường dẫn xem chi tiết đơn hàng.
                    $notificationLink =
                        'thanhtoan.php?order=' . $orderId;


                    // Tạo thông báo cho khách hàng.
                    lm_create_notification(
                        $pdo,
                        (int) $matchedOrder['user_id'],
                        'customer',
                        $notificationTitle,
                        $notificationMessage,
                        'payment_success',
                        $notificationLink
                    );

                } else {

                    $newStatus = 'invalid';
                }

            } else {

                // Có mã đơn nhưng không đủ điều kiện
                // hoặc số tiền không khớp.

                $newStatus = 'invalid';
            }

        } elseif (count($validCandidates) > 1) {

            // Nội dung chứa nhiều mã đơn khác nhau.
            // Không tự ý chọn một đơn hàng.

            $newStatus = 'invalid';
            $matchedOrder = null;
        }
    }


    // --------------------------------------------------------
    // 10.9. CẬP NHẬT BẢN GHI GIAO DỊCH
    // --------------------------------------------------------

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

        ':raw_payload' => $rawPayload,

        ':status' => $newStatus,

        ':transaction_id' => $transactionId
    ]);


    // --------------------------------------------------------
    // 10.10. HOÀN TẤT DATABASE
    // --------------------------------------------------------

    // Cập nhật đơn hàng, giao dịch và thông báo
    // trong cùng một transaction.
    //
    // Nếu bất kỳ thao tác nào lỗi, tất cả được rollback.

    $pdo->commit();


    // --------------------------------------------------------
    // 10.11. GHI LOG KẾT QUẢ
    // --------------------------------------------------------

    lm_sepay_bank_log('database_committed', [
        'transaction_id' => $transactionId,
        'status' => $newStatus,
        'order_code' => $matchedOrder['ma_don_hang'] ?? null
    ]);


    // --------------------------------------------------------
    // 10.12. TRẢ KẾT QUẢ CHO SEPAY
    // --------------------------------------------------------

    http_response_code(200);

    echo json_encode([
        'success' => true,
        'environment' => $sepayEnvironment,
        'transaction_id' => $transactionId,
        'transaction_status' => $newStatus,
        'order_matched' => $newStatus === 'matched',
        'order_code' => $matchedOrder['ma_don_hang'] ?? null,
        'order_id' => $matchedOrder['id'] ?? null,
        'order_updated' => $newStatus === 'matched',
        'message' => $newStatus === 'matched'
            ? 'Payment confirmed successfully'
            : (
                $newStatus === 'invalid'
                    ? 'Transaction is invalid or does not satisfy order conditions'
                    : 'Transaction received but no order was matched'
            )
    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $e) {

    // --------------------------------------------------------
    // 11. XỬ LÝ LỖI
    // --------------------------------------------------------

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log(
        '[La Muse SePay Webhook] ' . $e->getMessage()
    );

    lm_sepay_bank_log('processing_error', [
        'message' => $e->getMessage()
    ]);

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Internal server error'
    ], JSON_UNESCAPED_UNICODE);
}
