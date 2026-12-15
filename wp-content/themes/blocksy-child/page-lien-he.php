<?php
/**
 * JVS contact page.
 *
 * Uses Gutenberg page content if the editor placed [jvs_contact_form] / [jvs_contact_map]
 * (e.g. via the "JVS - Liên hệ" block pattern), otherwise renders the default 2-column layout:
 * Left 1/3: WPForms ("Gửi yêu cầu tư vấn"), Right 2/3: Google Maps + floating contact card.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$page_id    = get_queried_object_id();
$page_title = $page_id ? trim((string) get_the_title($page_id)) : '';
if ($page_title === '') {
	$page_title = 'Liên hệ báo giá và tư vấn';
}
$page_lead = $page_id && has_excerpt($page_id) ? trim((string) get_the_excerpt($page_id)) : '';
if ($page_lead === '') {
	$page_lead = 'Cho JVS biết thiết bị anh chị đang tìm hoặc nhu cầu triển khai dự án.';
}

$raw_content        = $page_id ? (string) get_post_field('post_content', $page_id) : '';
$uses_custom_blocks = (strpos($raw_content, '[jvs_contact_form]') !== false || strpos($raw_content, '[jvs_contact_map]') !== false);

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
			<h1><?php echo esc_html($page_title); ?></h1>
			<p><?php echo esc_html($page_lead); ?></p>
		</div>
	</div>

	<?php if ($uses_custom_blocks) : ?>
		<div class="jvs-container jvs-contact__editor">
			<?php echo apply_filters('the_content', $raw_content); ?>
		</div>
	<?php else : ?>
		<div class="jvs-container jvs-contact__grid">
			<?php echo do_shortcode('[jvs_contact_form]'); ?>
			<?php echo do_shortcode('[jvs_contact_map]'); ?>
		</div>
	<?php endif; ?>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);
get_footer();
