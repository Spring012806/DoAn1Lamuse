<?php
/**
 * Trang giới thiệu thương hiệu và các kiểu trình bày/ tương tác dành riêng cho trang này.
 */
$pageTitle = 'Giới thiệu | La Muse';
require_once __DIR__ . '/header.php';
?>
<main class="lm-about">
  <section class="lm-about-hero" id="about-top">
    <span class="lm-about-star lm-about-star-a" aria-hidden="true">✦</span>
    <span class="lm-about-star lm-about-star-b" aria-hidden="true">✧</span>
    <span class="lm-about-star lm-about-star-c" aria-hidden="true">✦</span>
    <p class="lm-about-eyebrow">FASHION FOR YOUR STORY</p>
    <h1>Sự tinh tế<br><em>có trong từng khoảnh khắc</em></h1>
    <p class="lm-about-intro">La Muse không chỉ là một thương hiệu thời trang, mà còn là người bạn đồng hành giúp bạn tự tin, tỏa sáng và là chính mình.</p>
    <a class="lm-about-cta" href="#about-story">Khám phá câu chuyện <span aria-hidden="true">↓</span></a>
    <span class="lm-about-year">La Muse · 2026</span>
  </section>
  <section class="lm-about-banner" aria-label="Không gian thời trang La Muse">
    <img src="picture/BANNERHINHANH.jpg" alt="Không gian thời trang mang cảm hứng La Muse">
  </section>
  <section class="lm-about-story" id="about-story">
    <div class="lm-about-story-kicker"><span aria-hidden="true">✧</span><p>FASHION FOR YOUR STORY</p></div>
    <div class="lm-about-story-grid">
      <div class="lm-about-story-title">
        <p class="lm-about-eyebrow">CÂU CHUYỆN CỦA CHÚNG TÔI</p>
        <h2>Bí mật của vẻ đẹp<br>nằm ở <em>sự tự tin</em></h2>
      </div>
      <div class="lm-about-story-copy">
        <p>Trong nhịp sống hiện đại, đôi khi chúng ta quên dành thời gian để lắng nghe bản thân và trân trọng những điều giản dị đang hiện diện quanh mình.</p>
        <p>La Muse ra đời với mong muốn tôn vinh vẻ đẹp riêng của mỗi người phụ nữ — nhẹ nhàng, tự nhiên và đầy cảm hứng. Chúng tôi tin rằng mỗi cô gái đều xứng đáng tìm thấy niềm vui trong những trang phục mình lựa chọn.</p>
        <p>Với La Muse, trang phục không chỉ là quần áo. Đó còn là một cách kể chuyện, thể hiện cá tính và nhắc bạn rằng vẻ đẹp luôn bắt đầu từ cảm giác tự tin khi được là chính mình.</p>
      </div>
    </div>
  </section>
  <section class="lm-about-collection" id="about-collection">
    <div class="lm-about-collection-heading">
      <p class="lm-about-eyebrow">MỘT CHÚT THƠ TỪ LA MUSE</p>
      <h2>Khoác lên mình <em>sự tự tin.</em></h2>
      <p>Mỗi thiết kế là một lời mời dịu dàng để bạn viết tiếp câu chuyện của riêng mình.</p>
    </div>
    <div class="lm-about-gallery">
      <button class="lm-about-gallery-arrow" id="aboutGalleryPrev" type="button" aria-label="Ảnh trước">‹</button>
      <div class="lm-about-gallery-window"><div class="lm-about-gallery-track" id="aboutGalleryTrack">
        <figure class="lm-about-gallery-item"><img src="picture/hình 9.jpg" alt="Thiết kế thời trang La Muse 1" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 1.jpg" alt="Thiết kế thời trang La Muse 2" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 11.jpg" alt="Thiết kế thời trang La Muse 3" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 2.jpg" alt="Thiết kế thời trang La Muse 4" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 12.jpg" alt="Thiết kế thời trang La Muse 5" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 3.jpg" alt="Thiết kế thời trang La Muse 6" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 14.jpg" alt="Thiết kế thời trang La Muse 7" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 4.jpg" alt="Thiết kế thời trang La Muse 8" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 15.jpg" alt="Thiết kế thời trang La Muse 9" loading="lazy"></figure>
        <figure class="lm-about-gallery-item"><img src="picture/hình 7.png" alt="Thiết kế thời trang La Muse 10" loading="lazy"></figure>
      </div></div>
      <button class="lm-about-gallery-arrow" id="aboutGalleryNext" type="button" aria-label="Ảnh tiếp theo">›</button>
    </div>
    <div class="lm-about-gallery-dots" id="aboutGalleryDots" aria-label="Chọn ảnh"></div>
  </section>
  <section class="lm-about-quote">
    <p class="lm-about-eyebrow">FASHION FOR YOUR STORY</p>
    <blockquote>“Quần áo không chỉ để mặc,<br>mà còn để <em>tỏa sáng.</em>”</blockquote>
    <span class="lm-about-quote-rule" aria-hidden="true"></span>
    <p class="lm-about-quote-caption">Xinh đẹp hơn, tự tin hơn.</p>
  </section>
  <section class="lm-about-closing">
    <p class="lm-about-eyebrow">TROUVEZ VOTRE POÉSIE</p>
    <h2>Thời trang không chỉ là xu hướng,<br><em>mà là cá tính.</em></h2>
    <p>Hãy để mỗi ngày trôi qua đều mang theo một điều đáng nhớ.</p>
    <a class="lm-about-cta lm-about-cta-light" href="products.php">Tìm thiết kế dành cho bạn <span aria-hidden="true">↗</span></a>
  </section>
</main>
<script src="gioithieu.js" defer></script>
<?php require_once __DIR__ . '/footer.php'; ?>
