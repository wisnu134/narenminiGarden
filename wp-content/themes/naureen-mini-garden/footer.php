<!-- Quick-Reserve WhatsApp Modal -->
<div class="nmg-modal" id="nmg-reserve-modal" role="dialog" aria-modal="true" aria-labelledby="nmg-modal-title" hidden>
	<div class="nmg-modal-backdrop" data-modal-close></div>
	<div class="nmg-modal-panel" role="document">
		<div class="nmg-modal-head">
			<div>
				<span class="nmg-mono-tag">RESERVASI WHATSAPP</span>
				<h3 id="nmg-modal-title">Pesan <span id="nmg-modal-unit">Unit</span></h3>
			</div>
			<button type="button" class="nmg-modal-close" data-modal-close aria-label="Tutup dialog reservasi">
				<svg viewBox="0 0 20 20" width="20" height="20" fill="none" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
			</button>
		</div>

		<form id="nmg-reserve-form" class="nmg-modal-form">
			<input type="hidden" id="nmg-form-unit" name="unit" value="">
			<input type="hidden" id="nmg-form-price" name="price" value="">

			<div class="nmg-field">
				<label for="nmg-form-name">Nama Pemesan / Sekolah</label>
				<input type="text" id="nmg-form-name" name="name" placeholder="Contoh: Ibu Rina / SDN 012 Samarinda" required>
			</div>

			<div class="nmg-field-row">
				<div class="nmg-field">
					<label for="nmg-form-date">Tanggal Kunjungan</label>
					<input type="date" id="nmg-form-date" name="date" required>
				</div>
				<div class="nmg-field">
					<label for="nmg-form-guests">Perkiraan Tamu</label>
					<input type="number" id="nmg-form-guests" name="guests" min="1" max="200" placeholder="15" required>
				</div>
			</div>

			<div class="nmg-field">
				<span class="nmg-field-label">Pilih Sesi</span>
				<div class="nmg-session-radios">
					<label class="nmg-radio-card">
						<input type="radio" name="session" value="Sesi Pagi (09.00–13.00 WITA)" checked>
						<span>
							<strong>Sesi Pagi</strong>
							<small>09.00 – 13.00 WITA</small>
						</span>
					</label>
					<label class="nmg-radio-card">
						<input type="radio" name="session" value="Sesi Siang (14.00–18.00 WITA)">
						<span>
							<strong>Sesi Siang</strong>
							<small>14.00 – 18.00 WITA</small>
						</span>
					</label>
				</div>
			</div>

			<div class="nmg-modal-actions">
				<button type="submit" class="nmg-btn nmg-btn-primary nmg-btn-full">
					<span>Kirim ke WhatsApp</span>
					<svg viewBox="0 0 16 16" width="15" height="15" fill="none" aria-hidden="true"><path d="M4 12L12 4M12 4H6M12 4v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
