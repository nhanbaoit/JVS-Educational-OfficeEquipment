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
function jvs_shortcode_home_categories()
{
	if (!taxonomy_exists('product_cat')) {
		return '';
	}

	$terms = get_terms(array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'number'     => 10,
		'exclude'    => array((int) get_option('default_product_cat')),
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	));

	if (is_wp_error($terms) || empty($terms)) {
		return '';
	}

	$slug_images = array(
		'man-hinh'       => 'Ricoh-A6510.jpg',
		'may-chieu'      => 'san-pham-Eiki-110-inch.png',
		'may-scan'       => 'Ricoh-Fi-8150.png',
		'may-in'         => 'OKI-B433DN.png',
		'may-photocopy'  => 'IM-8000.png',
		'camera-giam-sat'=> 'camera-grundig-dome.png',
	);

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-cat-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-cat-heading" class="jvs-section-title">Danh mục sản phẩm</h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Xem tất cả &rarr;</a>
			</div>

			<div class="jvs-categories__grid">
				<?php foreach ($terms as $term) :
					$term_link = get_term_link($term);
					if (is_wp_error($term_link)) {
						continue;
					}
					$thumb_id  = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
					$thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'thumbnail') : '';
					if (!$thumb_url && isset($slug_images[$term->slug])) {
						$thumb_url = jvs_upload_url($slug_images[$term->slug]);
					}
				?>
					<a class="jvs-cat-pill" href="<?php echo esc_url($term_link); ?>">
						<span class="jvs-cat-pill__thumb">
							<?php if ($thumb_url) : ?>
								<img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($term->name); ?>" loading="lazy">
							<?php else : ?>
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
 * 5. Sản phẩm nổi bật (WooCommerce wc_get_products, 4 cột desktop / 2 cột mobile).
 */
function jvs_shortcode_home_products()
{
	if (!function_exists('wc_get_products')) {
		return '';
	}

	$products = array();
	$used_categories = array();
	$reserve = array();
	$placeholder = wc_placeholder_img_src('woocommerce_thumbnail');
	$page = 1;

	do {
		$batch = wc_get_products(array(
			'limit'      => 24,
			'page'       => $page,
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

			$category_ids = $product->get_category_ids();
			$category_id = $category_ids ? (int) reset($category_ids) : 0;
			if (isset($used_categories[$category_id])) {
				if (count($reserve) < 4) {
					$reserve[$product->get_id()] = array($product, $image_url);
				}
				continue;
			}

			$used_categories[$category_id] = true;
			$products[$product->get_id()] = array($product, $image_url);
			if (count($products) === 4) {
				break 2;
			}
		}
		++$page;
	} while (count($batch) === 24);

	$products = array_slice($products + $reserve, 0, 4, true);

	if (empty($products)) {
		return '';
	}

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-products-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-products-heading" class="jvs-section-title">Sản phẩm nổi bật</h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/san-pham/')); ?>">Xem tất cả sản phẩm &rarr;</a>
			</div>

			<div class="jvs-products__grid">
				<?php foreach ($products as list($product, $image_url)) :
					$product_id   = $product->get_id();
					$product_url  = $product->get_permalink();
					$product_name = $product->get_name();
					$cat_terms = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names'));
					$eyebrow   = (!is_wp_error($cat_terms) && !empty($cat_terms)) ? $cat_terms[0] : 'Thiết bị JVS';

					$short_desc = trim(wp_strip_all_tags($product->get_short_description()));
					$price_html = $product->get_price() !== '' ? $product->get_price_html() : 'Liên hệ';
					$in_stock   = $product->is_in_stock();
				?>
					<article class="jvs-product-card">
						<a class="jvs-product-card__media" href="<?php echo esc_url($product_url); ?>">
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

						<div class="jvs-product-card__brand"><?php echo esc_html($eyebrow); ?></div>

						<h3 class="jvs-product-card__title">
							<a href="<?php echo esc_url($product_url); ?>"><?php echo esc_html($product_name); ?></a>
						</h3>

						<?php if ($short_desc !== '') : ?>
							<p class="jvs-product-card__desc"><?php echo esc_html($short_desc); ?></p>
						<?php endif; ?>

						<div class="jvs-product-card__meta">
							<span class="jvs-product-card__price"><?php echo wp_kses_post($price_html); ?></span>
							<span class="jvs-product-card__stock<?php echo $in_stock ? '' : ' jvs-product-card__stock--out'; ?>">
								<?php echo $in_stock ? 'Còn hàng' : 'Liên hệ'; ?>
							</span>
						</div>

						<a class="jvs-product-card__btn" href="<?php echo esc_url($product_url); ?>">Xem chi tiết &rarr;</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_home_products', 'jvs_shortcode_home_products');

/**
 * 8. Dự án tiêu biểu (3 ảnh ngang từ thư viện JVS, tiêu đề sát đáy).
 */
function jvs_shortcode_home_projects()
{
	$settings = jvs_get_home_settings();
	$pr       = $settings['projects'];
	$projects = $pr['items'];

	ob_start();
	?>
	<section class="jvs-section" aria-labelledby="jvs-projects-heading">
		<div class="jvs-container">
			<div class="jvs-section-head">
				<h2 id="jvs-projects-heading" class="jvs-section-title"><?php echo esc_html($pr['heading']); ?></h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/du-an/')); ?>">Xem tất cả dự án &rarr;</a>
			</div>

			<div class="jvs-projects__grid">
				<?php foreach ($projects as $proj) : ?>
					<a class="jvs-project-card" href="<?php echo esc_url($proj['url']); ?>">
						<h3 class="jvs-project-card__title"><?php echo esc_html($proj['title']); ?></h3>
						<?php if (!empty($proj['image'])) : ?>
							<span class="jvs-project-card__photo">
								<img src="<?php echo esc_url($proj['image']); ?>" alt="" loading="lazy">
							</span>
						<?php endif; ?>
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
function jvs_shortcode_home_news()
{
	$sample_posts = array();
	foreach (array('hello-world', 'chao-moi-nguoi') as $slug) {
		$post = get_page_by_path($slug, OBJECT, 'post');
		if ($post) {
			$sample_posts[] = (int) $post->ID;
		}
	}

	$query = new WP_Query(array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'post__not_in'        => $sample_posts,
	));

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
				<h2 id="jvs-news-heading" class="jvs-section-title">Tin tức và tư vấn</h2>
				<a class="jvs-link-more" href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Xem tất cả tin tức &rarr;</a>
			</div>

			<div class="jvs-news__grid">
				<?php
				$idx = 0;
				while ($query->have_posts()) :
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
	$br       = $settings['brands'];
	$brands   = $br['items'];
	$heading  = $atts['title'] !== '' ? $atts['title'] : $br['heading'];
	$title_cls = ($atts['align'] === 'left') ? 'jvs-brands__heading' : 'jvs-brands__heading jvs-brands__heading--center';

	ob_start();
	?>
	<section class="jvs-brands" aria-labelledby="jvs-brands-heading">
		<div class="jvs-container">
			<div class="jvs-brands__box">
				<h2 id="jvs-brands-heading" class="<?php echo esc_attr($title_cls); ?>"><?php echo esc_html($heading); ?></h2>
				<ul class="jvs-brands__list">
					<?php foreach ($brands as $b) : if (empty($b['logo'])) { continue; } ?>
						<li class="jvs-brands__item">
							<img src="<?php echo esc_url($b['logo']); ?>" alt="<?php echo esc_attr($b['name']); ?>" loading="lazy">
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
		'title'       => 'JVS - Banner Bento (1 lớn + 2 nhỏ)',
		'categories'  => array('jvs'),
		'description' => 'Banner chính nền kem sáng và 2 thẻ giải pháp bên phải.',
		'content'     => '<!-- wp:html -->' . "\n" . '<section class="jvs-hero"><div class="jvs-container"><div class="jvs-hero__bento"><div class="jvs-hero__main"><div class="jvs-hero__content"><h1 class="jvs-hero__title">Thiết bị công nghệ cho trường học và doanh nghiệp</h1><p class="jvs-hero__desc">Tư vấn, cung cấp, lắp đặt và hỗ trợ kỹ thuật trọn gói cho trường học, cơ quan và doanh nghiệp.</p><a class="jvs-btn jvs-btn--primary" href="' . esc_url(home_url('/san-pham/')) . '">Khám phá sản phẩm</a></div><div class="jvs-hero__media"><img src="' . esc_url(jvs_upload_url('Ricoh-A6510.jpg')) . '" alt="Màn hình tương tác Ricoh A6510"></div></div><div class="jvs-hero__side"><a class="jvs-hero__side-card" href="' . esc_url(home_url('/giai-phap/')) . '"><div><h2 class="jvs-hero__side-title">Giải pháp giáo dục</h2><span class="jvs-hero__side-link">Xem giải pháp &rarr;</span></div><div class="jvs-hero__side-img"><img src="' . esc_url(jvs_upload_url('ricoh-he-sinh-thai-van-phong-thong-minh.webp')) . '" alt="Giải pháp giáo dục"></div></a><a class="jvs-hero__side-card" href="' . esc_url(home_url('/giai-phap/')) . '"><div><h2 class="jvs-hero__side-title">Giải pháp phòng họp</h2><span class="jvs-hero__side-link">Xem giải pháp &rarr;</span></div><div class="jvs-hero__side-img"><img src="' . esc_url(jvs_upload_url('ricoh-im-series-van-phong-so.webp')) . '" alt="Giải pháp phòng họp"></div></a></div></div></div></section>' . "\n" . '<!-- /wp:html -->',
	));
}
add_action('init', 'jvs_register_block_patterns');
