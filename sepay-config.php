<?php
/**
 * Đọc cấu hình SePay và ký các trường dữ liệu checkout.
 */
declare(strict_types=1);

/**
 * SePay configuration is provided by the Apache/PHP environment.
 * Never commit merchant or IPN secrets to the project.
 */
function lm_sepay_config(): array
{
    $environment = strtolower(trim((string) (getenv('SEPAY_PAYMENT_ENV') ?: 'sandbox')));
    $baseUrl = rtrim(trim((string) (getenv('LM_PUBLIC_BASE_URL') ?: '')), '/');

    if ($environment !== 'sandbox') {
        throw new RuntimeException('This integration is restricted to the SePay Sandbox environment.');
    }

    if ($baseUrl !== '') {
        $urlParts = parse_url($baseUrl);
        if (
            !is_array($urlParts)
            || strtolower((string) ($urlParts['scheme'] ?? '')) !== 'https'
            || empty($urlParts['host'])
            || isset($urlParts['query'])
            || isset($urlParts['fragment'])
        ) {
            throw new RuntimeException('LM_PUBLIC_BASE_URL must be a public HTTPS base URL.');
        }
    }

    return [
        'environment' => $environment,
        'merchant_id' => trim((string) (getenv('SEPAY_MERCHANT_ID') ?: '')),
        'merchant_secret' => trim((string) (getenv('SEPAY_MERCHANT_SECRET') ?: '')),
        'ipn_secret' => trim((string) (getenv('SEPAY_IPN_SECRET') ?: '')),
        'public_base_url' => $baseUrl,
        'checkout_url' => 'https://pay-sandbox.sepay.vn/v1/checkout/init',
        'payment_source' => 'sepay_sandbox',
    ];
}

function lm_sepay_sign_checkout_fields(array $fields, string $secret): string
{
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
        if (!isset($fields[$field]) || $fields[$field] === '' || $fields[$field] === '0' || $fields[$field] === 0) {
            continue;
        }
        $signedParts[] = $field . '=' . $fields[$field];
    }

    return base64_encode(hash_hmac('sha256', implode(',', $signedParts), $secret, true));
}
