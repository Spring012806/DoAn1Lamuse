<?php
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = 'Lịch sử biến thể';
$active = 'variants';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT h.*, p.ten_san_pham, m.ten_mau, k.ten_size FROM lich_su_bien_the h LEFT JOIN bien_the_sanpham b ON b.id=h.bien_the_id LEFT JOIN sanpham p ON p.id=COALESCE(b.san_pham_id, JSON_UNQUOTE(JSON_EXTRACT(COALESCE(h.du_lieu_moi,h.du_lieu_cu), "$.san_pham_id"))) LEFT JOIN mausac m ON m.id=COALESCE(b.mau_sac_id, JSON_UNQUOTE(JSON_EXTRACT(COALESCE(h.du_lieu_moi,h.du_lieu_cu), "$.mau_sac_id"))) LEFT JOIN kichthuoc k ON k.id=COALESCE(b.kich_thuoc_id, JSON_UNQUOTE(JSON_EXTRACT(COALESCE(h.du_lieu_moi,h.du_lieu_cu), "$.kich_thuoc_id"))) WHERE h.bien_the_id=? ORDER BY h.thoi_gian DESC, h.id DESC');
$stmt->execute([$id]);
$logs = $stmt->fetchAll();
$labels = ['san_pham_id'=>'ID sản phẩm','mau_sac_id'=>'ID màu','kich_thuoc_id'=>'ID kích thước','sku'=>'SKU','gia_ban'=>'Giá riêng','so_luong_ton'=>'Tồn kho','trang_thai'=>'Trạng thái'];
require __DIR__ . '/admin-header.php';
?>
<section class="panel">
  <div class="panel-head"><div><h2>Lịch sử thay đổi biến thể #<?= $id ?></h2><div class="muted">Theo dõi thời điểm, người thực hiện và dữ liệu trước/sau mỗi lần thay đổi.</div></div><a class="btn light" href="variants.php">Quay lại biến thể</a></div>
  <?php if (!$logs): ?><p class="empty">Chưa có lịch sử cho biến thể này.</p><?php endif; ?>
  <?php foreach ($logs as $log): $before=json_decode((string)$log['du_lieu_cu'],true) ?: []; $after=json_decode((string)$log['du_lieu_moi'],true) ?: []; ?>
    <article class="variant-history-item">
      <div class="variant-history-meta"><strong><?= ['create'=>'Tạo mới','update'=>'Cập nhật','delete'=>'Xóa'][$log['hanh_dong']] ?? e($log['hanh_dong']) ?></strong><span><?= e($log['thoi_gian']) ?></span><span>SKU: <?= e($log['sku_snapshot']) ?></span><span>Người thực hiện: <?= $log['nguoi_thuc_hien'] ? '#'.(int)$log['nguoi_thuc_hien'] : 'Không xác định' ?></span></div>
      <div class="variant-history-columns">
        <div><h3>Dữ liệu trước</h3><?php if (!$before): ?><p class="muted">Không có — đây là lần tạo mới.</p><?php else: ?><dl><?php foreach($labels as $key=>$label): ?><dt><?=e($label)?></dt><dd><?=e($before[$key] ?? '—')?></dd><?php endforeach; ?></dl><?php endif; ?></div>
        <div><h3>Dữ liệu sau</h3><?php if (!$after): ?><p class="muted">Không có — biến thể đã bị xóa.</p><?php else: ?><dl><?php foreach($labels as $key=>$label): ?><dt><?=e($label)?></dt><dd><?=e($after[$key] ?? '—')?></dd><?php endforeach; ?></dl><?php endif; ?></div>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/admin-footer.php'; ?>
