<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle='Danh mục trên trang chủ'; $active='homepage';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 try {
  $ids=array_values(array_unique(array_filter(array_map('intval',(array)($_POST['category_ids']??[])),static fn($v)=>$v>0)));
  $pdo->beginTransaction();
  $pdo->exec('DELETE FROM trang_chu_danh_muc');
  $ins=$pdo->prepare('INSERT INTO trang_chu_danh_muc (danh_muc_id, thu_tu) VALUES (?,?)');
  foreach($ids as $i=>$id) $ins->execute([$id,$i+1]);
  $pdo->commit(); flash('success','Đã lưu danh mục hiển thị trên trang chủ.');
 } catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); flash('error','Không thể lưu danh mục. Hãy kiểm tra file SQL nâng cấp.'); }
 redirect('homepage-categories.php');
}
$selected=$pdo->query('SELECT danh_muc_id FROM trang_chu_danh_muc ORDER BY thu_tu')->fetchAll(PDO::FETCH_COLUMN);
$categories=$pdo->query("SELECT d.id,d.ten_danh_muc,d.slug,d.trang_thai,COUNT(p.id) AS total FROM danhmuc d LEFT JOIN sanpham p ON p.danh_muc_id=d.id GROUP BY d.id ORDER BY d.ten_danh_muc")->fetchAll();
require __DIR__.'/admin-header.php'; ?>
<section class="panel"><div class="panel-head"><div><h2>Danh mục được giới thiệu</h2><p class="muted">Chọn những danh mục muốn xuất hiện ở trang chủ. Ảnh đại diện được lấy từ ảnh sản phẩm thuộc danh mục đó.</p></div><a class="btn light" href="homepage-controls.php">Cấu hình khu vực</a></div>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="table-wrap"><table><thead><tr><th>Hiển thị</th><th>Danh mục</th><th>Slug</th><th>Số sản phẩm</th><th>Trạng thái</th></tr></thead><tbody>
<?php foreach($categories as $c): ?><tr><td><input type="checkbox" name="category_ids[]" value="<?=(int)$c['id']?>" <?=in_array((int)$c['id'],array_map('intval',$selected),true)?'checked':''?>></td><td><strong><?=e($c['ten_danh_muc'])?></strong></td><td><?=e($c['slug'])?></td><td><?=(int)$c['total']?></td><td><?=((int)$c['trang_thai']===1)?'Hoạt động':'Đang ẩn'?></td></tr><?php endforeach; ?>
<?php if(!$categories): ?><tr><td colspan="5" class="empty">Chưa có danh mục.</td></tr><?php endif; ?></tbody></table></div><div class="form-actions"><button class="btn">Lưu danh mục</button><a class="btn light" href="../index.php" target="_blank">Xem trang chủ</a></div></form></section>
<?php require __DIR__.'/admin-footer.php'; ?>
