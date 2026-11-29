<?php
<<<<<<< HEAD
/**
 * Trang chủ cửa hàng, kết hợp nội dung giới thiệu với dữ liệu sản phẩm nổi bật.
 */
require_once __DIR__ . '/header.php'; ?>
=======
require_once __DIR__ . '/config.php';
>>>>>>> 14a6c7c4360f76e055757e4ff30df052a295dc34

function lm_home_h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function lm_home_price($value): string {
    return number_format((float)$value, 0, ',', '.') . '₫';
}

$homeContent = ['banner'=>[], 'bo_suu_tap'=>[], 'cau_chuyen'=>[]];
try {
    $stmt = $pdo->query("SELECT * FROM trang_chu_noi_dung WHERE hien_thi=1 ORDER BY thu_tu ASC, id ASC");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        if (isset($homeContent[$row['loai']])) $homeContent[$row['loai']][] = $row;
    }
} catch (PDOException $e) {
    // Khi chưa chạy file SQL nâng cấp, trang chủ vẫn hiển thị nội dung dự phòng cũ.
}

$heroSlides = $homeContent['banner'] ?: [
    ['anh'=>'images/wallpaper1.jpg','tieu_de'=>'La Muse','phu_de'=>'Tisseuse de Rêves','mo_ta'=>'Người dệt những giấc mơ','lien_ket'=>'products.php'],
    ['anh'=>'images/wallpaper2.jpg','tieu_de'=>'La Muse','phu_de'=>'Tisseuse de Rêves','mo_ta'=>'Người dệt những giấc mơ','lien_ket'=>'products.php'],
    ['anh'=>'images/wallpaper3.jpg','tieu_de'=>'La Muse','phu_de'=>'Tisseuse de Rêves','mo_ta'=>'Người dệt những giấc mơ','lien_ket'=>'products.php'],
];
$collections = $homeContent['bo_suu_tap'] ?: [
    ['anh'=>'images/spring.jpg','phu_de'=>'01 — PRINTEMPS','tieu_de'=>'The Spring Whispers','mo_ta'=>'','lien_ket'=>'products.php'],
    ['anh'=>'images/summer.jpg','phu_de'=>'02 — L’Été Luminous','tieu_de'=>'Midsummer Dream','mo_ta'=>'','lien_ket'=>'products.php'],
    ['anh'=>'images/autumn.jpg','phu_de'=>'03 — L’Automne Poétique','tieu_de'=>'Letters & Fallen Leaves','mo_ta'=>'','lien_ket'=>'products.php'],
    ['anh'=>'images/winter.jpg','phu_de'=>'04 — L’Hiver Élégant','tieu_de'=>'Winter Waltz','mo_ta'=>'','lien_ket'=>'products.php'],
];
$storyImages = $homeContent['cau_chuyen'] ?: [
    ['anh'=>'images/muse.jpg','tieu_de'=>'La Muse'],
    ['anh'=>'images/hoa.png','tieu_de'=>'La Muse'],
];

$homeSections = ['collections'=>1,'story'=>1,'categories'=>1,'featured'=>1,'new'=>1,'sale'=>1];
try {
    foreach ($pdo->query('SELECT ma_khu_vuc,hien_thi FROM trang_chu_khu_vuc')->fetchAll(PDO::FETCH_ASSOC) as $setting) {
        if (array_key_exists($setting['ma_khu_vuc'], $homeSections)) $homeSections[$setting['ma_khu_vuc']] = (int)$setting['hien_thi'];
    }
} catch (PDOException $e) { /* Dùng cấu hình mặc định nếu chưa cài SQL nâng cấp. */ }

$featuredProducts = [];
try {
    $selectedFeatured = $pdo->query("SELECT p.id,p.ten_san_pham,p.chat_lieu,p.gia_niem_yet,p.gia_khuyen_mai,p.anh_dai_dien,p.noi_bat FROM trang_chu_san_pham hp JOIN sanpham p ON p.id=hp.san_pham_id WHERE p.trang_thai='dang_ban' ORDER BY hp.thu_tu ASC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);
    $featuredProducts = $selectedFeatured ?: $pdo->query("SELECT id,ten_san_pham,chat_lieu,gia_niem_yet,gia_khuyen_mai,anh_dai_dien,noi_bat FROM sanpham WHERE trang_thai='dang_ban' ORDER BY noi_bat DESC, ngay_tao DESC, id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    try { $featuredProducts = $pdo->query("SELECT id,ten_san_pham,chat_lieu,gia_niem_yet,gia_khuyen_mai,anh_dai_dien,noi_bat FROM sanpham WHERE trang_thai='dang_ban' ORDER BY noi_bat DESC, ngay_tao DESC, id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC); } catch (PDOException $ignored) { $featuredProducts=[]; }
}
$newProducts = [];
$saleProducts = [];
$homeCategories = [];
try {
    $newProducts = $pdo->query("SELECT id,ten_san_pham,chat_lieu,gia_niem_yet,gia_khuyen_mai,anh_dai_dien,noi_bat FROM sanpham WHERE trang_thai='dang_ban' ORDER BY ngay_tao DESC,id DESC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
    $saleProducts = $pdo->query("SELECT id,ten_san_pham,chat_lieu,gia_niem_yet,gia_khuyen_mai,anh_dai_dien,noi_bat FROM sanpham WHERE trang_thai='dang_ban' AND gia_khuyen_mai IS NOT NULL AND gia_khuyen_mai>0 AND gia_khuyen_mai<gia_niem_yet ORDER BY ngay_tao DESC LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
    $homeCategories = $pdo->query("SELECT d.id,d.ten_danh_muc,d.slug,(SELECT p.anh_dai_dien FROM sanpham p WHERE p.danh_muc_id=d.id AND p.trang_thai='dang_ban' AND p.anh_dai_dien IS NOT NULL AND p.anh_dai_dien<>'' ORDER BY p.noi_bat DESC,p.id DESC LIMIT 1) AS anh FROM trang_chu_danh_muc h JOIN danhmuc d ON d.id=h.danh_muc_id WHERE d.trang_thai=1 ORDER BY h.thu_tu LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $newProducts=[]; $saleProducts=[]; $homeCategories=[]; }

$renderHomeProducts = static function(array $items): void { ?>
      <div class="product-grid"><?php foreach ($items as $product): $sale = $product['gia_khuyen_mai'] !== null && (float)$product['gia_khuyen_mai']>0 && (float)$product['gia_khuyen_mai']<(float)$product['gia_niem_yet']; ?>
        <article class="product-card"><a class="product-image" href="chitietsanpham.php?id=<?=(int)$product['id']?>"><?php if($product['anh_dai_dien']): ?><img src="<?=lm_home_h($product['anh_dai_dien'])?>" alt="<?=lm_home_h($product['ten_san_pham'])?>"><?php else: ?><span class="product-no-image">La Muse</span><?php endif; ?><span class="product-tag">Mới</span></a><div class="product-meta"><div><h3><a href="chitietsanpham.php?id=<?=(int)$product['id']?>"><?=lm_home_h($product['ten_san_pham'])?></a></h3><p><?=lm_home_h($product['chat_lieu'] ?: 'La Muse Collection')?></p></div></div><p class="price"><?php if($sale): ?><span class="old-price"><?=lm_home_price($product['gia_niem_yet'])?></span> <?php endif; ?><?=lm_home_price($sale?$product['gia_khuyen_mai']:$product['gia_niem_yet'])?></p></article>
      <?php endforeach; ?></div><?php }; ?>

<?php
$heroJson = json_encode(
    array_map(static fn($slide) => [
        'image' => $slide['anh'],
        'title' => $slide['tieu_de'],
        'subtitle' => $slide['phu_de'],
        'description' => $slide['mo_ta'],
        'link' => $slide['lien_ket'] ?: 'products.php'
    ], $heroSlides),
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);

require_once __DIR__ . '/header.php';
?>
<main>
  <section class="hero" aria-label="La Muse — Người dệt những giấc mơ" data-slides='<?=lm_home_h($heroJson)?>'>
    <div class="hero-image" style="background-image:url('<?=lm_home_h($heroSlides[0]['anh'])?>')"></div>
    <div class="hero-shade"></div>
    <button class="hero-arrow prev" aria-label="Ảnh trước">&#x2039;</button>
    <div class="hero-copy">
      <p class="eyebrow light">L'ART DE S'HABILLER</p>
      <h1><?=lm_home_h($heroSlides[0]['tieu_de'] ?: 'La Muse')?></h1>
      <span class="ornament">— ✳ —</span>
      <p class="hero-script"><?=lm_home_h($heroSlides[0]['phu_de'] ?: 'Tisseuse de Rêves')?></p>
      <p class="hero-translation"><?=lm_home_h($heroSlides[0]['mo_ta'] ?: 'Người dệt những giấc mơ')?></p>
      <a class="outline-button" href="<?=lm_home_h($heroSlides[0]['lien_ket'] ?: 'products.php')?>">Khám phá bộ sưu tập <span>↗</span></a>
    </div>
    <button class="hero-arrow next" aria-label="Ảnh tiếp theo">&#x203A;</button>
    <div class="hero-pagination"></div>
    <div class="hero-note">LA BEAUTÉ EST UNE POÉSIE</div>
  </section>

  <?php if ($homeSections['collections']): ?>
  <section class="collection-section section-pad" id="collections">
    <div class="section-intro">
      <p class="eyebrow">COLLECTION SPOTLIGHT</p>
      <h2>Những nàng thơ<br>của La Muse</h2>
      <p>Mỗi bộ sưu tập là một chương truyện, nơi thời trang trở thành ngôn ngữ của cảm xúc, và người phụ nữ là nguồn cảm hứng bất tận.</p>
      <a class="text-link" href="products.php">Xem toàn bộ bộ sưu tập <span>→</span></a>
      <span class="botanical">౨ৎ</span>
    </div>
    <?php $collectionCard = static function(array $collection, string $class): void { ?>
      <a class="<?=$class?>" href="<?=lm_home_h($collection['lien_ket'] ?: 'products.php')?>">
        <img src="<?=lm_home_h($collection['anh'])?>" alt="<?=lm_home_h($collection['tieu_de'])?>">
        <span class="card-caption"><small><?=lm_home_h($collection['phu_de'])?></small><strong><?=lm_home_h($collection['tieu_de'])?></strong></span>
      </a>
    <?php }; ?>
    <?php if (isset($collections[0])) $collectionCard($collections[0], 'editorial-card card-tall'); ?>
    <div class="editorial-stack">
      <?php if (isset($collections[1])) $collectionCard($collections[1], 'editorial-card card-wide'); ?>
      <?php if (isset($collections[2])) $collectionCard($collections[2], 'editorial-card card-wide second'); ?>
    </div>
    <?php if (isset($collections[3])) $collectionCard($collections[3], 'editorial-card card-tall card-lace'); ?>
    <div class="quote-card"><p>“La Muse không chỉ là thời trang, mà là cách chúng tôi tôn vinh vẻ đẹp dịu dàng và những giấc mơ của người phụ nữ.”</p><span>— La Muse</span></div>
  </section>
  <?php endif; ?>

  <?php if ($homeSections['categories'] && $homeCategories): ?>
  <section class="products-section section-pad home-category-section" id="categories">
    <div class="section-heading"><div><p class="eyebrow">EXPLORE LA MUSE</p><h2>Khám phá theo danh mục</h2></div><a class="text-link" href="products.php">Tất cả sản phẩm <span>→</span></a></div>
    <div class="home-category-grid">
      <?php foreach ($homeCategories as $category): ?>
        <a class="home-category-card" href="products.php?category=<?= rawurlencode($category['ten_danh_muc']) ?>">
          <?php if (!empty($category['anh'])): ?><img src="<?=lm_home_h($category['anh'])?>" alt="<?=lm_home_h($category['ten_danh_muc'])?>"><?php else: ?><span class="home-category-placeholder">La Muse</span><?php endif; ?>
          <span><?=lm_home_h($category['ten_danh_muc'])?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($homeSections['story']): ?>
  <section class="story-section" id="story">
    <div class="story-photo"><img src="<?=lm_home_h($storyImages[0]['anh'])?>" alt="<?=lm_home_h($storyImages[0]['tieu_de'])?>"><span class="photo-note">La Muse<br>est une âme...</span></div>
    <div class="story-copy">
      <p class="eyebrow">CÂU CHUYỆN THƯƠNG HIỆU</p><h2>La Muse</h2>
      <p>La Muse ra đời từ những rung cảm dịu dàng nhất của nước Pháp — nơi cái đẹp không chỉ nằm ở vẻ ngoài, mà còn ở cảm xúc, ký ức và những điều không thể gọi tên.</p>
      <p>Chúng tôi tin rằng, mỗi người phụ nữ đều là một nàng thơ, xứng đáng được khoác lên mình những thiết kế tinh tế, để kể nên câu chuyện của riêng mình.</p>
      <p class="signature">Plus qu'une mode,<br>une émotion.</p>
      <a class="text-link" href="gioithieu.php">Tìm hiểu về La Muse <span>→</span></a>
    </div>
    <div class="story-still-life"><img src="<?=lm_home_h($storyImages[1]['anh'] ?? $storyImages[0]['anh'])?>" alt="Không gian La Muse"></div>
  </section>
  <?php endif; ?>

  <?php if ($homeSections['featured']): ?>
  <section class="products-section section-pad" id="products">
    <div class="section-heading"><div><p class="eyebrow">SÉLECTION DU MOMENT</p><h2>Sản phẩm nổi bật</h2></div><a class="text-link" href="products.php">Xem tất cả <span>→</span></a></div>
    <?php if ($featuredProducts): ?>
      <div class="product-grid">
        <?php foreach ($featuredProducts as $product): ?>
          <?php $sale = $product['gia_khuyen_mai'] !== null && (float)$product['gia_khuyen_mai'] > 0 && (float)$product['gia_khuyen_mai'] < (float)$product['gia_niem_yet']; ?>
          <article class="product-card" data-name="<?=lm_home_h($product['ten_san_pham'])?>">
            <a class="product-image" href="chitietsanpham.php?id=<?=(int)$product['id']?>">
              <?php if (!empty($product['anh_dai_dien'])): ?><img src="<?=lm_home_h($product['anh_dai_dien'])?>" alt="<?=lm_home_h($product['ten_san_pham'])?>"><?php else: ?><span class="product-no-image">La Muse</span><?php endif; ?>
              <?php if ($sale): ?><span class="product-tag">Giảm giá</span><?php elseif ((int)$product['noi_bat'] === 1): ?><span class="product-tag">Nổi bật</span><?php endif; ?>
            </a>
            <div class="product-meta"><div><h3><a href="chitietsanpham.php?id=<?=(int)$product['id']?>"><?=lm_home_h($product['ten_san_pham'])?></a></h3><p><?=lm_home_h($product['chat_lieu'] ?: 'La Muse Collection')?></p></div></div>
            <p class="price"><?php if ($sale): ?><span class="old-price"><?=lm_home_price($product['gia_niem_yet'])?></span> <?php endif; ?><?=lm_home_price($sale ? $product['gia_khuyen_mai'] : $product['gia_niem_yet'])?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?><p class="home-empty">Hiện chưa có sản phẩm đang bán. Hãy thêm sản phẩm trong trang quản trị.</p><?php endif; ?>
  </section>
  <?php endif; ?>

  <?php if ($homeSections['new'] && $newProducts): ?>
  <section class="products-section section-pad" id="new-arrivals">
    <div class="section-heading"><div><p class="eyebrow">NOUVEAUTÉS</p><h2>Thiết kế mới nhất</h2></div><a class="text-link" href="products.php">Khám phá thêm <span>→</span></a></div>
    <?php $renderHomeProducts($newProducts); ?>
  </section>
  <?php endif; ?>

  <?php if ($homeSections['sale'] && $saleProducts): ?>
  <section class="products-section section-pad" id="sale-products">
    <div class="section-heading"><div><p class="eyebrow">OFFRES SPÉCIALES</p><h2>Ưu đãi dành cho nàng</h2></div><a class="text-link" href="products.php">Xem ưu đãi <span>→</span></a></div>
    <?php $renderHomeProducts($saleProducts); ?>
  </section>
  <?php endif; ?>

  <section class="newsletter">
    <div class="newsletter-flower">✳</div><p class="eyebrow">LETTRE DE LA MUSE</p><h2>Nhận một nhành thơ<br>vào hộp thư của bạn</h2>
    <p>Những câu chuyện nhỏ, bộ sưu tập mới và ưu đãi dành riêng cho nàng.</p>
    <form id="newsletter-form"><label class="sr-only" for="newsletter-email">Email của bạn</label><input type="email" id="newsletter-email" placeholder="Địa chỉ email của nàng" required><button type="submit">Đăng ký <span>→</span></button></form>
    <small id="newsletter-message" aria-live="polite">Một lá thư dịu dàng, chỉ khi có điều đáng kể.</small>
  </section>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
