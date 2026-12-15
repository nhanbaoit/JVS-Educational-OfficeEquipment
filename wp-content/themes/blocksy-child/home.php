<?php
/**
 * Posts Page template (/tin-tuc/).
 *
 * Reads Title, Excerpt, and Gutenberg Page content directly from wp-admin -> Pages -> Tin tuc.
 * Editors can insert or drag [jvs_news_editorial], [jvs_news_hover_zoom], [jvs_news_image_overlay]
 * (or their Block Patterns) inside the Page. Falls back to [jvs_news_editorial] if empty.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$page_id    = get_queried_object_id();
$page_title = $page_id ? trim((string) get_the_title($page_id)) : '';
if ($page_title === '') {
	$page_title = 'Tin tức & Tư vấn';
}
$page_lead = $page_id && has_excerpt($page_id) ? trim((string) get_the_excerpt($page_id)) : '';
if ($page_lead === '') {
	$page_lead = 'Cập nhật xu hướng công nghệ giáo dục, giải pháp phòng họp thông minh và văn phòng số từ JVS.';
}

$raw_content = $page_id ? trim((string) get_post_field('post_content', $page_id)) : '';

$preview_param = isset($_GET['mau']) ? sanitize_key(wp_unslash($_GET['mau'])) : '';
$preview_shortcodes = array(
	'1'             => '[jvs_news_editorial count="7"]',
	'editorial'     => '[jvs_news_editorial count="7"]',
	'2'             => '[jvs_news_hover_zoom count="6"]',
	'hover_zoom'    => '[jvs_news_hover_zoom count="6"]',
	'3'             => '[jvs_news_image_overlay count="6"]',
	'image_overlay' => '[jvs_news_image_overlay count="6"]',
	'4'             => '[jvs_news_card_grid count="6"]',
	'card_grid'     => '[jvs_news_card_grid count="6"]',
	'5'             => '[jvs_news_minimal_cards count="4"]',
	'minimal_cards' => '[jvs_news_minimal_cards count="4"]',
);

get_header();
?>
<div class="jvs-news-page">
	<section class="jvs-news-head">
		<div class="jvs-container">
			<nav class="jvs-news-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page">Tin tức</span>
			</nav>
			<h1 class="jvs-news-h1"><?php echo esc_html($page_title); ?></h1>
			<p class="jvs-news-lead"><?php echo esc_html($page_lead); ?></p>
		</div>
	</section>

	<section class="jvs-news-body" aria-label="Danh sách bài viết tin tức">
		<div class="jvs-container">
			<?php
			if (isset($preview_shortcodes[$preview_param])) {
				echo do_shortcode($preview_shortcodes[$preview_param]);
			} elseif ($raw_content !== '') {
				echo apply_filters('the_content', $raw_content);
			} else {
				echo do_shortcode('[jvs_news_editorial count="7"]');
			}
			?>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);
get_footer();
