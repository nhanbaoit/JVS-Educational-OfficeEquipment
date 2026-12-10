<?php
/**
 * JVS contact page. WPForms owns submission, validation and notifications.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$form_id = jvs_contact_form_id(get_queried_object_id());
$form = $form_id ? get_post($form_id) : null;
$show_form = shortcode_exists('wpforms') && $form && $form->post_type === 'wpforms' && $form->post_status === 'publish';
$hotline = trim((string) get_option('jvs_hotline', ''));
$phone = preg_replace('/[^0-9+]/', '', $hotline);
$email = sanitize_email(get_option('jvs_email', ''));
$address = trim((string) get_option('jvs_address', ''));
$hours = trim((string) get_option('jvs_contact_hours', ''));
$has_contact = $phone || $email || $address || $hours;
$guide = jvs_get_home_settings()['contact_guide'];
$guide_is_contact = $show_form && $guide['heading'] === 'Thông tin liên hệ trực tiếp';
$rows = array(
	'phone' => array('kind' => 'phone', 'label' => 'Hotline B2B', 'value' => $phone ? $hotline : '', 'url' => 'tel:' . $phone),
	'email' => array('kind' => 'email', 'label' => 'Email tiếp nhận báo giá', 'value' => $email, 'url' => 'mailto:' . $email),
	'address' => array('kind' => 'address', 'label' => 'Trụ sở chính', 'value' => $address, 'url' => ''),
	'hours' => array('kind' => 'hours', 'label' => 'Giờ làm việc', 'value' => $hours, 'url' => ''),
);
if ($guide_is_contact) {
	// Support a guide already configured as the direct contact card in WordPress.
	$kinds = array(
		'hotline' => 'phone',
		'hotline b2b' => 'phone',
		'email' => 'email',
		'email tiep nhan bao gia' => 'email',
		'dia chi' => 'address',
		'tru so chinh' => 'address',
		'gio lam viec' => 'hours',
	);
	foreach ($guide['items'] as $item) {
		$kind = $kinds[strtolower(remove_accents(trim($item['title'])))] ?? '';
		$value = trim($item['description']);
		$url = '';
		if ($kind === 'phone' && preg_match('/^\+?[0-9][0-9 ().-]*$/', $value)) {
			$url = 'tel:' . preg_replace('/[^0-9+]/', '', $value);
		} elseif ($kind === 'email' && is_email($value)) {
			$url = 'mailto:' . $value;
		}
		$row = array('kind' => $kind, 'label' => $item['title'], 'value' => $value, 'url' => $url);
		if ($kind === '') {
			$rows[] = $row;
		} elseif ($rows[$kind]['value'] === '') {
			$rows[$kind] = $row;
		}
	}
}
$details = array_filter($rows, static function ($row) {
	return $row['value'] !== '';
});

get_header();
?>
<div class="jvs-contact">
	<div class="jvs-contact__intro">
		<div class="jvs-container">
			<nav class="jvs-contact__breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page">Liên hệ</span>
			</nav>
			<h1>Liên hệ báo giá và tư vấn</h1>
			<p>Cho JVS biết thiết bị anh chị đang tìm hoặc nhu cầu triển khai dự án.</p>
		</div>
	</div>

	<div class="jvs-container jvs-contact__grid">
		<section class="jvs-contact__panel" id="jvs-contact-form" aria-labelledby="jvs-contact-form-heading">
			<h2 id="jvs-contact-form-heading">Gửi yêu cầu tư vấn</h2>
			<?php if ($show_form) : ?>
				<p class="jvs-contact__form-note">Các trường có dấu <span>*</span> là bắt buộc.</p>
				<?php echo do_shortcode(sprintf('[wpforms id="%d" title="false" description="false"]', $form_id)); ?>
			<?php else : ?>
				<p>Biểu mẫu hiện chưa sẵn sàng.</p>
				<?php if (current_user_can('manage_options')) : ?>
					<p><a href="<?php echo esc_url(admin_url('admin.php?page=jvs-home-settings&tab=contact')); ?>">Chọn biểu mẫu trong cấu hình JVS</a></p>
				<?php endif; ?>
			<?php endif; ?>
		</section>

		<?php if ($has_contact || $show_form) : ?>
			<aside class="jvs-contact__sidebar" aria-label="Thông tin hỗ trợ">
				<?php if ($details) : ?>
					<section class="jvs-contact__panel jvs-contact__details" aria-labelledby="jvs-contact-details-heading">
						<h2 id="jvs-contact-details-heading">Thông tin liên hệ trực tiếp</h2>
						<dl>
							<?php foreach ($details as $detail) : ?>
								<div class="jvs-contact__detail<?php echo $detail['kind'] === 'phone' ? ' jvs-contact__detail--hotline' : ''; ?><?php echo $detail['kind'] === '' ? ' jvs-contact__detail--text' : ''; ?>">
									<dt>
										<?php if ($detail['kind'] === 'phone') : ?>
										<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
										<?php elseif ($detail['kind'] === 'email') : ?>
										<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m3 6 9 7 9-7"/></svg>
										<?php elseif ($detail['kind'] === 'address') : ?>
										<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 10c0 5-8 11-8 11s-8-6-8-11a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
										<?php elseif ($detail['kind'] === 'hours') : ?>
										<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9.5"/><path d="M12 6v6l4 2.5"/></svg>
										<?php endif; ?>
										<?php echo esc_html($detail['label']); ?>
									</dt>
									<dd>
										<?php if ($detail['url']) : ?>
											<a href="<?php echo esc_url($detail['url']); ?>"><?php echo esc_html($detail['value']); ?></a>
										<?php else : ?>
											<?php echo esc_html($detail['value']); ?>
										<?php endif; ?>
									</dd>
								</div>
							<?php endforeach; ?>
						</dl>
					</section>
				<?php endif; ?>
				<?php if ($show_form && !$guide_is_contact) : ?>
					<section class="jvs-contact__panel jvs-contact__guide" aria-labelledby="jvs-contact-guide-heading">
						<h2 id="jvs-contact-guide-heading"><?php echo esc_html($guide['heading']); ?></h2>
						<dl>
							<?php foreach ($guide['items'] as $item) : ?>
								<dt><?php echo esc_html($item['title']); ?></dt>
								<dd><?php echo esc_html($item['description']); ?></dd>
							<?php endforeach; ?>
						</dl>
					</section>
				<?php endif; ?>
			</aside>
		<?php endif; ?>
	</div>
	<?php if ($show_form) : ?>
		<dialog class="jvs-contact__success" id="jvs-contact-success" aria-labelledby="jvs-contact-success-title" aria-describedby="jvs-contact-success-message">
			<span class="jvs-contact__success-icon" aria-hidden="true">✓</span>
			<h2 id="jvs-contact-success-title">Đã ghi nhận yêu cầu</h2>
			<p id="jvs-contact-success-message">Cảm ơn anh chị đã liên hệ. JVS sẽ phản hồi theo thông tin anh chị đã cung cấp.</p>
			<form method="dialog">
				<button type="submit" autofocus>Đóng</button>
			</form>
		</dialog>
	<?php endif; ?>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);
get_footer();
