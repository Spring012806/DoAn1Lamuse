<?php
<<<<<<< HEAD
/**
 * Các trang quản trị La Muse: truy vấn dữ liệu, xử lý biểu mẫu và kết xuất giao diện; các trang dùng bootstrap.php cho PDO, xác thực, CSRF và tiện ích chung.
 */
require_once __DIR__.'/bootstrap.php';require_admin();$pageTitle='Tồn kho & biến thể';$active='variants';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['id']??0);try{if(($_POST['action']??'')==='delete'){$pdo->prepare("DELETE FROM bien_the_sanpham WHERE id=?")->execute([$id]);flash('success','Đã xóa biến thể.');}else{$product=(int)($_POST['san_pham_id']??0);$color=(int)($_POST['mau_sac_id']??0);$size=(int)($_POST['kich_thuoc_id']??0);
// Tự sinh SKU từ mã sản phẩm + mã màu + size
=======
require_once __DIR__ . '/bootstrap.php';
require_admin();
$pageTitle = 'Tồn kho & biến thể';
$active = 'variants';
>>>>>>> 14a6c7c4360f76e055757e4ff30df052a295dc34

function variant_snapshot(array $row): array {
    return [
        'san_pham_id' => (int)$row['san_pham_id'],
        'mau_sac_id' => (int)$row['mau_sac_id'],
        'kich_thuoc_id' => (int)$row['kich_thuoc_id'],
        'sku' => (string)$row['sku'],
        'gia_ban' => $row['gia_ban'] === null ? null : (float)$row['gia_ban'],
        'so_luong_ton' => (int)$row['so_luong_ton'],
        'trang_thai' => (int)$row['trang_thai'],
    ];
}
function log_variant_change(PDO $pdo, ?int $variantId, string $sku, string $action, ?array $before, ?array $after): void {
    $stmt = $pdo->prepare('INSERT INTO lich_su_bien_the (bien_the_id, sku_snapshot, hanh_dong, du_lieu_cu, du_lieu_moi, nguoi_thuc_hien, thoi_gian) VALUES (?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([
        $variantId, $sku, $action,
        $before === null ? null : json_encode($before, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        $after === null ? null : json_encode($after, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        (int)($_SESSION['user_id'] ?? 0) ?: null,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            $stmt = $pdo->prepare('SELECT * FROM bien_the_sanpham WHERE id=?');
            $stmt->execute([$id]);
            $old = $stmt->fetch();
            if (!$old) throw new RuntimeException('Không tìm thấy biến thể cần xóa.');
            $pdo->beginTransaction();
            log_variant_change($pdo, $id, (string)$old['sku'], 'delete', variant_snapshot($old), null);
            $pdo->prepare('DELETE FROM bien_the_sanpham WHERE id=?')->execute([$id]);
            $pdo->commit();
            flash('success', 'Đã xóa biến thể. Lịch sử xóa vẫn được lưu.');
        } else {
            if ($id < 1) {
                throw new RuntimeException('Không tạo biến thể tại trang này. Vui lòng tạo biến thể trong form Thêm/Sửa sản phẩm.');
            }
            $product = (int)($_POST['san_pham_id'] ?? 0);
            $color = (int)($_POST['mau_sac_id'] ?? 0);
            $size = (int)($_POST['kich_thuoc_id'] ?? 0);
            $price = trim((string)($_POST['gia_ban'] ?? ''));
            $stock = filter_var($_POST['so_luong_ton'] ?? null, FILTER_VALIDATE_INT);
            $status = filter_var($_POST['trang_thai'] ?? 1, FILTER_VALIDATE_INT);
            if ($product < 1 || $color < 1 || $size < 1) throw new RuntimeException('Vui lòng chọn sản phẩm, màu sắc và size.');
            if ($stock === false || $stock < 0) throw new RuntimeException('Tồn kho phải là số nguyên không âm.');
            if (!in_array($status, [0, 1], true)) throw new RuntimeException('Trạng thái biến thể không hợp lệ.');
            if ($price !== '' && (!is_numeric($price) || (float)$price < 0)) throw new RuntimeException('Giá riêng phải là số không âm.');
            foreach ([['SELECT id FROM sanpham WHERE id=?', $product, 'Sản phẩm không tồn tại.'], ['SELECT id FROM mausac WHERE id=? AND trang_thai=1', $color, 'Màu sắc không tồn tại hoặc đã ngừng hoạt động.'], ['SELECT id FROM kichthuoc WHERE id=? AND trang_thai=1', $size, 'Size không tồn tại hoặc đã ngừng hoạt động.']] as [$sqlCheck, $value, $message]) {
                $check = $pdo->prepare($sqlCheck); $check->execute([$value]);
                if (!$check->fetchColumn()) throw new RuntimeException($message);
            }
            $check = $pdo->prepare('SELECT id FROM bien_the_sanpham WHERE san_pham_id=? AND mau_sac_id=? AND kich_thuoc_id=? AND id<>? LIMIT 1');
            $check->execute([$product, $color, $size, $id]);
            if ($check->fetchColumn()) throw new RuntimeException('Tổ hợp màu và size này đã tồn tại.');

            $old = null;
            if ($id > 0) {
                $stmt = $pdo->prepare('SELECT * FROM bien_the_sanpham WHERE id=?'); $stmt->execute([$id]); $old = $stmt->fetch();
                if (!$old) throw new RuntimeException('Không tìm thấy biến thể cần sửa.');
            }
            $sku = '';
            if ($old && (int)$old['san_pham_id']===$product && (int)$old['mau_sac_id']===$color && (int)$old['kich_thuoc_id']===$size) $sku = (string)$old['sku'];
            if ($sku === '') {
                $q = $pdo->prepare('SELECT ma_san_pham FROM sanpham WHERE id=?'); $q->execute([$product]); $productCode = trim((string)$q->fetchColumn());
                $q = $pdo->prepare('SELECT ten_mau FROM mausac WHERE id=?'); $q->execute([$color]); $colorName = trim((string)$q->fetchColumn());
                $q = $pdo->prepare('SELECT ten_size FROM kichthuoc WHERE id=?'); $q->execute([$size]); $sizeName = trim((string)$q->fetchColumn());
                $normalize = static function(string $value): string { $value = mb_strtoupper(trim($value), 'UTF-8'); $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value); if ($ascii !== false) $value = $ascii; $value = preg_replace('/[^A-Z0-9]/', '', $value); return $value !== '' ? $value : 'XX'; };
                $base = $productCode . '-' . substr($normalize($colorName), 0, 2) . '-' . $normalize($sizeName); $sku = $base; $suffix = 2;
                $checkSku = $pdo->prepare('SELECT id FROM bien_the_sanpham WHERE sku=? AND id<>? LIMIT 1');
                do { $checkSku->execute([$sku, $id]); if (!$checkSku->fetchColumn()) break; $sku = $base . '-' . $suffix++; } while (true);
                if (strlen($sku) > 60) throw new RuntimeException('SKU vượt quá độ dài cho phép.');
            }
            $new = ['san_pham_id'=>$product, 'mau_sac_id'=>$color, 'kich_thuoc_id'=>$size, 'sku'=>$sku, 'gia_ban'=>$price===''?null:(float)$price, 'so_luong_ton'=>$stock, 'trang_thai'=>$status];
            $pdo->beginTransaction();
            if (!$old) throw new RuntimeException('Không tìm thấy biến thể cần sửa.');
            $pdo->prepare('UPDATE bien_the_sanpham SET san_pham_id=?,mau_sac_id=?,kich_thuoc_id=?,sku=?,gia_ban=?,so_luong_ton=?,trang_thai=? WHERE id=?')->execute([$product,$color,$size,$sku,$new['gia_ban'],$stock,$status,$id]);
            $before = variant_snapshot($old);
            if ($before !== $new) log_variant_change($pdo, $id, $sku, 'update', $before, $new);
            $pdo->commit();
            flash('success', 'Đã lưu biến thể và ghi nhận lịch sử thay đổi.');
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash('error', $e instanceof PDOException ? 'Không thể lưu: SKU hoặc tổ hợp sản phẩm/màu/size đã tồn tại, hoặc bạn chưa chạy tệp SQL bổ sung.' : $e->getMessage());
    }
    redirect('variants.php' . (!empty($_GET['product_id']) ? '?product_id='.(int)$_GET['product_id'] : ''));
}

$colors = $pdo->query('SELECT id,ten_mau FROM mausac WHERE trang_thai=1 ORDER BY ten_mau')->fetchAll();
$sizes = $pdo->query('SELECT id,ten_size FROM kichthuoc WHERE trang_thai=1 ORDER BY thu_tu')->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare('SELECT * FROM bien_the_sanpham WHERE id=?');
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
$productFilter = (int)($_GET['product_id'] ?? 0);
$keyword = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$selectedProduct = null;
if ($productFilter > 0) {
    $stmt = $pdo->prepare('SELECT id, ma_san_pham, ten_san_pham FROM sanpham WHERE id=?');
    $stmt->execute([$productFilter]);
    $selectedProduct = $stmt->fetch();
    if (!$selectedProduct) $productFilter = 0;
}

if ($productFilter > 0) {
    $stmt = $pdo->prepare('SELECT b.*,p.ten_san_pham,p.ma_san_pham,m.ten_mau,k.ten_size FROM bien_the_sanpham b JOIN sanpham p ON p.id=b.san_pham_id LEFT JOIN mausac m ON m.id=b.mau_sac_id LEFT JOIN kichthuoc k ON k.id=b.kich_thuoc_id WHERE b.san_pham_id=? ORDER BY m.ten_mau,k.thu_tu');
    $stmt->execute([$productFilter]);
    $rows = $stmt->fetchAll();
    $productStats = null;
} else {
    $where = '';
    $params = [];
    if ($keyword !== '') {
        $where = " WHERE (p.ten_san_pham LIKE ? OR p.ma_san_pham LIKE ? OR EXISTS (SELECT 1 FROM bien_the_sanpham bx WHERE bx.san_pham_id=p.id AND bx.sku LIKE ?))";
        $like = '%' . $keyword . '%';
        $params = [$like, $like, $like];
    }
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM sanpham p' . $where);
    $countStmt->execute($params);
    $totalProducts = (int)$countStmt->fetchColumn();
    $totalPages = max(1, (int)ceil($totalProducts / $perPage));
    if ($page > $totalPages) { $page = $totalPages; $offset = ($page - 1) * $perPage; }
    $listSql = 'SELECT p.id,p.ma_san_pham,p.ten_san_pham,
        COUNT(DISTINCT b.id) AS so_bien_the,
        COUNT(DISTINCT b.mau_sac_id) AS so_mau,
        COUNT(DISTINCT b.kich_thuoc_id) AS so_size,
        COALESCE(SUM(b.so_luong_ton),0) AS tong_ton_kho
        FROM sanpham p LEFT JOIN bien_the_sanpham b ON b.san_pham_id=p.id' . $where . '
        GROUP BY p.id,p.ma_san_pham,p.ten_san_pham
        ORDER BY p.id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset;
    $listStmt = $pdo->prepare($listSql);
    $listStmt->execute($params);
    $productRows = $listStmt->fetchAll();
    $rows = [];
    $totalVariants = (int)$pdo->query('SELECT COUNT(*) FROM bien_the_sanpham')->fetchColumn();
}
require __DIR__.'/admin-header.php';
?>
<?php if ($edit): ?>
<section class="panel">
  <div class="panel-head"><div><h2>Chỉnh sửa biến thể</h2><div class="muted">Biến thể mới được tạo trong form Thêm/Sửa sản phẩm.</div></div></div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="id" value="<?=(int)$edit['id']?>">
    <div class="form-grid">
      <div class="field"><label>SẢN PHẨM</label><select name="san_pham_id" required><?php
      $productOptions = $pdo->query('SELECT id,ma_san_pham,ten_san_pham FROM sanpham ORDER BY ten_san_pham')->fetchAll();
      foreach($productOptions as $p):?><option value="<?=$p['id']?>" <?=((string)$edit['san_pham_id']===(string)$p['id'])?'selected':''?>><?=e($p['ma_san_pham'].' — '.$p['ten_san_pham'])?></option><?php endforeach;?></select></div>
      <div class="field"><label>SKU</label><input value="<?=e($edit['sku'])?>" readonly><small>SKU được quản lý tự động theo sản phẩm, màu và size.</small></div>
      <div class="field"><label>MÀU SẮC *</label><select name="mau_sac_id" required><?php foreach($colors as $c):?><option value="<?=$c['id']?>" <?=((string)$edit['mau_sac_id']===(string)$c['id'])?'selected':''?>><?=e($c['ten_mau'])?></option><?php endforeach;?></select></div>
      <div class="field"><label>KÍCH THƯỚC *</label><select name="kich_thuoc_id" required><?php foreach($sizes as $z):?><option value="<?=$z['id']?>" <?=((string)$edit['kich_thuoc_id']===(string)$z['id'])?'selected':''?>><?=e($z['ten_size'])?></option><?php endforeach;?></select></div>
      <div class="field"><label>GIÁ RIÊNG (VNĐ)</label><input type="number" min="0" step="1000" name="gia_ban" value="<?=e($edit['gia_ban']??'')?>" placeholder="Để trống dùng giá sản phẩm"></div>
      <div class="field"><label>SỐ LƯỢNG TỒN *</label><input type="number" min="0" name="so_luong_ton" required value="<?=e($edit['so_luong_ton'])?>"></div>
      <div class="field"><label>TRẠNG THÁI</label><select name="trang_thai"><option value="1" <?=((int)$edit['trang_thai']===1)?'selected':''?>>Đang hoạt động</option><option value="0" <?=((int)$edit['trang_thai']===0)?'selected':''?>>Ngừng hoạt động</option></select></div>
    </div>
    <div class="form-actions"><button class="btn">Lưu thay đổi</button><a class="btn light" href="variants.php<?= $productFilter ? '?product_id='.(int)$productFilter : '' ?>">Hủy chỉnh sửa</a></div>
  </form>
</section>
<?php elseif ($productFilter > 0 && $selectedProduct): ?>
<section class="panel">
  <div class="panel-head"><div><h2><?=e($selectedProduct['ten_san_pham'])?></h2><div class="muted"><?=e($selectedProduct['ma_san_pham'])?> · <?=count($rows)?> biến thể</div></div><a class="btn light" href="variants.php">← Danh sách sản phẩm</a></div>
  <div class="table-wrap"><table><thead><tr><th>SKU</th><th>Màu</th><th>Size</th><th>Giá riêng</th><th>Tồn kho</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
  <?php if(!$rows):?><tr><td colspan="7" class="empty">Sản phẩm này chưa có biến thể.</td></tr><?php endif;?>
  <?php foreach($rows as $r):?><tr><td><strong><?=e($r['sku'])?></strong></td><td><?=e($r['ten_mau']??'—')?></td><td><?=e($r['ten_size']??'—')?></td><td><?=$r['gia_ban']!==null?number_format((float)$r['gia_ban'],0,',','.').' ₫':'Theo giá SP'?></td><td><span class="badge <?=((int)$r['so_luong_ton']===0)?'off':''?>"><?=(int)$r['so_luong_ton']?></span></td><td><?=((int)$r['trang_thai']===1)?'Hoạt động':'Tắt'?></td><td><div class="actions"><a class="btn small light" href="?product_id=<?=$productFilter?>&edit=<?=$r['id']?>">Sửa</a><a class="btn small light" href="variant-history.php?id=<?=$r['id']?>">Lịch sử</a><form class="inline" method="post" onsubmit="return confirm('Xóa biến thể này? Lịch sử vẫn được giữ.')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="action" value="delete"><button class="btn small danger">Xóa</button></form></div></td></tr><?php endforeach;?>
  </tbody></table></div>
</section>
<?php else: ?>
<section class="panel">
  <div class="panel-head"><div><h2>Quản lý biến thể & tồn kho</h2><div class="muted">Chọn một sản phẩm để xem và quản lý các biến thể. Danh sách được chia trang để dễ theo dõi.</div></div><a class="btn" href="products.php">Đến danh sách sản phẩm</a></div>
  <form class="searchbar" method="get" style="margin-top:16px;display:flex;gap:10px;max-width:680px"><input type="search" name="q" value="<?=e($keyword)?>" placeholder="Tìm tên sản phẩm, mã sản phẩm hoặc SKU..."><button class="btn">Tìm kiếm</button><?php if($keyword!==''):?><a class="btn light" href="variants.php">Xóa lọc</a><?php endif;?></form>
  <div class="muted" style="margin-top:12px">Tổng cộng <?=number_format($totalProducts,0,',','.')?> sản phẩm · <?=number_format($totalVariants,0,',','.')?> biến thể</div>
  <div class="table-wrap" style="margin-top:14px"><table><thead><tr><th>Mã sản phẩm</th><th>Tên sản phẩm</th><th>Số màu</th><th>Số size</th><th>Số biến thể</th><th>Tổng tồn kho</th><th>Thao tác</th></tr></thead><tbody>
  <?php if(!$productRows):?><tr><td colspan="7" class="empty">Không tìm thấy sản phẩm phù hợp.</td></tr><?php endif;?>
  <?php foreach($productRows as $p):?><tr><td><strong><?=e($p['ma_san_pham'])?></strong></td><td><?=e($p['ten_san_pham'])?></td><td><?=(int)$p['so_mau']?></td><td><?=(int)$p['so_size']?></td><td><?=(int)$p['so_bien_the']?></td><td><?=(int)$p['tong_ton_kho']?></td><td><a class="btn small light" href="?product_id=<?=(int)$p['id']?>">Quản lý biến thể →</a></td></tr><?php endforeach;?>
  </tbody></table></div>
  <?php if($totalPages>1):?><div class="form-actions" style="justify-content:space-between;margin-top:16px"><span class="muted">Trang <?=$page?> / <?=$totalPages?> · <?=count($productRows)?> sản phẩm đang hiển thị</span><div class="actions"><?php if($page>1):?><a class="btn small light" href="?page=<?=$page-1?>&q=<?=urlencode($keyword)?>">Trước</a><?php endif;?><?php if($page<$totalPages):?><a class="btn small light" href="?page=<?=$page+1?>&q=<?=urlencode($keyword)?>">Tiếp</a><?php endif;?></div></div><?php endif;?>
</section>
<?php endif; ?>
<?php require __DIR__.'/admin-footer.php'; ?>
