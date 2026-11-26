<?php
/**
 * Theme Settings & Media Management for Go! Space Samarinda
 * Allows admin to edit:
 * - Logo Header & Footer
 * - Hero Dish Image
 * - About Us Image
 * - QR Code Menu Image
 * - Partner Logos (Go! Space, Mentai Go, Auntea, Abadi Nan Jaya)
 * - Footer Contact (Phone/WhatsApp, Address/Maps URL, Instagram Username & URL, TikTok URL)
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. Daftarkan Halaman Pengaturan di WP Admin
function gospace_register_theme_settings_menu() {
    add_menu_page(
        __('Pengaturan Tampilan & Foto', 'gospace'),
        __('Pengaturan Foto & Web', 'gospace'),
        'manage_options',
        'gospace-theme-settings',
        'gospace_render_theme_settings_page',
        'dashicons-format-image',
        6
    );
}
add_action('admin_menu', 'gospace_register_theme_settings_menu');

// 2. Enqueue Media Uploader scripts di Admin
function gospace_admin_enqueue_media($hook) {
    if (strpos($hook, 'gospace-theme-settings') !== false) {
        wp_enqueue_media();
        wp_enqueue_style('gospace-admin-settings-style', false);
    }
}
add_action('admin_enqueue_scripts', 'gospace_admin_enqueue_media');

// Helper function untuk mengambil setting gambar atau fallback default
function gospace_get_img($key, $default_rel_path) {
    $saved = get_option($key);
    if (!empty($saved)) {
        return esc_url($saved);
    }
    return esc_url(get_template_directory_uri() . '/assets/images/' . $default_rel_path);
}

// Helper function untuk opsi kontak & sosial media
function gospace_get_contact($key, $default_value = '') {
    $val = get_option($key);
    if ($val === false || $val === '') {
        return $default_value;
    }
    return $val;
}

// 3. Render Halaman Pengaturan Admin
function gospace_render_theme_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $message = '';
    if (isset($_POST['gospace_settings_nonce']) && wp_verify_nonce($_POST['gospace_settings_nonce'], 'gospace_save_theme_settings')) {
        // Daftar key gambar yang disimpan
        $img_keys = [
            'gospace_img_logo',
            'gospace_img_hero',
            'gospace_img_about',
            'gospace_img_qr',
            'gospace_img_partner_gospace',
            'gospace_img_partner_mentaigo',
            'gospace_img_partner_auntea',
            'gospace_img_partner_abadinanjaya',
        ];

        foreach ($img_keys as $k) {
            if (isset($_POST[$k])) {
                update_option($k, esc_url_raw(trim($_POST[$k])));
            }
        }

        // Daftar key kontak & sosial media
        $contact_keys = [
            'gospace_contact_phone',
            'gospace_contact_address',
            'gospace_contact_maps_url',
            'gospace_contact_ig_handle',
            'gospace_contact_ig_url',
            'gospace_contact_tiktok_url',
            'gospace_contact_wa_number',
        ];

        foreach ($contact_keys as $ck) {
            if (isset($_POST[$ck])) {
                update_option($ck, sanitize_text_field(trim($_POST[$ck])));
            }
        }

        $message = 'Pengaturan dan foto berhasil disimpan!';
    }

    // Ambil nilai tersimpan saat ini
    $img_logo = get_option('gospace_img_logo', '');
    $img_hero = get_option('gospace_img_hero', '');
    $img_about = get_option('gospace_img_about', '');
    $img_qr = get_option('gospace_img_qr', '');
    $img_part_gospace = get_option('gospace_img_partner_gospace', '');
    $img_part_mentaigo = get_option('gospace_img_partner_mentaigo', '');
    $img_part_auntea = get_option('gospace_img_partner_auntea', '');
    $img_part_abadinanjaya = get_option('gospace_img_partner_abadinanjaya', '');

    $contact_phone = gospace_get_contact('gospace_contact_phone', '0812 3456 7890');
    $contact_address = gospace_get_contact('gospace_contact_address', 'Jl. Pelita No. 123, Samarinda');
    $contact_maps_url = gospace_get_contact('gospace_contact_maps_url', 'https://maps.google.com/?q=Go+Space+Samarinda');
    $contact_ig_handle = gospace_get_contact('gospace_contact_ig_handle', '@gospace.samarinda');
    $contact_ig_url = gospace_get_contact('gospace_contact_ig_url', 'https://instagram.com/gospace.samarinda');
    $contact_tiktok_url = gospace_get_contact('gospace_contact_tiktok_url', 'https://tiktok.com/@gospace.samarinda');
    $contact_wa_number = gospace_get_contact('gospace_contact_wa_number', '6281234567890');
    ?>

    <div class="wrap" style="max-width: 1000px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
        <h1 style="font-size:24px; font-weight:700; margin-bottom:15px; display:flex; align-items:center; gap:10px;">
            <span class="dashicons dashicons-format-image" style="font-size:28px; width:28px; height:28px; color:#e11d48;"></span>
            Kelola Foto Website & Link Footer
        </h1>
        <p style="color:#64748b; margin-bottom:20px; font-size:14px;">
            Ganti semua foto di website (Logo, Hero, Tentang Kami, QR Code, dan Logo Mitra) serta atur link Instagram dan Lokasi Google Maps untuk bagian footer.
        </p>

        <?php if (!empty($message)) : ?>
            <div class="notice notice-success is-dismissible" style="border-left-color:#16a34a; padding:12px 16px; font-weight:600;">
                <p style="margin:0;"><?php echo esc_html($message); ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <?php wp_nonce_field('gospace_save_theme_settings', 'gospace_settings_nonce'); ?>

            <!-- KARTU 1: FOTO UTAMA WEBSITE -->
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; margin-bottom:25px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h2 style="font-size:18px; font-weight:700; margin-top:0; border-bottom:1px solid #f1f5f9; padding-bottom:12px; color:#1e293b; display:flex; align-items:center; gap:8px;">
                    <span class="dashicons dashicons-images-alt2" style="color:#e11d48;"></span> 1. Foto Utama Website
                </h2>
                
                <table class="form-table" role="presentation">
                    <!-- Logo Website -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Logo Website (Header & Footer)</label></th>
                        <td>
                            <?php 
                            $curr_logo = gospace_get_img('gospace_img_logo', 'logo.png');
                            ?>
                            <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                                <div style="width:90px; height:90px; border-radius:10px; background:#f8fafc; border:1px solid #cbd5e1; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img id="preview_gospace_img_logo" src="<?php echo $curr_logo; ?>" style="max-width:100%; max-height:100%; object-fit:contain;">
                                </div>
                                <div>
                                    <input type="text" id="gospace_img_logo" name="gospace_img_logo" value="<?php echo esc_attr($img_logo); ?>" style="width:360px; margin-bottom:8px; display:block;" placeholder="Biarkan kosong untuk pakai default tema">
                                    <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_logo" data-preview="preview_gospace_img_logo">Pilih / Unggah Logo</button>
                                    <button type="button" class="button reset-img-btn" data-target="gospace_img_logo" data-preview="preview_gospace_img_logo" data-default="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>">Reset Default</button>
                                </div>
                            </div>
                            <p class="description">Format transparan PNG atau WebP direkomendasikan.</p>
                        </td>
                    </tr>

                    <!-- Foto Hero Banner -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Foto Banner Hero (Halaman Depan)</label></th>
                        <td>
                            <?php 
                            $curr_hero = gospace_get_img('gospace_img_hero', 'hero-dish.png');
                            ?>
                            <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                                <div style="width:140px; height:100px; border-radius:10px; background:#f8fafc; border:1px solid #cbd5e1; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img id="preview_gospace_img_hero" src="<?php echo $curr_hero; ?>" style="max-width:100%; max-height:100%; object-fit:cover;">
                                </div>
                                <div>
                                    <input type="text" id="gospace_img_hero" name="gospace_img_hero" value="<?php echo esc_attr($img_hero); ?>" style="width:360px; margin-bottom:8px; display:block;" placeholder="Biarkan kosong untuk pakai default tema">
                                    <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_hero" data-preview="preview_gospace_img_hero">Pilih / Unggah Foto Hero</button>
                                    <button type="button" class="button reset-img-btn" data-target="gospace_img_hero" data-preview="preview_gospace_img_hero" data-default="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-dish.png'); ?>">Reset Default</button>
                                </div>
                            </div>
                            <p class="description">Foto kompilasi menu / suasana di bagian atas halaman depan.</p>
                        </td>
                    </tr>

                    <!-- Foto Tentang Kami -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Foto Bagian "Tentang Kami"</label></th>
                        <td>
                            <?php 
                            $curr_about = gospace_get_img('gospace_img_about', 'about-cafe.png');
                            ?>
                            <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                                <div style="width:140px; height:100px; border-radius:10px; background:#f8fafc; border:1px solid #cbd5e1; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img id="preview_gospace_img_about" src="<?php echo $curr_about; ?>" style="max-width:100%; max-height:100%; object-fit:cover;">
                                </div>
                                <div>
                                    <input type="text" id="gospace_img_about" name="gospace_img_about" value="<?php echo esc_attr($img_about); ?>" style="width:360px; margin-bottom:8px; display:block;" placeholder="Biarkan kosong untuk pakai default tema">
                                    <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_about" data-preview="preview_gospace_img_about">Pilih / Unggah Foto Kafe</button>
                                    <button type="button" class="button reset-img-btn" data-target="gospace_img_about" data-preview="preview_gospace_img_about" data-default="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-cafe.png'); ?>">Reset Default</button>
                                </div>
                            </div>
                            <p class="description">Foto suasana kafe / ruangan Go! Space Samarinda.</p>
                        </td>
                    </tr>

                    <!-- Foto QR Code Menu -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Foto Barcode / QR Code Menu</label></th>
                        <td>
                            <?php 
                            $curr_qr = gospace_get_img('gospace_img_qr', 'qr-code.png');
                            ?>
                            <div style="display:flex; align-items:center; gap:20px; margin-bottom:10px;">
                                <div style="width:100px; height:100px; border-radius:10px; background:#f8fafc; border:1px solid #cbd5e1; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                                    <img id="preview_gospace_img_qr" src="<?php echo $curr_qr; ?>" style="max-width:100%; max-height:100%; object-fit:contain;">
                                </div>
                                <div>
                                    <input type="text" id="gospace_img_qr" name="gospace_img_qr" value="<?php echo esc_attr($img_qr); ?>" style="width:360px; margin-bottom:8px; display:block;" placeholder="Biarkan kosong untuk pakai default tema">
                                    <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_qr" data-preview="preview_gospace_img_qr">Pilih / Unggah Gambar QR Code</button>
                                    <button type="button" class="button reset-img-btn" data-target="gospace_img_qr" data-preview="preview_gospace_img_qr" data-default="<?php echo esc_url(get_template_directory_uri() . '/assets/images/qr-code.png'); ?>">Reset Default</button>
                                </div>
                            </div>
                            <p class="description">QR Code yang tampil di banner bawah dan modal pop-up menu digital.</p>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- KARTU 2: LOGO 4 MITRA KULINER -->
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; margin-bottom:25px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h2 style="font-size:18px; font-weight:700; margin-top:0; border-bottom:1px solid #f1f5f9; padding-bottom:12px; color:#1e293b; display:flex; align-items:center; gap:8px;">
                    <span class="dashicons dashicons-groups" style="color:#e11d48;"></span> 2. Foto / Logo 4 Mitra Kuliner
                </h2>
                
                <table class="form-table" role="presentation">
                    <!-- Partner 1: Go! Space -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Mitra 1: Go! Space</label></th>
                        <td>
                            <?php $curr_p1 = gospace_get_img('gospace_img_partner_gospace', 'partner-gospace.png'); ?>
                            <div style="display:flex; align-items:center; gap:16px;">
                                <img id="preview_gospace_img_partner_gospace" src="<?php echo $curr_p1; ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover; border:1px solid #cbd5e1;">
                                <input type="text" id="gospace_img_partner_gospace" name="gospace_img_partner_gospace" value="<?php echo esc_attr($img_part_gospace); ?>" style="width:340px;">
                                <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_partner_gospace" data-preview="preview_gospace_img_partner_gospace">Ganti Foto</button>
                            </div>
                        </td>
                    </tr>

                    <!-- Partner 2: Mentai Go -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Mitra 2: Mentai Go</label></th>
                        <td>
                            <?php $curr_p2 = gospace_get_img('gospace_img_partner_mentaigo', 'partner-mentaigo.png'); ?>
                            <div style="display:flex; align-items:center; gap:16px;">
                                <img id="preview_gospace_img_partner_mentaigo" src="<?php echo $curr_p2; ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover; border:1px solid #cbd5e1;">
                                <input type="text" id="gospace_img_partner_mentaigo" name="gospace_img_partner_mentaigo" value="<?php echo esc_attr($img_part_mentaigo); ?>" style="width:340px;">
                                <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_partner_mentaigo" data-preview="preview_gospace_img_partner_mentaigo">Ganti Foto</button>
                            </div>
                        </td>
                    </tr>

                    <!-- Partner 3: AUNTEA -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Mitra 3: AUNTEA</label></th>
                        <td>
                            <?php $curr_p3 = gospace_get_img('gospace_img_partner_auntea', 'partner-auntea.png'); ?>
                            <div style="display:flex; align-items:center; gap:16px;">
                                <img id="preview_gospace_img_partner_auntea" src="<?php echo $curr_p3; ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover; border:1px solid #cbd5e1;">
                                <input type="text" id="gospace_img_partner_auntea" name="gospace_img_partner_auntea" value="<?php echo esc_attr($img_part_auntea); ?>" style="width:340px;">
                                <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_partner_auntea" data-preview="preview_gospace_img_partner_auntea">Ganti Foto</button>
                            </div>
                        </td>
                    </tr>

                    <!-- Partner 4: Abadi Nan Jaya -->
                    <tr>
                        <th scope="row"><label style="font-weight:600;">Mitra 4: Abadi Nan Jaya</label></th>
                        <td>
                            <?php $curr_p4 = gospace_get_img('gospace_img_partner_abadinanjaya', 'partner-abadinanjaya.png'); ?>
                            <div style="display:flex; align-items:center; gap:16px;">
                                <img id="preview_gospace_img_partner_abadinanjaya" src="<?php echo $curr_p4; ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover; border:1px solid #cbd5e1;">
                                <input type="text" id="gospace_img_partner_abadinanjaya" name="gospace_img_partner_abadinanjaya" value="<?php echo esc_attr($img_part_abadinanjaya); ?>" style="width:340px;">
                                <button type="button" class="button button-secondary upload-img-btn" data-target="gospace_img_partner_abadinanjaya" data-preview="preview_gospace_img_partner_abadinanjaya">Ganti Foto</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- KARTU 3: LINK FOOTER (LOKASI, INSTAGRAM, WHATSAPP, DLL) -->
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; margin-bottom:25px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h2 style="font-size:18px; font-weight:700; margin-top:0; border-bottom:1px solid #f1f5f9; padding-bottom:12px; color:#1e293b; display:flex; align-items:center; gap:8px;">
                    <span class="dashicons dashicons-location-alt" style="color:#e11d48;"></span> 3. Link Footer: Lokasi Google Maps & Instagram
                </h2>
                
                <table class="form-table" role="presentation">
                    <!-- Instagram Handle & URL -->
                    <tr>
                        <th scope="row"><label for="gospace_contact_ig_handle" style="font-weight:600;">Instagram (@Akun & Link)</label></th>
                        <td>
                            <div style="display:flex; flex-direction:column; gap:8px;">
                                <input type="text" id="gospace_contact_ig_handle" name="gospace_contact_ig_handle" value="<?php echo esc_attr($contact_ig_handle); ?>" style="width:380px;" placeholder="Teks display, misal: @gospace.samarinda">
                                <input type="url" id="gospace_contact_ig_url" name="gospace_contact_ig_url" value="<?php echo esc_attr($contact_ig_url); ?>" style="width:500px;" placeholder="URL profil Instagram, misal: https://instagram.com/gospace.samarinda">
                            </div>
                            <p class="description">Saat pengunjung mengklik Instagram di footer (baik di list kontak maupun tombol logo Instagram), akan langsung membuka profil IG ini.</p>
                        </td>
                    </tr>

                    <!-- Lokasi Alamat & Google Maps URL -->
                    <tr>
                        <th scope="row"><label for="gospace_contact_address" style="font-weight:600;">Lokasi Kafe (Alamat & Link Maps)</label></th>
                        <td>
                            <div style="display:flex; flex-direction:column; gap:8px;">
                                <input type="text" id="gospace_contact_address" name="gospace_contact_address" value="<?php echo esc_attr($contact_address); ?>" style="width:380px;" placeholder="Teks alamat, misal: Jl. Pelita No. 123, Samarinda">
                                <input type="url" id="gospace_contact_maps_url" name="gospace_contact_maps_url" value="<?php echo esc_attr($contact_maps_url); ?>" style="width:500px;" placeholder="URL Google Maps lokasi kafe">
                            </div>
                            <p class="description">Saat alamat di footer diklik, pengunjung akan langsung diarahkan membuka titik lokasi di Google Maps.</p>
                        </td>
                    </tr>

                    <!-- Telepon & WhatsApp -->
                    <tr>
                        <th scope="row"><label for="gospace_contact_phone" style="font-weight:600;">Nomor Kontak / WhatsApp</label></th>
                        <td>
                            <div style="display:flex; flex-direction:column; gap:8px;">
                                <input type="text" id="gospace_contact_phone" name="gospace_contact_phone" value="<?php echo esc_attr($contact_phone); ?>" style="width:380px;" placeholder="Tampilan teks, misal: 0812 3456 7890">
                                <input type="text" id="gospace_contact_wa_number" name="gospace_contact_wa_number" value="<?php echo esc_attr($contact_wa_number); ?>" style="width:380px;" placeholder="Format internasional WA, misal: 6281234567890">
                            </div>
                            <p class="description">Nomor WhatsApp untuk link tombol chat di bagian footer.</p>
                        </td>
                    </tr>

                    <!-- TikTok URL -->
                    <tr>
                        <th scope="row"><label for="gospace_contact_tiktok_url" style="font-weight:600;">Link Profil TikTok</label></th>
                        <td>
                            <input type="url" id="gospace_contact_tiktok_url" name="gospace_contact_tiktok_url" value="<?php echo esc_attr($contact_tiktok_url); ?>" style="width:500px;" placeholder="https://tiktok.com/@gospace.samarinda">
                        </td>
                    </tr>
                </table>
            </div>

            <!-- TOMBOL SIMPAN -->
            <div style="padding:15px 0;">
                <button type="submit" class="button button-primary button-large" style="background:#e11d48; border-color:#be123c; font-size:16px; padding:6px 28px; height:auto; font-weight:700;">
                    Simpan Semua Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Media Uploader Script -->
    <script>
    jQuery(document).ready(function($) {
        $('.upload-img-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput = $('#' + $(this).data('target'));
            var previewImg = $('#' + $(this).data('preview'));

            var customUploader = wp.media({
                title: 'Pilih atau Unggah Foto',
                button: {
                    text: 'Gunakan Foto Ini'
                },
                multiple: false
            });

            customUploader.on('select', function() {
                var attachment = customUploader.state().get('selection').first().toJSON();
                targetInput.val(attachment.url);
                previewImg.attr('src', attachment.url);
            });

            customUploader.open();
        });

        $('.reset-img-btn').on('click', function(e) {
            e.preventDefault();
            var targetInput = $('#' + $(this).data('target'));
            var previewImg = $('#' + $(this).data('preview'));
            var defaultUrl = $(this).data('default');

            targetInput.val('');
            previewImg.attr('src', defaultUrl);
        });
    });
    </script>
    <?php
}
