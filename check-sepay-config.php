
<?php
require_once __DIR__ . '/sepay-config.php';

header('Content-Type: application/json; charset=utf-8');

$names = [
    'SEPAY_PAYMENT_ENV',
    'SEPAY_MERCHANT_ID',
    'SEPAY_MERCHANT_SECRET',
    'SEPAY_IPN_SECRET',
    'LM_PUBLIC_BASE_URL'
];

$result = [];

foreach ($names as $name) {
    $value = getenv($name);

    $result[$name] = [
        'configured' => $value !== false && trim($value) !== '',
        'value' => in_array($name, [
            'SEPAY_MERCHANT_SECRET',
            'SEPAY_IPN_SECRET'
        ], true) ? '[HIDDEN]' : ($value ?: '[EMPTY]')
    ];
}

try {
    $config = lm_sepay_config();
    $result['config_status'] = 'OK';
    $result['checkout_url'] = $config['checkout_url'];
} catch (Throwable $e) {
    $result['config_status'] = 'ERROR';
    $result['error'] = $e->getMessage();
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
