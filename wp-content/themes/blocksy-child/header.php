<?php
/**
 * Custom JVS Two-Row B2B Header for Blocksy Child.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_header = wp_parse_args(get_option('jvs_header_settings', array()), jvs_header_defaults());
$jvs_logo_url = $jvs_header['logo'];

$jvs_hotline     = trim((string) get_option('jvs_hotline', ''));
$jvs_cart_url    = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$jvs_cart_count  = (function_exists('WC') && WC()->cart) ? (int) WC()->cart->get_cart_contents_count() : 0;

$jvs_nav_items = array(
	array('label' => 'Trang chủ',  'url' => home_url('/'),            'slug' => 'home',       'is_home' => true),
	array('label' => 'Giới thiệu', 'url' => home_url('/gioi-thieu/'), 'slug' => 'gioi-thieu', 'is_home' => false),
	array('label' => 'Sản phẩm',   'url' => home_url('/san-pham/'),   'slug' => 'san-pham',   'is_home' => false),
	array('label' => 'Giải pháp',  'url' => home_url('/giai-phap/'),  'slug' => 'giai-phap',  'is_home' => false),
	array('label' => 'Dự án',      'url' => home_url('/du-an/'),      'slug' => 'du-an',      'is_home' => false),
	array('label' => 'Dịch vụ',    'url' => home_url('/dich-vu/'),    'slug' => 'dich-vu',    'is_home' => false),
	array('label' => 'Tin tức',    'url' => home_url('/tin-tuc/'),    'slug' => 'tin-tuc',    'is_home' => false),
	array('label' => 'Liên hệ',    'url' => home_url('/lien-he/'),    'slug' => 'lien-he',    'is_home' => false),
);
?><!doctype html>
<html <?php language_attributes(); ?><?php echo function_exists('blocksy_html_attr') ? blocksy_html_attr() : ''; ?>>
<head>
	<?php do_action('blocksy:head:start'); ?>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, viewport-fit=cover">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
	<?php do_action('blocksy:head:end'); ?>
</head>

<body <?php body_class(); ?> <?php echo function_exists('blocksy_body_attr') ? blocksy_body_attr() : ''; ?>>
<?php
if (function_exists('wp_body_open')) {
	wp_body_open();
}
?>

<div id="main-container">
	<?php do_action('blocksy:header:before'); ?>

	<header class="jvs-header" role="banner">
		<div class="jvs-header__top">
			<div class="jvs-container jvs-header__top-inner">
				<a class="jvs-header__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('JVS Trang chủ', 'blocksy-child'); ?>">
					<img src="<?php echo esc_url($jvs_logo_url); ?>" alt="JVS - Thiết bị giáo dục &amp; văn phòng" width="120" height="36">
				</a>

				<form class="jvs-header__search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
					<label class="jvs-sr-only" for="jvs-search-field">Tìm kiếm sản phẩm</label>
					<input
						id="jvs-search-field"
						class="jvs-header__search-input"
						type="search"
						name="s"
						value="<?php echo esc_attr(get_search_query()); ?>"
						placeholder="<?php echo esc_attr($jvs_header['search']); ?>"
					>
					<input type="hidden" name="post_type" value="product">
					<button class="jvs-header__search-btn" type="submit" aria-label="Tìm kiếm">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"></circle>
							<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
						</svg>
					</button>
				</form>

				<div class="jvs-header__actions">
					<?php if ($jvs_hotline !== '') : ?>
						<a class="jvs-header__hotline" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $jvs_hotline)); ?>">
							<svg class="jvs-header__hotline-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
							</svg>
							<span>
								<span class="jvs-header__hotline-label">Hotline</span>
								<span class="jvs-header__hotline-val"><?php echo esc_html($jvs_hotline); ?></span>
							</span>
						</a>
					<?php endif; ?>

					<a class="jvs-header__quote-btn" href="<?php echo esc_url($jvs_header['quote_url']); ?>">
						<?php echo esc_html($jvs_header['quote']); ?>
					</a>

					<a class="jvs-header__support" href="<?php echo esc_url($jvs_header['support_url']); ?>">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="12" r="10"></circle>
							<path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
							<line x1="12" y1="17" x2="12.01" y2="17"></line>
						</svg>
						<span><?php echo esc_html($jvs_header['support']); ?></span>
					</a>

					<a class="jvs-header__cart" href="<?php echo esc_url($jvs_cart_url); ?>" aria-label="Giỏ hàng">
						<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="9" cy="21" r="1"></circle>
							<circle cx="20" cy="21" r="1"></circle>
							<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
						</svg>
						<span class="jvs-header__cart-count"><?php echo esc_html($jvs_cart_count); ?></span>
					</a>

					<button
						type="button"
						class="jvs-header__toggle"
						aria-expanded="false"
						aria-controls="jvs-main-nav"
						aria-label="Mở menu điều hướng"
						onclick="var nav=document.getElementById('jvs-main-nav');var open=nav.classList.toggle('is-open');this.setAttribute('aria-expanded',open?'true':'false');"
					>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="3" y1="12" x2="21" y2="12"></line>
							<line x1="3" y1="6" x2="21" y2="6"></line>
							<line x1="3" y1="18" x2="21" y2="18"></line>
						</svg>
					</button>
				</div>
			</div>
		</div>

		<nav id="jvs-main-nav" class="jvs-header__nav-bar" aria-label="Menu chính">
			<div class="jvs-container">
				<ul class="jvs-nav">
					<?php foreach ($jvs_nav_items as $item) :
						$is_active = false;
						if ($item['is_home'] && is_front_page()) {
							$is_active = true;
						} elseif (!$item['is_home']) {
							if ($item['slug'] === 'san-pham' && (is_page('san-pham') || (function_exists('is_woocommerce') && is_woocommerce()))) {
								$is_active = true;
							} elseif ($item['slug'] === 'tin-tuc' && (is_page('tin-tuc') || is_singular('post') || is_home() && !is_front_page())) {
								$is_active = true;
							} elseif (is_page($item['slug'])) {
								$is_active = true;
							}
						}
						$link_class = 'jvs-nav__link' . ($is_active ? ' jvs-nav__link--active' : '');
					?>
						<li class="jvs-nav__item">
							<a class="<?php echo esc_attr($link_class); ?>" href="<?php echo esc_url($item['url']); ?>"<?php echo $is_active ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html($item['label']); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</nav>
	</header>

	<?php
	do_action('blocksy:header:after');
	do_action('blocksy:content:before');
	?>

	<main <?php echo function_exists('blocksy_main_attr') ? blocksy_main_attr() : 'id="main" class="site-main"'; ?>>
		<?php
		do_action('blocksy:content:top');
		if (function_exists('blocksy_before_current_template')) {
			blocksy_before_current_template();
		}
		?>
