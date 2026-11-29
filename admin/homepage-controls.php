<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = 'Cấu hình khu vực trang chủ';
$active = 'homepage';
$sections = [
 'collections' => 'Bộ sưu tập',
 'story' => 'Câu chuyện thương hiệu',
 'categories' => 'Danh mục sản phẩm',
 'featured' => 'Sản phẩm nổi bật',
 'new' => 'Sản phẩm mới',
 'sale' => 'Sản phẩm khuyến mãi',
];
$defaults = ['collections'=>1,'story'=>1,'categories'=>1,'featured'=>1,'new'=>1,'sale'=>1];
try {
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  foreach ($sections as $key=>$label) {
   $visible = isset($_POST['sections'][$key]) ? 1 : 0;
   $order = array_search($key, array_keys($sections), true) + 1;
   $q = $pdo->prepare('INSERT INTO trang_chu_khu_vuc (ma_khu_vuc, hien_thi, thu_tu) VALUES (?,?,?) ON DUPLICATE KEY UPDATE hien_thi=VALUES(hien_thi), thu_tu=VALUES(thu_tu)');
   $q->execute([$key,$visible,$order]);
  }
  flash('success','Đã lưu cấu hình các khu vực trang chủ.');
  redirect('homepage-controls.php');
 }
 $saved = $pdo->query('SELECT ma_khu_vuc,hien_thi,thu_tu FROM trang_chu_khu_vuc')->fetchAll();
 foreach ($saved as $r) $defaults[$r['ma_khu_vuc']] = (int)$r['hien_thi'];
 $orders = [];
 foreach ($saved as $r) $orders[$r['ma_khu_vuc']] = (int)$r['thu_tu'];
} catch (PDOException $e) { $orders=[]; $error='Chưa có bảng cấu hình trang chủ. Hãy chạy file SQL nâng cấp đi kèm.'; }
require __DIR__ . '/admin-header.php';
?>
<section class="panel"><div class="panel-head"><div><h2>Bật/tắt khu vực hiển thị</h2><p class="muted">Tắt khu vực sẽ ẩn toàn bộ phần tương ứng trên trang chủ, không xóa dữ liệu sản phẩm. Thứ tự các phần hiện được bố trí theo thiết kế trang chủ.</p></div><a class="btn light" href="homepage.php">Quản lý ảnh & nội dung</a></div>
<?php if (!empty($error)): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="table-wrap"><table><thead><tr><th>Khu vực</th><th>Hiển thị</th></tr></thead><tbody>
<?php foreach($sections as $key=>$label): ?><tr><td><strong><?=e($label)?></strong></td><td><input type="checkbox" name="sections[<?=e($key)?>]" value="1" <?=($defaults[$key]??1)?'checked':''?>></td></tr><?php endforeach; ?>
</tbody></table></div><div class="form-actions"><button class="btn">Lưu cấu hình</button><a class="btn light" href="../index.php" target="_blank">Xem trang chủ</a></div></form></section>
<?php require __DIR__ . '/admin-footer.php'; ?>
