<?php
/**
 * Các trang quản trị La Muse: truy vấn dữ liệu, xử lý biểu mẫu và kết xuất giao diện; các trang dùng bootstrap.php cho PDO, xác thực, CSRF và tiện ích chung.
 */
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = $pageTitle ?? 'Quản trị';
$active = $active ?? '';
$flashMessage = get_flash();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$lmAdminNotificationCsrf = $_SESSION['csrf_token'];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · La Muse Admin</title>
<link rel="stylesheet" href="admin.css">
<?php if (($active ?? '') === 'revenue'): ?>
<link rel="stylesheet" href="doanh-thu.css?v=2">
<?php endif; ?>

<link rel="stylesheet" href="../notifications.css">

</head>
<body>
<div class="admin-shell">
<aside class="sidebar">
  <a class="brand" href="index.php"><span class="brand-mark">LM</span><span>La Muse<small>ESPACE ADMIN</small></span></a>
  <div class="side-label">QUẢN LÝ CỬA HÀNG</div>
<nav>
    <a class="<?= $active==='dashboard'?'active':'' ?>" href="index.php">◫ <span>Tổng quan</span></a>
    <a class="<?= $active==='orders'?'active':'' ?>" href="orders.php">▤ <span>Đơn hàng</span></a>
    <a class="<?= $active==='notifications'?'active':'' ?>" href="notifications.php">
    ♧ <span>Thông báo</span>
</a>
    <a class="<?= $active==='homepage'?'active':'' ?>" href="homepage.php">▧ <span>Giao diện trang chủ</span></a>
    <a class="<?= $active==='homepage'?'active':'' ?>" href="homepage-controls.php">　<span>Cấu hình khu vực</span></a>
    <a class="<?= $active==='homepage'?'active':'' ?>" href="homepage-products.php">　<span>Chọn sản phẩm nổi bật</span></a>
    <a class="<?= $active==='homepage'?'active':'' ?>" href="homepage-categories.php">　<span>Chọn danh mục</span></a>
    <a class="<?= $active==='products'?'active':'' ?>" href="products.php">◇ <span>Sản phẩm</span></a>
    <a class="<?= $active==='categories'?'active':'' ?>" href="categories.php">▤ <span>Danh mục</span></a>
    <a class="<?= $active==='colors'?'active':'' ?>" href="colors.php">◉ <span>Màu sắc</span></a>
    <a class="<?= $active==='sizes'?'active':'' ?>" href="sizes.php">↔ <span>Kích thước (size)</span></a>
    <a class="<?= $active==='users'?'active':'' ?>" href="users.php">♙ <span>Khách hàng</span></a>
    <a class="<?= $active==='revenue'?'active':'' ?>"
   href="doanh-thu.php"> ↗ <span>Báo cáo doanh thu</span></a>
</nav>
  <div class="sidebar-bottom"><span>Quản trị viên</span><a href="logout.php">Đăng xuất ↗</a></div>
</aside>
<main class="main">

<header class="topbar">
    <div>
        <span class="eyebrow">LA MUSE / ADMINISTRATION</span>
        <h1><?= e($pageTitle) ?></h1>
    </div>

    <div class="topbar-actions">

<a
    href="notifications.php"
    class="lm-notification-bell"
    id="admin-notification-button"
    aria-label="Thông báo quản trị"
    title="Thông báo quản trị"
>
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
        <path d="M10 21h4"></path>
    </svg>

    <span
        class="lm-notification-badge"
        id="admin-notification-count"
    >0</span>
</a>


        <a class="profile" href="logout.php">
            Đăng xuất <span>↗</span>
        </a>
    </div>
</header>
<script>
window.LMNotificationsConfig = {
    api: '../notifications-api.php',
    csrf: <?= json_encode(
        $lmAdminNotificationCsrf,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>
};
</script>
<script src="../notifications.js" defer></script>

<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
