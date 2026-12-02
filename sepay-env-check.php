
<?php
header('Content-Type: text/plain; charset=utf-8');

$keys = [
    'SEPAY_PAYMENT_ENV',
    'SEPAY_MERCHANT_ID',
    'SEPAY_MERCHANT_SECRET',
    'SEPAY_IPN_SECRET',
    'LM_PUBLIC_BASE_URL',
];

foreach ($keys as $key) {
    $value = getenv($key);

    if ($key === 'SEPAY_PAYMENT_ENV') {
        echo $key . ': ' . ($value !== false && trim($value) !== '' ? $value : 'CHƯA CẤU HÌNH') . PHP_EOL;
    } elseif ($key === 'LM_PUBLIC_BASE_URL') {
        echo $key . ': ' . ($value !== false && trim($value) !== '' ? $value : 'CHƯA CẤU HÌNH') . PHP_EOL;
    } else {
        echo $key . ': ' . ($value !== false && trim($value) !== '' ? 'DA_CAU_HINH' : 'CHUA_CAU_HINH') . PHP_EOL;
    }
}
