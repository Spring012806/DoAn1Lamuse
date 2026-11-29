<?php
/**
 * Trang chủ cửa hàng, kết hợp nội dung giới thiệu với dữ liệu sản phẩm nổi bật.
 */
require_once __DIR__ . '/header.php'; ?>

  <main>
    <section class="hero" aria-label="La Muse — Người dệt những giấc mơ">
      <div class="hero-image"></div>
      <div class="hero-shade"></div>
      <button class="hero-arrow prev" aria-label="Ảnh trước">&#x2039;</button>
      <div class="hero-copy">
        <p class="eyebrow light">L'ART DE S'HABILLER</p>
        <h1>La Muse</h1>
        <span class="ornament">— ✳ —</span>
        <p class="hero-script">Tisseuse de Rêves</p>
        <p class="hero-translation">Người dệt những giấc mơ</p>
        <a class="outline-button" href="products.php">Khám phá bộ sưu tập <span>↗</span></a>
      </div>
      <button class="hero-arrow next" aria-label="Ảnh tiếp theo">&#x203A;</button>
      <div class="hero-pagination"><span>01</span><i></i><span>02</span><i></i><span>03</span></div>
      <div class="hero-note">LA BEAUTÉ EST UNE POÉSIE</div>
    </section>

    <section class="collection-section section-pad" id="collections">
      <div class="section-intro">
        <p class="eyebrow">COLLECTION SPOTLIGHT</p>
        <h2>Những nàng thơ<br>của La Muse</h2>
        <p>Mỗi bộ sưu tập là một chương truyện, nơi thời trang trở thành ngôn ngữ của cảm xúc, và người phụ nữ là nguồn cảm hứng bất tận.</p>
        <a class="text-link" href="products.php">Xem toàn bộ bộ sưu tập <span>→</span></a>
        <span class="botanical">౨ৎ</span>
      </div>
      <a class="editorial-card card-tall" href="products.php">
        <img src="images/spring.jpg" alt="Mùa xuân">
        <span class="card-caption"><small>01 — PRINTEMPS</small><strong>The Spring<br>Whispers</strong></span>
      </a>
      <div class="editorial-stack">
        <a class="editorial-card card-wide" href="products.php">
          <img src="images/summer.jpg" alt="Mùa hạ">
          <span class="card-caption"><small>02 — L’Été Luminous</small><strong>Midsummer Dream</strong></span>
        </a>
        <a class="editorial-card card-wide second" href="products.php">
          <img src="images/autumn.jpg" alt="Mùa thu">
          <span class="card-caption"><small>03 — L’Automne Poétique</small><strong>Letters & Fallen Leaves</strong></span>
        </a>
      </div>
      <a class="editorial-card card-tall card-lace" href="products.php">
        <img src="images/winter.jpg" alt="Mùa đông">
        <span class="card-caption"><small>04 — L’Hiver Élégant</small><strong>Winter Waltz</strong></span>
      </a>
      <div class="quote-card">
        <p>“La Muse không chỉ là thời trang, mà là cách chúng tôi tôn vinh vẻ đẹp dịu dàng và những giấc mơ của người phụ nữ.”</p>
        <span>— La Muse</span>
      </div>
    </section>

    <section class="story-section" id="story">
      <div class="story-photo">
        <img src="images/muse.jpg" alt="Không gian thời trang cổ điển đầy nắng">
        <span class="photo-note">La Muse<br>est une âme...</span>
      </div>
      <div class="story-copy">
        <p class="eyebrow">CÂU CHUYỆN THƯƠNG HIỆU</p>
        <h2>La Muse</h2>
        <p>La Muse ra đời từ những rung cảm dịu dàng nhất của nước Pháp — nơi cái đẹp không chỉ nằm ở vẻ ngoài, mà còn ở cảm xúc, ký ức và những điều không thể gọi tên.</p>
        <p>Chúng tôi tin rằng, mỗi người phụ nữ đều là một nàng thơ, xứng đáng được khoác lên mình những thiết kế tinh tế, để kể nên câu chuyện của riêng mình.</p>
        <p class="signature">Plus qu'une mode,<br>une émotion.</p>
      </div>
      <div class="story-still-life">
        <img src="images/hoa.png" alt="Sách cũ, hoa và những vật dụng mang nét hoài cổ">
      </div>
    </section>

    <section class="products-section section-pad" id="products">
      <div class="section-heading">
        <div><p class="eyebrow">SÉLECTION DU MOMENT</p><h2>Sản phẩm nổi bật</h2></div>
        <a class="text-link" href="products.php">Xem tất cả <span>→</span></a>
      </div>
      <div class="product-grid">
        <article class="product-card" data-name="Đầm midi phong cách vintage">
          <div class="product-image"><img src="images/bestseller.jpg" alt="Đầm midi phong cách vintage"><span class="product-tag">BestSeller</span>
          </div>
          <div class="product-meta"><div><h3>Đầm midi phong cách vintage</h3><p>Silk · Ivory floral</p></div>
          </div><p class="price">1.890.000₫</p>
        </article>
        <article class="product-card" data-name="Đầm corset xanh rêu">
          <div class="product-image"><img src="images/bs2.jpg" alt="Đầm corset xanh rêu">
          </div>
          <div class="product-meta"><div><h3>Đầm corset xanh rêu</h3><p>Linen blend · Moss</p></div>
          </div><p class="price">2.390.000₫</p>
        </article>
        <article class="product-card" data-name="Đầm Lụa Dáng Dài Phối Ren">
          <div class="product-image"><img src="images/bs3.jpg" alt="Đầm Lụa Dáng Dài Phối Ren">
          </div>
          <div class="product-meta"><div><h3>Đầm Lụa Dáng Dài Phối Ren</h3><p>Luxe Satin · Lace</p></div>
          </div><p class="price">1.790.000₫</p>
        </article>
        <article class="product-card" data-name="Áo len nữ cổ cao">
          <div class="product-image"><img src="images/bs4.jpg" alt="Áo len nữ cổ cao"><span class="product-tag">NEW</span>
          </div>
          <div class="product-meta"><div><h3>Áo len nữ cổ cao</h3><p>Soft Knit · Oatmeal</p></div>
          </div><p class="price">1.490.000₫</p>
        </article>
        <article class="product-card" data-name="Đầm Dạ Hội Trễ Vai Đính Hoa">
          <div class="product-image"><img src="images/bs5.jpg" alt="Đầm Dạ Hội Trễ Vai Đính Hoa">
          </div>
          <div class="product-meta"><div><h3>Đầm Dạ Hội Trễ Vai Đính Hoa</h3><p>Silk Chiffon · Cloud Blue</p></div>
          </div><p class="price">2.990.000₫</p>
        </article>
      </div>
    </section>

    <section class="newsletter">
      <div class="newsletter-flower">✳</div>
      <p class="eyebrow">LETTRE DE LA MUSE</p>
      <h2>Nhận một nhành thơ<br>vào hộp thư của bạn</h2>
      <p>Những câu chuyện nhỏ, bộ sưu tập mới và ưu đãi dành riêng cho nàng.</p>
      <form id="newsletter-form"><label class="sr-only" for="newsletter-email">Email của bạn</label><input type="email" id="newsletter-email" placeholder="Địa chỉ email của nàng" required><button type="submit">Đăng ký <span>→</span></button></form>
      <small id="newsletter-message" aria-live="polite">Một lá thư dịu dàng, chỉ khi có điều đáng kể.</small>
    </section>
  </main>

<?php require_once __DIR__ . '/footer.php'; ?>