<?php
/**
 * Template untuk Halaman Mitra / Partner Brand
 * URL: /mitra/{slug-mitra}/  (e.g. /mitra/auntea/, /mitra/mentai-go/)
 */

get_header();

// Ambil data taxonomy term saat ini
$term = get_queried_object();
$term_name = $term ? $term->name : 'Mitra';
$term_slug = $term ? $term->slug : '';
$term_desc = $term ? $term->description : '';

// Mapping partner ke info tambahan (logo, warna, deskripsi singkat)
$partner_meta = [
    'go-space' => [
        'img_key'   => 'gospace_img_partner_gospace',
        'img_file'  => 'partner-gospace.png',
        'tagline'   => 'Cafe & Hangout Space',
        'color'     => '#c9141d',
        'desc'      => 'Go! Space adalah kafe utama yang menawarkan suasana nongkrong modern dan nyaman. Tersedia berbagai pilihan camilan, minuman, dan paket bundling spesial yang sayang untuk dilewatkan.',
    ],
    'mentai-go' => [
        'img_key'   => 'gospace_img_partner_mentaigo',
        'img_file'  => 'partner-mentaigo.png',
        'tagline'   => 'Mentai & Rice Bowl',
        'color'     => '#d97706',
        'desc'      => 'Mentai Go menghadirkan cita rasa nasi mentai autentik dengan saus mentai creamy yang dibakar sempurna. Rice bowl lezat dengan porsi mengenyangkan dan bahan segar berkualitas.',
    ],
    'auntea' => [
        'img_key'   => 'gospace_img_partner_auntea',
        'img_file'  => 'partner-auntea.png',
        'tagline'   => 'Milk Tea & Beverages',
        'color'     => '#7c3aed',
        'desc'      => 'AUNTEA menyajikan minuman kekinian berbahan dasar teh premium pilihan. Dari milk tea klasik hingga kreasi topping unik, setiap tegukan AUNTEA menghadirkan kesegaran yang memanjakan lidah.',
    ],
    'abadi-nan-jaya' => [
        'img_key'   => 'gospace_img_partner_abadinanjaya',
        'img_file'  => 'partner-abadinanjaya.png',
        'tagline'   => 'Coffee & Beverages',
        'color'     => '#065f46',
        'desc'      => 'Abadi Nan Jaya menghadirkan pengalaman kopi terbaik dari biji kopi pilihan dengan proses roasting yang sempurna. Nikmati secangkir kopi hangat atau dingin yang memanjakan setiap hari.',
    ],
];

$meta   = isset($partner_meta[$term_slug]) ? $partner_meta[$term_slug] : [
    'img_key'  => '',
    'img_file' => 'logo.png',
    'tagline'  => 'Mitra Go! Space',
    'color'    => '#c9141d',
    'desc'     => 'Temukan pilihan menu istimewa dari mitra kami.',
];
$brand_color = $meta['color'];

// Ambil logo mitra
$partner_img = function_exists('gospace_get_img')
    ? gospace_get_img($meta['img_key'], $meta['img_file'])
    : get_template_directory_uri() . '/assets/images/' . $meta['img_file'];

// Query menu items untuk mitra ini
$menu_query = new WP_Query([
    'post_type'      => 'menu_item',
    'posts_per_page' => -1,
    'tax_query'      => [
        [
            'taxonomy' => 'menu_partner',
            'field'    => 'slug',
            'terms'    => $term_slug,
        ],
    ],
    'orderby' => 'menu_order',
    'order'   => 'ASC',
]);

// Jika tidak ada item dari taxonomy, coba lewat meta _menu_partner
if (!$menu_query->have_posts()) {
    $partner_meta_name_map = [
        'go-space'       => 'Go! Space',
        'mentai-go'      => 'Mentai Go',
        'auntea'         => 'Auntea',
        'abadi-nan-jaya' => 'Abadi Nan Jaya',
    ];
    $meta_name = isset($partner_meta_name_map[$term_slug]) ? $partner_meta_name_map[$term_slug] : $term_name;
    wp_reset_postdata();

    $menu_query = new WP_Query([
        'post_type'      => 'menu_item',
        'posts_per_page' => -1,
        'meta_key'       => '_menu_partner',
        'meta_value'     => $meta_name,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
}
?>

<main id="primary" class="site-main partner-page-main">

  <!-- PARTNER HERO BANNER -->
  <section class="partner-hero-section" style="--brand-color: <?php echo esc_attr($brand_color); ?>">
    <div class="container">
      <div class="partner-hero-inner">
        <div class="partner-hero-logo-wrap">
          <img src="<?php echo esc_url($partner_img); ?>" alt="<?php echo esc_attr($term_name); ?> Logo"
               onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'partner-hero-initial\'><?php echo esc_js(mb_substr($term_name, 0, 2)); ?></span>';">
        </div>
        <div class="partner-hero-info">
          <div class="partner-hero-tag">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="partner-breadcrumb-link">Go! Space Samarinda</a>
            <span class="partner-breadcrumb-sep">›</span>
            <span>Mitra</span>
            <span class="partner-breadcrumb-sep">›</span>
            <span><?php echo esc_html($term_name); ?></span>
          </div>
          <h1 class="partner-hero-title"><?php echo esc_html($term_name); ?></h1>
          <p class="partner-hero-tagline"><?php echo esc_html($meta['tagline']); ?></p>
          <p class="partner-hero-desc"><?php echo !empty($term_desc) ? esc_html($term_desc) : esc_html($meta['desc']); ?></p>
          <div class="partner-hero-stats">
            <div class="partner-stat-item">
              <span class="partner-stat-num"><?php echo $menu_query->found_posts ?: '10+'; ?></span>
              <span class="partner-stat-label">Pilihan Menu</span>
            </div>
            <div class="partner-stat-divider"></div>
            <div class="partner-stat-item">
              <span class="partner-stat-num">★ 4.9</span>
              <span class="partner-stat-label">Rating Pelanggan</span>
            </div>
            <div class="partner-stat-divider"></div>
            <div class="partner-stat-item">
              <span class="partner-stat-num">Go! Space</span>
              <span class="partner-stat-label">Lokasi</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MENU SECTION -->
  <section class="partner-menu-section">
    <div class="container">
      <div class="partner-menu-header">
        <div>
          <span class="section-tag">MENU <?php echo esc_html(strtoupper($term_name)); ?></span>
          <h2 class="section-title">Pilihan Menu <?php echo esc_html($term_name); ?></h2>
        </div>
        <a href="<?php echo esc_url(home_url('/#menu')); ?>" class="partner-back-link">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
          <span>Semua Mitra</span>
        </a>
      </div>

      <?php if ($menu_query->have_posts()) : ?>
      <div class="menu-grid partner-menu-grid" id="partnerMenuGrid">
        <?php while ($menu_query->have_posts()) : $menu_query->the_post();
            $item_id    = get_the_ID();
            $item_title = get_the_title();
            $item_price = get_post_meta($item_id, '_menu_price', true);
            if (!$item_price) $item_price = '25.000';
            $price_display = (strpos($item_price, 'Rp') !== false) ? $item_price : 'Rp ' . $item_price;

            $thumb_url = get_the_post_thumbnail_url($item_id, 'medium');
            if (!$thumb_url) $thumb_url = get_template_directory_uri() . '/assets/images/menu-mentai.png';

            $is_featured = get_post_meta($item_id, '_menu_is_featured', true) === '1';

            $item_desc = !empty(get_the_content()) ? get_the_content() : get_the_excerpt();
            if (empty($item_desc)) {
                $item_desc = 'Pilihan menu istimewa dari ' . $term_name . ' dengan cita rasa lezat dan bahan berkualitas segar.';
            }
            $item_desc = wp_strip_all_tags($item_desc);
        ?>
        <div class="menu-card open-product-modal"
             data-id="<?php echo esc_attr($item_id); ?>"
             data-title="<?php echo esc_attr($item_title); ?>"
             data-partner="<?php echo esc_attr($term_name); ?>"
             data-price="<?php echo esc_attr($price_display); ?>"
             data-thumb="<?php echo esc_url($thumb_url); ?>"
             data-desc="<?php echo esc_attr($item_desc); ?>"
             data-featured="<?php echo $is_featured ? '1' : '0'; ?>"
             style="cursor:pointer;"
             title="Klik untuk lihat detail & harga menu">
          <div class="menu-thumb-wrap">
            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($item_title); ?>">
            <?php if ($is_featured) : ?>
            <span class="badge-bestseller">⭐ Best Seller</span>
            <?php endif; ?>
          </div>
          <div class="menu-content">
            <span class="partner-tag-pill"><?php echo esc_html($term_name); ?></span>
            <h3 class="menu-item-title"><?php echo esc_html($item_title); ?></h3>
            <div class="menu-card-bottom">
              <span class="menu-price"><?php echo esc_html($price_display); ?></span>
              <button type="button" class="btn-add-item add-to-order"
                      data-name="<?php echo esc_attr($item_title); ?>"
                      title="Tambah ke pesanan"
                      onclick="event.stopPropagation();">+</button>
            </div>
          </div>
        </div>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>

      <?php else : ?>
      <!-- Empty state -->
      <div class="partner-empty-state">
        <svg width="64" height="64" fill="none" stroke="#d1d5db" stroke-width="1.5" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
          <line x1="9" y1="9" x2="9.01" y2="9"></line>
          <line x1="15" y1="9" x2="15.01" y2="9"></line>
        </svg>
        <h3>Menu Belum Tersedia</h3>
        <p>Menu untuk <?php echo esc_html($term_name); ?> sedang dipersiapkan. Silakan kunjungi kembali nanti!</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-hero-cta" style="display:inline-flex; padding:12px 24px; font-size:0.9rem;">Kembali ke Beranda</a>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- OTHER PARTNERS SECTION -->
  <section class="other-partners-section">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-tag">JELAJAHI JUGA</span>
          <h2 class="section-title">Mitra Lainnya di Go! Space</h2>
        </div>
      </div>
      <div class="other-partners-grid">
        <?php
        $all_terms = get_terms(['taxonomy' => 'menu_partner', 'hide_empty' => false]);
        if ($all_terms && !is_wp_error($all_terms)) :
            foreach ($all_terms as $other_term) :
                if ($other_term->slug === $term_slug) continue; // Skip current
                $other_meta = isset($partner_meta[$other_term->slug]) ? $partner_meta[$other_term->slug] : [
                    'img_key'  => '',
                    'img_file' => 'logo.png',
                    'tagline'  => 'Mitra Go! Space',
                    'color'    => '#c9141d',
                ];
                $other_img = function_exists('gospace_get_img')
                    ? gospace_get_img($other_meta['img_key'], $other_meta['img_file'])
                    : get_template_directory_uri() . '/assets/images/' . $other_meta['img_file'];
                $other_url = get_term_link($other_term);
                $other_count = $other_term->count;
        ?>
        <a href="<?php echo esc_url($other_url); ?>" class="other-partner-card">
          <div class="other-partner-logo">
            <img src="<?php echo esc_url($other_img); ?>" alt="<?php echo esc_attr($other_term->name); ?>">
          </div>
          <div class="other-partner-info">
            <div class="other-partner-name"><?php echo esc_html($other_term->name); ?></div>
            <div class="other-partner-tagline"><?php echo esc_html($other_meta['tagline']); ?></div>
            <?php if ($other_count > 0) : ?>
            <div class="other-partner-count"><?php echo $other_count; ?> Menu</div>
            <?php endif; ?>
          </div>
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
        <?php
            endforeach;
        endif;

        // Jika taxonomy belum punya term, tampilkan manual
        if (!$all_terms || is_wp_error($all_terms) || count(array_filter($all_terms, fn($t) => $t->slug !== $term_slug)) === 0) :
            $fallback_partners = [
                ['name'=>'Go! Space',       'slug'=>'go-space',       'tagline'=>'Cafe & Hangout Space'],
                ['name'=>'Mentai Go',       'slug'=>'mentai-go',      'tagline'=>'Mentai & Rice Bowl'],
                ['name'=>'AUNTEA',          'slug'=>'auntea',         'tagline'=>'Milk Tea & Beverages'],
                ['name'=>'Abadi Nan Jaya',  'slug'=>'abadi-nan-jaya', 'tagline'=>'Coffee & Beverages'],
            ];
            foreach ($fallback_partners as $fp) :
                if ($fp['slug'] === $term_slug) continue;
                $fp_meta = $partner_meta[$fp['slug']] ?? ['img_file'=>'logo.png', 'img_key'=>''];
                $fp_img  = function_exists('gospace_get_img')
                    ? gospace_get_img($fp_meta['img_key'], $fp_meta['img_file'])
                    : get_template_directory_uri() . '/assets/images/' . $fp_meta['img_file'];
        ?>
        <a href="<?php echo esc_url(home_url('/mitra/' . $fp['slug'] . '/')); ?>" class="other-partner-card">
          <div class="other-partner-logo">
            <img src="<?php echo esc_url($fp_img); ?>" alt="<?php echo esc_attr($fp['name']); ?>">
          </div>
          <div class="other-partner-info">
            <div class="other-partner-name"><?php echo esc_html($fp['name']); ?></div>
            <div class="other-partner-tagline"><?php echo esc_html($fp['tagline']); ?></div>
          </div>
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
        <?php
            endforeach;
        endif;
        ?>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
