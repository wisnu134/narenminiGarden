jQuery(function ($) {
	'use strict';

	// Media Library Picker
	$(document).on('click', '.nmg-pick-photo', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.nmg-media-field');
		var $input = $wrap.find('.nmg-photo-input');
		var $preview = $wrap.find('.nmg-photo-preview');
		var $removeBtn = $wrap.find('.nmg-remove-photo');

		var frame = wp.media({
			title: 'Pilih atau Upload Foto',
			button: { text: 'Gunakan Foto Ini' },
			multiple: false,
			library: { type: 'image' }
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			var url = attachment.sizes && attachment.sizes.medium_large
				? attachment.sizes.medium_large.url
				: attachment.url;
			$input.val(url);
			$preview.html('<img src="' + url + '" alt="Preview">').show();
			$removeBtn.show();
		});

		frame.open();
	});

	// Remove Photo
	$(document).on('click', '.nmg-remove-photo', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.nmg-media-field');
		$wrap.find('.nmg-photo-input').val('');
		$wrap.find('.nmg-photo-preview').empty().hide();
		$(this).hide();
	});

	// Toggle collapse item card
	// Use the card-head as the toggle target; stop propagation on the Edit button
	// so clicking Edit inside a collapsed card only expands (not collapses again).
	$(document).on('click', '.nmg-admin-card-head', function (e) {
		// Ignore clicks on action buttons inside the head
		if ($(e.target).closest('.nmg-card-actions').length) return;
		$(this).closest('.nmg-admin-card').toggleClass('is-collapsed');
	});

	// Dedicated Edit button — just expand the card, never collapse
	$(document).on('click', '.nmg-item-toggle.button', function (e) {
		e.preventDefault();
		e.stopPropagation();
		var $card = $(this).closest('.nmg-admin-card');
		$card.removeClass('is-collapsed');
		$card.find('input[type="text"]').first().focus();
	});

	// Delete item card
	$(document).on('click', '.nmg-delete-item', function (e) {
		e.preventDefault();
		if (window.confirm('Yakin ingin menghapus item ini? Jangan lupa klik "Simpan Perubahan" setelahnya.')) {
			$(this).closest('.nmg-admin-card').remove();
		}
	});

	// Add new item from <template>
	$(document).on('click', '.nmg-add-item', function (e) {
		e.preventDefault();
		var targetId = $(this).data('target');
		var tplId = $(this).data('template');
		var $list = $('#' + targetId);
		var tpl = document.getElementById(tplId);
		if (!$list.length || !tpl) return;

		var idx = Date.now();
		var html = tpl.innerHTML.replace(/__IDX__/g, idx);
		var $el = $(html);
		$list.prepend($el);
		$el.removeClass('is-collapsed');
		$el.find('input[type="text"]').first().focus();
	});
});
