<?php
declare(strict_types=1);

/**
 * Đọc cấu hình SePay theo môi trường hiện tại.
 *
 * sandbox:
 * - Merchant ID / Secret Test
 * - IPN Secret Test
 * - Cổng thanh toán Sandbox
 *
 * live:
 * - Merchant ID / Secret Production
 * - IPN Secret Production
 * - Cổng thanh toán Production
 */
function lm_sepay_config(): array
{
    // ---------------------------------------------------------
    // 1. XÁC ĐỊNH MÔI TRƯỜNG
    // ---------------------------------------------------------

    $environment = strtolower(
        trim((string) (getenv('SEPAY_PAYMENT_ENV') ?: 'sandbox'))
    );

    if (!in_array($environment, ['sandbox', 'live'], true)) {
        throw new RuntimeException(
            'SEPAY_PAYMENT_ENV must be sandbox or live.'
        );
    }

    // ---------------------------------------------------------
    // 2. KIỂM TRA URL CÔNG KHAI
    // ---------------------------------------------------------

    $baseUrl = rtrim(
        trim((string) (getenv('LM_PUBLIC_BASE_URL') ?: '')),
        '/'
    );

    // Bắt buộc phải có URL HTTPS.
    if ($baseUrl === '') {
        throw new RuntimeException(
            'LM_PUBLIC_BASE_URL is required.'
        );
    }

    $urlParts = parse_url($baseUrl);

    if (
        !is_array($urlParts)
        || strtolower((string) ($urlParts['scheme'] ?? '')) !== 'https'
        || empty($urlParts['host'])
        || isset($urlParts['user'])
        || isset($urlParts['pass'])
        || isset($urlParts['query'])
        || isset($urlParts['fragment'])
    ) {
        throw new RuntimeException(
            'LM_PUBLIC_BASE_URL must be a valid HTTPS base URL.'
        );
    }

    // ---------------------------------------------------------
    // 3. CHỌN CẤU HÌNH THEO MÔI TRƯỜNG
    // ---------------------------------------------------------

    if ($environment === 'sandbox') {

        $merchantId = trim(
            (string) (getenv('SEPAY_MERCHANT_ID') ?: '')
        );

        $merchantSecret = trim(
            (string) (getenv('SEPAY_MERCHANT_SECRET') ?: '')
        );

        $ipnSecret = trim(
            (string) (getenv('SEPAY_IPN_SECRET') ?: '')
        );

        $checkoutUrl = 'https://pay-sandbox.sepay.vn/v1/checkout/init';

        $paymentSource = 'sepay_sandbox';

    } else {

        $merchantId = trim(
            (string) (getenv('SEPAY_MERCHANT_ID_LIVE') ?: '')
        );

        $merchantSecret = trim(
            (string) (getenv('SEPAY_MERCHANT_SECRET_LIVE') ?: '')
        );

        $ipnSecret = trim(
            (string) (getenv('SEPAY_IPN_SECRET_LIVE') ?: '')
        );

        $checkoutUrl = 'https://pay.sepay.vn/v1/checkout/init';

        $paymentSource = 'sepay_live';
    }

    // ---------------------------------------------------------
    // 4. KIỂM TRA CẤU HÌNH BẮT BUỘC
    // ---------------------------------------------------------

    if ($merchantId === '') {
        throw new RuntimeException(
            'SePay Merchant ID is missing for the selected environment.'
        );
    }

    if ($merchantSecret === '') {
        throw new RuntimeException(
            'SePay Merchant Secret is missing for the selected environment.'
        );
    }

    if ($ipnSecret === '') {
        throw new RuntimeException(
            'SePay IPN Secret is missing for the selected environment.'
        );
    }

    // ---------------------------------------------------------
    // 5. TRẢ VỀ CẤU HÌNH
    // ---------------------------------------------------------

    return [
        'environment' => $environment,

        'merchant_id' => $merchantId,

        'merchant_secret' => $merchantSecret,

        'ipn_secret' => $ipnSecret,

        'public_base_url' => $baseUrl,

        'checkout_url' => $checkoutUrl,

        'payment_source' => $paymentSource,
    ];
}


/**
 * ============================================================
 * TẠO CHỮ KÝ CHECKOUT HMAC SHA256
 * ============================================================
 *
 * - Giữ nguyên thứ tự trường.
 * - Chỉ ký các trường trong danh sách cho phép.
 * - Bỏ qua trường không tồn tại, null hoặc chuỗi rỗng.
 * - Không tự ý bỏ qua giá trị 0.
 */
function lm_sepay_sign_checkout_fields(
    array $fields,
    string $secret
): string {

    if ($secret === '') {
        throw new InvalidArgumentException(
            'Checkout signing secret cannot be empty.'
        );
    }

    $allowedFields = [
        'order_amount',
        'merchant',
        'currency',
        'operation',
        'order_description',
        'order_invoice_number',
        'customer_id',
        'payment_method',
        'success_url',
        'error_url',
        'cancel_url',
    ];

    $signedParts = [];

    foreach ($allowedFields as $field) {

        // Không ký trường không được gửi hoặc có giá trị null.
        if (
            !array_key_exists($field, $fields)
            || $fields[$field] === null
            || $fields[$field] === ''
        ) {
            continue;
        }

        // Chỉ chấp nhận dữ liệu dạng scalar.
        if (!is_scalar($fields[$field])) {
            throw new InvalidArgumentException(
                'Invalid checkout signing field: ' . $field
            );
        }

        $signedParts[] = $field . '=' . (string) $fields[$field];
    }

    return base64_encode(
        hash_hmac(
            'sha256',
            implode(',', $signedParts),
            $secret,
            true
        )
    );
}
