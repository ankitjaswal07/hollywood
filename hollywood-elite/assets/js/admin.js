/**
 * Hollywood Elite — admin behaviour.
 *
 * Media-picker for the gallery field and live counts.
 */
(function ($) {
	'use strict';

	$(function () {
		$('.hee-media-button').on('click', function (event) {
			event.preventDefault();

			var button = $(this);
			var target = $('#' + button.data('target'));
			var frame = wp.media({
				title: 'Select gallery images',
				button: { text: 'Use these images' },
				library: { type: 'image' },
				multiple: 'add'
			});

			frame.on('open', function () {
				var frameSelection = frame.state().get('selection');
				var ids = (target.val() || '').split(',').filter(Boolean);
				ids.forEach(function (id) {
					var attachment = wp.media.attachment(id);
					attachment.fetch();
					frameSelection.add(attachment ? [attachment] : []);
				});
			});

			frame.on('select', function () {
				var selection = frame.state().get('selection');
				var ids = [];
				selection.each(function (attachment) {
					ids.push(attachment.id);
				});
				target.val(ids.join(','));
				button.siblings('.hee-media-count').text(ids.length + ' selected');
			});

			frame.open();
		});
	});
})(jQuery);
