<?php
/**
 * Footer template for Go! Space Samarinda
 */
?>
<?php
$footer_logo = function_exists('gospace_get_img') ? gospace_get_img('gospace_img_logo', 'logo.png') : get_template_directory_uri() . '/assets/images/logo.png';
$footer_qr   = function_exists('gospace_get_img') ? gospace_get_img('gospace_img_qr', 'qr-code.png') : get_template_directory_uri() . '/assets/images/qr-code.png';

$contact_phone     = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_phone', '0812 3456 7890') : '0812 3456 7890';
$contact_address   = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_address', 'Jl. Pelita No. 123, Samarinda') : 'Jl. Pelita No. 123, Samarinda';
$contact_maps_url  = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_maps_url', 'https://maps.google.com/?q=Go+Space+Samarinda') : 'https://maps.google.com/?q=Go+Space+Samarinda';
$contact_ig_handle = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_ig_handle', '@gospace.samarinda') : '@gospace.samarinda';
$contact_ig_url    = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_ig_url', 'https://instagram.com/gospace.samarinda') : 'https://instagram.com';
$contact_tiktok_url= function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_tiktok_url', 'https://tiktok.com/@gospace.samarinda') : 'https://tiktok.com';
$contact_wa_number = function_exists('gospace_get_contact') ? gospace_get_contact('gospace_contact_wa_number', '6281234567890') : '6281234567890';
?>
<footer class="site-footer" id="kontak">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="brand-logo-footer">
          <div class="logo-badge" style="background:#fff; color:var(--primary-red);">
            <img src="<?php echo esc_url($footer_logo); ?>" alt="Go! Space Logo" style="filter: brightness(0.95);">
          </div>
          <div>
            <div style="font-weight:800; font-size:1.15rem;">Go! Space Samarinda</div>
            <div class="slogan">Good Food, Good Mood</div>
          </div>
        </div>
      </div>

      <div>
        <h4 class="footer-col-title">Kontak Kami</h4>
        <ul class="footer-list">
          <li>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            <a href="https://wa.me/<?php echo esc_attr(preg_replace('/[^0-9]/', '', $contact_wa_number)); ?>" target="_blank" rel="noopener" style="color:inherit; text-decoration:none;">
              <span><?php echo esc_html($contact_phone); ?></span>
            </a>
          </li>
          <li>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <a href="<?php echo esc_url($contact_maps_url); ?>" target="_blank" rel="noopener" style="color:inherit; text-decoration:none;" title="Lihat di Google Maps">
              <span><?php echo esc_html($contact_address); ?></span>
            </a>
          </li>
          <li>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
            <a href="<?php echo esc_url($contact_ig_url); ?>" target="_blank" rel="noopener" style="color:inherit; text-decoration:none;" title="Buka Profil Instagram">
              <span><?php echo esc_html($contact_ig_handle); ?></span>
            </a>
          </li>
        </ul>
      </div>

      <div>
        <h4 class="footer-col-title">Tautan Cepat</h4>
        <ul class="footer-list">
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#tentang-kami">Tentang Kami</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul>
      </div>

      <div>
        <h4 class="footer-col-title">Ikuti Kami</h4>
        <div class="social-links">
          <a href="<?php echo esc_url($contact_ig_url); ?>" target="_blank" rel="noopener" class="social-btn" title="Instagram">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
          </a>
          <a href="<?php echo esc_url($contact_tiktok_url); ?>" target="_blank" rel="noopener" class="social-btn" title="TikTok">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 2.89 3.5 2.77 1.81-.03 3.26-1.47 3.39-3.27.09-1.92.05-3.85.05-5.77V.02h-.44z"/>
            </svg>
          </a>
          <a href="https://wa.me/<?php echo esc_attr(preg_replace('/[^0-9]/', '', $contact_wa_number)); ?>" target="_blank" rel="noopener" class="social-btn" title="WhatsApp">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div>&copy; <?php echo date('Y'); ?> Go! Space Samarinda. All rights reserved.</div>
      <button type="button" class="scroll-top-btn" id="scrollTopBtn" title="Kembali ke atas" aria-label="Kembali ke atas">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
      </button>
    </div>
  </div>
</footer>

<!-- QR Code Modal Popup -->
<div class="modal-overlay" id="qrModal">
  <div class="modal-box">
    <button class="modal-close-btn" id="closeQrModal">&times;</button>
    <div style="margin-bottom:12px;">
      <span class="section-tag" style="font-size:0.75rem;">Digital Menu</span>
      <h3 style="font-size:1.4rem; font-weight:800; color:#111827; margin-top:4px;">Scan QR Code Menu</h3>
      <p style="font-size:0.88rem; color:#6b7280; margin-top:6px;">Arahkan kamera smartphone Anda ke QR code ini untuk melihat menu lengkap dan promo.</p>
    </div>
    <div style="background:#f9fafb; padding:18px; border-radius:16px; display:inline-block; margin:14px auto;">
      <img src="<?php echo esc_url($footer_qr); ?>" alt="QR Code Go! Space Samarinda" style="width:190px; height:190px; object-fit:contain; border-radius:10px;">
    </div>
    <p style="font-weight:700; color:var(--primary-red); font-size:0.92rem; margin-top:8px;"># Pindai & Jelajahi Menu Kami!</p>
  </div>
</div>

<!-- Search Modal -->
<div class="modal-overlay" id="searchModal">
  <div class="modal-box" style="text-align:left;">
    <button class="modal-close-btn" id="closeSearchModal">&times;</button>
    <h3 style="font-size:1.25rem; font-weight:700; margin-bottom:16px;">Cari Menu Favorit</h3>
    <div style="position:relative; margin-bottom:14px;">
      <input type="text" id="searchInput" placeholder="Ketik nama menu, misal: Mentai, Boba, Americano..." style="width:100%; padding:12px 16px; border:1.5px solid #e5e7eb; border-radius:12px; font-family:inherit; font-size:0.95rem; outline:none;">
    </div>
    <div id="searchResults" style="max-height:220px; overflow-y:auto; font-size:0.88rem; color:#4b5563;"></div>
  </div>
</div>

<!-- Modal Detail Produk (Hanya Foto, Deskripsi, Harga - Tanpa Ulasan) -->
<div class="modal-overlay" id="productReviewModal">
  <div class="modal-box modal-product-detail-box">
    <button class="modal-close-btn" id="closeReviewModal">&times;</button>
    
    <div class="prod-modal-layout">
      <div class="prod-modal-img-wrap">
        <img id="modalRevImg" src="" alt="Foto Produk">
      </div>
      <div class="prod-modal-body">
        <span class="partner-tag-pill" id="modalRevPartner">Go! Space</span>
        <h2 id="modalRevTitle" class="prod-modal-title">Nama Menu</h2>
        <div class="prod-modal-price" id="modalRevPrice">Rp 25.000</div>

        <div class="prod-modal-desc-container">
          <h4 class="prod-modal-desc-label">Deskripsi Menu:</h4>
          <p id="modalRevDesc" class="prod-modal-desc-content">Deskripsi lezat produk pilihan Go! Space.</p>
        </div>

        <div class="prod-modal-actions">
          <button type="button" class="btn-modal-add add-to-order" id="modalOrderBtn" data-name="Menu">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>+ Tambah ke Pesanan</span>
          </button>
          <a href="<?php echo esc_url('https://wa.me/' . preg_replace('/[^0-9]/', '', $contact_wa_number)); ?>" target="_blank" rel="noopener" class="btn-modal-wa" id="modalWaBtn">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
            <span>Pesan via WA</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tulis Ulasan Kafe Keseluruhan -->
<div class="modal-overlay" id="cafeReviewModal">
  <div class="modal-box modal-write-cafe-box">
    <button class="modal-close-btn" id="closeCafeReviewModal">&times;</button>
    <div style="margin-bottom: 16px;">
      <span class="section-tag" style="font-size:0.75rem;">Go! Space Samarinda</span>
      <h3 style="font-size:1.3rem; font-weight:800; color:#111827; margin-top:4px;">Tulis Ulasan Kafe</h3>
      <p style="font-size:0.85rem; color:#6b7280; margin-top:4px;">Bagikan kesan dan pengalaman Anda tentang suasana, rasa menu, dan pelayanan kami.</p>
    </div>

    <form id="cafeReviewForm">
      <input type="hidden" id="cafeRevNonce" value="<?php echo esc_attr(wp_create_nonce('gospace_cafe_review_action')); ?>">
      
      <div style="margin-bottom:12px;">
        <label style="display:block; font-size:0.85rem; font-weight:700; color:#374151; margin-bottom:5px;">Nama Lengkap:</label>
        <input type="text" id="cafeRevAuthor" placeholder="Misal: Rian Saputra" class="rev-input" required>
      </div>

      <div style="margin-bottom:12px;">
        <label style="display:block; font-size:0.85rem; font-weight:700; color:#374151; margin-bottom:5px;">Beri Rating:</label>
        <select id="cafeRevStars" class="rev-input" style="font-weight:700; color:#f59e0b;">
          <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; 5.0 - Sangat Puas & Menyenangkan</option>
          <option value="4">&#9733;&#9733;&#9733;&#9733;&#9734; 4.0 - Bagus & Rekomendasi</option>
          <option value="3">&#9733;&#9733;&#9733;&#9734;&#9734; 3.0 - Cukup Baik</option>
        </select>
      </div>

      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:0.85rem; font-weight:700; color:#374151; margin-bottom:5px;">Ulasan / Testimoni:</label>
        <textarea id="cafeRevComment" class="rev-input" rows="3" placeholder="Ceritakan pengalaman Anda nongkrong di Go! Space..." style="resize:none;" required></textarea>
      </div>

      <button type="submit" class="btn-send-review" id="btnSendCafeReview" style="width:100%; padding:12px; font-size:0.95rem; background:var(--primary-red); color:#fff; border-radius:10px; font-weight:700;">Kirim Ulasan</button>
    </form>
  </div>
</div>


<!-- Toast notification -->
<div class="toast" id="toastNotification">
  <svg width="20" height="20" fill="none" stroke="#22c55e" stroke-width="2.5" viewBox="0 0 24 24">
    <polyline points="20 6 9 17 4 12"></polyline>
  </svg>
  <span id="toastMsg">Menu berhasil ditambahkan!</span>
</div>

<?php wp_footer(); ?>
</body>
</html>
