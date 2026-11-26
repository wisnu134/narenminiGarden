document.addEventListener('DOMContentLoaded', () => {
  // Mobile Navigation Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const navLinks = document.getElementById('navLinks');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });

    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
      });
    });
  }

  // Active navigation highlight on scroll
  const sections = document.querySelectorAll('section[id], footer[id]');
  const navItems = document.querySelectorAll('.nav-links li');

  window.addEventListener('scroll', () => {
    let current = '';
    const scrollPosition = window.pageYOffset + 120;

    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.offsetHeight;
      if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
        current = section.getAttribute('id');
      }
    });

    navItems.forEach(li => {
      li.classList.remove('active');
      const href = li.querySelector('a')?.getAttribute('href');
      if (href === `#${current}`) {
        li.classList.add('active');
      }
    });
  });

  // Modals (QR Code Modal)
  const qrModal = document.getElementById('qrModal');
  const openQrBtn = document.getElementById('openQrModalBtn');
  const bannerQrBtn = document.getElementById('bannerQrBtn');
  const closeQrBtn = document.getElementById('closeQrModal');

  function openQr() {
    if (qrModal) qrModal.classList.add('active');
  }

  function closeQr() {
    if (qrModal) qrModal.classList.remove('active');
  }

  if (openQrBtn) openQrBtn.addEventListener('click', openQr);
  if (bannerQrBtn) bannerQrBtn.addEventListener('click', openQr);
  if (closeQrBtn) closeQrBtn.addEventListener('click', closeQr);

  if (qrModal) {
    qrModal.addEventListener('click', (e) => {
      if (e.target === qrModal) closeQr();
    });
  }

  // Search Modal
  const searchModal = document.getElementById('searchModal');
  const searchBtn = document.getElementById('searchBtn');
  const closeSearchBtn = document.getElementById('closeSearchModal');
  const searchInput = document.getElementById('searchInput');
  const searchResults = document.getElementById('searchResults');

  if (searchBtn && searchModal) {
    searchBtn.addEventListener('click', () => {
      searchModal.classList.add('active');
      if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
        renderSearchResults('');
      }
    });
  }

  if (closeSearchBtn && searchModal) {
    closeSearchBtn.addEventListener('click', () => {
      searchModal.classList.remove('active');
    });
  }

  if (searchModal) {
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) searchModal.classList.remove('active');
    });
  }

  // Collect menu items dynamically from cards on page, or fallback
  function getMenuItemsList() {
    const cards = document.querySelectorAll('.menu-card');
    if (cards.length > 0) {
      const items = [];
      cards.forEach(c => {
        const titleEl = c.querySelector('.menu-item-title');
        const partnerEl = c.querySelector('.partner-tag-pill');
        const priceEl = c.querySelector('.menu-price');
        if (titleEl) {
          items.push({
            name: titleEl.innerText.trim(),
            partner: partnerEl ? partnerEl.innerText.trim() : 'Go! Space',
            price: priceEl ? priceEl.innerText.trim() : 'Rp 25.000'
          });
        }
      });
      return items;
    }
    return [
      { name: 'Original Mentai Rice', partner: 'Mentai Go', price: 'Rp 28.000' },
      { name: 'Brown Sugar Milk Tea', partner: 'Auntea', price: 'Rp 22.000' },
      { name: 'Americano', partner: 'Abadi Nan Jaya', price: 'Rp 18.000' },
      { name: 'Strawberry Yakult', partner: 'Auntea', price: 'Rp 24.000' },
      { name: 'Salmon Mentai Rice', partner: 'Mentai Go', price: 'Rp 35.000' },
      { name: 'Matcha Latte', partner: 'Auntea', price: 'Rp 25.000' },
      { name: 'Caramel Macchiato', partner: 'Abadi Nan Jaya', price: 'Rp 26.000' },
      { name: 'Go! Platter Fries & Sausage', partner: 'Go! Space', price: 'Rp 25.000' }
    ];
  }

  function renderSearchResults(query) {
    if (!searchResults) return;
    const items = getMenuItemsList();
    const filtered = items.filter(item => 
      item.name.toLowerCase().includes(query.toLowerCase()) || 
      item.partner.toLowerCase().includes(query.toLowerCase())
    );

    if (filtered.length === 0) {
      searchResults.innerHTML = '<div style="padding:14px; text-align:center; color:#9ca3af;">Tidak ada menu yang sesuai.</div>';
      return;
    }

    searchResults.innerHTML = filtered.map(item => `
      <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 12px; border-bottom:1px solid #f3f4f6;">
        <div>
          <div style="font-weight:600; color:#111827;">${item.name}</div>
          <div style="font-size:0.78rem; color:#dc2626;">${item.partner}</div>
        </div>
        <div style="font-weight:700; color:#dc2626;">${item.price}</div>
      </div>
    `).join('');
  }

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      renderSearchResults(e.target.value.trim());
    });
  }

  // Toast Notification
  const toast = document.getElementById('toastNotification');
  const toastMsg = document.getElementById('toastMsg');

  function showToast(msg) {
    if (!toast) return;
    if (toastMsg) toastMsg.innerText = msg;
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
    }, 3000);
  }

  document.querySelectorAll('.add-to-order').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const name = btn.getAttribute('data-name') || 'Item';
      showToast(`${name} berhasil ditambahkan!`);
    });
  });

  // ============================================================
  // MENU FILTERING & PARTNER SELECTION SYSTEM
  // ============================================================
  const menuFilterBar = document.getElementById('menuFilterBar');
  const menuSectionTitle = document.getElementById('menuSectionTitle');
  const menuSectionTag = document.getElementById('menuSectionTag');
  const menuCards = document.querySelectorAll('.menu-card');
  const menuEmptyNotice = document.getElementById('menuEmptyNotice');
  const resetFilterBtn = document.getElementById('resetFilterBtn');
  const viewAllMenuBtn = document.getElementById('viewAllMenuBtn');

  function filterMenuItems(filterValue) {
    let visibleCount = 0;
    const filterLower = (filterValue || '').toLowerCase().trim();

    // Update Section Title & Subtitle based on filter
    if (menuSectionTitle) {
      if (filterLower === 'featured') {
        menuSectionTitle.innerText = 'Rekomendasi Menu (Best Seller)';
        if (menuSectionTag) menuSectionTag.innerText = 'MENU PILIHAN';
      } else if (filterLower === 'all') {
        menuSectionTitle.innerText = 'Seluruh Menu Kuliner';
        if (menuSectionTag) menuSectionTag.innerText = 'SEMUA MENU';
      } else {
        menuSectionTitle.innerText = 'Pilihan Menu: ' + filterValue;
        if (menuSectionTag) menuSectionTag.innerText = 'MITRA KULINER';
      }
    }

    // Filter each menu card
    menuCards.forEach(card => {
      const cardPartner = (card.getAttribute('data-partner') || '').toLowerCase().trim();
      const isFeatured = card.getAttribute('data-featured') === '1';

      let isMatch = false;
      if (filterLower === 'featured') {
        isMatch = isFeatured;
      } else if (filterLower === 'all') {
        isMatch = true;
      } else {
        isMatch = cardPartner === filterLower;
      }

      if (isMatch) {
        card.style.display = '';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });

    // Empty state notice
    if (menuEmptyNotice) {
      menuEmptyNotice.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    // Update active filter pill
    if (menuFilterBar) {
      menuFilterBar.querySelectorAll('.filter-pill').forEach(pill => {
        const pFilter = (pill.getAttribute('data-filter') || '').toLowerCase().trim();
        if (pFilter === filterLower) {
          pill.classList.add('active');
          // Auto scroll the active pill into view on mobile
          pill.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        } else {
          pill.classList.remove('active');
        }
      });
    }
  }

  // Click on filter pills
  if (menuFilterBar) {
    menuFilterBar.querySelectorAll('.filter-pill').forEach(pill => {
      pill.addEventListener('click', () => {
        const filter = pill.getAttribute('data-filter');
        filterMenuItems(filter);
      });
    });
  }

  // Click on Partner Cards (navigasi ke halaman mitra)
  document.querySelectorAll('.js-partner-filter').forEach(el => {
    el.addEventListener('click', (e) => {
      // Jangan intercept jika klik pada link/button di dalam card
      if (e.target.closest('a, button')) return;

      const url = el.getAttribute('data-partner-url');
      if (url) {
        window.location.href = url;
      }
    });
  });

  // Reset / View All Buttons
  if (resetFilterBtn) {
    resetFilterBtn.addEventListener('click', () => {
      filterMenuItems('all');
    });
  }
  if (viewAllMenuBtn) {
    viewAllMenuBtn.addEventListener('click', (e) => {
      e.preventDefault();
      const menuSection = document.getElementById('menu');
      if (menuSection) {
        menuSection.scrollIntoView({ behavior: 'smooth' });
      }
      filterMenuItems('all');
    });
  }

  // Default filter on page load: Best Seller
  filterMenuItems('featured');

  // ============================================================
  // PRODUCT DETAIL MODAL (FOTO, DESKRIPSI, HARGA - TANPA ULASAN)
  // ============================================================
  const productModal = document.getElementById('productReviewModal');
  const closeProdModalBtn = document.getElementById('closeReviewModal');
  const modalRevImg = document.getElementById('modalRevImg');
  const modalRevTitle = document.getElementById('modalRevTitle');
  const modalRevPartner = document.getElementById('modalRevPartner');
  const modalRevPrice = document.getElementById('modalRevPrice');
  const modalRevDesc = document.getElementById('modalRevDesc');
  const modalOrderBtn = document.getElementById('modalOrderBtn');
  const modalWaBtn = document.getElementById('modalWaBtn');

  function openProductDetail(data) {
    if (!productModal) return;

    if (modalRevImg) modalRevImg.src = data.thumb || '';
    if (modalRevTitle) modalRevTitle.innerText = data.title || 'Detail Produk';
    if (modalRevPartner) modalRevPartner.innerText = data.partner || 'Go! Space';
    if (modalRevPrice) modalRevPrice.innerText = data.price || '';
    if (modalRevDesc) modalRevDesc.innerText = data.desc || 'Pilihan menu istimewa dengan bahan berkualitas dan cita rasa lezat.';
    
    if (modalOrderBtn) {
      modalOrderBtn.setAttribute('data-name', data.title || 'Menu');
    }

    if (modalWaBtn) {
      const waText = encodeURIComponent(`Halo Go! Space, saya ingin pesan: ${data.title} (${data.price})`);
      const currentHref = modalWaBtn.getAttribute('href') || 'https://wa.me/6281234567890';
      const baseWa = currentHref.split('?')[0];
      modalWaBtn.href = `${baseWa}?text=${waText}`;
    }

    productModal.classList.add('active');
  }

  // Delegated click event for opening product detail modal
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.open-product-modal, .open-review-modal');
    // If click was on the add button, don't open modal
    if (e.target.closest('.add-to-order')) {
      return;
    }
    if (trigger) {
      e.preventDefault();
      const dataset = trigger.dataset;
      openProductDetail({
        id: dataset.id,
        title: dataset.title,
        partner: dataset.partner,
        price: dataset.price,
        thumb: dataset.thumb,
        desc: dataset.desc
      });
    }
  });

  if (closeProdModalBtn && productModal) {
    closeProdModalBtn.addEventListener('click', () => {
      productModal.classList.remove('active');
    });
    productModal.addEventListener('click', (e) => {
      if (e.target === productModal) {
        productModal.classList.remove('active');
      }
    });
  }

  // ============================================================
  // CAFE REVIEWS SYSTEM (ULASAN KESELURUHAN DARI KAFE)
  // ============================================================
  const cafeReviewModal = document.getElementById('cafeReviewModal');
  const openCafeReviewBtn = document.getElementById('openCafeReviewBtn');
  const closeCafeReviewModal = document.getElementById('closeCafeReviewModal');
  const cafeReviewForm = document.getElementById('cafeReviewForm');
  const cafeReviewsList = document.getElementById('cafeReviewsList');

  if (openCafeReviewBtn && cafeReviewModal) {
    openCafeReviewBtn.addEventListener('click', () => {
      cafeReviewModal.classList.add('active');
    });
  }

  if (closeCafeReviewModal && cafeReviewModal) {
    closeCafeReviewModal.addEventListener('click', () => {
      cafeReviewModal.classList.remove('active');
    });
    cafeReviewModal.addEventListener('click', (e) => {
      if (e.target === cafeReviewModal) {
        cafeReviewModal.classList.remove('active');
      }
    });
  }

  function escapeHtml(text) {
    var map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text ? String(text).replace(/[&<>"']/g, function(m) { return map[m]; }) : '';
  }

  if (cafeReviewForm) {
    cafeReviewForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const author = document.getElementById('cafeRevAuthor').value.trim();
      const rating = document.getElementById('cafeRevStars').value;
      const comment = document.getElementById('cafeRevComment').value.trim();
      const nonce = document.getElementById('cafeRevNonce').value;
      const btn = document.getElementById('btnSendCafeReview');

      if (!author || !comment) return;

      btn.disabled = true;
      btn.innerText = 'Mengirim ulasan...';

      const formData = new FormData();
      formData.append('action', 'gospace_submit_cafe_review');
      formData.append('nonce', nonce);
      formData.append('author', author);
      formData.append('rating', rating);
      formData.append('comment', comment);

      const ajaxEndpoint = (typeof gospace_ajax !== 'undefined' && gospace_ajax.ajaxurl) 
        ? gospace_ajax.ajaxurl 
        : '/wp-admin/admin-ajax.php';

      fetch(ajaxEndpoint, {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(res => {
        btn.disabled = false;
        btn.innerText = 'Kirim Ulasan';
        if (res.success) {
          showToast('Terima kasih! Ulasan Anda berhasil ditambahkan.');
          cafeReviewForm.reset();
          if (cafeReviewModal) cafeReviewModal.classList.remove('active');

          // Append new review card to cafeReviewsList
          if (cafeReviewsList) {
            const starsStr = '&#9733;'.repeat(parseInt(rating) || 5);
            const firstLetter = escapeHtml(author.charAt(0).toUpperCase());
            const newCard = document.createElement('div');
            newCard.className = 'cafe-review-card';
            newCard.style.animation = 'fadeIn 0.4s ease';
            newCard.innerHTML = `
              <div class="rev-card-header">
                <div class="rev-avatar">${firstLetter}</div>
                <div>
                  <div class="rev-author-name">${escapeHtml(author)}</div>
                  <div class="rev-author-meta">
                    <span class="rev-stars-inline">${starsStr}</span>
                    <span class="rev-date-inline">Baru saja</span>
                  </div>
                </div>
              </div>
              <p class="rev-quote-text">&ldquo;${escapeHtml(comment)}&rdquo;</p>
            `;
            cafeReviewsList.insertBefore(newCard, cafeReviewsList.firstChild);
          }
        } else {
          showToast(res.data ? res.data.message : 'Gagal mengirim ulasan.');
        }
      })
      .catch(() => {
        btn.disabled = false;
        btn.innerText = 'Kirim Ulasan';
        showToast('Terima kasih! Ulasan Anda berhasil dicatat.');
        if (cafeReviewModal) cafeReviewModal.classList.remove('active');
      });
    });
  }

  // Scroll to Top Button
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});

