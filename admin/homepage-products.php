<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = 'Chọn sản phẩm trang chủ';
$active = 'homepage';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 verify_csrf();
 $ids = array_values(array_unique(array_filter(array_map('intval', (array)($_POST['product_ids'] ?? [])), static fn($v)=>$v>0)));
 try {
  if (count($ids) > 12) throw new RuntimeException('Chỉ được chọn tối đa 12 sản phẩm.');
  $pdo->beginTransaction();
  $pdo->exec('DELETE FROM trang_chu_san_pham');
  $insert = $pdo->prepare('INSERT INTO trang_chu_san_pham (san_pham_id, thu_tu) VALUES (?,?)');
  foreach ($ids as $i=>$id) $insert->execute([$id,$i+1]);
  $pdo->commit();
  flash('success','Đã cập nhật danh sách sản phẩm nổi bật trên trang chủ.');
 } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); flash('error',$e instanceof RuntimeException ? $e->getMessage() : 'Không thể lưu lựa chọn sản phẩm. Hãy kiểm tra file SQL nâng cấp.'); }
 redirect('homepage-products.php');
}
$selected = $pdo->query('SELECT san_pham_id FROM trang_chu_san_pham ORDER BY thu_tu')->fetchAll(PDO::FETCH_COLUMN);
$products = $pdo->query("SELECT id,ma_san_pham,ten_san_pham,anh_dai_dien,gia_niem_yet,gia_khuyen_mai,trang_thai FROM sanpham ORDER BY ten_san_pham")->fetchAll();
require __DIR__ . '/admin-header.php';
?>
<section class="panel"><div class="panel-head"><div><h2>Sản phẩm nổi bật</h2><p class="muted">Chọn tối đa 12 sản phẩm. Nếu chưa chọn sản phẩm nào, trang chủ tự lấy các sản phẩm được đánh dấu nổi bật trong kho.</p></div><a class="btn light" href="homepage-controls.php">Cấu hình khu vực</a></div>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="table-wrap"><table><thead><tr><th>Chọn</th><th>Ảnh</th><th>Mã / Tên sản phẩm</th><th>Giá</th><th>Trạng thái</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><input type="checkbox" name="product_ids[]" value="<?=(int)$p['id']?>" <?=in_array((int)$p['id'],array_map('intval',$selected),true)?'checked':''?>></td><td><?php if($p['anh_dai_dien']): ?><img class="thumb" src="../<?=e($p['anh_dai_dien'])?>" alt=""><?php else: ?>—<?php endif; ?></td><td><strong><?=e($p['ma_san_pham'])?></strong><br><?=e($p['ten_san_pham'])?></td><td><?=number_format((float)($p['gia_khuyen_mai']?:$p['gia_niem_yet']),0,',','.')?> ₫</td><td><?=e($p['trang_thai'])?></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="5" class="empty">Chưa có sản phẩm trong cửa hàng.</td></tr><?php endif; ?></tbody></table></div><div class="form-actions"><button class="btn">Lưu lựa chọn</button><a class="btn light" href="../index.php" target="_blank">Xem trang chủ</a></div></form></section>
<?php require __DIR__ . '/admin-footer.php'; ?>
