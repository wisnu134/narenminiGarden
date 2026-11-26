<?php
/**
 * WordPress Admin Panel for Naureen Mini Garden.
 * Allows updating and deleting all photos, menus, catalog units, rides, education packages, and site info.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	add_menu_page(
		'Naureen Mini Garden',
		'Naureen Garden',
		'manage_options',
		'nmg-manager',
		'nmg_render_admin_page',
		'dashicons-palmtree',
		25
	);
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( $hook !== 'toplevel_page_nmg-manager' ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'nmg-admin-js',
		get_template_directory_uri() . '/assets/js/admin.js',
		[ 'jquery' ],
		NMG_THEME_VERSION,
		true
	);
} );

/**
 * Render reusable media picker field.
 */
function nmg_media_field( $name, $value, $label = 'Foto' ) {
	$has = ! empty( $value );
	?>
	<div class="nmg-media-field">
		<label><?php echo esc_html( $label ); ?></label>
		<input type="hidden" class="nmg-photo-input" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
		<div class="nmg-photo-preview" <?php echo $has ? '' : 'style="display:none"'; ?>>
			<?php if ( $has ) : ?>
				<img src="<?php echo esc_url( $value ); ?>" alt="Preview">
			<?php endif; ?>
		</div>
		<div class="nmg-media-btns">
			<button type="button" class="button nmg-pick-photo"><?php echo $has ? 'Ganti Foto' : 'Pilih / Upload Foto'; ?></button>
			<button type="button" class="button nmg-remove-photo" <?php echo $has ? '' : 'style="display:none"'; ?>>Hapus Foto</button>
		</div>
	</div>
	<?php
}

/**
 * Handle POST save / reset.
 */
function nmg_handle_admin_save( $tab ) {
	if ( ! isset( $_POST['nmg_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nmg_nonce'] ) ), 'nmg_save_action' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['nmg_reset_defaults'] ) ) {
		update_option( 'nmg_site_data', nmg_get_default_data(), true );
		add_settings_error( 'nmg_messages', 'nmg_reset', 'Semua data & foto berhasil dipulihkan ke pengaturan awal.', 'updated' );
		return;
	}

	$data = nmg_get_site_data();

	if ( $tab === 'general' ) {
		$g = wp_unslash( $_POST['general'] ?? [] );
		$h = wp_unslash( $_POST['hero'] ?? [] );
		$a = wp_unslash( $_POST['about'] ?? [] );

		foreach ( [ 'brand_name', 'footer_brand', 'footer_desc', 'ticket_price', 'ticket_note', 'open_hours_text', 'session_morning', 'session_afternoon', 'whatsapp_number', 'whatsapp_display', 'ig_1_label', 'ig_2_label', 'tiktok_label' ] as $k ) {
			$data['general'][ $k ] = sanitize_text_field( $g[ $k ] ?? '' );
		}
		foreach ( [ 'maps_url', 'ig_1', 'ig_2', 'tiktok_url' ] as $k ) {
			$data['general'][ $k ] = esc_url_raw( $g[ $k ] ?? '' );
		}
		$data['general']['marquee_items'] = sanitize_textarea_field( $g['marquee_items'] ?? '' );

		$data['hero']['title_line_1']  = sanitize_text_field( $h['title_line_1'] ?? '' );
		$data['hero']['title_line_2']  = sanitize_text_field( $h['title_line_2'] ?? '' );
		$data['hero']['lead']          = sanitize_textarea_field( $h['lead'] ?? '' );
		$data['hero']['bg_photo']      = esc_url_raw( $h['bg_photo'] ?? '' );
		$data['hero']['cta_primary']   = sanitize_text_field( $h['cta_primary'] ?? '' );
		$data['hero']['cta_secondary'] = sanitize_text_field( $h['cta_secondary'] ?? '' );

		foreach ( [ 'kicker', 'title', 'ticket_price', 'ticket_desc', 'since_label', 'since_year', 'since_sub', 'place_count', 'place_desc', 'edu_count', 'edu_label' ] as $k ) {
			$data['about'][ $k ] = sanitize_text_field( $a[ $k ] ?? '' );
		}
		$data['about']['quote'] = sanitize_textarea_field( $a['quote'] ?? '' );
		$data['about']['photo'] = esc_url_raw( $a['photo'] ?? '' );
	} elseif ( $tab === 'arc' ) {
		$items = wp_unslash( $_POST['arc_cards'] ?? [] );
		$clean = [];
		foreach ( $items as $item ) {
			if ( empty( $item['title'] ) && empty( $item['kicker'] ) ) {
				continue;
			}
			$clean[] = [
				'kicker'  => sanitize_text_field( $item['kicker'] ?? '' ),
				'title'   => sanitize_text_field( $item['title'] ?? '' ),
				'desc'    => sanitize_text_field( $item['desc'] ?? '' ),
				'photo'   => esc_url_raw( $item['photo'] ?? '' ),
				'is_dark' => ! empty( $item['is_dark'] ),
			];
		}
		$data['arc_cards'] = $clean;
	} elseif ( $tab === 'units' ) {
		$items = wp_unslash( $_POST['units'] ?? [] );
		$clean = [];
		foreach ( $items as $item ) {
			if ( empty( $item['name'] ) ) {
				continue;
			}
			$cat = in_array( $item['cat'] ?? '', [ 'gazebo', 'cottage', 'spot' ], true ) ? $item['cat'] : 'gazebo';
			$clean[] = [
				'id'         => sanitize_title( $item['id'] ?? $item['name'] ),
				'num'        => sanitize_text_field( $item['num'] ?? '' ),
				'cat'        => $cat,
				'badge'      => sanitize_text_field( $item['badge'] ?? 'Gazebo' ),
				'name'       => sanitize_text_field( $item['name'] ?? '' ),
				'meta'       => sanitize_text_field( $item['meta'] ?? '' ),
				'facilities' => sanitize_text_field( $item['facilities'] ?? '' ),
				'price'      => sanitize_text_field( $item['price'] ?? '' ),
				'unit'       => sanitize_text_field( $item['unit'] ?? '/sesi' ),
				'photo'      => esc_url_raw( $item['photo'] ?? '' ),
				'featured'   => ! empty( $item['featured'] ),
				'reserve'    => ! empty( $item['reserve'] ),
			];
		}
		$data['units'] = $clean;
	} elseif ( $tab === 'wahana' ) {
		$items = wp_unslash( $_POST['wahana'] ?? [] );
		$clean = [];
		foreach ( $items as $item ) {
			if ( empty( $item['title'] ) ) {
				continue;
			}
			$clean[] = [
				'id'        => sanitize_title( $item['id'] ?? $item['title'] ),
				'tag'       => sanitize_text_field( $item['tag'] ?? '' ),
				'title'     => sanitize_text_field( $item['title'] ?? '' ),
				'desc'      => sanitize_textarea_field( $item['desc'] ?? '' ),
				'col_left'  => sanitize_text_field( $item['col_left'] ?? '' ),
				'col_right' => sanitize_text_field( $item['col_right'] ?? '' ),
				'rows'      => sanitize_textarea_field( $item['rows'] ?? '' ),
				'note'      => sanitize_text_field( $item['note'] ?? '' ),
				'highlight' => ! empty( $item['highlight'] ),
				'photo'     => esc_url_raw( $item['photo'] ?? '' ),
			];
		}
		$data['wahana'] = $clean;
	} elseif ( $tab === 'edukasi' ) {
		$items = wp_unslash( $_POST['edukasi'] ?? [] );
		$clean = [];
		foreach ( $items as $item ) {
			if ( empty( $item['title'] ) ) {
				continue;
			}
			$cat = in_array( $item['cat'] ?? '', [ 'hewan', 'kreatif', 'eksperimen' ], true ) ? $item['cat'] : 'hewan';
			$clean[] = [
				'id'    => sanitize_title( $item['id'] ?? $item['title'] ),
				'num'   => sanitize_text_field( $item['num'] ?? '' ),
				'cat'   => $cat,
				'badge' => sanitize_text_field( $item['badge'] ?? '' ),
				'title' => sanitize_text_field( $item['title'] ?? '' ),
				'desc'  => sanitize_textarea_field( $item['desc'] ?? '' ),
				'note'  => sanitize_text_field( $item['note'] ?? '' ),
				'price' => sanitize_text_field( $item['price'] ?? '' ),
				'unit'  => sanitize_text_field( $item['unit'] ?? '/orang' ),
				'photo' => esc_url_raw( $item['photo'] ?? '' ),
			];
		}
		$data['edukasi'] = $clean;
	}

	update_option( 'nmg_site_data', $data, true );
	add_settings_error( 'nmg_messages', 'nmg_saved', 'Perubahan berhasil disimpan!', 'updated' );
}

function nmg_render_admin_page() {
	$tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general';
	$valid_tabs = [ 'general', 'arc', 'units', 'wahana', 'edukasi' ];
	if ( ! in_array( $tab, $valid_tabs, true ) ) {
		$tab = 'general';
	}

	if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
		nmg_handle_admin_save( $tab );
	}

	$data = nmg_get_site_data();
	settings_errors( 'nmg_messages' );
	?>
	<style>
		.nmg-admin-wrap { max-width: 1080px; }
		.nmg-admin-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin: 12px 0 16px; }
		.nmg-admin-card { background: #fff; border: 1px solid #ccd0d4; border-radius: 8px; margin-bottom: 14px; overflow: hidden; }
		.nmg-admin-card-head { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; background: #f6f7f7; border-bottom: 1px solid #e2e4e7; cursor: pointer; }
		.nmg-admin-card.is-collapsed .nmg-admin-card-body { display: none; }
		.nmg-admin-card.is-collapsed .nmg-admin-card-head { border-bottom: none; }
		.nmg-admin-card-body { padding: 16px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
		.nmg-field-full { grid-column: 1 / -1; }
		.nmg-admin-field label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 13px; }
		.nmg-admin-field input[type="text"],
		.nmg-admin-field input[type="url"],
		.nmg-admin-field select,
		.nmg-admin-field textarea { width: 100%; }
		.nmg-media-field label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 13px; }
		.nmg-photo-preview img { max-width: 240px; max-height: 140px; object-fit: cover; border-radius: 6px; border: 1px solid #dcdcde; display: block; margin-bottom: 8px; }
		.nmg-media-btns { display: flex; gap: 8px; }
		.nmg-card-actions { display: flex; gap: 8px; align-items: center; }
		.nmg-delete-item { color: #b32d2e !important; border-color: #b32d2e !important; }
		.nmg-menu-notice { background: #fff; border-left: 4px solid #526531; padding: 12px 16px; margin: 14px 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
		@media (max-width: 782px) { .nmg-admin-card-body { grid-template-columns: 1fr; } }
	</style>

	<div class="wrap nmg-admin-wrap">
		<h1>Kelola Website Naureen Mini Garden</h1>
		<p>Update atau hapus foto, menu katalog Gazebo/Cottage, Wahana, Paket Edukasi, serta informasi kontak langsung dari sini.</p>

		<div class="nmg-menu-notice">
			<span><strong>Menu Navigasi Header:</strong> Atur tautan menu atas website melalui menu WordPress bawaan.</span>
			<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary">Kelola Menu Navigasi →</a>
		</div>

		<nav class="nav-tab-wrapper">
			<a href="?page=nmg-manager&tab=general" class="nav-tab <?php echo $tab === 'general' ? 'nav-tab-active' : ''; ?>">Pengaturan, Hero &amp; Tentang</a>
			<a href="?page=nmg-manager&tab=arc" class="nav-tab <?php echo $tab === 'arc' ? 'nav-tab-active' : ''; ?>">Kartu Hero Arc (<?php echo count( $data['arc_cards'] ); ?>)</a>
			<a href="?page=nmg-manager&tab=units" class="nav-tab <?php echo $tab === 'units' ? 'nav-tab-active' : ''; ?>">Gazebo, Cottage &amp; Spot (<?php echo count( $data['units'] ); ?>)</a>
			<a href="?page=nmg-manager&tab=wahana" class="nav-tab <?php echo $tab === 'wahana' ? 'nav-tab-active' : ''; ?>">Wahana &amp; Terapi (<?php echo count( $data['wahana'] ); ?>)</a>
			<a href="?page=nmg-manager&tab=edukasi" class="nav-tab <?php echo $tab === 'edukasi' ? 'nav-tab-active' : ''; ?>">Paket Edukasi (<?php echo count( $data['edukasi'] ); ?>)</a>
		</nav>

		<form method="post" action="?page=nmg-manager&tab=<?php echo esc_attr( $tab ); ?>">
			<?php wp_nonce_field( 'nmg_save_action', 'nmg_nonce' ); ?>

			<?php if ( $tab === 'general' ) :
				$g = $data['general'];
				$h = $data['hero'];
				$a = $data['about'];
			?>
				<div class="nmg-admin-card">
					<div class="nmg-admin-card-head"><strong>1. Hero Utama &amp; Foto Latar</strong></div>
					<div class="nmg-admin-card-body">
						<div class="nmg-admin-field"><label>Judul Baris 1</label><input type="text" name="hero[title_line_1]" value="<?php echo esc_attr( $h['title_line_1'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Judul Baris 2 (Miring)</label><input type="text" name="hero[title_line_2]" value="<?php echo esc_attr( $h['title_line_2'] ); ?>"></div>
						<div class="nmg-admin-field nmg-field-full"><label>Deskripsi Hero</label><textarea name="hero[lead]" rows="2"><?php echo esc_textarea( $h['lead'] ); ?></textarea></div>
						<div class="nmg-admin-field"><label>Tombol Utama</label><input type="text" name="hero[cta_primary]" value="<?php echo esc_attr( $h['cta_primary'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Tombol Sekunder</label><input type="text" name="hero[cta_secondary]" value="<?php echo esc_attr( $h['cta_secondary'] ); ?>"></div>
						<div class="nmg-field-full"><?php nmg_media_field( 'hero[bg_photo]', $h['bg_photo'], 'Foto Latar Hero' ); ?></div>
					</div>
				</div>

				<div class="nmg-admin-card">
					<div class="nmg-admin-card-head"><strong>2. Bagian Tentang Kami &amp; Foto Bento</strong></div>
					<div class="nmg-admin-card-body">
						<div class="nmg-admin-field"><label>Kicker</label><input type="text" name="about[kicker]" value="<?php echo esc_attr( $a['kicker'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Judul Tentang</label><input type="text" name="about[title]" value="<?php echo esc_attr( $a['title'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Harga Tiket (Bento)</label><input type="text" name="about[ticket_price]" value="<?php echo esc_attr( $a['ticket_price'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Deskripsi Tiket (Bento)</label><input type="text" name="about[ticket_desc]" value="<?php echo esc_attr( $a['ticket_desc'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Label Berdiri</label><input type="text" name="about[since_label]" value="<?php echo esc_attr( $a['since_label'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Tahun Resmi Buka</label><input type="text" name="about[since_year]" value="<?php echo esc_attr( $a['since_year'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Subjudul Tahun</label><input type="text" name="about[since_sub]" value="<?php echo esc_attr( $a['since_sub'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Jumlah Pilihan Tempat</label><input type="text" name="about[place_count]" value="<?php echo esc_attr( $a['place_count'] ); ?>"></div>
						<div class="nmg-admin-field nmg-field-full"><label>Deskripsi Pilihan Tempat</label><input type="text" name="about[place_desc]" value="<?php echo esc_attr( $a['place_desc'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Jumlah Paket Edukasi</label><input type="text" name="about[edu_count]" value="<?php echo esc_attr( $a['edu_count'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Label Paket Edukasi</label><input type="text" name="about[edu_label]" value="<?php echo esc_attr( $a['edu_label'] ); ?>"></div>
						<div class="nmg-admin-field nmg-field-full"><label>Kutipan Cerita</label><textarea name="about[quote]" rows="2"><?php echo esc_textarea( $a['quote'] ); ?></textarea></div>
						<div class="nmg-field-full"><?php nmg_media_field( 'about[photo]', $a['photo'], 'Foto Kartu Utama Tentang Kami' ); ?></div>
					</div>
				</div>

				<div class="nmg-admin-card">
					<div class="nmg-admin-card-head"><strong>3. Informasi Umum, Jam Buka, Kontak &amp; Marquee</strong></div>
					<div class="nmg-admin-card-body">
						<div class="nmg-admin-field"><label>Nama Brand Header</label><input type="text" name="general[brand_name]" value="<?php echo esc_attr( $g['brand_name'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Nama Brand Footer</label><input type="text" name="general[footer_brand]" value="<?php echo esc_attr( $g['footer_brand'] ); ?>"></div>
						<div class="nmg-admin-field nmg-field-full"><label>Deskripsi Footer</label><input type="text" name="general[footer_desc]" value="<?php echo esc_attr( $g['footer_desc'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Harga Tiket Topbar</label><input type="text" name="general[ticket_price]" value="<?php echo esc_attr( $g['ticket_price'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Catatan Gratis Topbar</label><input type="text" name="general[ticket_note]" value="<?php echo esc_attr( $g['ticket_note'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Teks Jam Buka Default</label><input type="text" name="general[open_hours_text]" value="<?php echo esc_attr( $g['open_hours_text'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Sesi Pagi</label><input type="text" name="general[session_morning]" value="<?php echo esc_attr( $g['session_morning'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Sesi Siang</label><input type="text" name="general[session_afternoon]" value="<?php echo esc_attr( $g['session_afternoon'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Nomor WhatsApp (Format 628...)</label><input type="text" name="general[whatsapp_number]" value="<?php echo esc_attr( $g['whatsapp_number'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Tampilan Nomor WhatsApp</label><input type="text" name="general[whatsapp_display]" value="<?php echo esc_attr( $g['whatsapp_display'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Link Google Maps</label><input type="text" name="general[maps_url]" value="<?php echo esc_attr( $g['maps_url'] ); ?>"></div>
						<div class="nmg-admin-field"><label>URL Instagram 1</label><input type="text" name="general[ig_1]" value="<?php echo esc_attr( $g['ig_1'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Label Instagram 1</label><input type="text" name="general[ig_1_label]" value="<?php echo esc_attr( $g['ig_1_label'] ); ?>"></div>
						<div class="nmg-admin-field"><label>URL Instagram 2</label><input type="text" name="general[ig_2]" value="<?php echo esc_attr( $g['ig_2'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Label Instagram 2</label><input type="text" name="general[ig_2_label]" value="<?php echo esc_attr( $g['ig_2_label'] ); ?>"></div>
						<div class="nmg-admin-field"><label>URL TikTok</label><input type="text" name="general[tiktok_url]" value="<?php echo esc_attr( $g['tiktok_url'] ); ?>"></div>
						<div class="nmg-admin-field"><label>Label TikTok</label><input type="text" name="general[tiktok_label]" value="<?php echo esc_attr( $g['tiktok_label'] ); ?>"></div>
						<div class="nmg-admin-field nmg-field-full"><label>Teks Marquee (1 baris = 1 item)</label><textarea name="general[marquee_items]" rows="4"><?php echo esc_textarea( $g['marquee_items'] ); ?></textarea></div>
					</div>
				</div>

			<?php elseif ( $tab === 'arc' ) : ?>
				<div class="nmg-admin-bar">
					<p style="margin:0;">Kelola kartu sorotan melengkung di bagian Hero. Anda bisa tambah, ubah foto/teks, atau hapus kartu.</p>
					<button type="button" class="button button-secondary nmg-add-item" data-target="nmg-arc-list" data-template="tpl-arc">+ Tambah Kartu Arc</button>
				</div>
				<div id="nmg-arc-list">
					<?php foreach ( $data['arc_cards'] as $i => $c ) : ?>
						<?php nmg_render_arc_card_admin( $i, $c, true ); ?>
					<?php endforeach; ?>
				</div>
				<template id="tpl-arc"><?php nmg_render_arc_card_admin( '__IDX__', [ 'kicker' => 'Sorotan', 'title' => 'Item Baru', 'desc' => '', 'photo' => '', 'is_dark' => false ], false ); ?></template>

			<?php elseif ( $tab === 'units' ) : ?>
				<div class="nmg-admin-bar">
					<p style="margin:0;">Kelola semua Gazebo, Cottage, dan Spot Foto. Klik judul untuk edit, atau klik <strong>Hapus</strong> untuk menghapus.</p>
					<button type="button" class="button button-secondary nmg-add-item" data-target="nmg-units-list" data-template="tpl-unit">+ Tambah Gazebo / Cottage / Spot</button>
				</div>
				<div id="nmg-units-list">
					<?php foreach ( $data['units'] as $i => $u ) : ?>
						<?php nmg_render_unit_card_admin( $i, $u, true ); ?>
					<?php endforeach; ?>
				</div>
				<template id="tpl-unit"><?php nmg_render_unit_card_admin( '__IDX__', [ 'id' => '', 'num' => '13', 'cat' => 'gazebo', 'badge' => 'Gazebo', 'name' => 'Gazebo Baru', 'meta' => '10 orang', 'facilities' => 'Listrik, Kipas Angin', 'price' => 'Rp 150.000', 'unit' => '/sesi', 'photo' => '', 'featured' => false, 'reserve' => true ], false ); ?></template>

			<?php elseif ( $tab === 'wahana' ) : ?>
				<div class="nmg-admin-bar">
					<p style="margin:0;">Kelola semua Wahana &amp; Terapi Ikan beserta tabel harga dan fotonya.</p>
					<button type="button" class="button button-secondary nmg-add-item" data-target="nmg-wahana-list" data-template="tpl-wahana">+ Tambah Wahana</button>
				</div>
				<div id="nmg-wahana-list">
					<?php foreach ( $data['wahana'] as $i => $w ) : ?>
						<?php nmg_render_wahana_card_admin( $i, $w, true ); ?>
					<?php endforeach; ?>
				</div>
				<template id="tpl-wahana"><?php nmg_render_wahana_card_admin( '__IDX__', [ 'id' => '', 'tag' => 'WAHANA', 'title' => 'Wahana Baru', 'desc' => '', 'col_left' => 'Paket', 'col_right' => 'Harga', 'rows' => "Reguler | Rp 20.000", 'note' => '', 'highlight' => false, 'photo' => '' ], false ); ?></template>

			<?php elseif ( $tab === 'edukasi' ) : ?>
				<div class="nmg-admin-bar">
					<p style="margin:0;">Kelola semua Paket Edukasi Sekolah &amp; Keluarga beserta foto dan harganya.</p>
					<button type="button" class="button button-secondary nmg-add-item" data-target="nmg-edu-list" data-template="tpl-edu">+ Tambah Paket Edukasi</button>
				</div>
				<div id="nmg-edu-list">
					<?php foreach ( $data['edukasi'] as $i => $e ) : ?>
						<?php nmg_render_edu_card_admin( $i, $e, true ); ?>
					<?php endforeach; ?>
				</div>
				<template id="tpl-edu"><?php nmg_render_edu_card_admin( '__IDX__', [ 'id' => '', 'num' => '11', 'cat' => 'hewan', 'badge' => 'Hewan', 'title' => 'Paket Edukasi Baru', 'desc' => '', 'note' => '', 'price' => 'Rp 20.000', 'unit' => '/orang', 'photo' => '' ], false ); ?></template>
			<?php endif; ?>

			<div class="nmg-admin-bar" style="margin-top: 20px;">
				<button type="submit" class="button button-primary button-large">Simpan Perubahan</button>
				<button type="submit" name="nmg_reset_defaults" value="1" class="button button-link-delete" onclick="return confirm('Pulihkan semua data dan foto ke bawaan awal tema?');">Pulihkan Data Awal</button>
			</div>
		</form>
	</div>
	<?php
}

function nmg_render_arc_card_admin( $i, $c, $collapsed = true ) {
	?>
	<div class="nmg-admin-card <?php echo $collapsed ? 'is-collapsed' : ''; ?>">
		<div class="nmg-admin-card-head">
			<strong><?php echo esc_html( $c['title'] ?: 'Kartu Arc' ); ?> <small style="color:#666;">(<?php echo esc_html( $c['kicker'] ); ?>)</small></strong>
			<div class="nmg-card-actions">
				<button type="button" class="button button-small nmg-item-toggle">Edit</button>
				<button type="button" class="button button-small nmg-delete-item">Hapus</button>
			</div>
		</div>
		<div class="nmg-admin-card-body">
			<div class="nmg-admin-field"><label>Kicker</label><input type="text" name="arc_cards[<?php echo esc_attr( $i ); ?>][kicker]" value="<?php echo esc_attr( $c['kicker'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Judul Utama</label><input type="text" name="arc_cards[<?php echo esc_attr( $i ); ?>][title]" value="<?php echo esc_attr( $c['title'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Deskripsi Singkat</label><input type="text" name="arc_cards[<?php echo esc_attr( $i ); ?>][desc]" value="<?php echo esc_attr( $c['desc'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Gaya Kartu Gelap</label><label style="font-weight:400;"><input type="checkbox" name="arc_cards[<?php echo esc_attr( $i ); ?>][is_dark]" value="1" <?php checked( ! empty( $c['is_dark'] ) ); ?>> Gunakan background gelap</label></div>
			<div class="nmg-field-full"><?php nmg_media_field( "arc_cards[$i][photo]", $c['photo'] ?? '', 'Foto Kartu (Opsional)' ); ?></div>
		</div>
	</div>
	<?php
}

function nmg_render_unit_card_admin( $i, $u, $collapsed = true ) {
	?>
	<div class="nmg-admin-card <?php echo $collapsed ? 'is-collapsed' : ''; ?>">
		<div class="nmg-admin-card-head">
			<strong>#<?php echo esc_html( $u['num'] ); ?> <?php echo esc_html( $u['name'] ); ?> <small style="color:#666;">(<?php echo esc_html( ucfirst( $u['cat'] ) ); ?> · <?php echo esc_html( $u['price'] ); ?>)</small></strong>
			<div class="nmg-card-actions">
				<button type="button" class="button button-small nmg-item-toggle">Edit</button>
				<button type="button" class="button button-small nmg-delete-item">Hapus</button>
			</div>
		</div>
		<div class="nmg-admin-card-body">
			<input type="hidden" name="units[<?php echo esc_attr( $i ); ?>][id]" value="<?php echo esc_attr( $u['id'] ?? '' ); ?>">
			<div class="nmg-admin-field"><label>Nama Unit</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][name]" value="<?php echo esc_attr( $u['name'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Nomor Urut</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][num]" value="<?php echo esc_attr( $u['num'] ); ?>"></div>
			<div class="nmg-admin-field">
				<label>Kategori Filter</label>
				<select name="units[<?php echo esc_attr( $i ); ?>][cat]">
					<option value="gazebo" <?php selected( $u['cat'], 'gazebo' ); ?>>Gazebo</option>
					<option value="cottage" <?php selected( $u['cat'], 'cottage' ); ?>>Cottage</option>
					<option value="spot" <?php selected( $u['cat'], 'spot' ); ?>>Spot Foto</option>
				</select>
			</div>
			<div class="nmg-admin-field"><label>Label Badge</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][badge]" value="<?php echo esc_attr( $u['badge'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Kapasitas / Info Singkat</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][meta]" value="<?php echo esc_attr( $u['meta'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Fasilitas (pisahkan dengan koma)</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][facilities]" value="<?php echo esc_attr( $u['facilities'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Harga</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][price]" value="<?php echo esc_attr( $u['price'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Satuan Harga</label><input type="text" name="units[<?php echo esc_attr( $i ); ?>][unit]" value="<?php echo esc_attr( $u['unit'] ); ?>"></div>
			<div class="nmg-admin-field">
				<label>Opsi Tampilan</label>
				<label style="font-weight:400; display:inline-block; margin-right:12px;"><input type="checkbox" name="units[<?php echo esc_attr( $i ); ?>][featured]" value="1" <?php checked( ! empty( $u['featured'] ) ); ?>> Highlight Unggulan</label>
				<label style="font-weight:400; display:inline-block;"><input type="checkbox" name="units[<?php echo esc_attr( $i ); ?>][reserve]" value="1" <?php checked( ! empty( $u['reserve'] ) ); ?>> Buka Modal Reservasi</label>
			</div>
			<div class="nmg-field-full"><?php nmg_media_field( "units[$i][photo]", $u['photo'] ?? '', 'Foto Unit' ); ?></div>
		</div>
	</div>
	<?php
}

function nmg_render_wahana_card_admin( $i, $w, $collapsed = true ) {
	?>
	<div class="nmg-admin-card <?php echo $collapsed ? 'is-collapsed' : ''; ?>">
		<div class="nmg-admin-card-head">
			<strong><?php echo esc_html( $w['title'] ); ?> <small style="color:#666;">(<?php echo esc_html( $w['tag'] ); ?>)</small></strong>
			<div class="nmg-card-actions">
				<button type="button" class="button button-small nmg-item-toggle">Edit</button>
				<button type="button" class="button button-small nmg-delete-item">Hapus</button>
			</div>
		</div>
		<div class="nmg-admin-card-body">
			<input type="hidden" name="wahana[<?php echo esc_attr( $i ); ?>][id]" value="<?php echo esc_attr( $w['id'] ?? '' ); ?>">
			<div class="nmg-admin-field"><label>Nama Wahana</label><input type="text" name="wahana[<?php echo esc_attr( $i ); ?>][title]" value="<?php echo esc_attr( $w['title'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Tag Kategori</label><input type="text" name="wahana[<?php echo esc_attr( $i ); ?>][tag]" value="<?php echo esc_attr( $w['tag'] ); ?>"></div>
			<div class="nmg-admin-field nmg-field-full"><label>Deskripsi</label><textarea name="wahana[<?php echo esc_attr( $i ); ?>][desc]" rows="2"><?php echo esc_textarea( $w['desc'] ); ?></textarea></div>
			<div class="nmg-admin-field"><label>Judul Kolom Kiri Tabel</label><input type="text" name="wahana[<?php echo esc_attr( $i ); ?>][col_left]" value="<?php echo esc_attr( $w['col_left'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Judul Kolom Kanan Tabel</label><input type="text" name="wahana[<?php echo esc_attr( $i ); ?>][col_right]" value="<?php echo esc_attr( $w['col_right'] ); ?>"></div>
			<div class="nmg-admin-field nmg-field-full"><label>Daftar Harga (format per baris: <code>Item | Harga</code>)</label><textarea name="wahana[<?php echo esc_attr( $i ); ?>][rows]" rows="3"><?php echo esc_textarea( $w['rows'] ); ?></textarea></div>
			<div class="nmg-admin-field"><label>Catatan Tambahan (Opsional)</label><input type="text" name="wahana[<?php echo esc_attr( $i ); ?>][note]" value="<?php echo esc_attr( $w['note'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Highlight Kartu</label><label style="font-weight:400;"><input type="checkbox" name="wahana[<?php echo esc_attr( $i ); ?>][highlight]" value="1" <?php checked( ! empty( $w['highlight'] ) ); ?>> Highlight Hijau (Gratis/Spesial)</label></div>
			<div class="nmg-field-full"><?php nmg_media_field( "wahana[$i][photo]", $w['photo'] ?? '', 'Foto Wahana' ); ?></div>
		</div>
	</div>
	<?php
}

function nmg_render_edu_card_admin( $i, $e, $collapsed = true ) {
	?>
	<div class="nmg-admin-card <?php echo $collapsed ? 'is-collapsed' : ''; ?>">
		<div class="nmg-admin-card-head">
			<strong>#<?php echo esc_html( $e['num'] ); ?> <?php echo esc_html( $e['title'] ); ?> <small style="color:#666;">(<?php echo esc_html( $e['badge'] ); ?> · <?php echo esc_html( $e['price'] ); ?>)</small></strong>
			<div class="nmg-card-actions">
				<button type="button" class="button button-small nmg-item-toggle">Edit</button>
				<button type="button" class="button button-small nmg-delete-item">Hapus</button>
			</div>
		</div>
		<div class="nmg-admin-card-body">
			<input type="hidden" name="edukasi[<?php echo esc_attr( $i ); ?>][id]" value="<?php echo esc_attr( $e['id'] ?? '' ); ?>">
			<div class="nmg-admin-field"><label>Nama Paket</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][title]" value="<?php echo esc_attr( $e['title'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Nomor Urut</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][num]" value="<?php echo esc_attr( $e['num'] ); ?>"></div>
			<div class="nmg-admin-field">
				<label>Kategori Filter</label>
				<select name="edukasi[<?php echo esc_attr( $i ); ?>][cat]">
					<option value="hewan" <?php selected( $e['cat'], 'hewan' ); ?>>Hewan</option>
					<option value="kreatif" <?php selected( $e['cat'], 'kreatif' ); ?>>Membatik &amp; Mewarnai</option>
					<option value="eksperimen" <?php selected( $e['cat'], 'eksperimen' ); ?>>Eksperimen &amp; Sulap</option>
				</select>
			</div>
			<div class="nmg-admin-field"><label>Label Badge</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][badge]" value="<?php echo esc_attr( $e['badge'] ); ?>"></div>
			<div class="nmg-admin-field nmg-field-full"><label>Deskripsi Paket</label><textarea name="edukasi[<?php echo esc_attr( $i ); ?>][desc]" rows="2"><?php echo esc_textarea( $e['desc'] ); ?></textarea></div>
			<div class="nmg-admin-field nmg-field-full"><label>Catatan Sekolah (Opsional)</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][note]" value="<?php echo esc_attr( $e['note'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Harga</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][price]" value="<?php echo esc_attr( $e['price'] ); ?>"></div>
			<div class="nmg-admin-field"><label>Satuan Harga</label><input type="text" name="edukasi[<?php echo esc_attr( $i ); ?>][unit]" value="<?php echo esc_attr( $e['unit'] ); ?>"></div>
			<div class="nmg-field-full"><?php nmg_media_field( "edukasi[$i][photo]", $e['photo'] ?? '', 'Foto Paket Edukasi' ); ?></div>
		</div>
	</div>
	<?php
}
