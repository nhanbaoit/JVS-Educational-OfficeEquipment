<?php
/**
 * Custom JVS Two-Row B2B Header for Blocksy Child.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_logo_url = trim((string) get_theme_mod('jvs_header_logo', ''));
if ($jvs_logo_url === '') {
	$jvs_logo_url = content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png');
}

$jvs_quote_text = trim((string) get_theme_mod('jvs_header_quote_text', 'Yêu cầu báo giá'));
if ($jvs_quote_text === '') {
	$jvs_quote_text = 'Yêu cầu báo giá';
}

$jvs_hotline = trim((string) get_theme_mod('jvs_header_hotline', get_option('jvs_hotline', '')));
if ($jvs_hotline === '') {
	$jvs_hotline = '028 3868 0000';
}
$jvs_contact_url = home_url('/lien-he/');
$jvs_cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$jvs_cart_count = 0;
if (function_exists('WC') && WC()->cart) {
	$jvs_raw_cart_count = WC()->cart->get_cart_contents_count();
	if (is_numeric($jvs_raw_cart_count) && is_finite((float) $jvs_raw_cart_count) && (float) $jvs_raw_cart_count >= 0 && (float) $jvs_raw_cart_count < PHP_INT_MAX) {
		$jvs_cart_count = (int) $jvs_raw_cart_count;
	} else {
		$jvs_cart_count = count(WC()->cart->get_cart());
	}
}
$jvs_cart_badge = $jvs_cart_count > 99 ? '99+' : (string) $jvs_cart_count;

$jvs_nav_items = array(
	array('label' => 'Trang chủ', 'url' => home_url('/'), 'slug' => 'home', 'is_home' => true),
	array('label' => 'Giới thiệu', 'url' => home_url('/gioi-thieu/'), 'slug' => 'gioi-thieu', 'is_home' => false),
	array('label' => 'Sản phẩm', 'url' => home_url('/san-pham/'), 'slug' => 'san-pham', 'is_home' => false),
	array('label' => 'Giải pháp', 'url' => home_url('/giai-phap/'), 'slug' => 'giai-phap', 'is_home' => false),
	array('label' => 'Dự án', 'url' => home_url('/du-an/'), 'slug' => 'du-an', 'is_home' => false),
	array('label' => 'Dịch vụ', 'url' => home_url('/dich-vu/'), 'slug' => 'dich-vu', 'is_home' => false),
	array('label' => 'Tin tức', 'url' => home_url('/tin-tuc/'), 'slug' => 'tin-tuc', 'is_home' => false),
	array('label' => 'Liên hệ', 'url' => home_url('/lien-he/'), 'slug' => 'lien-he', 'is_home' => false),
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
					<a class="jvs-header__logo" href="<?php echo esc_url(home_url('/')); ?>"
						aria-label="<?php esc_attr_e('JVS Trang chủ', 'blocksy-child'); ?>">
						<img src="<?php echo esc_url($jvs_logo_url); ?>" alt="JVS - Thiết bị giáo dục &amp; văn phòng"
							width="120" height="36">
					</a>

					<form id="jvs-header-search" class="jvs-header__search" role="search" method="get"
						action="<?php echo esc_url(home_url('/')); ?>">
						<label class="jvs-sr-only" for="jvs-search-field">Tìm kiếm sản phẩm</label>
						<input id="jvs-search-field" class="jvs-header__search-input" type="search" name="s"
							value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Tìm sản phẩm, model...">
						<input type="hidden" name="post_type" value="product">
						<button class="jvs-header__search-btn" type="submit" aria-label="Tìm kiếm">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
							</svg>
						</button>
					</form>

					<div class="jvs-header__actions">
						<a class="jvs-header__hotline"
							href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $jvs_hotline)); ?>">
							<svg class="jvs-header__hotline-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
								aria-hidden="true">
								<path
									d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
								</path>
							</svg>
							<span>
								<span class="jvs-header__hotline-label">Hotline</span>
								<span class="jvs-header__hotline-val"><?php echo esc_html($jvs_hotline); ?></span>
							</span>
						</a>

						<button type="button" class="jvs-header__search-toggle" aria-expanded="false"
							aria-controls="jvs-header-search" aria-label="Tìm kiếm sản phẩm">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
							</svg>
						</button>

						<a class="jvs-header__cart" href="<?php echo esc_url($jvs_cart_url); ?>" aria-label="Giỏ hàng">
							<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="9" cy="21" r="1"></circle>
								<circle cx="20" cy="21" r="1"></circle>
								<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
							</svg>
							<span class="jvs-header__cart-count"><?php echo esc_html($jvs_cart_badge); ?></span>
						</a>

						<a class="jvs-header__quote-btn" href="<?php echo esc_url($jvs_contact_url); ?>">
							<?php echo esc_html($jvs_quote_text); ?>
						</a>

						<button type="button" class="jvs-header__toggle" aria-expanded="false"
							aria-controls="jvs-main-nav" aria-label="Mở menu điều hướng">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
								stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<line x1="3" y1="12" x2="21" y2="12"></line>
								<line x1="3" y1="6" x2="21" y2="6"></line>
								<line x1="3" y1="18" x2="21" y2="18"></line>
							</svg>
						</button>
					</div>
				</div>
			</div>

			<div id="jvs-nav-backdrop" class="jvs-nav-backdrop" aria-hidden="true"></div>
			<nav id="jvs-main-nav" class="jvs-header__nav-bar" aria-label="Menu chính">
				<div class="jvs-nav-drawer-head">
					<span class="jvs-nav-drawer-title">Menu</span>
					<button type="button" class="jvs-nav-drawer-close" aria-label="Đóng menu">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
							stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>
				<div class="jvs-container">
					<ul class="jvs-nav">
						<?php
						$jvs_menu_cats = array();
						if (function_exists('jvs_catalog_get_facets')) {
							$jvs_facets = jvs_catalog_get_facets();
							$jvs_menu_cats = $jvs_facets['categories'] ?? array();
						}
						foreach ($jvs_nav_items as $item):
							$is_active = false;
							if ($item['is_home'] && is_front_page()) {
								$is_active = true;
							} elseif (!$item['is_home']) {
								if ($item['slug'] === 'san-pham' && (is_page('san-pham') || (function_exists('is_woocommerce') && is_woocommerce()))) {
									$is_active = true;
								} elseif ($item['slug'] === 'tin-tuc' && (is_page('tin-tuc') || is_singular('post') || (is_home() && !is_front_page()))) {
									$is_active = true;
								} elseif ($item['slug'] === 'du-an' && (is_page('du-an') || is_singular('jvs_project'))) {
									$is_active = true;
								} elseif (is_page($item['slug'])) {
									$is_active = true;
								}
							}
							$has_dropdown = ($item['slug'] === 'san-pham' && !empty($jvs_menu_cats));
							$item_class = 'jvs-nav__item' . ($has_dropdown ? ' jvs-nav__item--has-dropdown' : '');
							$link_class = 'jvs-nav__link' . ($is_active ? ' jvs-nav__link--active' : '');
							?>
							<li class="<?php echo esc_attr($item_class); ?>">
								<?php if ($has_dropdown): ?>
									<div class="jvs-nav__trigger">
										<a class="<?php echo esc_attr($link_class); ?>"
											href="<?php echo esc_url($item['url']); ?>" <?php echo $is_active ? ' aria-current="page"' : ''; ?>>
											<?php echo esc_html($item['label']); ?>
										</a>
										<button type="button" class="jvs-nav__caret" aria-expanded="false"
											aria-label="Mở danh mục sản phẩm">
											<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
												stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
												aria-hidden="true">
												<polyline points="6 9 12 15 18 9" />
											</svg>
										</button>
									</div>
									<div class="jvs-nav__dropdown" role="region" aria-label="Danh mục sản phẩm">
										<div class="jvs-nav__dropdown-head">
											<span class="jvs-nav__dropdown-label">Danh mục thiết bị</span>
											<a class="jvs-nav__dropdown-all" href="<?php echo esc_url($item['url']); ?>">
												Xem tất cả sản phẩm →
											</a>
										</div>
										<div class="jvs-nav__dropdown-grid">
											<?php foreach ($jvs_menu_cats as $cat_term):
												$cat_url = add_query_arg('jvs_cat', array($cat_term->slug), $item['url']);
												?>
												<a class="jvs-nav__dropdown-link" href="<?php echo esc_url($cat_url); ?>">
													<span><?php echo esc_html($cat_term->name); ?></span>
													<span
														class="jvs-nav__dropdown-count">(<?php echo esc_html((int) $cat_term->jvs_count); ?>)</span>
												</a>
											<?php endforeach; ?>
										</div>
									</div>
								<?php else: ?>
									<a class="<?php echo esc_attr($link_class); ?>" href="<?php echo esc_url($item['url']); ?>"
										<?php echo $is_active ? ' aria-current="page"' : ''; ?>>
										<?php echo esc_html($item['label']); ?>
									</a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="jvs-nav-drawer-cta">
						<a class="jvs-nav-drawer-cta-btn" href="<?php echo esc_url($jvs_contact_url); ?>">
							<?php echo esc_html($jvs_quote_text); ?>
						</a>
					</div>
				</div>
			</nav>
			<script>
				(function () {
					var nav = document.getElementById('jvs-main-nav');
					var toggle = document.querySelector('.jvs-header__toggle');
					var closeBtn = nav ? nav.querySelector('.jvs-nav-drawer-close') : null;
					var backdrop = document.getElementById('jvs-nav-backdrop');
					var searchForm = document.getElementById('jvs-header-search');
					var searchToggle = document.querySelector('.jvs-header__search-toggle');
					var searchInput = document.getElementById('jvs-search-field');

					function setSearchOpen(open) {
						if (!searchForm) return;
						searchForm.classList.toggle('is-open', open);
						if (searchToggle) searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
						if (open && searchInput) {
							setTimeout(function () { searchInput.focus(); }, 40);
						}
					}

					function setDrawerOpen(open) {
						if (!nav) return;
						if (open) setSearchOpen(false);
						nav.classList.toggle('is-open', open);
						if (backdrop) backdrop.classList.toggle('is-open', open);
						if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
						document.body.classList.toggle('jvs-nav-open', open);
					}

					if (searchToggle && searchForm) {
						searchToggle.addEventListener('click', function (e) {
							e.stopPropagation();
							var next = !searchForm.classList.contains('is-open');
							if (next) setDrawerOpen(false);
							setSearchOpen(next);
						});
					}

					if (toggle && nav) {
						toggle.addEventListener('click', function () {
							setDrawerOpen(!nav.classList.contains('is-open'));
						});
					}
					if (closeBtn) {
						closeBtn.addEventListener('click', function () {
							setDrawerOpen(false);
						});
					}
					if (backdrop) {
						backdrop.addEventListener('click', function () {
							setDrawerOpen(false);
						});
					}

					var items = document.querySelectorAll('.jvs-nav__item--has-dropdown');
					items.forEach(function (item) {
						var btn = item.querySelector('.jvs-nav__caret');
						if (!btn) return;
						btn.addEventListener('click', function (e) {
							e.preventDefault();
							e.stopPropagation();
							var open = item.classList.toggle('is-open');
							btn.setAttribute('aria-expanded', open ? 'true' : 'false');
						});
					});
					document.addEventListener('click', function (e) {
						if (searchForm && searchForm.classList.contains('is-open')) {
							if (!searchForm.contains(e.target) && (!searchToggle || !searchToggle.contains(e.target))) {
								setSearchOpen(false);
							}
						}
						items.forEach(function (item) {
							if (!item.contains(e.target)) {
								item.classList.remove('is-open');
								var btn = item.querySelector('.jvs-nav__caret');
								if (btn) btn.setAttribute('aria-expanded', 'false');
							}
						});
					});
					document.addEventListener('keydown', function (e) {
						if (e.key === 'Escape') {
							setSearchOpen(false);
							setDrawerOpen(false);
							items.forEach(function (item) {
								item.classList.remove('is-open');
								var btn = item.querySelector('.jvs-nav__caret');
								if (btn) btn.setAttribute('aria-expanded', 'false');
							});
						}
					});
				})();
			</script>
		</header>
		<div id="jvs-header-spacer" class="jvs-header-spacer" aria-hidden="true"></div>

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