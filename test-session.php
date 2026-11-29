<?php
require_once __DIR__ . '/auth.php';

header('Content-Type: text/plain; charset=utf-8');

echo "SESSION STATUS: " . session_status() . PHP_EOL;
echo "SESSION ID: " . session_id() . PHP_EOL;
echo "USER ID: " . ($_SESSION['user_id'] ?? 'KHONG CO') . PHP_EOL;
echo "COOKIE NAME: " . session_name() . PHP_EOL;
echo "COOKIE VALUE: " . ($_COOKIE[session_name()] ?? 'KHONG CO') . PHP_EOL;