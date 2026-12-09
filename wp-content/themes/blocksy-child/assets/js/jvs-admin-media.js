jQuery(function ($) {
	$(document).on('click', '.jvs-media-pick', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.jvs-media-field');
		var $input = $wrap.find('.jvs-media-url');
		var $preview = $wrap.find('.jvs-media-preview');

		var frame = wp.media({
			title: 'Chọn hình ảnh',
			button: { text: 'Sử dụng ảnh này' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$input.val(attachment.url).trigger('change');
			$preview.attr('src', attachment.url).show();
		});

		frame.open();
	});

	$(document).on('click', '.jvs-media-clear', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.jvs-media-field');
		$wrap.find('.jvs-media-url').val('').trigger('change');
		$wrap.find('.jvs-media-preview').attr('src', '').hide();
	});
});
