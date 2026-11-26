(() => {
	'use strict';

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------------------------------------------------------
	 * 1. Live WITA (Asia/Makassar) Open/Closed Status
	 * --------------------------------------------------------- */
	const statusEl = document.getElementById('nmg-live-status');
	if (statusEl) {
		try {
			const now = new Date();
			const witaParts = new Intl.DateTimeFormat('en-US', {
				timeZone: 'Asia/Makassar',
				weekday: 'short',
				hour: 'numeric',
				minute: 'numeric',
				hour12: false,
			}).formatToParts(now);

			const map = Object.fromEntries(witaParts.map((p) => [p.type, p.value]));
			const isMonday = map.weekday === 'Mon';
			const hour = parseInt(map.hour, 10);
			const isOpen = !isMonday && hour >= 9 && hour < 18;
			const textEl = statusEl.querySelector('.nmg-status-text');

			if (textEl) {
				if (isOpen) {
					textEl.textContent = 'Buka Sekarang · Tutup 18.00 WITA';
					statusEl.classList.remove('is-closed');
				} else {
					textEl.textContent = isMonday
						? 'Libur Senin (Buka jika Tanggal Merah)'
						: 'Sedang Tutup · Buka 09.00 WITA';
					statusEl.classList.add('is-closed');
				}
			}
		} catch (_) {
			// Keep default static text if Intl timeZone is unsupported
		}
	}

	/* ---------------------------------------------------------
	 * 2. Mobile Navigation Drawer
	 * --------------------------------------------------------- */
	const toggleBtn = document.getElementById('nmg-toggle');
	const navEl = document.getElementById('nmg-nav');

	if (toggleBtn && navEl) {
		const closeNav = () => {
			navEl.classList.remove('is-open');
			toggleBtn.setAttribute('aria-expanded', 'false');
		};

		toggleBtn.addEventListener('click', () => {
			const isOpen = navEl.classList.toggle('is-open');
			toggleBtn.setAttribute('aria-expanded', String(isOpen));
		});

		navEl.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', closeNav);
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && navEl.classList.contains('is-open')) {
				closeNav();
				toggleBtn.focus();
			}
		});
	}

	/* ---------------------------------------------------------
	 * 3. Category Filters (Gazebo & Edukasi)
	 * --------------------------------------------------------- */
	const setupFilter = (btnSelector, cardSelector, dataAttr, filterKey) => {
		const buttons = document.querySelectorAll(btnSelector);
		const cards = document.querySelectorAll(cardSelector);
		if (!buttons.length || !cards.length) return;

		buttons.forEach((btn) => {
			btn.addEventListener('click', () => {
				buttons.forEach((b) => {
					b.classList.remove('is-active');
					b.setAttribute('aria-pressed', 'false');
				});
				btn.classList.add('is-active');
				btn.setAttribute('aria-pressed', 'true');

				const target = btn.dataset[filterKey];
				cards.forEach((card) => {
					const match = target === 'all' || card.dataset[dataAttr] === target;
					card.classList.toggle('is-hidden', !match);
				});
			});
		});
	};

	setupFilter('.nmg-filter-btn', '.nmg-unit-card', 'cat', 'filter');
	setupFilter('.nmg-edu-filter-btn', '.nmg-edu-card', 'eduCat', 'eduFilter');

	document.querySelectorAll('[data-jump-filter]').forEach((tile) => {
		tile.addEventListener('click', () => {
			const targetBtn = document.querySelector(`.nmg-filter-btn[data-filter="${tile.dataset.jumpFilter}"]`);
			if (targetBtn) targetBtn.click();
		});
	});

	/* ---------------------------------------------------------
	 * 4. Quick-Reserve WhatsApp Modal
	 * --------------------------------------------------------- */
	const modal = document.getElementById('nmg-reserve-modal');
	const modalUnitTitle = document.getElementById('nmg-modal-unit');
	const formUnitInput = document.getElementById('nmg-form-unit');
	const formPriceInput = document.getElementById('nmg-form-price');
	const formDateInput = document.getElementById('nmg-form-date');
	const formNameInput = document.getElementById('nmg-form-name');
	const reserveForm = document.getElementById('nmg-reserve-form');
	let lastFocusedEl = null;

	const openModal = (unit, price) => {
		if (!modal) return;
		lastFocusedEl = document.activeElement;
		if (modalUnitTitle) modalUnitTitle.textContent = unit;
		if (formUnitInput) formUnitInput.value = unit;
		if (formPriceInput) formPriceInput.value = price || '';
		if (formDateInput && !formDateInput.value) {
			formDateInput.value = new Date().toISOString().split('T')[0];
		}
		modal.hidden = false;
		document.body.style.overflow = 'hidden';
		if (formNameInput) formNameInput.focus();
	};

	const closeModal = () => {
		if (!modal || modal.hidden) return;
		modal.hidden = true;
		document.body.style.overflow = '';
		if (lastFocusedEl && typeof lastFocusedEl.focus === 'function') {
			lastFocusedEl.focus();
		}
	};

	if (modal) {
		document.querySelectorAll('[data-reserve-unit]').forEach((trigger) => {
			trigger.addEventListener('click', (e) => {
				e.preventDefault();
				openModal(trigger.dataset.reserveUnit, trigger.dataset.reservePrice);
			});
		});

		modal.querySelectorAll('[data-modal-close]').forEach((el) => {
			el.addEventListener('click', closeModal);
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && !modal.hidden) {
				closeModal();
			}
		});
	}

	if (reserveForm) {
		reserveForm.addEventListener('submit', (e) => {
			e.preventDefault();
			const unit = formUnitInput ? formUnitInput.value : '';
			const price = formPriceInput ? formPriceInput.value : '';
			const name = formNameInput ? formNameInput.value.trim() : '';
			const date = formDateInput ? formDateInput.value : '';
			const guests = document.getElementById('nmg-form-guests')?.value || '';
			const session = reserveForm.querySelector('input[name="session"]:checked')?.value || 'Sesi Pagi';

			const msg = [
				'Halo Naureen Mini Garden, saya ingin melakukan reservasi:',
				`• Unit/Paket: ${unit}${price ? ` (${price})` : ''}`,
				`• Nama/Sekolah: ${name}`,
				`• Tanggal: ${date}`,
				`• Sesi: ${session}`,
				`• Perkiraan Tamu: ${guests} orang`,
			].join('\n');

			const waNumber = document.getElementById('main-content')?.dataset.wa || '6285250345997';
			const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
			window.open(url, '_blank', 'noopener,noreferrer');
			closeModal();
		});
	}

	/* ---------------------------------------------------------
	 * 5. Lightweight Scroll Progress & IntersectionObserver Reveals
	 * --------------------------------------------------------- */
	const scrollBar = document.getElementById('nmg-scroll-bar');
	if (scrollBar) {
		let ticking = false;
		const updateScrollBar = () => {
			const doc = document.documentElement;
			const max = doc.scrollHeight - window.innerHeight;
			const ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
			scrollBar.style.transform = `scaleX(${ratio})`;
			ticking = false;
		};
		window.addEventListener('scroll', () => {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateScrollBar);
			}
		}, { passive: true });
		updateScrollBar();
	}

	const revealEls = document.querySelectorAll('.nmg-reveal, .nmg-stagger-item');
	if (revealEls.length) {
		if (reducedMotion || !('IntersectionObserver' in window)) {
			revealEls.forEach((el) => el.classList.add('is-visible'));
		} else {
			const observer = new IntersectionObserver(
				(entries, obs) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							entry.target.classList.add('is-visible');
							obs.unobserve(entry.target);
						}
					});
				},
				{ threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
			);
			revealEls.forEach((el) => observer.observe(el));
		}
	}
})();
