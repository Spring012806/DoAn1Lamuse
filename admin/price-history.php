<?php
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = 'Lịch sử giá sản phẩm';
$active = 'products';
$id = (int)($_GET['id'] ?? 0);
$productStmt = $pdo->prepare('SELECT id, ma_san_pham, ten_san_pham FROM sanpham WHERE id=?');
$productStmt->execute([$id]);
$product = $productStmt->fetch();
if (!$product) { http_response_code(404); exit('Không tìm thấy sản phẩm.'); }
$stmt = $pdo->prepare('SELECT * FROM lich_su_gia_sanpham WHERE san_pham_id=? ORDER BY thoi_gian DESC, id DESC');
$stmt->execute([$id]);
$logs = $stmt->fetchAll();
function money_value($value): string { return $value === null || $value === '' ? 'Không áp dụng' : number_format((float)$value, 0, ',', '.') . ' ₫'; }
require __DIR__ . '/admin-header.php';
?>
<section class="panel">
  <div class="panel-head"><div><h2>Lịch sử giá & khuyến mãi</h2><div class="muted"><?=e($product['ma_san_pham'])?> · <?=e($product['ten_san_pham'])?></div></div><a class="btn light" href="product-form.php?id=<?=$id?>">Quay lại sản phẩm</a></div>
  <?php if (!$logs): ?><p class="empty">Chưa có lịch sử thay đổi giá. Các lần chỉnh sửa giá phát sinh sau khi bật chức năng này sẽ được ghi nhận.</p><?php endif; ?>
  <?php foreach ($logs as $log): $before=json_decode((string)$log['du_lieu_cu'],true) ?: []; $after=json_decode((string)$log['du_lieu_moi'],true) ?: []; ?>
  <article class="variant-history-item">
    <div class="variant-history-meta"><strong><?= $log['hanh_dong']==='discount_change' ? 'Thay đổi khuyến mãi' : 'Thay đổi giá' ?></strong><span><?=e($log['thoi_gian'])?></span><span>Người thực hiện: <?=$log['nguoi_thuc_hien'] ? '#'.(int)$log['nguoi_thuc_hien'] : 'Không xác định'?></span></div>
    <div class="variant-history-columns">
      <div><h3>Dữ liệu trước</h3><dl><dt>Giá niêm yết</dt><dd><?=money_value($before['gia_niem_yet']??null)?></dd><dt>Giảm giá</dt><dd><?=isset($before['phan_tram_giam']) && $before['phan_tram_giam']!==null ? e($before['phan_tram_giam']).'%' : 'Không giảm'?></dd><dt>Giá khuyến mãi</dt><dd><?=money_value($before['gia_khuyen_mai']??null)?></dd></dl></div>
      <div><h3>Dữ liệu sau</h3><dl><dt>Giá niêm yết</dt><dd><?=money_value($after['gia_niem_yet']??null)?></dd><dt>Giảm giá</dt><dd><?=isset($after['phan_tram_giam']) && $after['phan_tram_giam']!==null ? e($after['phan_tram_giam']).'%' : 'Không giảm'?></dd><dt>Giá khuyến mãi</dt><dd><?=money_value($after['gia_khuyen_mai']??null)?></dd></dl></div>
    </div>
  </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/admin-footer.php'; ?>
