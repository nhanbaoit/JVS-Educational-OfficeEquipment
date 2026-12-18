<?php
/**
 * JVS Homepage Dynamic Shortcodes & Gutenberg Block Patterns.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Helper: map verified JVS upload URL by relative filename under 2026/12.
 */
function jvs_upload_url($filename)
{
	return content_url('/uploads/2026/12/' . ltrim($filename, '/'));
}

/**
 * 4. Danh mục sản phẩm (WooCommerce product_cat, tối đa 5 cột desktop).
 */
function jvs_shortcode_home_categories($atts = array())
{
	if (!taxonomy_exists('product_cat')) {
		return '';
	}

	$atts = shortcode_atts(array(
		'title' => '',
		'count' => 10,
	), $atts, 'jvs_home_categories');

	$heading = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : 'Danh mục sản phẩm';
	$number  = max(1, (int) $atts['count']);

	$terms = get_terms(array(
		'taxonomy' => 'product_cat',
		'hide_empty' => false,
		'number' => $number,
		'exclude' => array((int) get_option('default_product_cat')),
		'orderby' => 'term_id',
		'order' => 'ASC',
	));

	if (is_wp_error($terms) || empty($terms)) {
		return '';
	}

	$slug_images = array(
		'man-hinh' => 'Ricoh-A6510.jpg',
		'may-chieu' => 'san-pham-Eiki-110-inch.png',
		'may-scan' => 'Ricoh-Fi-8150.png',
		'may-in' => 'OKI-B433DN.png',
		'may-photocopy' => 'IM-8000.png',
		'camera-giam-sat' => 'camera-grundig-dome.png',
	);

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-cat-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-cat-heading" class="jvs-section-title"><?php echo esc_html($heading); ?></h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Xem tất cả &rarr;</a>
			</div>

			<div class="jvs-categories__grid">
				<?php foreach ($terms as $term):
					$term_link = get_term_link($term);
					if (is_wp_error($term_link)) {
						continue;
					}
					$thumb_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
					$thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'thumbnail') : '';
					if (!$thumb_url && isset($slug_images[$term->slug])) {
						$thumb_url = jvs_upload_url($slug_images[$term->slug]);
					}
					?>
					<a class="jvs-cat-pill" href="<?php echo esc_url($term_link); ?>">
						<span class="jvs-cat-pill__thumb">
							<?php if ($thumb_url): ?>
								<img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($term->name); ?>"
									loading="lazy">
							<?php else: ?>
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
									stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<rect x="3" y="4" width="18" height="12" rx="2"></rect>
									<line x1="8" y1="20" x2="16" y2="20"></line>
									<line x1="12" y1="16" x2="12" y2="20"></line>
								</svg>
							<?php endif; ?>
						</span>
						<span class="jvs-cat-pill__name"><?php echo esc_html($term->name); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_categories', 'jvs_shortcode_home_categories');

/**
 * Extract up to $limit clean technical spec bullets from product short/full description.
 */
function jvs_extract_product_specs($product, $limit = 3)
{
	$raw = $product->get_short_description();
	if (trim(wp_strip_all_tags($raw)) === '') {
		$raw = $product->get_description();
	}
	if ($raw === '') {
		return array();
	}

	$normalized = preg_replace('/<\/(?:li|p|div|tr|td|th)>|<br\s*\/?>/i', "\n", $raw);
	$plain      = wp_strip_all_tags($normalized);
	$raw_lines  = preg_split('/\r\n|\r|\n|;/', $plain);
	$items      = array();

	foreach ($raw_lines as $raw_line) {
		$trimmed       = trim($raw_line);
		$had_trailing_colon = (bool) preg_match('/:\s*$/u', $trimmed);
		$clean         = preg_replace('/^[\s\-_•*–—:+\'"]+/u', '', $trimmed);
		$clean         = preg_replace('/[\s\-_•*–—:;,]+$/u', '', $clean);
		$clean         = preg_replace('/\s+/u', ' ', $clean);
		if (mb_strlen($clean) < 2) {
			continue;
		}
		$items[] = array(
			'text'        => $clean,
			'ended_colon' => $had_trailing_colon,
		);
	}

	$specs = array();
	$total = count($items);
	for ($i = 0; $i < $total; $i++) {
		$curr = $items[$i];
		$text = $curr['text'];

		$has_inline_colon = (mb_strpos($text, ':') !== false);
		if (!$has_inline_colon && isset($items[$i + 1])) {
			$next_text = $items[$i + 1]['text'];
			$looks_like_label = $curr['ended_colon']
				|| (mb_strlen($text) <= 28 && !preg_match('/[.!?]$/u', $text) && !$items[$i + 1]['ended_colon'] && mb_strlen($next_text) <= 48);

			if ($looks_like_label) {
				$text = $text . ': ' . $next_text;
				$i++;
			}
		}

		if (mb_strlen($text) < 4) {
			continue;
		}

		$specs[] = $text;
		if (count($specs) >= $limit) {
			break;
		}
	}

	return $specs;
}

/**
 * Normalize ALL-CAPS product titles into readable sentence case while preserving model codes.
 */
function jvs_format_product_title($title)
{
	$title = trim((string) $title);
	if ($title === '' || preg_match('/\p{Ll}/u', $title)) {
		return $title;
	}

	$lower = mb_strtolower($title, 'UTF-8');
	$words = preg_split('/(\s+)/u', $lower, -1, PREG_SPLIT_DELIM_CAPTURE);
	$first = true;
	foreach ($words as $i => $token) {
		if (trim($token) === '') {
			continue;
		}
		if (preg_match('/\d/', $token)) {
			$words[$i] = mb_strtoupper($token, 'UTF-8');
		} elseif ($first) {
			$words[$i] = mb_strtoupper(mb_substr($token, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($token, 1, null, 'UTF-8');
		}
		$first = false;
	}

	return implode('', $words);
}

/**
 * Render a single B2B product card for the homepage featured section.
 */
function jvs_render_home_product_card($product, $image_url)
{
	$product_id    = $product->get_id();
	$product_url   = $product->get_permalink();
	$product_name  = $product->get_name();
	$display_title = jvs_format_product_title($product_name);
	$sku           = trim((string) $product->get_sku());

	$brand_slugs = array(
		'ricoh', 'boxlight', 'eiki', 'epson', 'dahua', 'idis', 'plustek',
		'magitech', 'iq', 'cisco', 'grundig', 'imou', 'phglock', 'philips',
		'sony', 'samsung', 'lg', 'summy', 'ronald-jack', 'duratech', 'tekcom',
	);

	$terms         = wp_get_post_terms($product_id, 'product_cat');
	$brand_label   = '';
	$cat_label     = 'Thiết bị JVS';

	if (!is_wp_error($terms) && !empty($terms)) {
		foreach ($terms as $term) {
			if (in_array($term->slug, $brand_slugs, true) && $brand_label === '') {
				$brand_label = $term->name;
			} elseif ($cat_label === 'Thiết bị JVS' && $term->slug !== 'san-pham-noi-bat' && $term->slug !== 'uncategorized') {
				$cat_label = $term->name;
			}
		}
	}

	$badge_label = $brand_label !== '' ? $brand_label : 'Chính hãng';
	if ($cat_label !== 'Thiết bị JVS' && strcasecmp($cat_label, $badge_label) !== 0) {
		$meta_line = $sku !== '' ? $cat_label . ' · SKU: ' . $sku : $cat_label;
	} elseif ($sku !== '') {
		$meta_line = 'SKU: ' . $sku;
	} else {
		$meta_line = 'Thiết bị JVS';
	}
	$specs       = jvs_extract_product_specs($product, 3);
	$has_price   = ($product->get_price() !== '');
	$price_html  = $has_price ? $product->get_price_html() : '';
	$quote_url   = add_query_arg('san_pham', $product_name, home_url('/lien-he/'));
	?>
	<article class="jvs-product-card">
		<a class="jvs-product-card__media" href="<?php echo esc_url($product_url); ?>">
			<span class="jvs-product-card__badge"><?php echo esc_html($badge_label); ?></span>
			<?php if ($image_url) : ?>
				<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product_name); ?>" loading="lazy">
			<?php else : ?>
				<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<rect x="3" y="4" width="18" height="14" rx="2"></rect>
					<path d="M7 20h10"></path>
					<path d="M12 18v2"></path>
				</svg>
			<?php endif; ?>
		</a>

		<div class="jvs-product-card__brand"><?php echo esc_html($meta_line); ?></div>

		<h3 class="jvs-product-card__title">
			<a href="<?php echo esc_url($product_url); ?>"><?php echo esc_html($display_title); ?></a>
		</h3>

		<?php if (!empty($specs)) : ?>
			<ul class="jvs-product-card__specs">
				<?php foreach ($specs as $spec) : ?>
					<li><?php echo esc_html($spec); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="jvs-product-card__meta">
			<?php if ($has_price) : ?>
				<span class="jvs-product-card__price"><?php echo wp_kses_post($price_html); ?></span>
			<?php else : ?>
				<span class="jvs-product-card__price-ref">
					<span class="jvs-product-card__price-label">Giá tham khảo</span>
					<span class="jvs-product-card__price-contact">Liên hệ</span>
				</span>
			<?php endif; ?>
			<a class="jvs-product-card__quote" href="<?php echo esc_url($quote_url); ?>">+ Báo giá</a>
		</div>
	</article>
	<?php
}

/**
 * 5. Sản phẩm nổi bật (B2B 2 hàng x 4 cột + bộ lọc Tab danh mục).
 */
function jvs_shortcode_home_products($atts = array())
{
	if (!function_exists('wc_get_products')) {
		return '';
	}

	$atts = shortcode_atts(array(
		'title' => '',
	), $atts, 'jvs_home_products');

	$settings = jvs_get_home_settings();
	$fp       = $settings['featured_products'] ?? array();
	$heading  = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : (!empty($fp['heading']) ? $fp['heading'] : 'Sản phẩm nổi bật');
	$cfg_tabs = isset($fp['tabs']) && is_array($fp['tabs']) ? $fp['tabs'] : array();

	$tab_defs = array(
		'all' => array(
			'label' => 'Tất cả',
			'slugs' => array(),
		),
	);
	$tab_buckets = array();

	foreach ($cfg_tabs as $idx => $cfg_tab) {
		$label = trim((string) ($cfg_tab['label'] ?? ''));
		$slugs = isset($cfg_tab['slugs']) && is_array($cfg_tab['slugs']) ? $cfg_tab['slugs'] : array();
		if ($label === '' || empty($slugs)) {
			continue;
		}
		$key = 'tab-' . $idx . '-' . sanitize_title($label);
		$tab_defs[$key]    = array(
			'label' => $label,
			'slugs' => $slugs,
		);
		$tab_buckets[$key] = array();
	}

	$placeholder     = wc_placeholder_img_src('woocommerce_thumbnail');
	$all_diverse     = array();
	$all_reserve     = array();
	$used_categories = array();

	$batch = wc_get_products(array(
		'limit'      => 48,
		'status'     => 'publish',
		'visibility' => 'visible',
		'orderby'    => 'date',
		'order'      => 'DESC',
	));

	foreach ($batch as $product) {
		if (!$product->is_visible()) {
			continue;
		}
		$image_url = jvs_catalog_get_product_image_url($product);
		if (!$image_url || $image_url === $placeholder) {
			continue;
		}
		$pid          = $product->get_id();
		$category_ids = $product->get_category_ids();
		$primary_cat  = $category_ids ? (int) reset($category_ids) : 0;

		if (!isset($used_categories[$primary_cat])) {
			$used_categories[$primary_cat] = true;
			$all_diverse[$pid]             = array($product, $image_url);
		} elseif (count($all_reserve) < 8) {
			$all_reserve[$pid] = array($product, $image_url);
		}

		if (count($all_diverse) >= 8) {
			break;
		}
	}

	foreach ($tab_buckets as $key => $_unused) {
		$tab_query = new WP_Query(array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 24,
			'fields'         => 'ids',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $tab_defs[$key]['slugs'],
					'operator' => 'IN',
				),
			),
		));

		$with_img    = array();
		$without_img = array();
		foreach ($tab_query->posts as $pid) {
			$product = wc_get_product($pid);
			if (!$product || !$product->is_visible()) {
				continue;
			}
			$image_url = jvs_catalog_get_product_image_url($product);
			if ($image_url && $image_url !== $placeholder) {
				$with_img[$pid] = array($product, $image_url);
			} elseif (count($without_img) < 8) {
				$without_img[$pid] = array($product, '');
			}
			if (count($with_img) >= 8) {
				break;
			}
		}

		$tab_buckets[$key] = array_slice($with_img + $without_img, 0, 8, true);
	}

	$tab_items = array(
		'all' => array_slice($all_diverse + $all_reserve, 0, 8, true),
	) + $tab_buckets;

	if (empty($tab_items['all'])) {
		return '';
	}

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-products-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-products-heading" class="jvs-section-title"><?php echo esc_html($heading); ?></h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Xem tất cả sản phẩm &rarr;</a>
			</div>

			<div class="jvs-products__tabs" role="tablist" aria-label="Lọc sản phẩm nổi bật theo nhóm">
				<?php foreach ($tab_defs as $tab_key => $tab_info) :
					if (empty($tab_items[$tab_key])) {
						continue;
					}
					$is_active = ($tab_key === 'all');
				?>
					<button
						type="button"
						class="jvs-products__tab<?php echo $is_active ? ' is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
						aria-controls="jvs-products-panel-<?php echo esc_attr($tab_key); ?>"
						data-jvs-tab="<?php echo esc_attr($tab_key); ?>"
					>
						<?php echo esc_html($tab_info['label']); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<?php foreach ($tab_defs as $tab_key => $tab_info) :
				if (empty($tab_items[$tab_key])) {
					continue;
				}
				$is_active = ($tab_key === 'all');
			?>
				<div
					id="jvs-products-panel-<?php echo esc_attr($tab_key); ?>"
					class="jvs-products__panel<?php echo $is_active ? ' is-active' : ''; ?>"
					role="tabpanel"
					<?php echo $is_active ? '' : 'hidden'; ?>
				>
					<div class="jvs-products__grid">
						<?php foreach ($tab_items[$tab_key] as list($product, $image_url)) : ?>
							<?php jvs_render_home_product_card($product, $image_url); ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<script>
	(function() {
		var tabs = document.querySelectorAll('.jvs-products__tab[data-jvs-tab]');
		if (!tabs.length) return;
		tabs.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var target = btn.getAttribute('data-jvs-tab');
				tabs.forEach(function(t) {
					var active = t === btn;
					t.classList.toggle('is-active', active);
					t.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				document.querySelectorAll('.jvs-products__panel').forEach(function(panel) {
					var match = panel.id === 'jvs-products-panel-' + target;
					panel.classList.toggle('is-active', match);
					if (match) {
						panel.removeAttribute('hidden');
					} else {
						panel.setAttribute('hidden', '');
					}
				});
			});
		});
	})();
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_products', 'jvs_shortcode_home_products');

/**
 * 8. Dự án tiêu biểu (3 ảnh ngang từ thư viện JVS, tiêu đề sát đáy).
 */
function jvs_shortcode_home_projects($atts = array())
{
	$atts = shortcode_atts(array(
		'title' => '',
	), $atts, 'jvs_home_projects');

	$settings     = jvs_get_home_settings();
	$defaults_pr  = jvs_get_home_defaults()['projects']['items'];
	$pr           = $settings['projects'];
	$heading      = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : $pr['heading'];
	$projects     = $pr['items'];
	$total        = count($projects);
	$fallback_img = content_url('/uploads/2026/12/ricoh-always-current-technology.webp');

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-projects-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-projects-heading" class="jvs-section-title"><?php echo esc_html($heading); ?></h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/du-an/')); ?>">Xem tất cả dự án &rarr;</a>
			</div>

			<div class="jvs-projects__bento<?php echo $total === 3 ? ' jvs-projects__bento--three' : ''; ?>">
				<?php foreach ($projects as $index => $proj):
					$is_lead = ($index === 0);
					$card_class = $is_lead ? 'jvs-project-card jvs-project-card--lead' : 'jvs-project-card jvs-project-card--sub';
					if ($index === 2 && $total === 3) {
						$card_class .= ' jvs-project-card--wide-alt';
					}
					$img_src = !empty($proj['image']) ? $proj['image'] : $fallback_img;
					$desc    = trim((string) ($proj['desc'] ?? ''));
					if ($desc === '' && isset($defaults_pr[$index]['desc'])) {
						$desc = $defaults_pr[$index]['desc'];
					}
					?>
					<a class="<?php echo esc_attr($card_class); ?>" href="<?php echo esc_url($proj['url']); ?>">
						<span class="jvs-project-card__photo">
							<img
								src="<?php echo esc_url($img_src); ?>"
								alt=""
								loading="lazy"
								onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='<?php echo esc_url($fallback_img); ?>';}"
							>
						</span>
						<span class="jvs-project-card__body">
							<span class="jvs-project-card__tag"><?php echo $is_lead ? 'Dự án trọng điểm' : 'Triển khai thực tế'; ?></span>
							<h3 class="jvs-project-card__title"><?php echo esc_html($proj['title']); ?></h3>
							<?php if ($desc !== ''): ?>
								<p class="jvs-project-card__desc"><?php echo esc_html($desc); ?></p>
							<?php endif; ?>
							<span class="jvs-project-card__cta">Xem chi tiết &rarr;</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_projects', 'jvs_shortcode_home_projects');

/**
 * 9. Tin tức và tư vấn (3 thẻ bài viết từ WordPress).
 */
function jvs_shortcode_home_news($atts = array())
{
	$atts = shortcode_atts(array(
		'title'    => '',
		'count'    => 3,
		'category' => '',
	), $atts, 'jvs_home_news');

	$heading  = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : 'Tin tức và tư vấn';
	$count    = max(1, (int) $atts['count']);
	$cat_slug = sanitize_title((string) $atts['category']);

	$sample_posts = array();
	foreach (array('hello-world', 'chao-moi-nguoi') as $slug) {
		$post = get_page_by_path($slug, OBJECT, 'post');
		if ($post) {
			$sample_posts[] = (int) $post->ID;
		}
	}

	$query_args = array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => $count,
		'ignore_sticky_posts' => true,
		'post__not_in' => $sample_posts,
	);
	if ($cat_slug !== '') {
		$query_args['category_name'] = $cat_slug;
	}

	$query = new WP_Query($query_args);

	if (!$query->have_posts()) {
		return '';
	}

	$fallback_imgs = array(
		jvs_upload_url('ricoh-ocr-quan-ly-ho-so-dien-tu.webp'),
		jvs_upload_url('ricoh-bao-mat-tai-lieu-kiem-soat-nguoi-dung.webp'),
		jvs_upload_url('ricoh-tong-chi-phi-so-huu-tco.webp'),
	);

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-news-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-news-heading" class="jvs-section-title"><?php echo esc_html($heading); ?></h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Xem tất cả tin tức &rarr;</a>
			</div>

			<div class="jvs-news__grid">
				<?php
				$idx = 0;
				while ($query->have_posts()):
					$query->the_post();
					$thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
					if (!$thumb_url) {
						$thumb_url = $fallback_imgs[$idx % count($fallback_imgs)];
					}
					$idx++;
					?>
					<a class="jvs-news-card" href="<?php echo esc_url(get_permalink()); ?>">
						<span class="jvs-news-card__thumb">
							<img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
						</span>
						<span>
							<h3 class="jvs-news-card__title"><?php echo esc_html(get_the_title()); ?></h3>
							<time class="jvs-news-card__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
								<?php echo esc_html(get_the_date('d/m/Y')); ?>
							</time>
						</span>
					</a>
				<?php endwhile;
				wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_news', 'jvs_shortcode_home_news');

/**
 * 10. Thương hiệu phân phối (Logo thật từ thư viện JVS, thẻ đồng nhất, tái sử dụng toàn site).
 */
function jvs_shortcode_home_brands($atts = array())
{
	$atts = shortcode_atts(array(
		'title' => '',
		'align' => 'center',
	), $atts, 'jvs_home_brands');

	$settings = jvs_get_home_settings();
	$br = $settings['brands'];
	$brands = $br['items'];
	$heading = $atts['title'] !== '' ? $atts['title'] : $br['heading'];
	$title_cls = ($atts['align'] === 'left') ? 'jvs-brands__heading' : 'jvs-brands__heading jvs-brands__heading--center';

	ob_start();
	?>
	<section class="jvs-brands" aria-labelledby="jvs-brands-heading">
		<div class="jvs-container">
			<div class="jvs-brands__box">
				<h2 id="jvs-brands-heading" class="<?php echo esc_attr($title_cls); ?>"><?php echo esc_html($heading); ?>
				</h2>
				<ul class="jvs-brands__list">
					<?php foreach ($brands as $b):
						if (empty($b['logo'])) {
							continue;
						} ?>
						<li class="jvs-brands__item">
							<img src="<?php echo esc_url($b['logo']); ?>" alt="<?php echo esc_attr($b['name']); ?>"
								loading="lazy">
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_brands', 'jvs_shortcode_home_brands');

/**
 * Shortcode nút hotline cho dải CTA (chỉ hiện tel: khi có số hotline xác thực trong wp_options).
 */
function jvs_shortcode_cta_hotline()
{
	$hotline = trim((string) get_option('jvs_hotline', ''));
	if ($hotline !== '') {
		$tel = preg_replace('/[^0-9+]/', '', $hotline);
		return '<a class="jvs-btn jvs-btn--white-outline" href="tel:' . esc_attr($tel) . '">Gọi ' . esc_html($hotline) . '</a>';
	}
	return '<a class="jvs-btn jvs-btn--white-outline" href="' . esc_url(home_url('/lien-he/')) . '">Liên hệ tư vấn</a>';
}
add_shortcode('jvs_cta_hotline', 'jvs_shortcode_cta_hotline');

/**
 * Đăng ký Gutenberg Block Pattern cho các khối trang chủ JVS.
 */
function jvs_register_block_patterns()
{
	if (!function_exists('register_block_pattern_category') || !function_exists('register_block_pattern')) {
		return;
	}

	register_block_pattern_category('jvs', array(
		'label' => 'JVS Trang chủ B2B',
	));

	register_block_pattern('jvs/hero-bento', array(
		'title' => 'JVS - Banner Bento (1 lớn + 2 nhỏ)',
		'categories' => array('jvs'),
		'description' => 'Banner chính nền kem sáng và 2 thẻ giải pháp bên phải.',
		'content' => '<!-- wp:html -->' . "\n" . '<section class="jvs-hero"><div class="jvs-container"><div class="jvs-hero__bento"><div class="jvs-hero__main"><div class="jvs-hero__content"><h1 class="jvs-hero__title">Thiết bị công nghệ cho trường học và doanh nghiệp</h1><p class="jvs-hero__desc">Tư vấn, cung cấp, lắp đặt và hỗ trợ kỹ thuật trọn gói cho trường học, cơ quan và doanh nghiệp.</p><a class="jvs-btn jvs-btn--primary" href="' . esc_url(home_url('/san-pham/')) . '">Khám phá sản phẩm</a></div><div class="jvs-hero__media"><img src="' . esc_url(jvs_upload_url('Ricoh-A6510.jpg')) . '" alt="Màn hình tương tác Ricoh A6510"></div></div><div class="jvs-hero__side"><a class="jvs-hero__side-card" href="' . esc_url(home_url('/giai-phap/')) . '"><div><h2 class="jvs-hero__side-title">Giải pháp giáo dục</h2><span class="jvs-hero__side-link">Xem giải pháp &rarr;</span></div><div class="jvs-hero__side-img"><img src="' . esc_url(jvs_upload_url('ricoh-he-sinh-thai-van-phong-thong-minh.webp')) . '" alt="Giải pháp giáo dục"></div></a><a class="jvs-hero__side-card" href="' . esc_url(home_url('/giai-phap/')) . '"><div><h2 class="jvs-hero__side-title">Giải pháp phòng họp</h2><span class="jvs-hero__side-link">Xem giải pháp &rarr;</span></div><div class="jvs-hero__side-img"><img src="' . esc_url(jvs_upload_url('ricoh-im-series-van-phong-so.webp')) . '" alt="Giải pháp phòng họp"></div></a></div></div></div></section>' . "\n" . '<!-- /wp:html -->',
	));
}
add_action('init', 'jvs_register_block_patterns');
