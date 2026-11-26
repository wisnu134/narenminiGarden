<?php
get_header();

$nmg_data   = nmg_get_site_data();
$nmg_gen    = $nmg_data['general'];
$nmg_hero   = $nmg_data['hero'];
$nmg_arc    = $nmg_data['arc_cards'] ?? [];
$nmg_about  = $nmg_data['about'];
$nmg_units  = $nmg_data['units'] ?? [];
$nmg_wahana = $nmg_data['wahana'] ?? [];
$nmg_edu    = $nmg_data['edukasi'] ?? [];

$wa_num = preg_replace( '/\D+/', '', $nmg_gen['whatsapp_number'] ?: '6285250345997' );
$wa_url = 'https://wa.me/' . $wa_num;

// Dynamic counts for filter tabs
$unit_counts = [ 'all' => count( $nmg_units ), 'gazebo' => 0, 'cottage' => 0, 'spot' => 0 ];
foreach ( $nmg_units as $u ) {
	if ( isset( $unit_counts[ $u['cat'] ] ) ) {
		$unit_counts[ $u['cat'] ]++;
	}
}

$edu_counts = [ 'all' => count( $nmg_edu ), 'hewan' => 0, 'kreatif' => 0, 'eksperimen' => 0 ];
foreach ( $nmg_edu as $e ) {
	if ( isset( $edu_counts[ $e['cat'] ] ) ) {
		$edu_counts[ $e['cat'] ]++;
	}
}

$marquee_lines = array_values( array_filter( array_map( 'trim', explode( "\n", $nmg_gen['marquee_items'] ?? '' ) ) ) );
?>

<main id="main-content" data-wa="<?php echo esc_attr( $wa_num ); ?>">

<!-- ═══════════════════════════════════════════════════════
     01 · INSET ROUNDED HERO FRAME
══════════════════════════════════════════════════════════ -->
<section class="nmg-hero-outer">
	<div class="nmg-hero-frame">
		<?php if ( ! empty( $nmg_hero['bg_photo'] ) ) : ?>
			<img
				src="<?php echo esc_url( $nmg_hero['bg_photo'] ); ?>"
				alt="Suasana taman hijau dan danau <?php echo esc_attr( $nmg_gen['footer_brand'] ); ?>"
				class="nmg-hero-bg"
				width="1100"
				height="619"
				loading="eager"
				decoding="async"
				fetchpriority="high"
			>
		<?php endif; ?>
		<div class="nmg-hero-glow" aria-hidden="true"></div>

		<!-- Integrated Header inside Hero Frame -->
		<header class="nmg-header" id="nmg-header">
			<div class="nmg-header-inner">
				<a class="nmg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<div class="nmg-brand-mark" aria-hidden="true">
						<svg viewBox="0 0 32 32" width="20" height="20" fill="none">
							<path d="M16 4C9 8 7 16 10 23c4 3 10 1 14-3 4-4 4-11 1-16-3 3-6 4-9 0Z" stroke="currentColor" stroke-width="1.7"/>
							<path d="M16 27V12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
						</svg>
					</div>
					<span class="nmg-brand-name"><?php echo esc_html( $nmg_gen['brand_name'] ); ?></span>
				</a>

				<button class="nmg-menu-toggle" id="nmg-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="nmg-nav">
					<span class="nmg-hamburger" aria-hidden="true">
						<span></span>
						<span></span>
					</span>
				</button>

				<nav class="nmg-nav" id="nmg-nav" aria-label="Navigasi Utama">
					<?php
					if ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu( [
							'theme_location' => 'primary',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'depth'          => 1,
							'fallback_cb'    => false,
						] );
					} else {
						?>
						<a href="#tentang">Tentang</a>
						<a href="#gazebo">Gazebo &amp; Cottage</a>
						<a href="#wahana">Wahana</a>
						<a href="#edukasi">Edukasi</a>
						<a href="#kontak">Kontak</a>
						<?php
					}
					?>
				</nav>

				<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-header-pill nmg-magnetic" target="_blank" rel="noopener noreferrer">
					RESERVASI
				</a>
			</div>
		</header>

		<!-- Centered Hero Copy -->
		<div class="nmg-hero-center">
			<h1 class="nmg-hero-title">
				<span class="nmg-line"><span class="nmg-line-inner"><?php echo esc_html( $nmg_hero['title_line_1'] ); ?></span></span>
				<span class="nmg-line"><span class="nmg-line-inner"><em><?php echo esc_html( $nmg_hero['title_line_2'] ); ?></em></span></span>
			</h1>
			<p class="nmg-hero-lead"><?php echo esc_html( $nmg_hero['lead'] ); ?></p>
			<div class="nmg-hero-actions">
				<a href="#gazebo" class="nmg-pill-btn nmg-pill-glass nmg-magnetic">
					<?php echo esc_html( $nmg_hero['cta_secondary'] ); ?>
				</a>
				<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-pill-btn nmg-pill-sorbet nmg-magnetic" target="_blank" rel="noopener noreferrer">
					<span><?php echo esc_html( $nmg_hero['cta_primary'] ); ?></span>
					<span class="nmg-pill-arrow" aria-hidden="true">
						<svg viewBox="0 0 16 16" width="13" height="13" fill="none"><path d="M4 12L12 4M12 4H6M12 4v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
				</a>
			</div>
		</div>

		<!-- Signature 3D Curved Card Arc -->
		<?php if ( ! empty( $nmg_arc ) ) : ?>
		<div class="nmg-arc-stage" aria-label="Sorotan pengalaman Naureen Mini Garden">
			<div class="nmg-arc-track">
				<?php foreach ( $nmg_arc as $idx => $card ) :
					$pos_class = 'nmg-arc-c' . min( 7, $idx + 1 );
					$classes   = [ 'nmg-arc-card', $pos_class ];
					if ( ! empty( $card['is_dark'] ) ) {
						$classes[] = 'nmg-arc-dark';
					}
					if ( ! empty( $card['photo'] ) ) {
						$classes[] = 'has-photo';
					}
				?>
				<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
					<?php if ( ! empty( $card['photo'] ) ) : ?>
						<div class="nmg-arc-thumb">
							<img src="<?php echo esc_url( $card['photo'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" width="320" height="200" loading="eager" decoding="async">
						</div>
					<?php endif; ?>
					<span class="nmg-arc-kicker"><?php echo esc_html( $card['kicker'] ); ?></span>
					<strong><?php echo esc_html( $card['title'] ); ?></strong>
					<p><?php echo esc_html( $card['desc'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<div class="nmg-hero-foot">
			<span>Sesi Pagi <?php echo esc_html( $nmg_gen['session_morning'] ); ?> &nbsp;·&nbsp; Sesi Siang <?php echo esc_html( $nmg_gen['session_afternoon'] ); ?></span>
			<a href="<?php echo esc_url( $nmg_gen['maps_url'] ); ?>" target="_blank" rel="noopener noreferrer">Buka Lokasi di Google Maps ↗</a>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     02 · FACILITY MARQUEE STRIP
══════════════════════════════════════════════════════════ -->
<?php if ( ! empty( $marquee_lines ) ) : ?>
<div class="nmg-marquee" aria-label="Fasilitas gratis termasuk tiket masuk">
	<div class="nmg-marquee-track">
		<?php for ( $repeat = 0; $repeat < 2; $repeat++ ) : ?>
			<?php foreach ( $marquee_lines as $m_item ) : ?>
				<span><?php echo esc_html( $m_item ); ?></span><i aria-hidden="true">•</i>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════
     03 · STATEMENT + 3-COLUMN BENTO GRID
══════════════════════════════════════════════════════════ -->
<section class="nmg-section nmg-section-paper" id="tentang">
	<div class="nmg-container">

		<div class="nmg-statement-head nmg-reveal">
			<div class="nmg-dot-kicker">• &nbsp;<?php echo esc_html( $nmg_about['kicker'] ); ?></div>
			<h2 class="nmg-statement-title"><?php echo esc_html( $nmg_about['title'] ); ?></h2>
		</div>

		<!-- 3-Column Bento Grid -->
		<div class="nmg-bento-3 nmg-stagger-group">

			<!-- Col 1: Deep Botanical Card with Photo & White Inner Stat Box -->
			<div class="nmg-bento-card nmg-bento-photo nmg-stagger-item">
				<?php if ( ! empty( $nmg_about['photo'] ) ) : ?>
					<img
						src="<?php echo esc_url( $nmg_about['photo'] ); ?>"
						alt="Taman hijau dan gazebo <?php echo esc_attr( $nmg_gen['footer_brand'] ); ?>"
						class="nmg-bento-photo-bg"
						width="640"
						height="420"
						loading="lazy"
						decoding="async"
					>
				<?php endif; ?>
				<div class="nmg-bento-top-row">
					<span class="nmg-bento-brand"><?php echo esc_html( strtoupper( $nmg_gen['brand_name'] ) ); ?></span>
					<span class="nmg-bento-badge-icon" aria-hidden="true">
						<svg viewBox="0 0 20 20" width="16" height="16" fill="none"><path d="M4 14V9M10 14V5M16 14v-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
					</span>
				</div>
				<div class="nmg-bento-inner-white">
					<strong><?php echo esc_html( $nmg_about['ticket_price'] ); ?></strong>
					<p><?php echo esc_html( $nmg_about['ticket_desc'] ); ?></p>
				</div>
			</div>

			<!-- Col 2: Soft Neutral Story Card -->
			<div class="nmg-bento-card nmg-bento-story nmg-stagger-item">
				<div>
					<span class="nmg-bento-label"><?php echo esc_html( $nmg_about['since_label'] ); ?></span>
					<strong class="nmg-bento-big"><?php echo esc_html( $nmg_about['since_year'] ); ?></strong>
					<p class="nmg-bento-sub"><?php echo esc_html( $nmg_about['since_sub'] ); ?></p>
				</div>
				<blockquote class="nmg-bento-quote"><?php echo esc_html( $nmg_about['quote'] ); ?></blockquote>
			</div>

			<!-- Col 3: Stacked Kiwi Sorbet + Nightmare Cards -->
			<div class="nmg-bento-stack nmg-stagger-item">
				<div class="nmg-bento-card nmg-bento-sorbet">
					<span class="nmg-bento-label">Pilihan Tempat</span>
					<strong class="nmg-bento-big"><?php echo esc_html( $nmg_about['place_count'] ); ?></strong>
					<p><?php echo esc_html( $nmg_about['place_desc'] ); ?></p>
				</div>
				<div class="nmg-bento-card nmg-bento-night">
					<span><?php echo esc_html( $nmg_about['edu_label'] ); ?></span>
					<strong><?php echo esc_html( $nmg_about['edu_count'] ); ?></strong>
				</div>
			</div>

		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     04 · 4 CATEGORY TILES
══════════════════════════════════════════════════════════ -->
<section class="nmg-section-tight nmg-section-paper">
	<div class="nmg-container">
		<div class="nmg-cat-grid nmg-stagger-group">
			<a href="#gazebo" class="nmg-cat-tile nmg-tile-1 nmg-stagger-item" data-jump-filter="gazebo">
				<div>
					<h3>Gazebo</h3>
					<p><?php echo esc_html( $unit_counts['gazebo'] ); ?> pilihan mulai 5 hingga 60 orang.</p>
				</div>
				<span>Lihat Gazebo →</span>
			</a>
			<a href="#gazebo" class="nmg-cat-tile nmg-tile-2 nmg-stagger-item" data-jump-filter="cottage">
				<div>
					<h3>Cottage</h3>
					<p>Ruangan privat &amp; tepi danau.</p>
				</div>
				<span>Lihat Cottage →</span>
			</a>
			<a href="#wahana" class="nmg-cat-tile nmg-tile-3 nmg-stagger-item">
				<div>
					<h3>Wahana &amp; Terapi</h3>
					<p>NERF, terapi ikan &amp; pemancingan.</p>
				</div>
				<span>Lihat Wahana →</span>
			</a>
			<a href="#edukasi" class="nmg-cat-tile nmg-tile-4 nmg-stagger-item">
				<div>
					<h3>Paket Edukasi</h3>
					<p>Membatik, mewarnai &amp; satwa.</p>
				</div>
				<span>Lihat Paket →</span>
			</a>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     05 · KATALOG GAZEBO, COTTAGE & SPOT FOTO
══════════════════════════════════════════════════════════ -->
<section class="nmg-section nmg-section-sage" id="gazebo">
	<div class="nmg-container">
		<div class="nmg-catalog-head nmg-reveal">
			<div>
				<span class="nmg-mono-tag">SEWA TEMPAT · 2 SESI PER HARI</span>
				<h2>Katalog Gazebo &amp; Cottage</h2>
			</div>
			<div class="nmg-filter-bar" role="group" aria-label="Filter kategori tempat">
				<button type="button" class="nmg-filter-btn is-active" data-filter="all" aria-pressed="true">Semua (<?php echo esc_html( $unit_counts['all'] ); ?>)</button>
				<button type="button" class="nmg-filter-btn" data-filter="gazebo" aria-pressed="false">Gazebo (<?php echo esc_html( $unit_counts['gazebo'] ); ?>)</button>
				<button type="button" class="nmg-filter-btn" data-filter="cottage" aria-pressed="false">Cottage (<?php echo esc_html( $unit_counts['cottage'] ); ?>)</button>
				<button type="button" class="nmg-filter-btn" data-filter="spot" aria-pressed="false">Spot Foto (<?php echo esc_html( $unit_counts['spot'] ); ?>)</button>
			</div>
		</div>

		<div class="nmg-session-strip nmg-reveal">
			<span><strong>Sesi Pagi:</strong> <?php echo esc_html( $nmg_gen['session_morning'] ); ?></span>
			<span><strong>Sesi Siang:</strong> <?php echo esc_html( $nmg_gen['session_afternoon'] ); ?></span>
			<span><strong>Reservasi:</strong> Klik Pesan pada unit pilihan Anda</span>
		</div>

		<div class="nmg-grid-3 nmg-stagger-group" id="nmg-unit-grid">
			<?php foreach ( $nmg_units as $u ) :
				$is_featured = ! empty( $u['featured'] );
				$facilities  = array_filter( array_map( 'trim', explode( ',', $u['facilities'] ?? '' ) ) );
			?>
			<article class="nmg-unit-card <?php echo $is_featured ? 'nmg-unit-featured' : ''; ?> nmg-stagger-item" data-cat="<?php echo esc_attr( $u['cat'] ); ?>">
				<div class="nmg-unit-top">
					<?php if ( ! empty( $u['photo'] ) ) : ?>
						<div class="nmg-card-media">
							<img src="<?php echo esc_url( $u['photo'] ); ?>" alt="<?php echo esc_attr( $u['name'] ); ?>" width="640" height="400" loading="lazy" decoding="async">
						</div>
					<?php endif; ?>
					<div class="nmg-unit-head">
						<span class="nmg-badge <?php echo $u['cat'] === 'cottage' ? 'nmg-badge-cottage' : ''; ?>"><?php echo esc_html( $u['badge'] ); ?></span>
						<span class="nmg-unit-num"><?php echo esc_html( $u['num'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $u['name'] ); ?></h3>
					<?php if ( ! empty( $u['meta'] ) ) : ?>
						<div class="nmg-meta-row"><?php echo esc_html( $u['meta'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $facilities ) ) : ?>
						<ul class="nmg-facility-list">
							<?php foreach ( $facilities as $fac ) : ?>
								<li><?php echo esc_html( $fac ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<div class="nmg-unit-bottom">
					<div class="nmg-unit-price"><?php echo esc_html( $u['price'] ); ?><span><?php echo esc_html( $u['unit'] ); ?></span></div>
					<?php if ( ! empty( $u['reserve'] ) ) : ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-btn nmg-btn-primary nmg-btn-full" data-reserve-unit="<?php echo esc_attr( $u['badge'] . ' ' . $u['name'] ); ?>" data-reserve-price="<?php echo esc_attr( $u['price'] . $u['unit'] ); ?>" target="_blank" rel="noopener noreferrer">Pesan Sekarang</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-btn nmg-btn-outline-dark nmg-btn-full" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp</a>
					<?php endif; ?>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     06 · WAHANA & TERAPI IKAN
══════════════════════════════════════════════════════════ -->
<section class="nmg-section nmg-section-paper" id="wahana">
	<div class="nmg-container">
		<div class="nmg-section-head nmg-reveal">
			<span class="nmg-mono-tag">WAHANA &amp; AKTIVITAS</span>
			<h2>Seru-seruan di Alam Terbuka</h2>
			<p>Tiga pilihan terapi ikan dengan sensasi berbeda, permainan ketangkasan NERF, dan pemancingan danau.</p>
		</div>

		<div class="nmg-grid-3 nmg-stagger-group">
			<?php foreach ( $nmg_wahana as $w ) :
				$is_hi = ! empty( $w['highlight'] );
				$rows  = array_filter( array_map( 'trim', explode( "\n", $w['rows'] ?? '' ) ) );
			?>
			<article class="nmg-activity-card <?php echo $is_hi ? 'nmg-activity-highlight' : ''; ?> nmg-stagger-item">
				<?php if ( ! empty( $w['photo'] ) ) : ?>
					<div class="nmg-card-media">
						<img src="<?php echo esc_url( $w['photo'] ); ?>" alt="<?php echo esc_attr( $w['title'] ); ?>" width="640" height="400" loading="lazy" decoding="async">
					</div>
				<?php endif; ?>
				<div class="nmg-activity-head">
					<?php if ( $is_hi ) : ?>
						<span class="nmg-badge nmg-badge-cottage"><?php echo esc_html( $w['tag'] ); ?></span>
					<?php else : ?>
						<span class="nmg-mono-tag"><?php echo esc_html( $w['tag'] ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $w['title'] ); ?></h3>
				</div>
				<p><?php echo esc_html( $w['desc'] ); ?></p>
				<?php if ( ! empty( $rows ) ) : ?>
					<table class="nmg-price-table">
						<thead><tr><th><?php echo esc_html( $w['col_left'] ?: 'Paket' ); ?></th><th><?php echo esc_html( $w['col_right'] ?: 'Harga' ); ?></th></tr></thead>
						<tbody>
							<?php foreach ( $rows as $r ) :
								$parts = array_map( 'trim', explode( '|', $r, 2 ) );
							?>
								<tr><td><?php echo esc_html( $parts[0] ?? '' ); ?></td><td><?php echo esc_html( $parts[1] ?? '' ); ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
				<?php if ( ! empty( $w['note'] ) ) : ?>
					<div class="nmg-note-box"><?php echo esc_html( $w['note'] ); ?></div>
				<?php endif; ?>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     07 · PAKET EDUKASI
══════════════════════════════════════════════════════════ -->
<section class="nmg-section nmg-section-dark" id="edukasi">
	<div class="nmg-container">
		<div class="nmg-catalog-head nmg-reveal">
			<div>
				<span class="nmg-mono-tag nmg-mono-light">PAKET EDUKASI SEKOLAH &amp; KELUARGA</span>
				<h2>Belajar Sambil Bermain</h2>
			</div>
			<div class="nmg-filter-bar" role="group" aria-label="Filter paket edukasi">
				<button type="button" class="nmg-edu-filter-btn is-active" data-edu-filter="all" aria-pressed="true">Semua (<?php echo esc_html( $edu_counts['all'] ); ?>)</button>
				<button type="button" class="nmg-edu-filter-btn" data-edu-filter="hewan" aria-pressed="false">Hewan (<?php echo esc_html( $edu_counts['hewan'] ); ?>)</button>
				<button type="button" class="nmg-edu-filter-btn" data-edu-filter="kreatif" aria-pressed="false">Membatik &amp; Mewarnai (<?php echo esc_html( $edu_counts['kreatif'] ); ?>)</button>
				<button type="button" class="nmg-edu-filter-btn" data-edu-filter="eksperimen" aria-pressed="false">Eksperimen &amp; Sulap (<?php echo esc_html( $edu_counts['eksperimen'] ); ?>)</button>
			</div>
		</div>

		<div class="nmg-grid-3 nmg-stagger-group" id="nmg-edu-grid">
			<?php foreach ( $nmg_edu as $e ) : ?>
			<article class="nmg-edu-card nmg-stagger-item" data-edu-cat="<?php echo esc_attr( $e['cat'] ); ?>">
				<div>
					<?php if ( ! empty( $e['photo'] ) ) : ?>
						<div class="nmg-card-media">
							<img src="<?php echo esc_url( $e['photo'] ); ?>" alt="<?php echo esc_attr( $e['title'] ); ?>" width="640" height="400" loading="lazy" decoding="async">
						</div>
					<?php endif; ?>
					<div class="nmg-unit-head">
						<span class="nmg-badge nmg-badge-dark"><?php echo esc_html( $e['badge'] ); ?></span>
						<span class="nmg-unit-num"><?php echo esc_html( $e['num'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $e['title'] ); ?></h3>
					<p><?php echo esc_html( $e['desc'] ); ?></p>
					<?php if ( ! empty( $e['note'] ) ) : ?>
						<div class="nmg-note-box nmg-note-box-dark"><?php echo esc_html( $e['note'] ); ?></div>
					<?php endif; ?>
				</div>
				<div>
					<div class="nmg-unit-price"><?php echo esc_html( $e['price'] ); ?><span><?php echo esc_html( $e['unit'] ); ?></span></div>
					<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-btn nmg-btn-outline nmg-btn-full" data-reserve-unit="<?php echo esc_attr( 'Paket Edukasi: ' . $e['title'] ); ?>" data-reserve-price="<?php echo esc_attr( $e['price'] . $e['unit'] ); ?>" target="_blank" rel="noopener noreferrer">Info &amp; Daftar</a>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ═══════════════════════════════════════════════════════
     08 · CTA BANNER & KONTAK
══════════════════════════════════════════════════════════ -->
<section class="nmg-section nmg-section-paper" id="kontak">
	<div class="nmg-container">
		<div class="nmg-cta-banner nmg-reveal">
			<div>
				<span class="nmg-mono-tag">KUNJUNGI KAMI DI SAMARINDA</span>
				<h2>Rencanakan Kunjungan Keluarga &amp; Sekolah Anda</h2>
				<p>Hubungi kami untuk reservasi gazebo, cottage, atau jadwal rombongan edukasi.</p>
			</div>
			<div class="nmg-cta-banner-actions">
				<a href="<?php echo esc_url( $wa_url ); ?>" class="nmg-btn nmg-btn-dark nmg-magnetic" target="_blank" rel="noopener noreferrer">
					Chat WhatsApp (<?php echo esc_html( $nmg_gen['whatsapp_display'] ); ?>)
				</a>
				<a href="<?php echo esc_url( $nmg_gen['maps_url'] ); ?>" class="nmg-btn nmg-btn-outline-dark" target="_blank" rel="noopener noreferrer">
					Buka Google Maps ↗
				</a>
			</div>
		</div>
	</div>
</section>

</main>

<!-- ═══════════════════════════════════════════════════════
     FOOTER — Simple Light
══════════════════════════════════════════════════════════ -->
<footer class="nmg-footer">
	<div class="nmg-container">
		<div class="nmg-footer-grid">

			<!-- Brand Column -->
			<div class="nmg-footer-col-brand">
				<strong class="nmg-footer-logo"><?php echo esc_html( $nmg_gen['footer_brand'] ); ?></strong>
				<p><?php echo esc_html( $nmg_gen['footer_desc'] ); ?></p>
			</div>

			<!-- Nav column: Jelajahi -->
			<div>
				<h4>Jelajahi</h4>
				<ul>
					<li><a href="#tentang">Tentang Kami</a></li>
					<li><a href="#gazebo">Katalog Gazebo</a></li>
					<li><a href="#wahana">Wahana &amp; Terapi Ikan</a></li>
					<li><a href="#edukasi">Paket Edukasi</a></li>
				</ul>
			</div>

			<!-- Nav column: Jam Operasional -->
			<div>
				<h4>Jam Operasional</h4>
				<ul>
					<li>Selasa – Minggu (+ Senin Tgl Merah)</li>
					<li>Buka: 09.00 – 18.00 WITA</li>
					<li>Sesi Pagi: <?php echo esc_html( $nmg_gen['session_morning'] ); ?></li>
					<li>Sesi Siang: <?php echo esc_html( $nmg_gen['session_afternoon'] ); ?></li>
				</ul>
			</div>

			<!-- Nav column: Sosial Media -->
			<div>
				<h4>Sosial Media</h4>
				<ul>
					<li><a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $nmg_gen['whatsapp_display'] ); ?></a></li>
					<?php if ( ! empty( $nmg_gen['ig_1'] ) ) : ?>
					<li><a href="<?php echo esc_url( $nmg_gen['ig_1'] ); ?>" target="_blank" rel="noopener noreferrer">IG: <?php echo esc_html( $nmg_gen['ig_1_label'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $nmg_gen['ig_2'] ) ) : ?>
					<li><a href="<?php echo esc_url( $nmg_gen['ig_2'] ); ?>" target="_blank" rel="noopener noreferrer">IG 2: <?php echo esc_html( $nmg_gen['ig_2_label'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $nmg_gen['tiktok_url'] ) ) : ?>
					<li><a href="<?php echo esc_url( $nmg_gen['tiktok_url'] ); ?>" target="_blank" rel="noopener noreferrer">TikTok: <?php echo esc_html( $nmg_gen['tiktok_label'] ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

		</div>
		<div class="nmg-footer-bottom">
			<span>© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $nmg_gen['footer_brand'] ); ?>. Hak Cipta Dilindungi.</span>
			<a href="#main-content" class="nmg-back-top">Kembali ke Atas ↑</a>
		</div>
	</div>

</footer>

<?php get_footer(); ?>
							</a>
						</li>
					</ul>
				</div>

			</div>
		</div>
	</div>

	<!-- Bottom Bar -->
	<div class="nmg-container">
		<div class="nmg-footer-bottom">
			<div class="nmg-footer-bottom-left">
				<span>© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $nmg_gen['footer_brand'] ); ?>. Hak Cipta Dilindungi.</span>
				<span class="nmg-footer-made">
					<svg viewBox="0 0 16 16" width="12" height="12" fill="none" aria-hidden="true"><path d="M8 2C5 4 4 7 5.5 10.5c2 1.5 5 .5 7-2 2-2.5 1.5-6.5-.5-8-1.5 1.5-2.5 2-4 0Z" stroke="currentColor" stroke-width="1.4"/></svg>
					Dibuat dengan cinta untuk alam Samarinda
				</span>
			</div>
			<a href="#main-content" class="nmg-back-top" aria-label="Kembali ke atas halaman">
				<svg viewBox="0 0 16 16" width="12" height="12" fill="none" aria-hidden="true"><path d="M8 12V4M4 8l4-4 4 4" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
				Ke Atas
			</a>
		</div>
	</div>

</footer>

<?php get_footer(); ?>
