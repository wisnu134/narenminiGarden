<?php
/**
 * The front-page template for Go! Space Samarinda
 */

get_header();
?>

<main id="primary" class="site-main">

  <!-- HERO SECTION -->
  <section class="hero-section" id="beranda">
    <div class="container hero-container">
      <div class="hero-text-col">
        <div class="hero-badge-tag">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:2px;">
            <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
          </svg>
          <span>Good Food, Good Mood</span>
        </div>

        <h1 class="hero-title">
          Temukan Menu Favoritmu di Go! Space Samarinda
        </h1>

        <p class="hero-desc">
          Satu tempat untuk menjelajahi berbagai pilihan menu makanan dan minuman dari Go! Space dan mitra kami.
        </p>

        <a href="#menu" class="btn-hero-cta">
          <span>Jelajahi Menu</span>
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>

      <div class="hero-media-wrapper">
        <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_hero', 'hero-dish.png') : get_template_directory_uri() . '/assets/images/hero-dish.png'; ?>" alt="Pilihan Menu Go! Space Samarinda" class="hero-composite-img">
      </div>
    </div>
  </section>

  <!-- PARTNERS SECTION -->
  <section class="partners-section" id="partner-kami">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-tag">PARTNER KAMI</span>
          <h2 class="section-title">Pilihan Rasa dari Mitra Terbaik</h2>
        </div>
        <p class="desc-text">
          Kami bekerja sama dengan 4 mitra pilihan untuk memberikan pengalaman kuliner terbaik bagi kamu.
        </p>
      </div>

      <div class="partners-grid">
        <!-- Partner 1: Go! Space -->
        <div class="partner-card js-partner-filter" data-partner="Go! Space" data-partner-url="<?php echo esc_url(home_url('/mitra/go-space/')); ?>" style="cursor:pointer;" title="Klik untuk lihat menu Go! Space">
          <div class="brand-circle">
            <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_partner_gospace', 'partner-gospace.png') : get_template_directory_uri() . '/assets/images/partner-gospace.png'; ?>" alt="Go! Space Logo" onerror="this.src='<?php echo get_template_directory_uri(); ?>/assets/images/logo.png'">
          </div>
          <h3 class="partner-name">Go! Space</h3>
          <p class="partner-desc">Cafe & Hangout Space</p>
          <a href="<?php echo esc_url(home_url('/mitra/go-space/')); ?>" class="btn-circle-action" title="Lihat Menu Go! Space" onclick="event.stopPropagation();">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Partner 2: Mentai Go -->
        <div class="partner-card js-partner-filter" data-partner="Mentai Go" data-partner-url="<?php echo esc_url(home_url('/mitra/mentai-go/')); ?>" style="cursor:pointer;" title="Klik untuk lihat menu Mentai Go">
          <div class="brand-circle">
            <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_partner_mentaigo', 'partner-mentaigo.png') : get_template_directory_uri() . '/assets/images/partner-mentaigo.png'; ?>" alt="Mentai Go Logo">
          </div>
          <h3 class="partner-name">Mentai Go</h3>
          <p class="partner-desc">Mentai & Rice Bowl</p>
          <a href="<?php echo esc_url(home_url('/mitra/mentai-go/')); ?>" class="btn-circle-action" title="Lihat Menu Mentai Go" onclick="event.stopPropagation();">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Partner 3: AUNTEA -->
        <div class="partner-card js-partner-filter" data-partner="Auntea" data-partner-url="<?php echo esc_url(home_url('/mitra/auntea/')); ?>" style="cursor:pointer;" title="Klik untuk lihat menu AUNTEA">
          <div class="brand-circle">
            <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_partner_auntea', 'partner-auntea.png') : get_template_directory_uri() . '/assets/images/partner-auntea.png'; ?>" alt="AUNTEA Logo">
          </div>
          <h3 class="partner-name">AUNTEA</h3>
          <p class="partner-desc">Milk Tea & Beverages</p>
          <a href="<?php echo esc_url(home_url('/mitra/auntea/')); ?>" class="btn-circle-action" title="Lihat Menu AUNTEA" onclick="event.stopPropagation();">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>

        <!-- Partner 4: Abadi Nan Jaya -->
        <div class="partner-card js-partner-filter" data-partner="Abadi Nan Jaya" data-partner-url="<?php echo esc_url(home_url('/mitra/abadi-nan-jaya/')); ?>" style="cursor:pointer;" title="Klik untuk lihat menu Abadi Nan Jaya">
          <div class="brand-circle">
            <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_partner_abadinanjaya', 'partner-abadinanjaya.png') : get_template_directory_uri() . '/assets/images/partner-abadinanjaya.png'; ?>" alt="Abadi Nan Jaya Logo">
          </div>
          <h3 class="partner-name">Abadi Nan Jaya</h3>
          <p class="partner-desc">Coffee & Beverages</p>
          <a href="<?php echo esc_url(home_url('/mitra/abadi-nan-jaya/')); ?>" class="btn-circle-action" title="Lihat Menu Abadi Nan Jaya" onclick="event.stopPropagation();">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- MENU SECTION -->
  <section class="menu-section" id="menu">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-tag" id="menuSectionTag">MENU PILIHAN</span>
          <h2 class="section-title" id="menuSectionTitle">Rekomendasi Menu (Best Seller)</h2>
        </div>
        <a href="#menu" class="menu-header-link" id="viewAllMenuBtn">
          <span>Lihat Semua Menu</span>
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>

      <!-- Menu Category / Partner Filter Tabs -->
      <div class="menu-filter-bar" id="menuFilterBar">
        <button type="button" class="filter-pill active" data-filter="featured">⭐ Best Seller</button>
        <button type="button" class="filter-pill" data-filter="all">Semua Menu</button>
        <button type="button" class="filter-pill" data-filter="Mentai Go">Mentai Go</button>
        <button type="button" class="filter-pill" data-filter="Auntea">AUNTEA</button>
        <button type="button" class="filter-pill" data-filter="Abadi Nan Jaya">Abadi Nan Jaya</button>
        <button type="button" class="filter-pill" data-filter="Go! Space">Go! Space</button>
      </div>

      <div class="menu-grid" id="mainMenuGrid">
        <?php
        $menu_query = new WP_Query([
            'post_type'      => 'menu_item',
            'posts_per_page' => 100,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        if ($menu_query->have_posts()) :
            // Hitung dulu berapa item yang punya tanda featured
            $featured_count = 0;
            $items_cache = [];
            while ($menu_query->have_posts()) : $menu_query->the_post();
                $feat = get_post_meta(get_the_ID(), '_menu_is_featured', true);
                if ($feat === '1') {
                    $featured_count++;
                }
                $items_cache[] = get_the_ID();
            endwhile;
            wp_reset_postdata();

            // Render loop
            $idx = 0;
            foreach ($items_cache as $item_id) :
                $idx++;
                $item_post = get_post($item_id);
                $item_title = get_the_title($item_id);
                $item_price = get_post_meta($item_id, '_menu_price', true);
                if (!$item_price) {
                    $item_price = '25.000';
                }
                $price_display = (strpos($item_price, 'Rp') !== false) ? $item_price : 'Rp ' . $item_price;
                
                $item_partner = get_post_meta($item_id, '_menu_partner', true);
                $terms = get_the_terms($item_id, 'menu_partner');
                if ($terms && !is_wp_error($terms)) {
                    $item_partner = $terms[0]->name;
                }
                if (!$item_partner) {
                    $item_partner = 'Go! Space';
                }

                $thumb_url = get_the_post_thumbnail_url($item_id, 'medium');
                if (!$thumb_url) {
                    $thumb_url = get_template_directory_uri() . '/assets/images/menu-mentai.png';
                }

                $is_featured = get_post_meta($item_id, '_menu_is_featured', true);
                // Jika belum ada item yang dicentang featured di admin, buat 4 item pertama sebagai featured
                $is_best_seller = ($is_featured === '1' || ($featured_count === 0 && $idx <= 4));

                // Deskripsi Menu
                $item_desc = !empty($item_post->post_content) ? $item_post->post_content : $item_post->post_excerpt;
                if (empty($item_desc)) {
                    $item_desc = 'Pilihan menu istimewa dari ' . $item_partner . ' dengan rasa lezat dan bahan segar berkualitas.';
                }
                $item_desc = wp_strip_all_tags($item_desc);
                ?>
                <div class="menu-card open-product-modal" 
                     data-id="<?php echo esc_attr($item_id); ?>" 
                     data-title="<?php echo esc_attr($item_title); ?>" 
                     data-partner="<?php echo esc_attr($item_partner); ?>" 
                     data-price="<?php echo esc_attr($price_display); ?>" 
                     data-thumb="<?php echo esc_url($thumb_url); ?>" 
                     data-desc="<?php echo esc_attr($item_desc); ?>"
                     data-featured="<?php echo esc_attr($is_best_seller ? '1' : '0'); ?>"
                     style="cursor:pointer;" 
                     title="Klik untuk lihat detail & harga menu">
                  <div class="menu-thumb-wrap">
                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($item_title); ?>">
                    <?php if ($is_best_seller) : ?>
                      <span class="badge-bestseller">⭐ Best Seller</span>
                    <?php endif; ?>
                  </div>
                  <div class="menu-content">
                    <span class="partner-tag-pill"><?php echo esc_html($item_partner); ?></span>
                    <h3 class="menu-item-title"><?php echo esc_html($item_title); ?></h3>
                    <div class="menu-card-bottom">
                      <span class="menu-price"><?php echo esc_html($price_display); ?></span>
                      <button type="button" class="btn-add-item add-to-order" data-name="<?php echo esc_attr($item_title); ?>" title="Tambah ke pesanan" onclick="event.stopPropagation();">+</button>
                    </div>
                  </div>
                </div>
                <?php
            endforeach;
        else :
        ?>
        <!-- Fallback Menu Item 1 -->
        <div class="menu-card open-product-modal" data-id="101" data-title="Original Mentai Rice" data-partner="Mentai Go" data-price="Rp 28.000" data-thumb="<?php echo get_template_directory_uri(); ?>/assets/images/menu-mentai.png" data-desc="Nasi hangat pulen dengan olahan daging segar dan siraman saus mentai gurih lezat yang dibakar aromatik sempurna." data-featured="1" style="cursor:pointer;">
          <div class="menu-thumb-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-mentai.png" alt="Original Mentai Rice">
            <span class="badge-bestseller">⭐ Best Seller</span>
          </div>
          <div class="menu-content">
            <span class="partner-tag-pill">Mentai Go</span>
            <h3 class="menu-item-title">Original Mentai Rice</h3>
            <div class="menu-card-bottom">
              <span class="menu-price">Rp 28.000</span>
              <button type="button" class="btn-add-item add-to-order" data-name="Original Mentai Rice" title="Tambah ke pesanan" onclick="event.stopPropagation();">+</button>
            </div>
          </div>
        </div>

        <!-- Fallback Menu Item 2 -->
        <div class="menu-card open-product-modal" data-id="102" data-title="Brown Sugar Milk Tea" data-partner="Auntea" data-price="Rp 22.000" data-thumb="<?php echo get_template_directory_uri(); ?>/assets/images/menu-boba.png" data-desc="Teh susu premium bercita rasa manis legit khas brown sugar asli dengan tekstur boba kenyal nikmat." data-featured="1" style="cursor:pointer;">
          <div class="menu-thumb-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-boba.png" alt="Brown Sugar Milk Tea">
            <span class="badge-bestseller">⭐ Best Seller</span>
          </div>
          <div class="menu-content">
            <span class="partner-tag-pill">Auntea</span>
            <h3 class="menu-item-title">Brown Sugar Milk Tea</h3>
            <div class="menu-card-bottom">
              <span class="menu-price">Rp 22.000</span>
              <button type="button" class="btn-add-item add-to-order" data-name="Brown Sugar Milk Tea" title="Tambah ke pesanan" onclick="event.stopPropagation();">+</button>
            </div>
          </div>
        </div>

        <!-- Fallback Menu Item 3 -->
        <div class="menu-card open-product-modal" data-id="103" data-title="Americano" data-partner="Abadi Nan Jaya" data-price="Rp 18.000" data-thumb="<?php echo get_template_directory_uri(); ?>/assets/images/menu-americano.png" data-desc="Espresso giling segar dari biji kopi pilihan dengan crema tebal dan rasa seimbang, disajikan dingin atau panas." data-featured="1" style="cursor:pointer;">
          <div class="menu-thumb-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-americano.png" alt="Americano">
            <span class="badge-bestseller">⭐ Best Seller</span>
          </div>
          <div class="menu-content">
            <span class="partner-tag-pill">Abadi Nan Jaya</span>
            <h3 class="menu-item-title">Americano</h3>
            <div class="menu-card-bottom">
              <span class="menu-price">Rp 18.000</span>
              <button type="button" class="btn-add-item add-to-order" data-name="Americano" title="Tambah ke pesanan" onclick="event.stopPropagation();">+</button>
            </div>
          </div>
        </div>

        <!-- Fallback Menu Item 4 -->
        <div class="menu-card open-product-modal" data-id="104" data-title="Strawberry Yakult" data-partner="Auntea" data-price="Rp 24.000" data-thumb="<?php echo get_template_directory_uri(); ?>/assets/images/menu-strawberry.png" data-desc="Kombinasi asam manis buah strawberry asli dengan probiotik Yakult dingin yang sangat menyegarkan dahaga." data-featured="1" style="cursor:pointer;">
          <div class="menu-thumb-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-strawberry.png" alt="Strawberry Yakult">
            <span class="badge-bestseller">⭐ Best Seller</span>
          </div>
          <div class="menu-content">
            <span class="partner-tag-pill">Auntea</span>
            <h3 class="menu-item-title">Strawberry Yakult</h3>
            <div class="menu-card-bottom">
              <span class="menu-price">Rp 24.000</span>
              <button type="button" class="btn-add-item add-to-order" data-name="Strawberry Yakult" title="Tambah ke pesanan" onclick="event.stopPropagation();">+</button>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Empty State Filter -->
      <div id="menuEmptyNotice" style="display:none; text-align:center; padding:40px 20px; background:#fff; border-radius:16px; border:1px solid #f3f4f6; margin-top:16px;">
        <svg width="48" height="48" fill="none" stroke="#9ca3af" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 10px;">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="8" y1="12" x2="16" y2="12"></line>
        </svg>
        <h4 style="font-size:1.1rem; font-weight:700; color:#374151;">Belum Ada Menu di Kategori Ini</h4>
        <p style="font-size:0.88rem; color:#6b7280; margin:6px 0 16px;">Silakan lihat menu lainnya atau tekan tombol di bawah untuk melihat seluruh menu.</p>
        <button type="button" class="btn-hero-cta" id="resetFilterBtn" style="padding:10px 20px; font-size:0.88rem;">Lihat Semua Menu</button>
      </div>
    </div>
  </section>

  <!-- ABOUT US SECTION -->
  <section class="about-section" id="tentang-kami">
    <div class="container">
      <div class="about-grid">
        <div class="about-image-card">
          <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_about', 'about-cafe.png') : get_template_directory_uri() . '/assets/images/about-cafe.png'; ?>" alt="Suasana Cafe Go! Space Samarinda">
        </div>

        <div class="about-content">
          <span class="section-tag">TENTANG KAMI</span>
          <h2 class="section-title">Go! Space Samarinda</h2>
          <p class="about-desc">
            Go! Space Samarinda adalah tempat nongkrong dan menikmati berbagai pilihan menu lezat dari mitra terbaik kami. Kami hadir untuk memberikan pengalaman kuliner yang seru, nyaman, dan tentunya penuh rasa. Dengan konsep café yang modern dan suasana yang nyaman, Go! Space menjadi tempat yang tepat untuk bersantai, berkumpul, maupun bekerja.
          </p>

          <div class="features-list">
            <!-- Feature 1: Fork & Spoon -->
            <div class="feature-box">
              <div class="feature-icon-wrap">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 2v6a3 3 0 0 1-3 3 3 3 0 0 1-3-3V2"></path>
                  <line x1="15" y1="2" x2="15" y2="22"></line>
                  <line x1="12" y1="2" x2="12" y2="7"></line>
                  <line x1="18" y1="2" x2="18" y2="7"></line>
                  <path d="M6 2v20"></path>
                  <path d="M6 2a3 3 0 0 1 3 3v2a3 3 0 0 1-3 3"></path>
                </svg>
              </div>
              <h4 class="feature-title">Menu Beragam</h4>
              <p class="feature-sub">Makanan & minuman dari 4 mitra pilihan</p>
            </div>

            <!-- Feature 2: Quality Shield -->
            <div class="feature-box">
              <div class="feature-icon-wrap">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
              </div>
              <h4 class="feature-title">Kualitas Terbaik</h4>
              <p class="feature-sub">Bahan berkualitas dan higienis</p>
            </div>

            <!-- Feature 3: Location Pin -->
            <div class="feature-box">
              <div class="feature-icon-wrap">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                  <circle cx="12" cy="10" r="3"></circle>
                </svg>
              </div>
              <h4 class="feature-title">Lokasi Strategis</h4>
              <p class="feature-sub">Mudah diakses di Samarinda</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CAFE REVIEWS SECTION (ULASAN KESELURUHAN DARI KAFE) -->
  <section class="cafe-reviews-section" id="ulasan">
    <div class="container">
      <div class="section-header-row" style="align-items:flex-end;">
        <div>
          <span class="section-tag">ULASAN PENGUNJUNG</span>
          <h2 class="section-title">Apa Kata Mereka Tentang Go! Space</h2>
          <p class="desc-text" style="margin-top:6px;">
            Pengalaman nyata para pengunjung setia yang menikmati kuliner dan suasana nongkrong di Go! Space Samarinda.
          </p>
        </div>
        <div>
          <button type="button" class="btn-write-cafe-review" id="openCafeReviewBtn">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
            </svg>
            <span>Tulis Ulasan</span>
          </button>
        </div>
      </div>

      <!-- Overview Rating Banner -->
      <div class="cafe-rating-summary">
        <div class="rating-big-box">
          <span class="rating-number">4.9</span>
          <div class="rating-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <span class="rating-subtitle">150+ Ulasan Pengunjung</span>
        </div>
        <div class="rating-highlights">
          <div class="highlight-item">
            <div class="hl-badge">&#10004; 99% Puas</div>
            <span>Ragam menu 4 mitra favorit</span>
          </div>
          <div class="highlight-item">
            <div class="hl-badge">&#9749; Suasana Cozy</div>
            <span>Tempat santai & WFC nyaman</span>
          </div>
          <div class="highlight-item">
            <div class="hl-badge">&#9889; Pelayanan Ramah</div>
            <span>Staf sigap & pesanan cepat</span>
          </div>
        </div>
      </div>

      <!-- Cafe Reviews Grid -->
      <div class="cafe-reviews-grid" id="cafeReviewsList">
        <?php
        $cafe_reviews = get_option('gospace_cafe_reviews_list');
        if (!is_array($cafe_reviews) || empty($cafe_reviews)) {
            $cafe_reviews = [
                [
                    'name'    => 'Rian Saputra',
                    'rating'  => 5,
                    'date'    => '3 hari lalu',
                    'comment' => 'Tempat nongkrong paling komplit di Samarinda! Pilihan makanannya banyak karena ada 4 mitra berbeda dalam 1 tempat. Mau mentai lezat atau boba Auntea tinggal pesan, suasananya juga adem dan aesthetic.',
                ],
                [
                    'name'    => 'Anisa Zahra',
                    'rating'  => 5,
                    'date'    => '1 minggu lalu',
                    'comment' => 'Sering banget WFC di Go! Space. Meja kursinya nyaman, wifinya kencang, dan Americano dari Abadi Nan Jaya mantap banget aromanya. Sangat recommended buat nugas atau ngobrol santai!',
                ],
                [
                    'name'    => 'Dimas Pratama',
                    'rating'  => 5,
                    'date'    => '2 minggu lalu',
                    'comment' => 'Mentai Go porsinya pas dan saus mentainya creamy legit gak bikin enek. Anak-anak juga suka banget Strawberry Yakult-nya. Tempatnya bersih dan pelayanannya ramah.',
                ],
                [
                    'name'    => 'Devi Lestari',
                    'rating'  => 5,
                    'date'    => '3 minggu lalu',
                    'comment' => 'Konsep kafenya modern dan unik. Enak banget bisa nongkrong bareng teman dengan selera makanan berbeda tapi tetap di satu meja yang sama. Pasti bakal balik lagi!',
                ],
            ];
        }
        foreach ($cafe_reviews as $rev) :
            $stars_count = isset($rev['rating']) ? intval($rev['rating']) : 5;
            $stars_str = str_repeat('&#9733;', $stars_count);
        ?>
        <div class="cafe-review-card">
          <div class="rev-card-header">
            <div class="rev-avatar">
              <?php echo esc_html(mb_substr($rev['name'], 0, 1)); ?>
            </div>
            <div>
              <div class="rev-author-name"><?php echo esc_html($rev['name']); ?></div>
              <div class="rev-author-meta">
                <span class="rev-stars-inline"><?php echo $stars_str; ?></span>
                <span class="rev-date-inline"><?php echo esc_html(isset($rev['date']) ? $rev['date'] : 'Baru saja'); ?></span>
              </div>
            </div>
          </div>
          <p class="rev-quote-text">
            &ldquo;<?php echo esc_html($rev['comment']); ?>&rdquo;
          </p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SCAN QR BANNER SECTION -->
  <section class="qr-banner-section">
    <div class="container">
      <div class="qr-banner-card">
        <div>
          <span class="qr-badge-sub">Akses Menu Lebih Mudah!</span>
          <h2 class="qr-title">Scan QR Code</h2>
          <p class="qr-desc">
            untuk melihat seluruh menu, harga, dan informasi terbaru Go! Space Samarinda.
          </p>
          <button type="button" class="btn-qr-scan" id="bannerQrBtn">
            <span>Scan Sekarang</span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </button>
        </div>

        <div class="qr-right-composite">
          <div class="qr-card-white">
            <img src="<?php echo function_exists('gospace_get_img') ? gospace_get_img('gospace_img_qr', 'qr-code.png') : get_template_directory_uri() . '/assets/images/qr-code.png'; ?>" alt="Scan QR Code Menu Go! Space">
          </div>
          <div class="qr-doodle-hint">
            <div class="qr-phone-icon">
              <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                <rect x="5" y="2" width="14" height="20" rx="3" ry="3"></rect>
                <line x1="12" y1="18" x2="12.01" y2="18"></line>
              </svg>
            </div>
            <span># Pindai & Jelajahi<br>Menu Kami!</span>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php
get_footer();
