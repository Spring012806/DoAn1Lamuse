# SePay Payment Gateway Sandbox setup

The customer checkout uses SePay Payment Gateway Checkout and is restricted to Sandbox in code. It is separate from `sepay-webhook.php`, which remains the Bank Webhook receiver.

## Required PHP/Apache environment variables

Set these in the Apache environment before starting XAMPP. Do not put real secrets in PHP source, Git, or web-accessible files.

- `SEPAY_PAYMENT_ENV=sandbox` (the code rejects other environments)
- `SEPAY_MERCHANT_ID`: Sandbox Merchant ID
- `SEPAY_MERCHANT_SECRET`: Sandbox merchant secret used to sign checkout forms
- `SEPAY_IPN_SECRET`: the independent secret configured for the Gateway IPN endpoint
- `SEPAY_BANK_WEBHOOK_AUTH_TYPE=hmac_sha256` and `SEPAY_WEBHOOK_SECRET` if the separate Bank Webhook endpoint is still enabled; the SePay webhook must use HMAC-SHA256 authentication
- `LM_PUBLIC_BASE_URL`: public HTTPS base URL of this app, including its path if hosted in a subdirectory

The IPN endpoint is `https://<public-base>/sepay-payment-ipn.php`. Configure this URL in the SePay Payment Gateway Sandbox IPN settings and select `SECRET_KEY` authentication with the value used for `SEPAY_IPN_SECRET`.

For local development, SePay must be able to reach the public HTTPS tunnel URL. `localhost` and private LAN URLs cannot receive remote IPNs.

## Database preparation

Apply `migrations/20261128_sepay_payment_attempts.sql` once to an existing database before testing. The checkout endpoint creates a unique invoice for each attempt in `sepay_payment_attempts`; IPN maps that invoice back to the La Muse order. No migration runs automatically from PHP.

## Checkout and IPN behavior

- `sepay-checkout.php` accepts an authenticated, CSRF-protected order and builds the signed Sandbox form.
- `sepay-payment-ipn.php` authenticates `X-Secret-Key`, verifies `ORDER_PAID`, `CAPTURED`, `APPROVED`, VND and matching amounts, records the transaction, then marks an eligible order paid in one database transaction.
- Return URLs only display a pending/result notice. They do not mark an order paid.
- `sepay-webhook.php` remains a separate Bank Webhook endpoint and does not process Payment Gateway IPNs.
- The Bank Webhook endpoint fails closed unless HMAC authentication is configured; its secret is not shared with the Gateway IPN secret.
- `sepay-test-log.txt` is an operational log, not the payment record of truth.

