<?php
header('Content-Type: text/plain; charset=utf-8');

echo getenv('SEPAY_IPN_SECRET')
    ? 'IPN_SECRET_OK'
    : 'IPN_SECRET_MISSING';