<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#121F0D">
<meta name="description" content="Naureen Mini Garden — Suaka wisata alam, keluarga, mini zoo, gazebo tepi danau, terapi ikan, dan paket edukasi anak di Samarinda. Tiket masuk Rp 10.000.">
<meta property="og:title" content="Naureen Mini Garden — Wisata Alam, Keluarga &amp; Edukasi Samarinda">
<meta property="og:description" content="Destinasi wisata alam asri di Samarinda. Nikmati mini zoo, gazebo tepi danau, terapi ikan, wahana seru, dan 10+ paket edukasi sekolah.">
<meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23121F0D'/%3E%3Cpath d='M32 14C20 18 16 30 20 42c6 4 14 2 20-4 6-6 8-16 4-24-4 4-8 6-12 0z' fill='%2398A973'/%3E%3Cpath d='M32 50V24' stroke='%23DCE7BE' stroke-width='2.5' stroke-linecap='round'/%3E%3C/svg%3E">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="nmg-skip-link" href="#main-content">Lewati ke konten utama</a>

<!-- Scroll Progress Bar -->
<div class="nmg-scroll-progress" aria-hidden="true">
	<div class="nmg-scroll-progress-bar" id="nmg-scroll-bar"></div>
</div>

<?php
$nmg_data = nmg_get_site_data();
$nmg_gen  = $nmg_data['general'];
?>
<!-- Top Announcement Bar (Ref 2) -->
<div class="nmg-topbar">
	<div class="nmg-container nmg-topbar-inner">
		<span>Tiket Masuk <strong><?php echo esc_html( $nmg_gen['ticket_price'] ); ?></strong>/orang</span>
		<span class="nmg-topbar-center" id="nmg-live-status" aria-live="polite">
			<span class="nmg-status-dot" aria-hidden="true"></span>
			<span class="nmg-status-text"><?php echo esc_html( $nmg_gen['open_hours_text'] ); ?></span>
		</span>
		<span><?php echo esc_html( $nmg_gen['ticket_note'] ); ?></span>
	</div>
</div>
