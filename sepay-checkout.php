<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sepay-config.php';

// ============================================================
// 1. KIỂM TRA ĐĂNG NHẬP
// ============================================================

if (!lm_is_logged_in()) {
    $_SESSION['lm_after_login'] = 'thanhtoan.php';

    header('Location: login.php');
    exit;
}

// ============================================================
// 2. CHỈ CHẤP NHẬN POST
// ============================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');

    exit('Method not allowed');
}

// ============================================================
// 3. KIỂM TRA ORDER ID VÀ CSRF
// ============================================================

$orderId = filter_var(
    $_POST['order_id'] ?? null,
    FILTER_VALIDATE_INT
);

$postedToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['lm_checkout_csrf'] ?? '';

if (
    $orderId === false
    || $orderId === null
    || $orderId < 1
    || !is_string($postedToken)
    || !is_string($sessionToken)
    || $sessionToken === ''
    || !hash_equals($sessionToken, $postedToken)
) {
    http_response_code(400);

    exit(
        'Yêu cầu thanh toán không hợp lệ. '
        . 'Vui lòng tải lại trang.'
    );
}

// ============================================================
// 4. KHỞI TẠO CHECKOUT
// ============================================================

$sepay = [];
$fields = [];

try {

    // --------------------------------------------------------
    // 4.1. ĐỌC CẤU HÌNH SEPAY
    // --------------------------------------------------------

    $sepay = lm_sepay_config();

    $environment = $sepay['environment'] ?? '';

    if (!in_array($environment, ['sandbox', 'live'], true)) {
        throw new RuntimeException(
            'Môi trường SePay không hợp lệ.'
        );
    }

    if (
        !is_string($sepay['merchant_id'] ?? null)
        || $sepay['merchant_id'] === ''
        || !is_string($sepay['merchant_secret'] ?? null)
        || $sepay['merchant_secret'] === ''
        || !is_string($sepay['public_base_url'] ?? null)
        || $sepay['public_base_url'] === ''
        || !is_string($sepay['checkout_url'] ?? null)
        || $sepay['checkout_url'] === ''
    ) {
        throw new RuntimeException(
            'Thiếu cấu hình Checkout SePay.'
        );
    }

    // --------------------------------------------------------
    // 4.2. XÁC MINH CHECKOUT URL THEO MÔI TRƯỜNG
    // --------------------------------------------------------

    $expectedCheckoutUrl = (
        $environment === 'sandbox'
    )
        ? 'https://pay-sandbox.sepay.vn/v1/checkout/init'
        : 'https://pay.sepay.vn/v1/checkout/init';

    if (!hash_equals(
        $expectedCheckoutUrl,
        $sepay['checkout_url']
    )) {
        throw new RuntimeException(
            'Checkout URL không tương ứng với môi trường.'
        );
    }

    // --------------------------------------------------------
    // 4.3. KIỂM TRA PUBLIC BASE URL
    // --------------------------------------------------------

    $publicBaseUrl = rtrim(
        trim($sepay['public_base_url']),
        '/'
    );

    $publicParts = parse_url($publicBaseUrl);

    if (
        !is_array($publicParts)
        || strtolower(
            (string) ($publicParts['scheme'] ?? '')
        ) !== 'https'
        || empty($publicParts['host'])
        || !empty($publicParts['user'])
        || !empty($publicParts['pass'])
        || isset($publicParts['query'])
        || isset($publicParts['fragment'])
    ) {
        throw new RuntimeException(
            'Public Base URL không hợp lệ.'
        );
    }

    // --------------------------------------------------------
    // 4.4. BẮT ĐẦU TRANSACTION DATABASE
    // --------------------------------------------------------

    $pdo->beginTransaction();

    // Khóa đơn hàng.
    // Các yêu cầu Checkout đồng thời của cùng đơn hàng
    // sẽ phải chờ nhau tại đây.
    $orderStmt = $pdo->prepare("
        SELECT
            id,
            ma_don_hang,
            user_id,
            thanh_tien,
            phuong_thuc_thanh_toan,
            trang_thai_thanh_toan,
            trang_thai_don_hang
        FROM don_hang
        WHERE id = :id
          AND user_id = :user_id
        FOR UPDATE
    ");

    $orderStmt->execute([
        'id' => $orderId,
        'user_id' => (int) $_SESSION['user_id'],
    ]);

    $order = $orderStmt->fetch(PDO::FETCH_ASSOC);

    // --------------------------------------------------------
    // 4.5. KIỂM TRA ĐIỀU KIỆN ĐƠN HÀNG
    // --------------------------------------------------------

    if (!$order) {
        throw new DomainException(
            'Không tìm thấy đơn hàng hoặc bạn không có quyền truy cập.'
        );
    }

    if (
        $order['phuong_thuc_thanh_toan'] !== 'bank_transfer'
        || $order['trang_thai_thanh_toan'] !== 'unpaid'
        || $order['trang_thai_don_hang'] === 'cancelled'
    ) {
        throw new DomainException(
            'Đơn hàng không còn đủ điều kiện thanh toán.'
        );
    }

    // --------------------------------------------------------
    // 4.6. NGĂN TẠO NHIỀU PHIÊN THANH TOÁN
    // --------------------------------------------------------

    // Kiểm tra tất cả môi trường, không chỉ môi trường hiện tại.
    //
    // Nếu còn bất kỳ attempt "created" nào:
    // - Không tạo invoice mới.
    // - Không tự động hủy attempt cũ.
    // - Không thay đổi dữ liệu Sandbox hoặc Live.
    //
    // Việc khóa đơn hàng ở bước 4.4 giúp ngăn hai yêu cầu
    // cùng tạo attempt cho một đơn hàng tại cùng thời điểm.

    $activeAttemptStmt = $pdo->prepare("
        SELECT
            id,
            invoice_number,
            environment,
            created_at
        FROM sepay_payment_attempts
        WHERE order_id = :order_id
          AND status = 'created'
        ORDER BY id DESC
        LIMIT 1
        FOR UPDATE
    ");

    $activeAttemptStmt->execute([
        'order_id' => (int) $order['id'],
    ]);

    $activeAttempt = $activeAttemptStmt->fetch(
        PDO::FETCH_ASSOC
    );

    if ($activeAttempt) {

        throw new DomainException(
            'Đơn hàng đang có một phiên thanh toán chưa được '
            . 'xác nhận kết quả. Vui lòng không tạo phiên mới. '
            . 'Mã phiên: '
            . $activeAttempt['invoice_number']
        );
    }

    // --------------------------------------------------------
    // 4.7. KIỂM TRA SỐ TIỀN VND KHÔNG DÙNG FLOAT
    // --------------------------------------------------------

    $amountRaw = trim(
        (string) $order['thanh_tien']
    );

    if (
        !preg_match(
            '/^([0-9]+)(?:\.([0-9]{1,2}))?$/',
            $amountRaw,
            $amountMatches
        )
    ) {
        throw new RuntimeException(
            'Định dạng số tiền đơn hàng không hợp lệ.'
        );
    }

    $integerPart = $amountMatches[1];
    $decimalPart = $amountMatches[2] ?? '';

    // VND không chấp nhận phần thập phân khác 0.
    if (
        $decimalPart !== ''
        && preg_match('/[^0]/', $decimalPart)
    ) {
        throw new RuntimeException(
            'Số tiền VND không được có phần thập phân.'
        );
    }

    $integerPart = ltrim($integerPart, '0');

    if ($integerPart === '') {
        $integerPart = '0';
    }

    // DECIMAL(12,2) tối đa 10 chữ số phần nguyên.
    if (strlen($integerPart) > 10) {
        throw new RuntimeException(
            'Số tiền đơn hàng vượt giới hạn cho phép.'
        );
    }

    $amount = (int) $integerPart;

    if ($amount <= 0) {
        throw new RuntimeException(
            'Số tiền thanh toán phải lớn hơn 0.'
        );
    }

    // --------------------------------------------------------
    // 4.8. TẠO INVOICE NUMBER
    // --------------------------------------------------------

    $invoiceNumber = 'LM'
        . (int) $order['id']
        . '-'
        . strtoupper(bin2hex(random_bytes(8)));

    // --------------------------------------------------------
    // 4.9. TẠO CALLBACK URL
    // --------------------------------------------------------

    $orderPage = $publicBaseUrl
        . '/thanhtoan.php?order='
        . (int) $order['id'];

    $successUrl = $orderPage . '&gateway_return=success';
    $errorUrl = $orderPage . '&gateway_return=error';
    $cancelUrl = $orderPage . '&gateway_return=cancel';

    // --------------------------------------------------------
    // 4.10. CHUẨN BỊ DỮ LIỆU CHECKOUT
    // --------------------------------------------------------

    // Chỉ sử dụng các trường đã xác định trong danh sách
    // trường ký của lm_sepay_sign_checkout_fields().
    //
    // Không thêm lang hoặc tham số chưa được xác minh.

    $fields = [
        'order_amount' => (string) $amount,
        'merchant' => $sepay['merchant_id'],
        'currency' => 'VND',
        'operation' => 'PURCHASE',

        'order_description' => 'Thanh toan don hang '
            . $order['ma_don_hang'],

        'order_invoice_number' => $invoiceNumber,
        'payment_method' => 'BANK_TRANSFER',
        'success_url' => $successUrl,
        'error_url' => $errorUrl,
        'cancel_url' => $cancelUrl,
    ];

    // --------------------------------------------------------
    // 4.11. TẠO CHỮ KÝ HMAC
    // --------------------------------------------------------

    $signature = lm_sepay_sign_checkout_fields(
        $fields,
        $sepay['merchant_secret']
    );

    if (
        !is_string($signature)
        || $signature === ''
    ) {
        throw new RuntimeException(
            'Không thể tạo chữ ký Checkout SePay.'
        );
    }

    $fields['signature'] = $signature;

    // --------------------------------------------------------
    // 4.12. LƯU PAYMENT ATTEMPT
    // --------------------------------------------------------

    $attemptStmt = $pdo->prepare("
        INSERT INTO sepay_payment_attempts
        (
            order_id,
            invoice_number,
            amount,
            currency,
            environment,
            status
        )
        VALUES
        (
            :order_id,
            :invoice_number,
            :amount,
            'VND',
            :environment,
            'created'
        )
    ");

    $attemptStmt->execute([
        'order_id' => (int) $order['id'],
        'invoice_number' => $invoiceNumber,
        'amount' => number_format(
            $amount,
            2,
            '.',
            ''
        ),
        'environment' => $environment,
    ]);

    // --------------------------------------------------------
    // 4.13. COMMIT TRANSACTION
    // --------------------------------------------------------

    $pdo->commit();

} catch (DomainException $e) {

    // Đây là lỗi điều kiện nghiệp vụ.
    // Không ghi log như lỗi hệ thống.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(409);
    header('Content-Type: text/html; charset=utf-8');

    $safeMessage = htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );

    $safeOrderId = (int) $orderId;

    echo '<!doctype html>
    <html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Không thể tạo phiên thanh toán</title>
    </head>
    <body>
        <h2>Không thể tạo phiên thanh toán</h2>
        <p>' . $safeMessage . '</p>
        <p>
            <a href="thanhtoan.php?order='
            . $safeOrderId
            . '">Quay lại đơn hàng</a>
        </p>
    </body>
    </html>';

    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Không ghi Merchant Secret, IPN Secret hoặc chữ ký
    // vào log lỗi.
    error_log(
        '[La Muse SePay Checkout]['
        . ($sepay['environment'] ?? 'unknown')
        . '] '
        . get_class($e)
        . ': '
        . $e->getMessage()
    );

    http_response_code(503);
    header('Content-Type: text/html; charset=utf-8');

    echo '<!doctype html>
    <html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Thanh toán chưa sẵn sàng</title>
    </head>
    <body>
        <p>Chưa thể khởi tạo thanh toán SePay.</p>
        <p>
            <a href="thanhtoan.php?order='
            . (int) $orderId
            . '">Quay lại đơn hàng</a>
        </p>
    </body>
    </html>';

    exit;
}

// ============================================================
// 5. HIỂN THỊ FORM VÀ CHUYỂN ĐẾN SEPAY
// ============================================================

header('Content-Type: text/html; charset=utf-8');

?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Đang chuyển đến SePay</title>
</head>
<body>

<p>Đang chuyển đến trang thanh toán SePay…</p>

<form
    id="sepay-checkout"
    method="post"
    action="<?= htmlspecialchars(
        $sepay['checkout_url'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>"
>

<?php foreach ($fields as $name => $value): ?>

    <input
        type="hidden"
        name="<?= htmlspecialchars(
            (string) $name,
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
        value="<?= htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

<?php endforeach; ?>

<button type="submit">Tiếp tục thanh toán</button>

</form>

<script>
document.getElementById('sepay-checkout').submit();
</script>

</body>
</html>
