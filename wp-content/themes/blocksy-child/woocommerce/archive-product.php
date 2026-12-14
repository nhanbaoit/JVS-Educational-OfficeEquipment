<?php
/**
 * JVS B2B Product Catalog Template (/san-pham/, category archives, product search).
 *
 * Overrides WooCommerce archive-product.php inside Blocksy Child theme.
 * Shares JVS header & footer and uses scoped CSS in assets/css/jvs-catalog.css.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header('shop');

global $wp_query;

$facets          = jvs_catalog_get_facets();
$selected_cats   = jvs_catalog_get_param_array('jvs_cat');
$selected_brands = jvs_catalog_get_param_array('jvs_brand');
$selected_stocks = jvs_catalog_get_param_array('jvs_stock');
$has_filters     = !empty($selected_cats) || !empty($selected_brands) || !empty($selected_stocks);

$search_query    = trim((string) get_search_query(false));
$current_orderby = isset($_GET['orderby']) ? sanitize_text_field(wp_unslash($_GET['orderby'])) : get_option('woocommerce_default_catalog_orderby', 'menu_order');
$base_url        = jvs_catalog_base_url();
$clear_url       = jvs_catalog_clear_filters_url();
$shop_url        = (function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0) ? get_permalink(wc_get_page_id('shop')) : home_url('/san-pham/');

$queried_term = is_product_taxonomy() ? get_queried_object() : null;
$is_tax       = ($queried_term instanceof WP_Term);

// Resolve selected category names for dynamic H1 & breadcrumb.
$selected_cat_names = array();
if (!empty($selected_cats) && !empty($facets['categories'])) {
	foreach ($facets['categories'] as $cat_term) {
		if (in_array($cat_term->slug, $selected_cats, true)) {
			$selected_cat_names[] = $cat_term->name;
		}
	}
}

// Page Title & Description.
$page_title = 'Danh mục thiết bị B2B';
$page_desc  = 'Tra cứu nhanh theo danh mục, thương hiệu, model và tình trạng hàng WooCommerce.';

if (!empty($selected_cat_names)) {
	if ($is_tax && !in_array($queried_term->name, $selected_cat_names, true)) {
		array_unshift($selected_cat_names, $queried_term->name);
	}
	$page_title = implode(', ', $selected_cat_names);
} elseif ($is_tax) {
	$page_title = $queried_term->name;
	if (trim((string) $queried_term->description) !== '') {
		$page_desc = wp_strip_all_tags($queried_term->description);
	}
} elseif ($search_query !== '') {
	$page_desc = sprintf('Kết quả tìm kiếm cho từ khóa “%s” theo tên sản phẩm, model/SKU và thương hiệu.', $search_query);
}

// Result count calculation from the main WP_Query.
$total_posts = (int) $wp_query->found_posts;
$paged       = max(1, (int) get_query_var('paged'));
$max_pages   = max(1, (int) $wp_query->max_num_pages);
$per_page    = max(1, (int) $wp_query->get('posts_per_page', 12));
$from_item   = $total_posts > 0 ? (($paged - 1) * $per_page) + 1 : 0;
$to_item     = $total_posts > 0 ? min($total_posts, $paged * $per_page) : 0;
$remaining   = max(0, $total_posts - $to_item);

$sort_options = array(
	'menu_order' => 'Mặc định',
	'date'       => 'Mới nhất',
	'title'      => 'Tên A–Z',
	'price'      => 'Giá từ thấp đến cao',
	'price-desc' => 'Giá từ cao đến thấp',
);

$stock_options = array(
	'instock'     => 'Còn hàng',
	'onbackorder' => 'Đặt trước',
	'outofstock'  => 'Hết hàng',
);

$active_filter_count = count($selected_cats) + count($selected_brands) + count($selected_stocks);
?>
<div class="jvs-catalog">
	<section class="jvs-catalog-head">
		<div class="jvs-container">
			<nav class="jvs-catalog-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span>/</span>
				<?php if ($is_tax || $search_query !== '') : ?>
					<a href="<?php echo esc_url($shop_url); ?>">Sản phẩm</a>
					<span>/</span>
					<span class="jvs-catalog-breadcrumb-current">
						<?php echo $is_tax ? esc_html($queried_term->name) : esc_html('Tìm kiếm: ' . $search_query); ?>
					</span>
				<?php else : ?>
					<span class="jvs-catalog-breadcrumb-current">Sản phẩm</span>
				<?php endif; ?>
			</nav>

			<h1 class="jvs-catalog-title"><?php echo esc_html($page_title); ?></h1>
			<p class="jvs-catalog-lead"><?php echo esc_html($page_desc); ?></p>
		</div>
	</section>

	<section class="jvs-catalog-body">
		<div class="jvs-container">
			<!-- Mobile Controls (above grid on <= 768px) -->
			<div class="jvs-mobile-controls">
				<button
					type="button"
					class="jvs-mobile-filter-btn"
					aria-expanded="false"
					aria-controls="jvs-catalog-sidebar"
					onclick="var sb=document.getElementById('jvs-catalog-sidebar');var open=sb.classList.toggle('is-open');this.setAttribute('aria-expanded',open?'true':'false');"
				>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
					</svg>
					<span>Bộ lọc<?php echo $active_filter_count > 0 ? ' (' . esc_html($active_filter_count) . ')' : ''; ?></span>
				</button>

				<div class="jvs-sort-wrap">
					<label for="jvs-sort-mobile" class="jvs-sort-label">Sắp xếp:</label>
					<select id="jvs-sort-mobile" class="jvs-select" onchange="jvsCatalogApplySort(this.value)">
						<?php foreach ($sort_options as $val => $label) : ?>
							<option value="<?php echo esc_attr($val); ?>" <?php selected($current_orderby, $val); ?>>
								<?php echo esc_html($label); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>

			<div class="jvs-catalog-layout">
				<!-- Left Sidebar Filters (240px) -->
				<aside id="jvs-catalog-sidebar" class="jvs-catalog-sidebar" aria-label="Bộ lọc sản phẩm">
					<form id="jvs-catalog-filter-form" class="jvs-filter-form" method="get" action="<?php echo esc_url($base_url); ?>">
						<?php if ($search_query !== '') : ?>
							<input type="hidden" name="s" value="<?php echo esc_attr($search_query); ?>">
							<input type="hidden" name="post_type" value="product">
						<?php endif; ?>

						<?php if ($current_orderby !== '' && $current_orderby !== 'menu_order') : ?>
							<input type="hidden" name="orderby" value="<?php echo esc_attr($current_orderby); ?>">
						<?php endif; ?>

						<?php if (!empty($facets['categories'])) : ?>
							<div class="jvs-filter-group">
								<h2 class="jvs-filter-heading">Danh mục</h2>
								<div class="jvs-filter-list">
									<?php foreach ($facets['categories'] as $cat_term) :
										$is_archive_cat = ($is_tax && $queried_term->taxonomy === 'product_cat' && $queried_term->slug === $cat_term->slug);
										$is_checked     = in_array($cat_term->slug, $selected_cats, true) || $is_archive_cat;
									?>
										<label class="jvs-check-row">
											<span class="jvs-check-left">
												<input
													type="checkbox"
													name="jvs_cat[]"
													value="<?php echo esc_attr($cat_term->slug); ?>"
													<?php checked($is_checked); ?>
													<?php disabled($is_archive_cat); ?>
													onchange="this.form.submit()"
												>
												<span class="jvs-check-label"><?php echo esc_html($cat_term->name); ?></span>
											</span>
											<span class="jvs-check-count">(<?php echo esc_html((int) $cat_term->jvs_count); ?>)</span>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if (!empty($facets['brands'])) : ?>
							<div class="jvs-filter-group">
								<h2 class="jvs-filter-heading">Thương hiệu</h2>
								<div class="jvs-filter-list">
									<?php foreach ($facets['brands'] as $brand_term) :
										$is_archive_brand = ($is_tax && $queried_term->taxonomy === 'product_cat' && $queried_term->slug === $brand_term->slug);
										$is_checked       = in_array($brand_term->slug, $selected_brands, true) || $is_archive_brand;
									?>
										<label class="jvs-check-row">
											<span class="jvs-check-left">
												<input
													type="checkbox"
													name="jvs_brand[]"
													value="<?php echo esc_attr($brand_term->slug); ?>"
													<?php checked($is_checked); ?>
													<?php disabled($is_archive_brand); ?>
													onchange="this.form.submit()"
												>
												<span class="jvs-check-label"><?php echo esc_html($brand_term->name); ?></span>
											</span>
											<span class="jvs-check-count">(<?php echo esc_html((int) $brand_term->jvs_count); ?>)</span>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

						<div class="jvs-filter-group">
							<h2 class="jvs-filter-heading">Tình trạng kho</h2>
							<div class="jvs-filter-list">
								<?php foreach ($stock_options as $st_key => $st_label) :
									$st_count   = isset($facets['stocks'][$st_key]) ? (int) $facets['stocks'][$st_key] : 0;
									$is_checked = in_array($st_key, $selected_stocks, true);
									if ($st_key !== 'instock' && $st_count === 0 && !$is_checked) {
										continue;
									}
								?>
									<label class="jvs-check-row">
										<span class="jvs-check-left">
											<input
												type="checkbox"
												name="jvs_stock[]"
												value="<?php echo esc_attr($st_key); ?>"
												<?php checked($is_checked); ?>
												onchange="this.form.submit()"
											>
											<span class="jvs-check-label"><?php echo esc_html($st_label); ?></span>
										</span>
										<span class="jvs-check-count">(<?php echo esc_html($st_count); ?>)</span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="jvs-filter-actions">
							<noscript>
								<button type="submit" class="jvs-btn jvs-btn-primary" style="width:100%;">Áp dụng bộ lọc</button>
							</noscript>
							<?php if ($has_filters) : ?>
								<a href="<?php echo esc_url($clear_url); ?>" class="jvs-btn jvs-btn-secondary" style="width:100%;">Xóa bộ lọc</a>
							<?php endif; ?>
						</div>
					</form>
				</aside>

				<!-- Right Column: Toolbar + Grid + Pagination -->
				<div>
					<div class="jvs-toolbar">
						<div class="jvs-result-count">
							<?php if ($total_posts > 0) : ?>
								Hiển thị <strong><?php echo esc_html($from_item . '–' . $to_item); ?></strong> trong tổng số <strong><?php echo esc_html($total_posts); ?></strong> sản phẩm
							<?php else : ?>
								Hiển thị <strong>0</strong> sản phẩm
							<?php endif; ?>
						</div>

						<div class="jvs-sort-wrap">
							<label for="jvs-sort-desktop" class="jvs-sort-label">Sắp xếp:</label>
							<select id="jvs-sort-desktop" class="jvs-select" onchange="jvsCatalogApplySort(this.value)">
								<?php foreach ($sort_options as $val => $label) : ?>
									<option value="<?php echo esc_attr($val); ?>" <?php selected($current_orderby, $val); ?>>
										<?php echo esc_html($label); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<?php if (have_posts()) : ?>
						<div class="jvs-catalog-grid">
							<?php
							while (have_posts()) :
								the_post();
								$product = wc_get_product(get_the_ID());
								if (!$product instanceof WC_Product) {
									continue;
								}
								$product_id   = $product->get_id();
								$product_url  = $product->get_permalink();
								$product_name = $product->get_name();
								$brand_label  = jvs_catalog_get_brand_label($product_id);
								$image_url    = jvs_catalog_get_product_image_url($product);
								$price_html   = jvs_catalog_get_price_html($product);
								$stock_badge  = jvs_catalog_get_stock_badge($product);
								$sku          = $product->get_sku();
							?>
								<article class="jvs-product-card">
									<div class="jvs-product-top">
										<div class="jvs-product-media">
											<?php if ($image_url !== '') : ?>
												<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product_name); ?>" loading="lazy">
											<?php endif; ?>
										</div>

										<?php if ($brand_label !== '') : ?>
											<div class="jvs-product-brand"><?php echo esc_html($brand_label); ?></div>
										<?php endif; ?>

										<h2 class="jvs-product-title">
											<a href="<?php echo esc_url($product_url); ?>"><?php echo esc_html($product_name); ?></a>
										</h2>

										<?php if ($sku !== '') : ?>
											<div class="jvs-product-sku">Model/SKU: <?php echo esc_html($sku); ?></div>
										<?php endif; ?>
									</div>

									<div class="jvs-product-footer">
										<div class="jvs-price-row">
											<span class="jvs-price"><?php echo wp_kses_post($price_html); ?></span>
											<span class="jvs-badge <?php echo esc_attr($stock_badge['class']); ?>">
												<?php echo esc_html($stock_badge['label']); ?>
											</span>
										</div>
									</div>
								</article>
							<?php endwhile; ?>
						</div>

						<?php
						$next_page_url = ($paged < $max_pages) ? get_pagenum_link($paged + 1) : '';
						if ($next_page_url !== '') :
						?>
							<div class="jvs-load-more-wrap">
								<button
									type="button"
									class="jvs-btn jvs-btn-secondary jvs-load-more-btn"
									data-next-url="<?php echo esc_url($next_page_url); ?>"
									data-from-item="<?php echo esc_attr($from_item); ?>"
									data-total-posts="<?php echo esc_attr($total_posts); ?>"
								>
									Xem thêm sản phẩm
								</button>
							</div>
						<?php endif; ?>

					<?php else : ?>
						<div class="jvs-catalog-empty">
							<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#6B7280" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto;" aria-hidden="true">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
								<line x1="8" y1="11" x2="14" y2="11"></line>
							</svg>
							<h2 class="jvs-catalog-empty-title">Không tìm thấy sản phẩm phù hợp</h2>
							<p class="jvs-catalog-empty-desc">
								Vui lòng thử xóa bớt điều kiện lọc hoặc đổi từ khóa tìm kiếm để xem thêm thiết bị trong danh mục.
							</p>
							<div class="jvs-catalog-empty-actions">
								<?php if ($has_filters) : ?>
									<a href="<?php echo esc_url($clear_url); ?>" class="jvs-btn jvs-btn-primary">Xóa bộ lọc</a>
								<?php endif; ?>
								<?php if ($search_query !== '') : ?>
									<a href="<?php echo esc_url($base_url); ?>" class="jvs-btn <?php echo $has_filters ? 'jvs-btn-secondary' : 'jvs-btn-primary'; ?>">Đặt lại từ khóa</a>
								<?php endif; ?>
								<?php if (!$has_filters && $search_query === '') : ?>
									<a href="<?php echo esc_url($shop_url); ?>" class="jvs-btn jvs-btn-primary">Xem tất cả sản phẩm</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
</div>

<script>
function jvsCatalogApplySort(orderby) {
	var form = document.getElementById('jvs-catalog-filter-form');
	if (!form) return;
	var url = new URL(form.action, window.location.origin);
	var data = new FormData(form);
	data.delete('orderby');
	data.forEach(function(value, key) {
		url.searchParams.append(key, value);
	});
	if (orderby && orderby !== 'menu_order') {
		url.searchParams.set('orderby', orderby);
	}
	window.location.href = url.toString();
}

(function () {
	var wrap = document.querySelector('.jvs-load-more-wrap');
	var grid = document.querySelector('.jvs-catalog-grid');
	var countEl = document.querySelector('.jvs-result-count');
	if (!wrap || !grid) return;

	wrap.addEventListener('click', function (e) {
		var btn = e.target.closest('.jvs-load-more-btn');
		if (!btn || btn.disabled) return;

		var nextUrl = btn.getAttribute('data-next-url');
		if (!nextUrl) return;

		var origText = btn.textContent;
		btn.disabled = true;
		btn.textContent = 'Đang tải thêm...';

		fetch(nextUrl, { credentials: 'same-origin' })
			.then(function (res) {
				if (!res.ok) throw new Error('HTTP ' + res.status);
				return res.text();
			})
			.then(function (html) {
				var doc = new DOMParser().parseFromString(html, 'text/html');
				var newCards = doc.querySelectorAll('.jvs-catalog-grid .jvs-product-card');
				newCards.forEach(function (card) {
					grid.appendChild(document.importNode(card, true));
				});

				var fromItem = btn.getAttribute('data-from-item') || '1';
				var totalPosts = parseInt(btn.getAttribute('data-total-posts') || '0', 10);
				var currentShown = grid.querySelectorAll('.jvs-product-card').length;
				var toItem = totalPosts > 0 ? Math.min(totalPosts, parseInt(fromItem, 10) - 1 + currentShown) : currentShown;

				if (countEl && totalPosts > 0) {
					countEl.innerHTML = 'Hiển thị <strong>' + fromItem + '–' + toItem + '</strong> trong tổng số <strong>' + totalPosts + '</strong> sản phẩm';
				}

				var nextBtn = doc.querySelector('.jvs-load-more-btn');
				if (nextBtn && nextBtn.getAttribute('data-next-url') && toItem < totalPosts) {
					btn.setAttribute('data-next-url', nextBtn.getAttribute('data-next-url'));
					btn.textContent = 'Xem thêm sản phẩm';
					btn.disabled = false;
				} else {
					wrap.remove();
				}
			})
			.catch(function () {
				btn.textContent = origText;
				btn.disabled = false;
				window.location.href = nextUrl;
			});
	});
})();
</script>
<?php
// Suppress Blocksy Companion's generic "Trending now" carousel on B2B catalog pages.
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer('shop');
