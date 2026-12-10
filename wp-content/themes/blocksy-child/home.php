<?php
/**
 * Template for the News & Insights page (/tin-tuc/, WordPress page_for_posts).
 *
 * Reuses shared JVS header, footer, and jvs-inner-pages.css.
 * Queries published WordPress posts with category filter, keyword search,
 * and pagination. Every card links directly to its WordPress single post.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_news_url    = home_url('/tin-tuc/');
$jvs_uploads_url = content_url('/uploads/2026/12');

$jvs_active_cat   = isset($_GET['cat']) ? sanitize_title(wp_unslash($_GET['cat'])) : '';
$jvs_search_query = isset($_GET['tu_khoa']) ? sanitize_text_field(wp_unslash($_GET['tu_khoa'])) : '';
$jvs_paged        = max(1, (int) get_query_var('paged'), isset($_GET['trang']) ? (int) $_GET['trang'] : 1);

$jvs_total_posts = (int) wp_count_posts('post')->publish;

$jvs_categories = get_categories(array(
	'taxonomy'   => 'category',
	'hide_empty' => true,
	'orderby'    => 'count',
	'order'      => 'DESC',
	'number'     => 7,
));

$jvs_query_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'paged'               => $jvs_paged,
	'ignore_sticky_posts' => true,
);

if ($jvs_active_cat !== '') {
	$jvs_query_args['category_name'] = $jvs_active_cat;
}

if ($jvs_search_query !== '') {
	$jvs_query_args['s'] = $jvs_search_query;
}

$jvs_news_query = new WP_Query($jvs_query_args);

$jvs_fallback_images = array(
	$jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp',
	$jvs_uploads_url . '/ricoh-tong-chi-phi-so-huu-tco.webp',
	$jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
	$jvs_uploads_url . '/ricoh-ocr-quan-ly-ho-so-dien-tu.webp',
	$jvs_uploads_url . '/ricoh-lua-chon-may-scan-theo-quy-mo-1.webp',
	$jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg',
	$jvs_uploads_url . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
	$jvs_uploads_url . '/jvs-du-an-chubb-viet-nam.jpg',
);

/**
 * Resolve a post card image: featured image -> first inline <img> -> matched local asset.
 */
$jvs_resolve_post_image = function ($post_id, $index) use ($jvs_uploads_url, $jvs_fallback_images) {
	$thumb_url = get_the_post_thumbnail_url($post_id, 'medium_large');
	if ($thumb_url) {
		return $thumb_url;
	}

	$content = get_post_field('post_content', $post_id);
	if ($content && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $match)) {
		return $match[1];
	}

	$slug = get_post_field('post_name', $post_id);
	if (strpos($slug, 'ocr') !== false) {
		return $jvs_uploads_url . '/ricoh-ocr-quan-ly-ho-so-dien-tu.webp';
	}
	if (strpos($slug, 'so-hoa') !== false || strpos($slug, 'paperstream') !== false) {
		return $jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp';
	}
	if (strpos($slug, 'scan') !== false) {
		return $jvs_uploads_url . '/ricoh-lua-chon-may-scan-theo-quy-mo-1.webp';
	}
	if (strpos($slug, 'chi-phi') !== false) {
		return $jvs_uploads_url . '/ricoh-tong-chi-phi-so-huu-tco.webp';
	}
	if (strpos($slug, 'giao-duc') !== false || strpos($slug, 'truong') !== false) {
		return $jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg';
	}

	return $jvs_fallback_images[$index % count($jvs_fallback_images)];
};

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page">Tin tức</span>
			</nav>
			<h1 class="jvs-h1">Tin tức và tư vấn</h1>
			<p class="jvs-lead">Kinh nghiệm lựa chọn thiết bị giáo dục, phòng họp và cập nhật hoạt động triển khai dự án từ JVS.</p>
		</div>
	</section>

	<section class="jvs-section jvs-bg-white" aria-label="Danh sách bài viết">
		<div class="jvs-container jvs-news-layout">
			<aside class="jvs-sidebar-box" aria-label="Bộ lọc tin tức">
				<div class="jvs-filter-group">
					<label for="jvs-blog-search" class="jvs-label">Tìm bài viết</label>
					<form class="jvs-news-search-form" method="get" action="<?php echo esc_url($jvs_news_url); ?>">
						<?php if ($jvs_active_cat !== '') : ?>
							<input type="hidden" name="cat" value="<?php echo esc_attr($jvs_active_cat); ?>">
						<?php endif; ?>
						<input
							id="jvs-blog-search"
							type="search"
							name="tu_khoa"
							value="<?php echo esc_attr($jvs_search_query); ?>"
							class="jvs-input"
							placeholder="Nhập từ khóa bài viết..."
						>
						<button type="submit" class="jvs-btn jvs-btn-primary" style="min-height: 38px; padding: 0 12px;" aria-label="Tìm bài viết">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
							</svg>
						</button>
					</form>
				</div>

				<div class="jvs-filter-group">
					<span class="jvs-label">Chuyên mục</span>
					<ul class="jvs-cat-list">
						<li>
							<a href="<?php echo esc_url($jvs_news_url); ?>" class="jvs-cat-link<?php echo $jvs_active_cat === '' ? ' is-active' : ''; ?>">
								<span>Tất cả bài viết</span>
								<span class="jvs-small jvs-mono">(<?php echo esc_html($jvs_total_posts); ?>)</span>
							</a>
						</li>
						<?php foreach ($jvs_categories as $cat) :
							if ($cat->slug === 'uncategorized') {
								continue;
							}
							$cat_url   = add_query_arg('cat', $cat->slug, $jvs_news_url);
							$is_active = ($jvs_active_cat === $cat->slug);
						?>
							<li>
								<a href="<?php echo esc_url($cat_url); ?>" class="jvs-cat-link<?php echo $is_active ? ' is-active' : ''; ?>"<?php echo $is_active ? ' aria-current="page"' : ''; ?>>
									<span><?php echo esc_html($cat->name); ?></span>
									<span class="jvs-small jvs-mono">(<?php echo esc_html($cat->count); ?>)</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</aside>

			<div>
				<?php if ($jvs_news_query->have_posts()) : ?>
					<div class="jvs-grid-2">
						<?php
						$jvs_idx = 0;
						while ($jvs_news_query->have_posts()) :
							$jvs_news_query->the_post();
							$post_id    = get_the_ID();
							$post_cats  = get_the_category($post_id);
							$badge_text = !empty($post_cats) ? $post_cats[0]->name : 'Tin tức';
							$img_url    = $jvs_resolve_post_image($post_id, $jvs_idx);
							$excerpt    = wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 22, '...');
							$jvs_idx++;
						?>
							<article class="jvs-card jvs-card--interactive jvs-news-card">
								<div class="jvs-aspect-video">
									<img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="jvs-img-cover">
								</div>
								<div class="jvs-card-pad" style="display: flex; flex-direction: column; gap: 8px; flex: 1;">
									<div class="jvs-news-meta">
										<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($badge_text); ?></span>
										<span class="jvs-small jvs-mono"><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
									</div>
									<h2 class="jvs-h3">
										<a href="<?php echo esc_url(get_permalink()); ?>" class="jvs-news-card__link"><?php echo esc_html(get_the_title()); ?></a>
									</h2>
									<?php if ($excerpt !== '') : ?>
										<p class="jvs-small"><?php echo esc_html($excerpt); ?></p>
									<?php endif; ?>
								</div>
							</article>
						<?php endwhile; ?>
					</div>

					<?php
					$jvs_max_pages = (int) $jvs_news_query->max_num_pages;
					if ($jvs_max_pages > 1) :
						$jvs_page_links = array();
						$jvs_start      = max(1, $jvs_paged - 2);
						$jvs_end        = min($jvs_max_pages, $jvs_start + 4);
						if ($jvs_end - $jvs_start < 4) {
							$jvs_start = max(1, $jvs_end - 4);
						}
						$jvs_base_args = array();
						if ($jvs_active_cat !== '') {
							$jvs_base_args['cat'] = $jvs_active_cat;
						}
						if ($jvs_search_query !== '') {
							$jvs_base_args['tu_khoa'] = $jvs_search_query;
						}
					?>
						<nav class="jvs-pagination" aria-label="Phân trang bài viết">
							<?php if ($jvs_paged > 1) :
								$prev_url = add_query_arg(array_merge($jvs_base_args, array('trang' => $jvs_paged - 1)), $jvs_news_url);
							?>
								<a href="<?php echo esc_url($prev_url); ?>" class="jvs-page-btn" aria-label="Trang trước">&lsaquo;</a>
							<?php endif; ?>

							<?php for ($p = $jvs_start; $p <= $jvs_end; $p++) :
								$page_url = $p === 1 && empty($jvs_base_args)
									? $jvs_news_url
									: add_query_arg(array_merge($jvs_base_args, array('trang' => $p)), $jvs_news_url);
							?>
								<a href="<?php echo esc_url($page_url); ?>" class="jvs-page-btn<?php echo $p === $jvs_paged ? ' is-active' : ''; ?>"<?php echo $p === $jvs_paged ? ' aria-current="page"' : ''; ?>><?php echo esc_html($p); ?></a>
							<?php endfor; ?>

							<?php if ($jvs_paged < $jvs_max_pages) :
								$next_url = add_query_arg(array_merge($jvs_base_args, array('trang' => $jvs_paged + 1)), $jvs_news_url);
							?>
								<a href="<?php echo esc_url($next_url); ?>" class="jvs-page-btn" aria-label="Trang sau">&rsaquo;</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>

				<?php else : ?>
					<div class="jvs-card jvs-card-low jvs-card-pad-lg" style="gap: 12px; align-items: flex-start;">
						<h2 class="jvs-h3">Không tìm thấy bài viết phù hợp</h2>
						<p class="jvs-muted">Vui lòng thử từ khóa khác hoặc xem toàn bộ bài viết trong chuyên mục Tin tức.</p>
						<a href="<?php echo esc_url($jvs_news_url); ?>" class="jvs-btn jvs-btn-primary">Xem tất cả bài viết</a>
					</div>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
