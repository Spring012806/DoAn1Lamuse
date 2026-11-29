<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_admin();

$pageTitle = 'Giao diện trang chủ';
$active = 'homepage';
$allowedTypes = [
    'banner' => 'Banner đầu trang',
    'bo_suu_tap' => 'Bộ sưu tập',
    'cau_chuyen' => 'Ảnh câu chuyện thương hiệu',
];
$message = '';
$error = '';
$editId = max(0, (int)($_GET['edit'] ?? 0));
$item = ['loai'=>'banner','tieu_de'=>'','phu_de'=>'','mo_ta'=>'','anh'=>'','lien_ket'=>'products.php','thu_tu'=>0,'hien_thi'=>1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? 'save');
    $id = max(0, (int)($_POST['id'] ?? 0));
    try {
        if ($action === 'delete') {
            $stmt = $pdo->prepare('SELECT anh FROM trang_chu_noi_dung WHERE id = ?');
            $stmt->execute([$id]);
            $oldImage = $stmt->fetchColumn();
            $pdo->prepare('DELETE FROM trang_chu_noi_dung WHERE id = ?')->execute([$id]);
            delete_local_image(is_string($oldImage) ? $oldImage : null);
            flash('success', 'Đã xóa nội dung trang chủ.');
            redirect('homepage.php');
        }

        $type = (string)($_POST['loai'] ?? '');
        if (!isset($allowedTypes[$type])) throw new RuntimeException('Loại nội dung không hợp lệ.');
        $title = trim((string)($_POST['tieu_de'] ?? ''));
        $subtitle = trim((string)($_POST['phu_de'] ?? ''));
        $description = trim((string)($_POST['mo_ta'] ?? ''));
        $link = trim((string)($_POST['lien_ket'] ?? ''));
        $order = max(0, (int)($_POST['thu_tu'] ?? 0));
        $visible = isset($_POST['hien_thi']) ? 1 : 0;
        if ($title === '') throw new RuntimeException('Vui lòng nhập tiêu đề.');
        if (preg_match('~^(?:https?:)?//~i', $link)) throw new RuntimeException('Liên kết chỉ được trỏ đến trang nội bộ của La Muse.');
        if ($link !== '' && preg_match('/^[a-zA-Z0-9_\-\/?.=&%#]+$/', $link) !== 1) throw new RuntimeException('Liên kết nội bộ chứa ký tự không hợp lệ.');

        $old = null;
        if ($id > 0) {
            $q = $pdo->prepare('SELECT anh FROM trang_chu_noi_dung WHERE id = ?');
            $q->execute([$id]);
            $old = $q->fetchColumn();
            if ($old === false) throw new RuntimeException('Không tìm thấy nội dung cần chỉnh sửa.');
        }
        $image = is_string($old) ? $old : '';
        $uploaded = upload_product_image($_FILES['anh'] ?? []);
        if ($uploaded !== null) $image = $uploaded;
        if ($image === '') throw new RuntimeException('Vui lòng chọn ảnh cho nội dung này.');

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE trang_chu_noi_dung SET loai=?, tieu_de=?, phu_de=?, mo_ta=?, anh=?, lien_ket=?, thu_tu=?, hien_thi=? WHERE id=?');
            $stmt->execute([$type,$title,$subtitle,$description,$image,$link,$order,$visible,$id]);
            if ($uploaded !== null && is_string($old)) delete_local_image($old);
        } else {
            $stmt = $pdo->prepare('INSERT INTO trang_chu_noi_dung (loai,tieu_de,phu_de,mo_ta,anh,lien_ket,thu_tu,hien_thi) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$type,$title,$subtitle,$description,$image,$link,$order,$visible]);
        }
        flash('success', 'Đã lưu nội dung trang chủ.');
        redirect('homepage.php');
    } catch (Throwable $e) {
        $error = $e instanceof PDOException ? 'Không thể lưu dữ liệu. Hãy kiểm tra bảng trang_chu_noi_dung đã được tạo bằng file SQL đi kèm chưa.' : $e->getMessage();
        $item = [
            'loai'=>(string)($_POST['loai'] ?? 'banner'), 'tieu_de'=>(string)($_POST['tieu_de'] ?? ''),
            'phu_de'=>(string)($_POST['phu_de'] ?? ''), 'mo_ta'=>(string)($_POST['mo_ta'] ?? ''),
            'anh'=>'', 'lien_ket'=>(string)($_POST['lien_ket'] ?? ''), 'thu_tu'=>(int)($_POST['thu_tu'] ?? 0),
            'hien_thi'=>isset($_POST['hien_thi']) ? 1 : 0
        ];
        $editId = $id;
    }
}

if ($editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $q = $pdo->prepare('SELECT * FROM trang_chu_noi_dung WHERE id=?');
    $q->execute([$editId]);
    $found = $q->fetch();
    if ($found) $item = $found;
}
$rows = $pdo->query("SELECT * FROM trang_chu_noi_dung ORDER BY FIELD(loai,'banner','bo_suu_tap','cau_chuyen'), thu_tu, id")->fetchAll();
require __DIR__ . '/admin-header.php';
?>
<style>
.home-admin{display:grid;gap:20px}.home-admin .panel{background:#fff;border:1px solid #e9e2d8;border-radius:14px;padding:22px}.home-admin h2{font:500 23px Georgia,serif;margin:0 0 7px;color:#34452e}.home-admin .muted{color:#81796e;font-size:13px}.home-admin .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.home-admin label{display:grid;gap:6px;font-size:13px;color:#51483d}.home-admin input,.home-admin select,.home-admin textarea{width:100%;padding:11px 12px;border:1px solid #ded7cc;border-radius:8px;background:#fffdf8;font:14px inherit;color:#3c382f}.home-admin textarea{min-height:85px;resize:vertical}.home-admin .wide{grid-column:1/-1}.home-admin .check{display:flex;align-items:center;gap:8px}.home-admin .check input{width:auto}.home-admin .actions{display:flex;gap:8px;flex-wrap:wrap}.home-admin .btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:7px;padding:9px 13px;background:#31583b;color:white;text-decoration:none;cursor:pointer;font-size:13px}.home-admin .btn.light{background:#f1eee6;color:#40513a}.home-admin .btn.danger{background:#f7e9e4;color:#9a4434}.home-admin .preview{width:100%;max-width:260px;aspect-ratio:16/9;object-fit:cover;border-radius:8px;border:1px solid #eee}.home-admin .items{display:grid;gap:10px}.home-admin .item{display:grid;grid-template-columns:150px 1fr auto;gap:16px;align-items:center;padding:12px;border:1px solid #eee8df;border-radius:10px}.home-admin .item img{width:150px;height:94px;object-fit:cover;border-radius:6px}.home-admin .tag{font-size:11px;background:#f0eee5;color:#536349;padding:4px 8px;border-radius:20px}.home-admin .hidden{opacity:.55}.home-admin .alert-error{padding:12px;background:#fff0eb;color:#93412e;border-radius:8px}@media(max-width:700px){.home-admin .form-grid,.home-admin .item{grid-template-columns:1fr}.home-admin .item img{width:100%;height:150px}}
</style>
<div class="home-admin">
  <section class="panel"><h2>Các phần quản lý mở rộng</h2><p class="muted">Không cần chỉnh sửa code trang chủ. Chọn nội dung và bật/tắt các khu vực ngay tại đây.</p><div class="actions"><a class="btn" href="homepage-controls.php">Cấu hình khu vực</a><a class="btn light" href="homepage-products.php">Chọn sản phẩm nổi bật</a><a class="btn light" href="homepage-categories.php">Chọn danh mục</a></div></section>
  <section class="panel">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:start;flex-wrap:wrap;margin-bottom:18px"><div><h2><?= $editId ? 'Chỉnh sửa nội dung' : 'Thêm nội dung trang chủ' ?></h2><div class="muted">Tải ảnh và chỉnh nội dung hiển thị ở trang chủ mà không cần sửa index.php.</div></div><a class="btn light" href="../index.php" target="_blank">Xem trang chủ ↗</a></div>
    <?php if ($error): ?><div class="alert-error" style="margin-bottom:14px"><?=e($error)?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-grid">
      <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$editId?>">
      <label>Vị trí hiển thị<select name="loai" required><?php foreach($allowedTypes as $key=>$label):?><option value="<?=e($key)?>" <?=$item['loai']===$key?'selected':''?>><?=e($label)?></option><?php endforeach;?></select></label>
      <label>Thứ tự hiển thị<input type="number" name="thu_tu" min="0" value="<?=e($item['thu_tu'])?>"><small class="muted">Số nhỏ sẽ hiển thị trước.</small></label>
      <label class="wide">Tiêu đề<input name="tieu_de" maxlength="180" required value="<?=e($item['tieu_de'])?>" placeholder="Ví dụ: The Spring Whispers"></label>
      <label>Tiêu đề phụ<input name="phu_de" maxlength="180" value="<?=e($item['phu_de'])?>" placeholder="Ví dụ: 01 — PRINTEMPS"></label>
      <label>Liên kết nội bộ<input name="lien_ket" maxlength="255" value="<?=e($item['lien_ket'])?>" placeholder="products.php hoặc chitietsanpham.php?id=1"><small class="muted">Để trống nếu không cần liên kết.</small></label>
      <label class="wide">Mô tả<textarea name="mo_ta" maxlength="1000" placeholder="Nội dung ngắn hiển thị cùng hình ảnh..."><?=e($item['mo_ta'])?></textarea></label>
      <label class="wide">Ảnh hiển thị<input type="file" name="anh" accept="image/jpeg,image/png,image/webp" <?=$editId?'':'required'?>><small class="muted">JPG, PNG hoặc WEBP · tối đa 5 MB. Nếu đang sửa và không chọn ảnh mới, ảnh cũ được giữ lại.</small></label>
      <?php if ($editId && !empty($item['anh'])): ?><div class="wide"><img class="preview" src="../<?=e($item['anh'])?>" alt="Ảnh hiện tại"></div><?php endif; ?>
      <label class="check wide"><input type="checkbox" name="hien_thi" value="1" <?=((int)$item['hien_thi']===1)?'checked':''?>> Hiển thị nội dung này trên trang chủ</label>
      <div class="wide actions"><button class="btn" type="submit">Lưu nội dung</button><?php if($editId):?><a class="btn light" href="homepage.php">Hủy chỉnh sửa</a><?php endif;?></div>
    </form>
  </section>
  <section class="panel"><div style="margin-bottom:16px"><h2>Nội dung đang quản lý</h2><div class="muted">Banner, bộ sưu tập và ảnh câu chuyện thương hiệu. Có thể ẩn tạm thời mà không cần xóa.</div></div>
    <div class="items">
      <?php if(!$rows):?><p class="muted">Chưa có nội dung. Hãy thêm banner hoặc bộ sưu tập đầu tiên.</p><?php endif; ?>
      <?php foreach($rows as $row):?><article class="item <?=((int)$row['hien_thi']!==1)?'hidden':''?>"><img src="../<?=e($row['anh'])?>" alt="<?=e($row['tieu_de'])?>"><div><div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:6px"><strong><?=e($row['tieu_de'])?></strong><span class="tag"><?=e($allowedTypes[$row['loai']]??$row['loai'])?></span><span class="tag"><?=((int)$row['hien_thi']===1)?'Đang hiển thị':'Đang ẩn'?></span></div><div class="muted"><?=e($row['phu_de'])?> · Thứ tự <?= (int)$row['thu_tu'] ?></div><div class="muted" style="margin-top:5px"><?=e($row['mo_ta'])?></div></div><div class="actions"><a class="btn light" href="homepage.php?edit=<?=(int)$row['id']?>">Sửa</a><form method="post" onsubmit="return confirm('Xóa nội dung này khỏi trang chủ?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$row['id']?>"><input type="hidden" name="action" value="delete"><button class="btn danger" type="submit">Xóa</button></form></div></article><?php endforeach;?>
    </div>
  </section>
</div>
<?php require __DIR__ . '/admin-footer.php'; ?>
