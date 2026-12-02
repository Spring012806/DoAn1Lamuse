# Báo cáo kiểm toán LA MUSE

Ngày kiểm toán: 2026-12-02  
Phạm vi: kiểm tra tĩnh, chỉ đọc mã nguồn và schema có trong workspace. Không chạy PHP, MySQL, SePay, webhook hay test endpoint. Tệp báo cáo này là ngoại lệ ghi file duy nhất theo yêu cầu.

## A. Tổng quan dự án

### Kiến trúc và tình trạng
Website là ứng dụng PHP thuần + PDO/MySQL, không thấy framework, chia storefront ở thư mục gốc và trang quản trị trong `admin/`. Cấu hình PDO ở `config.php`; đăng nhập/session qua `auth.php`; schema/dữ liệu mẫu ở `db.sql`; static assets gồm CSS/JS, ảnh `images/`, `uploads/`. Checkout xử lý trong `thanhtoan.php`; SePay Gateway khởi tạo ở `sepay-checkout.php`, nhận IPN ở `sepay-payment-ipn.php`; bank transfer webhook ở `sepay-webhook.php`.

Đánh giá tổng thể: nền tảng nghiệp vụ tương đối đầy đủ (prepared statements phổ biến, mật khẩu hash, CSRF ở các luồng quản trị/checkout, transaction cho đặt đơn và trạng thái admin), nhưng chưa đạt mức vận hành live vì webhook bank mặc định không xác thực, chỉ cấu hình sandbox, thiếu kiểm tra runtime/live và có test/debug endpoint có khả năng lộ session/dữ liệu hoặc ghi DB.

### Nhóm tệp đã lập bản đồ/đọc trọng điểm
- Cấu hình/Core: `config.php`, `auth.php`, `notification-helper.php`.
- Auth/tài khoản: `login.php`, `register.php`, `logout.php`, `account.php`.
- Sản phẩm/giỏ: `index.php`, `products.php/.js/.css`, `chitietsanpham.php/.js/.css`, `timkiem.php`, `cart.php/.css`, `cart_action.php`, `wishlist_action.php`.
- Đặt hàng/thanh toán: `thanhtoan.php/.css`, `sepay-config.php`, `sepay-checkout.php`, `sepay-payment-ipn.php`, `sepay-webhook.php`.
- Thông báo: `notifications.php/.js/.css`, `notifications-api.php`, `notification-helper.php`.
- Admin: toàn bộ PHP trong `admin/`, tập trung `bootstrap.php`, `login.php`, `orders.php`, `product-form.php`, `products.php`, `variants.php`.
- DB và vận hành: `db.sql`, `migrations/20261128_sepay_payment_attempts.sql`, `docs/SEPAY_SANDBOX_SETUP.md`, các file `check-*.php`, `test-*.php`, `sepay-test-log.txt`.
- Tài nguyên tĩnh đã lập danh sách: `style.css`, `script.js`, các CSS/JS ở gốc và admin, `images/`, `uploads/`.

Repo có 75 file thuộc nhóm PHP/SQL/JS/CSS/MD/TXT theo danh sách file; chưa đọc chi tiết mọi stylesheet/ảnh. Không phát hiện PHP CLI, MySQL/MariaDB CLI trên PATH nên không kiểm tra cú pháp/runtime, DB live hay orphan counts.

### Thành phần chưa thể kiểm tra
- [CHƯA ĐỦ DỮ LIỆU] SePay Dashboard, môi trường cấu hình Apache/PHP thật, token/secret, URL public, webhook delivery/retry và log máy chủ không nằm trong workspace.
- [CHƯA ĐỦ DỮ LIỆU] DB live có thể khác dump; không chạy query kết nối. Các nhận định cấu trúc bên dưới chỉ nói về `db.sql`/migration.
- [CHƯA ĐỦ DỮ LIỆU] Chưa truy cập trình duyệt để kiểm tra hành vi giao diện/HTTP thật.

### Tình trạng workspace
Git báo `sepay-webhook.php` và `sepay-test-log.txt` đã modified trước/ngoài thao tác kiểm toán. Không sửa chúng. Diff cho thấy webhook hiện có nhiều thay đổi so với HEAD; phát hiện trong báo cáo mô tả nội dung file hiện tại, không kết luận tác giả/thời điểm thay đổi.

## B. Báo cáo tích hợp SePay

### Đối chiếu 5 thành phần

| Thành phần | Trạng thái theo mã hiện tại | Nhận định |
|---|---|---|
| Gateway Sandbox | Có luồng khởi tạo checkout form POST, HMAC-SHA256 | [ĐÃ XÁC NHẬN] URL sandbox cố định và env chỉ chấp nhận sandbox; chưa xác nhận merchant/dashboard thực tế |
| Bank Test Mode | Webhook nhận transfer vào và cập nhật đơn | [ĐÃ XÁC NHẬN] `sepay-webhook.php` hardcode sandbox; mặc định auth `none` |
| Bank Webhook | Parse payload bank, log raw, ghi `sepay_transactions`, đối chiếu mã đơn/số tiền | [ĐÃ XÁC NHẬN] Không xác thực khi mặc định; cập nhật paid nhưng không cập nhật payment attempt |
| Gateway IPN | X-Secret-Key, invoice attempt, amount/status/currency, transaction | [ĐÃ XÁC NHẬN] Có transaction và xử lý duplicate theo transaction ID |
| MySQL LA MUSE | Order, item, attempts, transactions, notifications | [ĐÃ XÁC NHẬN] Schema dump chứa bảng; cấu trúc live/migration đã chạy chưa biết |

Gateway Sandbox / Bank Test Mode / Bank Webhook / Gateway IPN / MySQL là các cơ chế khác nhau. Bank webhook hiện xác nhận chuyển khoản ngân hàng theo mã đơn LA MUSE; Gateway IPN xác nhận giao dịch cổng theo invoice attempt. Return URL chỉ đưa khách quay lại trình duyệt, không phải bằng chứng thanh toán.

### Luồng dữ liệu hiện có
1. Khách gửi checkout ở `thanhtoan.php`: trong transaction khóa biến thể, trừ kho, tạo `don_hang` + `chi_tiet_don_hang`, ghi `ton_kho_da_tru=1`, tạo thông báo; commit.
2. Khách chọn thanh toán SePay: `sepay-checkout.php` xác minh chủ đơn, unpaid/bank_transfer/not cancelled, khóa đơn và tạo `sepay_payment_attempts(order_id, invoice_number, amount, currency, status=created)`; sau commit phát form gồm amount, merchant, invoice, URLs, signature sang sandbox.
3. Gateway IPN: `sepay-payment-ipn.php` kiểm tra header `X-Secret-Key`, loại ORDER_PAID, order CAPTURED/transaction APPROVED, VND và số tiền; tìm attempt qua invoice; chèn `sepay_transactions`; đặt attempt paid, order paid, source sepay_sandbox và notification trong một transaction.
4. Bank webhook: ghi raw payload vào file log; tạo/khóa giao dịch `sandbox-<id>`; tìm một order code nằm trong content; nếu bank_transfer + unpaid + chưa hủy + amount bằng nhau thì order paid/source sepay_sandbox và notification; cuối cùng cập nhật giao dịch, commit.
5. Không thấy trừ kho ở IPN/webhook. Kho bị trừ lúc tạo đơn; admin hủy đơn hoàn kho một lần theo cờ `ton_kho_da_tru`.

### Kết luận tích hợp
- [ĐÃ XÁC NHẬN] Gateway chỉ sandbox theo `sepay-config.php`; chưa có live enablement.
- [ĐÃ XÁC NHẬN] Checkout attempt được lưu trước khi redirect, nhưng amount đưa qua form là số nguyên trong khi DB lưu DECIMAL(2).
- [ĐÃ XÁC NHẬN] IPN dùng `hash_equals`, transaction và unique transaction ID; webhook bank cũng có `hash_equals` ở hai mode có auth.
- [NGUY CƠ TIỀM ẨN] Webhook bank chấp nhận unauthenticated payload theo mặc định; payload giả có thể đánh dấu đơn bank transfer paid nếu đoán được mã đơn và đúng số tiền.
- [ĐÃ XÁC NHẬN] Không có code xác minh chữ ký Gateway bằng Merchant Secret cho IPN; code dùng shared secret header X-Secret-Key. Tương thích cách xác thực này với cấu hình SePay thực tế cần đối chiếu Dashboard.
- [CHƯA ĐỦ DỮ LIỆU] Chưa thể xác nhận merchant signature field ordering/checkout fields hay header/IPN payload khớp cấu hình/phiên bản SePay từ Dashboard.

**Mức sẵn sàng:** thử nghiệm sandbox có cơ sở nhưng chưa đủ bằng chứng để tuyên bố đã tích hợp end-to-end; production/live: **No-Go**.

## C. Danh sách lỗi kỹ thuật & logic

### BUG-001
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** Critical
- **Vị trí:** `sepay-webhook.php:13-18,151-171` — `$sepayEnvironment = ''sandbox'';`, auth rỗng thành `none`, sau đó `$authenticated=true`.
- **Mô tả & Nguyên nhân gốc rễ:** Endpoint bank webhook cho phép không xác thực theo default hiện tại.
- **Tác động hệ thống:** Request giả mạo có thể đánh dấu đơn bank_transfer paid nếu biết nội dung mã đơn và số tiền.
- **Phương án khắc phục đề xuất:** Tắt endpoint hoặc bắt buộc API key/signature trong mọi môi trường; không dùng giá trị mặc định unauthenticated; bổ sung xác thực replay/timestamp theo cơ chế chính thức.

### BUG-002
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** High
- **Vị trí:** `sepay-webhook.php:501-520,608-669,699-738` — duplicate matched trả sớm; không có update `sepay_payment_attempts`.
- **Mô tả & Nguyên nhân gốc rễ:** Bank webhook và Gateway IPN cùng cập nhật trạng thái order nhưng chỉ IPN cập nhật attempt. Nếu webhook đánh dấu đơn paid trước, Gateway IPN sẽ không match attempt (yêu cầu order unpaid), ghi giao dịch invalid; ngược lại có thể có giao dịch cạnh tranh.
- **Tác động hệ thống:** Bản ghi thanh toán/attempt không đồng nhất, duplicate provider event có thể không được đối soát đầy đủ.
- **Phương án khắc phục đề xuất:** Chỉ định một nguồn sự thật cho mỗi phương thức; ràng buộc channel/provider; thiết kế transition idempotent theo order/attempt và transaction ID.

### BUG-003
- **Trạng thái:** [NGUY CƠ TIỀM ẨN]
- **Mức độ nghiêm trọng:** High
- **Vị trí:** `sepay-checkout.php:63-82` — `$amount=(float)...`, lưu amount `number_format(...,2)`; `:fields order_amount = (string)(int)$amount`.
- **Mô tả & Nguyên nhân gốc rễ:** Cắt về integer mà không so sánh lại với DECIMAL/định dạng số tiền. DB hiện DECIMAL(12,2); nếu tổng tiền có phần lẻ, payload Gateway sẽ khác attempt/order.
- **Tác động hệ thống:** Gateway/IPN có thể từ chối hoặc khoản tiền cần đối soát sai.
- **Phương án khắc phục đề xuất:** Dùng đơn vị minor integer hoặc decimal string canonical; kiểm tra VND nguyên trước khi tạo attempt; dùng cùng một giá trị cho order, attempt và signature.

### BUG-004
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** High
- **Vị trí:** `thanhtoan.php:400-418,457-492`; `admin/orders.php:94-124`.
- **Mô tả & Nguyên nhân gốc rễ:** Tồn kho trừ lúc order creation, trước khi thanh toán. Admin cancellation hoàn kho và đưa `ton_kho_da_tru=0`; không thấy khách tự hủy. Quy trình có transaction/lock nhưng trạng thái paid/cancelled cần chống chuyển trạng thái cạnh tranh đồng bộ.
- **Tác động hệ thống:** Hàng bị giữ cho đơn unpaid đến khi admin hủy; chuyển trạng thái/hủy thanh toán cần quản trị cẩn thận. Webhook không trừ lần hai trong code hiện tại.
- **Phương án khắc phục đề xuất:** Định nghĩa reservation/expiry rõ ràng, khóa order khi xử lý hủy/thanh toán, ghi ledger kho hoặc invariant để tránh double restore/deduct.

### BUG-005
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** Medium
- **Vị trí:** `db.sql:209-230` — `sepay_transactions.order_id bigint unsigned`, unique transaction_id, nhưng không có FK đến `don_hang`; `don_hang.id` là int unsigned ở dòng 145.
- **Mô tả & Nguyên nhân gốc rễ:** Bảng transaction có thể lưu order_id orphan; kiểu order_id không khớp kiểu parent và thiếu ràng buộc FK.
- **Tác động hệ thống:** Dữ liệu giao dịch mồ côi/khó đối soát; sai kiểu có thể gây lỗi nếu thêm FK sau này.
- **Phương án khắc phục đề xuất:** Đồng bộ kiểu signedness/width và thêm FK phù hợp với chính sách lưu lịch sử giao dịch.

### BUG-006
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** Medium
- **Vị trí:** `check-ipn-secret.php:1-10`, `test-session.php:1-10`, `test_db_connection.php:1-41`, `test-notification.php:1-56`.
- **Mô tả & Nguyên nhân gốc rễ:** Endpoint chẩn đoán có thể truy cập web trực tiếp; test-session in session ID/cookie/user ID; test-notification có INSERT thông báo; test DB in database/table names và lỗi chi tiết. Không có gate admin/IP/feature flag.
- **Tác động hệ thống:** Rò rỉ thông tin/session; endpoint test-notification tạo dữ liệu khi bị gọi (không gọi trong kiểm toán).
- **Phương án khắc phục đề xuất:** Xóa khỏi webroot hoặc khóa bằng cấu hình triển khai, xác thực/allowlist và không xuất session/cookie/lỗi nội bộ.

### BUG-007
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** Medium
- **Vị trí:** `sepay-webhook.php:399-415`; `sepay-payment-ipn.php:15-24,55-64,128`.
- **Mô tả & Nguyên nhân gốc rễ:** Raw webhook/IPN payload được lưu trong `sepay-test-log.txt` tại thư mục gốc; webhook ghi file trước DB transaction và lỗi file sẽ làm xử lý thất bại.
- **Tác động hệ thống:** Log nhạy cảm có thể tải trực tiếp nếu webserver cho phép .txt; log có thể tăng vô hạn; lỗi quyền ghi chặn thanh toán.
- **Phương án khắc phục đề xuất:** Log ngoài webroot, lọc trường nhạy cảm, giới hạn dung lượng/retention; đảm bảo lỗi logging không làm mất xử lý thanh toán.

### BUG-008
- **Trạng thái:** [NGUY CƠ TIỀM ẨN]
- **Mức độ nghiêm trọng:** Medium
- **Vị trí:** `sepay-payment-ipn.php:137-143,172-192,226-240`.
- **Mô tả & Nguyên nhân gốc rễ:** Unique transaction_id + row locking xử lý duplicate; tuy nhiên nhánh duplicate ack chỉ tìm transaction ID đã tồn tại. Đơn hàng bị cập nhật trong cùng transaction, đây là điểm tốt; vẫn cần xác minh transaction ID namespace không collision giữa provider và webhook.
- **Tác động hệ thống:** Collision/misclassification có thể ack một giao dịch khác nếu provider ID trùng.
- **Phương án khắc phục đề xuất:** Lưu provider/channel thành cột và unique composite (provider, transaction_id); kiểm thử retry/parallel tại môi trường staging.

### BUG-009
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- **Mức độ nghiêm trọng:** Low
- **Vị trí:** `thanhtoan.php:474` chèn `ton_kho_da_tru`; `db.sql:144-170` — cột này không hiện diện trong khai báo CREATE TABLE.
- **Mô tả & Nguyên nhân gốc rễ:** Dump `db.sql` có thể cũ hơn code đang chạy, thiếu cột mà checkout/admin orders yêu cầu.
- **Tác động hệ thống:** Import đúng dump này sẽ khiến đặt hàng hoặc admin orders lỗi SQL.
- **Phương án khắc phục đề xuất:** Cập nhật schema/migration versioned và xác minh schema triển khai trước release.

### BUG-010
- **Trạng thái:** [NGUY CƠ TIỀM ẨN]
- **Mức độ nghiêm trọng:** Medium
- **Vị trí:** `config.php:4-9`; `sepay-config.php:10-39`.
- **Mô tả & Nguyên nhân gốc rễ:** DB user root/no password hardcode trong config; SePay secrets dùng environment (không thấy hardcode trong sepay-config). Config PHP không in secret trong report.
- **Tác động hệ thống:** Nếu dùng ngoài local/dev hoặc PHP source bị lộ, rủi ro truy cập DB. Secret SePay actual chưa có để đánh giá.
- **Phương án khắc phục đề xuất:** Tài khoản DB quyền tối thiểu, secret management ngoài webroot/source control, xoay secret nếu từng commit public.

## D. Báo cáo bảo mật

### SEC-001 — Bank webhook không xác thực
- **Trạng thái:** [ĐÃ XÁC NHẬN] | **Rủi ro:** Critical
- **Điều kiện:** Endpoint public và biến auth bỏ trống; hiện code mặc định none.
- **Vị trí:** `sepay-webhook.php:151-171`.
- **Tác động/vá:** Có thể giả mạo thanh toán; bắt buộc auth an toàn và tắt ở production đến khi cấu hình đúng.

### SEC-002 — Chẩn đoán lộ thông tin/session
- **Trạng thái:** [ĐÃ XÁC NHẬN] | **Rủi ro:** High
- **Điều kiện:** Các script nằm trong webroot và server cho phép truy cập.
- **Vị trí:** `test-session.php:5-10`, `check-ipn-secret.php:7-10`, `test_db_connection.php:22-41`.
- **Tác động/vá:** Lộ session ID/cookie, biến cấu hình, cấu trúc DB/lỗi; gỡ/khóa các endpoint. `check-ipn-secret.php` chỉ cho biết có/không, không xuất secret thô.

### SEC-003 — Test endpoint gây thay đổi DB
- **Trạng thái:** [ĐÃ XÁC NHẬN] | **Rủi ro:** High
- **Điều kiện:** Người ngoài truy cập được `test-notification.php`.
- **Vị trí:** `test-notification.php:28-47` (gọi `lm_notify_all_admins`).
- **Tác động/vá:** Ghi notification thử; bỏ khỏi production hoặc bảo vệ endpoint. Không gọi endpoint trong kiểm toán.

### SEC-004 — Log giao dịch nằm trong webroot
- **Trạng thái:** [NGUY CƠ TIỀM ẨN] | **Rủi ro:** Medium
- **Điều kiện:** Webserver phục vụ file .txt và log chứa thông tin ngân hàng/payload.
- **Vị trí:** `sepay-webhook.php:399-415`, `sepay-payment-ipn.php:15-24`.
- **Tác động/vá:** Đọc trái phép, PII/payment metadata, tăng dung lượng; chuyển log ngoài webroot và redact.

### SEC-005 — Cookie/session flags chưa cấu hình tại ứng dụng
- **Trạng thái:** [NGUY CƠ TIỀM ẨN] | **Rủi ro:** Medium
- **Điều kiện:** PHP/server không đặt cookie flags ở cấp runtime.
- **Vị trí:** `auth.php:7-9` gọi session_start trực tiếp; `admin/bootstrap.php:6`.
- **Tác động/vá:** Không thấy cấu hình HttpOnly/Secure/SameSite tại app; cần kiểm tra php.ini/webserver và đặt flags trước session_start. Đăng nhập có session_regenerate_id ở `login.php:42`, register.php:44, admin/login.php:34.

### SEC-006 — Upload ảnh
- **Trạng thái:** [ĐÃ XÁC NHẬN] | **Rủi ro:** Low/Medium
- **Điều kiện:** Admin upload ảnh qua luồng quản trị.
- **Vị trí:** `admin/bootstrap.php:66-82`.
- **Nhận định:** Kiểm tra MIME bằng finfo, giới hạn 5MB, tên random và extension whitelist JPG/PNG/WEBP; chưa thấy kiểm tra cấu hình webserver ngăn thực thi script trong uploads. Không xác nhận được policy server.

### SEC-007 — Các điểm phòng vệ đang có
- **Trạng thái:** [ĐÃ XÁC NHẬN]
- Prepared statements và PDO exception bật ở `config.php:12-21`; login dùng password_verify và regenerate id; register dùng password_hash; admin dùng require_admin và CSRF; checkout/admin cancel dùng transaction/row lock; order detail storefront giới hạn user_id.
- Rà soát tĩnh không thấy bằng chứng đủ để khẳng định SQL injection/IDOR ở các luồng đã đọc. Không suy rộng kết luận này cho mọi endpoint chưa đọc line-by-line.

## E. Báo cáo cơ sở dữ liệu MySQL

### Schema tĩnh
- [ĐÃ XÁC NHẬN] Tiền dùng DECIMAL: `don_hang`/items DECIMAL(12,2), `sepay_transactions` DECIMAL(15,2), attempts DECIMAL(12,2); tồn kho integer unsigned.
- [ĐÃ XÁC NHẬN] `don_hang.ma_don_hang` UNIQUE; trạng thái đơn có index; attempts có UNIQUE invoice + FK đến order; transaction_id UNIQUE.
- [ĐÃ XÁC NHẬN] `chi_tiet_don_hang` có FK order và variant; order có FK users; product/variant có các FK chính.
- [ĐÃ XÁC NHẬN] `sepay_transactions.order_id` thiếu FK và khác kiểu với `don_hang.id`. FK/index quanh `thong_bao` cần xem lines 330+ schema; không đánh giá live.
- [ĐÃ XÁC NHẬN] Dump thiếu `don_hang.ton_kho_da_tru` mà PHP sử dụng; dump có thể cũ.
- [CHƯA ĐỦ DỮ LIỆU] Không chạy SELECT COUNT/orphan checks trên DB live. Các dòng INSERT của dump chỉ là fixture thời điểm dump, không đại diện DB hiện tại.
- [CHƯA ĐỦ DỮ LIỆU] Migration attempts tạo FK/unique nhưng chưa thể xác minh đã chạy; trong `db.sql` attempts đã có CREATE TABLE. Không được chạy migration trong kiểm toán.

### Đề xuất schema/query
1. Đồng nhất `sepay_transactions.order_id` với khóa cha; thêm FK theo chiến lược retention.
2. Thêm `provider`/channel, provider event ID unique, timestamps xử lý và trạng thái đối soát; index invoice/order/status phù hợp.
3. Version hóa schema, migration cho `ton_kho_da_tru`; kiểm tra schema drift trước deploy.
4. Giữ tiền DECIMAL hoặc số minor integer, tránh float cast trong đường tiền.
5. Chạy kiểm tra orphan/count/index trên bản sao/staging trước production.

## F. Kế hoạch khắc phục theo thứ tự ưu tiên

1. **Nhóm 1 — Khẩn cấp:** Tắt hoặc bắt buộc xác thực `sepay-webhook.php`; loại test/debug endpoints khỏi webroot (`test-session.php`, `test_db_connection.php`, `test-notification.php`, `check-ipn-secret.php`); xác nhận Gateway/IPN secrets/config và chỉ bật live sau đối soát Dashboard.
2. **Nhóm 2 — Cao:** Hợp nhất luồng trạng thái Bank/Gateway, idempotency theo provider; chuẩn hóa amount VND; bổ sung ràng buộc/namespace giao dịch; chốt khóa order/attempt/stock cancellation và retry.
3. **Nhóm 3 — Trung bình:** Cập nhật migration/schema `ton_kho_da_tru`; log ngoài webroot; đảm bảo notification failure không làm sai trạng thái nghiệp vụ và kiểm tra retry.
4. **Nhóm 4 — Thấp:** Cấu hình session cookie flags ở tầng app/runtime; rà soát validation các form và UX trạng thái thanh toán.
5. **Nhóm 5 — Tối ưu:** Thêm index theo truy vấn thực tế, retention log, loại mã test khỏi bản deploy, rà soát lại PHP/JS/CSS toàn bộ bằng lint/static analysis ở môi trường riêng.

## G. Kết luận cuối cùng

- Website LA MUSE: **Chưa sẵn sàng Go-Live** dựa trên bằng chứng hiện có. Các luồng cốt lõi được triển khai nhưng còn rủi ro mức cao về webhook xác thực, endpoint test, schema drift và vận hành.
- SePay Gateway: **Chỉ ở mức sandbox chưa được xác minh end-to-end**; không có đủ bằng chứng Dashboard, callback thực tế, môi trường public HTTPS hoặc schema live.
- SePay Bank Webhook: **Không an toàn để public ở trạng thái mặc định hiện tại** do chấp nhận request không xác thực.
- Chỉ thực hiện thay đổi sau khi xử lý các mục Nhóm 1-2 và xác minh lại trên staging với credential/test environment riêng. Không có file dự án nào ngoài báo cáo này bị thay đổi bởi kiểm toán.

