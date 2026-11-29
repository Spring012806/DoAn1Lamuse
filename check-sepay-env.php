<?php
/**
 * Công cụ kiểm tra các biến môi trường liên quan tới SePay.
 */
header('Content-Type: application/json; charset=utf-8');

$keys = [
    'SEPAY_PAYMENT_ENV',
    'SEPAY_MERCHANT_ID',
    'SEPAY_MERCHANT_SECRET',
    'LM_PUBLIC_BASE_URL'
];

$result = [];

foreach ($keys as $key) {
    $value = getenv($key);

    $result[$key] = [
        'configured' => $value !== false && trim($value) !== '',
        'value' => $key === 'SEPAY_MERCHANT_SECRET'
            ? ($value ? '[HIDDEN]' : '[EMPTY]')
            : ($value ?: '[EMPTY]')
    ];
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);