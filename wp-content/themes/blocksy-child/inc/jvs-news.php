<?php
/**
 * JVS News / Blog Templates, Shortcodes & Gutenberg Patterns.
 *
 * Provides switchable & embeddable templates/components for /tin-tuc/ (Posts Page):
 * 1. Editorial 3-column (Flowbite style): 1 featured image post + 2 text columns
 * 2. Hover Zoom Grid (Preline style): 2-col 16:12 image zoom + title hover + category pills
 * 3. Image Overlay Grid (Preline style): 2-col 350px overlay cards with author avatar & gradient scrim
 * 4. Card Grid 3-column (Flowbite style): image, category badge, title, excerpt, author & read time
 * 5. Minimal Card Grid 2-column (Flowbite style): badge + time ago, title, excerpt, author + read more
 * 6. SOTA Modular Components: Paged 2-col grid + Sidebar widgets (Categories, Featured list, Follow box)
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Query latest published WordPress posts for News templates.
 *
 * @param int    $count    Number of posts to fetch.
 * @param string $category Optional category slug.
 * @return array<int, array<string, mixed>>
 */
function jvs_get_news_posts($count = 7, $category = '')
{
	$query_args = array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => max(1, (int) $count),
		'orderby' => 'date',
		'order' => 'DESC',
		'ignore_sticky_posts' => true,
	);

	if ($category !== '') {
		$query_args['category_name'] = sanitize_title($category);
	}

	$query = new WP_Query($query_args);
	$posts = array();

	$fallback_imgs = array(
		content_url('/uploads/2026/12/ricoh-ocr-quan-ly-ho-so-dien-tu.webp'),
		content_url('/uploads/2026/12/ricoh-bao-mat-tai-lieu-kiem-soat-nguoi-dung.webp'),
		content_url('/uploads/2026/12/ricoh-tong-chi-phi-so-huu-tco.webp'),
		content_url('/uploads/2026/12/ricoh-he-sinh-thai-van-phong-thong-minh.webp'),
	);

	foreach ($query->posts as $idx => $post) {
		$thumb = get_the_post_thumbnail_url($post->ID, 'large');
		if (!$thumb) {
			$thumb = $fallback_imgs[$idx % count($fallback_imgs)];
		}

		$excerpt = has_excerpt($post->ID)
			? get_the_excerpt($post)
			: wp_trim_words(wp_strip_all_tags($post->post_content), 24, '...');

		$terms = get_the_category($post->ID);
		$tags = array();
		if (!is_wp_error($terms) && !empty($terms)) {
			foreach (array_slice($terms, 0, 3) as $term) {
				$tags[] = $term->name;
			}
		}
		if (empty($tags)) {
			$tags[] = 'Tin tức';
		}

		$author_id = (int) $post->post_author;
		$author_name = get_the_author_meta('display_name', $author_id) ?: 'JVS Editorial';
		$author_avatar = get_avatar_url($author_id, array('size' => 96));
		$word_count = count(preg_split('/\s+/u', trim(wp_strip_all_tags($post->post_content)), -1, PREG_SPLIT_NO_EMPTY));
		$read_minutes = max(1, (int) ceil($word_count / 200));
		$time_ago = human_time_diff((int) get_the_time('U', $post), (int) current_time('timestamp')) . ' trước';

		$posts[] = array(
			'id' => (int) $post->ID,
			'title' => get_the_title($post),
			'url' => get_permalink($post->ID),
			'image' => $thumb,
			'excerpt' => $excerpt,
			'date' => get_the_date('d/m/Y', $post),
			'read_time' => $read_minutes . ' phút đọc',
			'time_ago' => $time_ago,
			'tags' => $tags,
			'author_name' => $author_name,
			'author_avatar' => $author_avatar,
		);
	}

	return $posts;
}

/**
 * Mẫu 1: Editorial 3-column (Flowbite "Our Blog" adapted to JVS light theme).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_editorial_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'count' => 7,
		'category' => '',
	), $atts, 'jvs_news_editorial');

	$posts = jvs_get_news_posts((int) $atts['count'], (string) $atts['category']);
	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào.</p>';
	}

	$featured = $posts[0];
	$rest = array_slice($posts, 1);
	$col2 = array_slice($rest, 0, 3);
	$col3 = array_slice($rest, 3, 3);

	ob_start();
	?>
	<div class="jvs-news-editorial">
		<article class="jvs-news-editorial__featured">
			<a href="<?php echo esc_url($featured['url']); ?>" class="jvs-news-editorial__thumb">
				<img src="<?php echo esc_url($featured['image']); ?>" alt="<?php echo esc_attr($featured['title']); ?>"
					loading="lazy">
			</a>
			<h2 class="jvs-news-editorial__title">
				<a href="<?php echo esc_url($featured['url']); ?>"><?php echo esc_html($featured['title']); ?></a>
			</h2>
			<p class="jvs-news-editorial__excerpt"><?php echo esc_html($featured['excerpt']); ?></p>
			<a href="<?php echo esc_url($featured['url']); ?>" class="jvs-news-editorial__more">Đọc thêm <span
					aria-hidden="true">&rarr;</span></a>
		</article>

		<?php foreach (array($col2, $col3) as $column_posts): ?>
			<?php if (!empty($column_posts)): ?>
				<div class="jvs-news-editorial__col">
					<?php foreach ($column_posts as $item): ?>
						<article class="jvs-news-editorial__item">
							<h3 class="jvs-news-editorial__item-title">
								<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
							</h3>
							<p class="jvs-news-editorial__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
							<a href="<?php echo esc_url($item['url']); ?>" class="jvs-news-editorial__more">Đọc thêm <span
									aria-hidden="true">&rarr;</span></a>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_editorial', 'jvs_news_editorial_shortcode');

/**
 * Mẫu 2: Article Card Grid with Hover Zoom Images (Preline style).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_hover_zoom_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'count' => 4,
		'category' => '',
	), $atts, 'jvs_news_hover_zoom');

	$posts = jvs_get_news_posts((int) $atts['count'], (string) $atts['category']);
	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào.</p>';
	}

	ob_start();
	?>
	<div class="jvs-news-zoom-grid">
		<?php foreach ($posts as $item): ?>
			<a class="jvs-news-zoom-card" href="<?php echo esc_url($item['url']); ?>">
				<div class="jvs-news-zoom-card__media">
					<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>"
						loading="lazy">
				</div>
				<div class="jvs-news-zoom-card__body">
					<h2 class="jvs-news-zoom-card__title"><?php echo esc_html($item['title']); ?></h2>
					<p class="jvs-news-zoom-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
					<?php if (!empty($item['tags'])): ?>
						<div class="jvs-news-zoom-card__tags">
							<?php foreach ($item['tags'] as $tag): ?>
								<span class="jvs-news-zoom-card__tag"><?php echo esc_html($tag); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_hover_zoom', 'jvs_news_hover_zoom_shortcode');

/**
 * Mẫu 3: Post Card Grid with Image Overlays (Preline style).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_image_overlay_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'count' => 4,
		'category' => '',
	), $atts, 'jvs_news_image_overlay');

	$posts = jvs_get_news_posts((int) $atts['count'], (string) $atts['category']);
	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào.</p>';
	}

	ob_start();
	?>
	<div class="jvs-news-overlay-grid">
		<?php foreach ($posts as $item): ?>
			<a class="jvs-news-overlay-card" href="<?php echo esc_url($item['url']); ?>">
				<div class="jvs-news-overlay-card__media">
					<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>"
						loading="lazy">
				</div>
				<div class="jvs-news-overlay-card__top">
					<div class="jvs-news-overlay-card__author">
						<img src="<?php echo esc_url($item['author_avatar']); ?>"
							alt="<?php echo esc_attr($item['author_name']); ?>" width="44" height="44">
						<div>
							<span class="jvs-news-overlay-card__name"><?php echo esc_html($item['author_name']); ?></span>
							<span class="jvs-news-overlay-card__date"><?php echo esc_html($item['date']); ?></span>
						</div>
					</div>
				</div>
				<div class="jvs-news-overlay-card__bottom">
					<h2 class="jvs-news-overlay-card__title"><?php echo esc_html($item['title']); ?></h2>
					<p class="jvs-news-overlay-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_image_overlay', 'jvs_news_image_overlay_shortcode');

/**
 * Mẫu 4: Blog Card Grid 3-column (Flowbite style with image, badge, author & read time).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_card_grid_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'count' => 6,
		'category' => '',
	), $atts, 'jvs_news_card_grid');

	$posts = jvs_get_news_posts((int) $atts['count'], (string) $atts['category']);
	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào.</p>';
	}

	ob_start();
	?>
	<div class="jvs-news-card-grid">
		<?php foreach ($posts as $item): ?>
			<article class="jvs-news-card">
				<a href="<?php echo esc_url($item['url']); ?>" class="jvs-news-card__thumb">
					<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>"
						loading="lazy">
				</a>
				<div class="jvs-news-card__meta-top">
					<span class="jvs-news-card__badge"><?php echo esc_html($item['tags'][0]); ?></span>
				</div>
				<h2 class="jvs-news-card__title">
					<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
				</h2>
				<p class="jvs-news-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
				<div class="jvs-news-card__footer">
					<img src="<?php echo esc_url($item['author_avatar']); ?>"
						alt="<?php echo esc_attr($item['author_name']); ?>" width="36" height="36">
					<div class="jvs-news-card__author-info">
						<span class="jvs-news-card__author-name"><?php echo esc_html($item['author_name']); ?></span>
						<span
							class="jvs-news-card__date"><?php echo esc_html($item['date'] . ' · ' . $item['read_time']); ?></span>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_card_grid', 'jvs_news_card_grid_shortcode');

/**
 * Mẫu 5: Minimal Blog Card 2-column (Flowbite style without image: badge + time ago, author + read more).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_minimal_cards_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'count' => 4,
		'category' => '',
	), $atts, 'jvs_news_minimal_cards');

	$posts = jvs_get_news_posts((int) $atts['count'], (string) $atts['category']);
	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào.</p>';
	}

	ob_start();
	?>
	<div class="jvs-news-minimal-grid">
		<?php foreach ($posts as $item): ?>
			<article class="jvs-news-minimal-card">
				<div class="jvs-news-minimal-card__top">
					<span class="jvs-news-minimal-card__badge">
						<svg viewBox="0 0 20 20" fill="currentColor" width="13" height="13" aria-hidden="true">
							<path fill-rule="evenodd"
								d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z"
								clip-rule="evenodd" />
							<path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z" />
						</svg>
						<?php echo esc_html($item['tags'][0]); ?>
					</span>
					<span class="jvs-news-minimal-card__time"><?php echo esc_html($item['time_ago']); ?></span>
				</div>
				<h2 class="jvs-news-minimal-card__title">
					<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
				</h2>
				<p class="jvs-news-minimal-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
				<div class="jvs-news-minimal-card__bottom">
					<div class="jvs-news-minimal-card__author">
						<img src="<?php echo esc_url($item['author_avatar']); ?>"
							alt="<?php echo esc_attr($item['author_name']); ?>" width="28" height="28">
						<span><?php echo esc_html($item['author_name']); ?></span>
					</div>
					<a href="<?php echo esc_url($item['url']); ?>" class="jvs-news-minimal-card__more">Đọc thêm <span
							aria-hidden="true">&rarr;</span></a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_minimal_cards', 'jvs_news_minimal_cards_shortcode');

/**
 * SOTA Component 1: Paged News Grid (supports ?chuyen-muc= and ?trang=).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_paged_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'per_page' => 6,
		'columns' => 2,
		'category' => '',
	), $atts, 'jvs_news_paged');

	$per_page = max(1, (int) $atts['per_page']);
	$columns = max(1, min(3, (int) $atts['columns']));
	$paged = isset($_GET['trang']) ? max(1, (int) $_GET['trang']) : 1;
	$cat_slug = isset($_GET['chuyen-muc']) ? sanitize_title(wp_unslash($_GET['chuyen-muc'])) : sanitize_title((string) $atts['category']);

	$query_args = array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'posts_per_page' => $per_page,
		'paged' => $paged,
		'orderby' => 'date',
		'order' => 'DESC',
		'ignore_sticky_posts' => true,
	);

	if ($cat_slug !== '') {
		$query_args['category_name'] = $cat_slug;
	}

	$query = new WP_Query($query_args);
	if (empty($query->posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào trong chuyên mục này.</p>';
	}

	$fallback_imgs = array(
		content_url('/uploads/2026/12/ricoh-ocr-quan-ly-ho-so-dien-tu.webp'),
		content_url('/uploads/2026/12/ricoh-bao-mat-tai-lieu-kiem-soat-nguoi-dung.webp'),
		content_url('/uploads/2026/12/ricoh-tong-chi-phi-so-huu-tco.webp'),
		content_url('/uploads/2026/12/ricoh-he-sinh-thai-van-phong-thong-minh.webp'),
	);

	$base_url = get_permalink((int) get_option('page_for_posts')) ?: home_url('/tin-tuc/');
	if ($cat_slug !== '') {
		$base_url = add_query_arg('chuyen-muc', $cat_slug, $base_url);
	}

	ob_start();
	?>
	<div class="jvs-news-paged-wrap">
		<?php if ($cat_slug !== ''): ?>
			<?php $active_term = get_category_by_slug($cat_slug); ?>
			<div class="jvs-news-filter-bar">
				<span>Đang xem chuyên mục:
					<strong><?php echo esc_html($active_term ? $active_term->name : $cat_slug); ?></strong></span>
				<a href="<?php echo esc_url(get_permalink((int) get_option('page_for_posts')) ?: home_url('/tin-tuc/')); ?>">Xem
					tất cả</a>
			</div>
		<?php endif; ?>

		<div class="jvs-news-paged-grid jvs-news-paged-grid--cols-<?php echo esc_attr((string) $columns); ?>">
			<?php foreach ($query->posts as $idx => $post): ?>
				<?php
				$thumb = get_the_post_thumbnail_url($post->ID, 'large');
				if (!$thumb) {
					$thumb = $fallback_imgs[$idx % count($fallback_imgs)];
				}
				$excerpt = has_excerpt($post->ID)
					? get_the_excerpt($post)
					: wp_trim_words(wp_strip_all_tags($post->post_content), 22, '...');
				$terms = get_the_category($post->ID);
				$cat_name = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'Tin tức';
				?>
				<article class="jvs-news-sota-card">
					<a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="jvs-news-sota-card__thumb">
						<img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($post)); ?>"
							loading="lazy">
					</a>
					<div class="jvs-news-sota-card__body">
						<span class="jvs-news-sota-card__badge"><?php echo esc_html($cat_name); ?></span>
						<h2 class="jvs-news-sota-card__title">
							<a
								href="<?php echo esc_url(get_permalink($post->ID)); ?>"><?php echo esc_html(get_the_title($post)); ?></a>
						</h2>
						<p class="jvs-news-sota-card__excerpt"><?php echo esc_html($excerpt); ?></p>
						<div class="jvs-news-sota-card__date">Ngày đăng: <?php echo esc_html(get_the_date('d/m/Y', $post)); ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<?php
		$total_pages = (int) $query->max_num_pages;
		if ($total_pages > 1):
			?>
			<nav class="jvs-news-pagination" aria-label="Phân trang tin tức">
				<span class="jvs-news-pagination__info">Trang <?php echo esc_html((string) $paged); ?> /
					<?php echo esc_html((string) $total_pages); ?></span>
				<div class="jvs-news-pagination__links">
					<?php if ($paged > 1): ?>
						<a class="jvs-news-pagination__link"
							href="<?php echo esc_url(add_query_arg('trang', $paged - 1, $base_url)); ?>">&lsaquo; Trước</a>
					<?php endif; ?>

					<?php for ($i = 1; $i <= $total_pages; $i++): ?>
						<a class="jvs-news-pagination__link <?php echo $i === $paged ? 'is-active' : ''; ?>"
							href="<?php echo esc_url(add_query_arg('trang', $i, $base_url)); ?>" <?php echo $i === $paged ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html((string) $i); ?>
						</a>
					<?php endfor; ?>

					<?php if ($paged < $total_pages): ?>
						<a class="jvs-news-pagination__link"
							href="<?php echo esc_url(add_query_arg('trang', $paged + 1, $base_url)); ?>">Sau &rsaquo;</a>
					<?php endif; ?>
				</div>
			</nav>
		<?php endif; ?>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode('jvs_news_paged', 'jvs_news_paged_shortcode');

/**
 * SOTA Component 2: Sidebar Categories Widget.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_categories_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title' => 'Danh mục',
	), $atts, 'jvs_news_categories');

	$categories = get_categories(array(
		'taxonomy' => 'category',
		'hide_empty' => true,
		'orderby' => 'count',
		'order' => 'DESC',
	));

	$active_cat = isset($_GET['chuyen-muc']) ? sanitize_title(wp_unslash($_GET['chuyen-muc'])) : '';
	$base_url = get_permalink((int) get_option('page_for_posts')) ?: home_url('/tin-tuc/');

	ob_start();
	?>
	<div class="jvs-news-widget">
		<h3 class="jvs-news-widget__title"><?php echo esc_html((string) $atts['title']); ?></h3>
		<ul class="jvs-news-cat-list">
			<li>
				<a href="<?php echo esc_url($base_url); ?>" class="<?php echo $active_cat === '' ? 'is-active' : ''; ?>">
					<span>Tất cả bài viết</span>
				</a>
			</li>
			<?php foreach ($categories as $cat): ?>
				<li>
					<a href="<?php echo esc_url(add_query_arg('chuyen-muc', $cat->slug, $base_url)); ?>"
						class="<?php echo $active_cat === $cat->slug ? 'is-active' : ''; ?>">
						<span><?php echo esc_html($cat->name); ?></span>
						<span class="jvs-news-cat-list__count"><?php echo esc_html((string) $cat->count); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_categories', 'jvs_news_categories_shortcode');

/**
 * SOTA Component 3: Sidebar Featured / Latest Articles List.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_featured_list_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title' => 'Bài viết nổi bật',
		'count' => 5,
	), $atts, 'jvs_news_featured_list');

	$posts = jvs_get_news_posts((int) $atts['count']);
	if (empty($posts)) {
		return '';
	}

	ob_start();
	?>
	<div class="jvs-news-widget">
		<h3 class="jvs-news-widget__title"><?php echo esc_html((string) $atts['title']); ?></h3>
		<div class="jvs-news-featured-list">
			<?php foreach ($posts as $item): ?>
				<article class="jvs-news-featured-list__item">
					<h4 class="jvs-news-featured-list__title">
						<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
					</h4>
					<p class="jvs-news-featured-list__excerpt">
						<?php echo esc_html(wp_trim_words($item['excerpt'], 18, '...')); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_featured_list', 'jvs_news_featured_list_shortcode');

/**
 * SOTA Component 4: Sidebar Follow & Contact CTA Box.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_follow_box_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title' => 'Theo dõi chúng tôi',
		'subtitle' => 'Bạn đang cần giải pháp thiết bị & phòng học thông minh?',
		'btn_text' => 'Liên hệ tư vấn',
		'btn_url' => '/lien-he/',
	), $atts, 'jvs_news_follow_box');

	$btn_url = (string) $atts['btn_url'];
	if (strpos($btn_url, 'http') !== 0) {
		$btn_url = home_url($btn_url);
	}

	ob_start();
	?>
	<div class="jvs-news-widget">
		<h3 class="jvs-news-widget__title"><?php echo esc_html((string) $atts['title']); ?></h3>
		<div class="jvs-news-follow__socials">
			<a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook JVS"
				class="jvs-news-follow__icon">
				<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true">
					<path
						d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z" />
				</svg>
			</a>
			<a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube JVS"
				class="jvs-news-follow__icon">
				<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true">
					<path
						d="M21.543 6.498C22 8.28 22 12 22 12s0 3.72-.457 5.502c-.254.985-.997 1.76-1.938 2.022C17.896 20 12 20 12 20s-5.893 0-7.605-.476c-.945-.266-1.687-1.04-1.938-2.022C2 15.72 2 12 2 12s0-3.72.457-5.502c.254-.985.997-1.76 1.938-2.022C6.107 4 12 4 12 4s5.896 0 7.605.476c.945.266 1.687 1.04 1.938 2.022zM10 15.5l6-3.5-6-3.5v7z" />
				</svg>
			</a>
			<a href="<?php echo esc_url($btn_url); ?>" aria-label="Email & Liên hệ JVS" class="jvs-news-follow__icon">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"
					aria-hidden="true">
					<path stroke-linecap="round" stroke-linejoin="round"
						d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
				</svg>
			</a>
		</div>
		<?php if (trim((string) $atts['subtitle']) !== ''): ?>
			<p class="jvs-news-follow__text"><?php echo esc_html((string) $atts['subtitle']); ?></p>
		<?php endif; ?>
		<a href="<?php echo esc_url($btn_url); ?>"
			class="jvs-news-follow__btn"><?php echo esc_html((string) $atts['btn_text']); ?></a>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_follow_box', 'jvs_news_follow_box_shortcode');

/**
 * SOTA / Classic JVS Component 5: Category News Section (e.g., Tin Thị Trường, Tin Doanh Nghiệp).
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_by_category_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'category'  => '',
		'title'     => '',
		'count'     => 2,
		'columns'   => 2,
		'show_more' => true,
	), $atts, 'jvs_news_by_category');

	$cat_slug = sanitize_title((string) $atts['category']);
	$count    = max(1, (int) $atts['count']);
	$columns  = max(1, min(3, (int) $atts['columns']));
	$posts    = jvs_get_news_posts($count, $cat_slug);

	if (empty($posts)) {
		return '<p class="jvs-news-empty">Chưa có bài viết nào trong chuyên mục này.</p>';
	}

	$heading = trim((string) $atts['title']);
	$cat_obj = $cat_slug !== '' ? get_category_by_slug($cat_slug) : null;
	if ($heading === '') {
		$heading = $cat_obj ? $cat_obj->name : 'Tin tức mới nhất';
	}

	$base_url = get_permalink((int) get_option('page_for_posts')) ?: home_url('/tin-tuc/');
	$more_url = $cat_slug !== '' ? add_query_arg('chuyen-muc', $cat_slug, $base_url) : $base_url;
	$show_more = filter_var($atts['show_more'], FILTER_VALIDATE_BOOLEAN);

	ob_start();
	?>
	<section class="jvs-news-cat-section">
		<div class="jvs-news-cat-section__head">
			<h2 class="jvs-news-cat-section__title"><?php echo esc_html($heading); ?></h2>
			<?php if ($show_more) : ?>
				<a href="<?php echo esc_url($more_url); ?>" class="jvs-news-cat-section__more">Xem tất cả <span aria-hidden="true">&rsaquo;</span></a>
			<?php endif; ?>
		</div>
		<div class="jvs-news-cat-section__grid jvs-news-cat-section__grid--cols-<?php echo esc_attr((string) $columns); ?>">
			<?php foreach ($posts as $item) : ?>
				<article class="jvs-news-cat-card">
					<a href="<?php echo esc_url($item['url']); ?>" class="jvs-news-cat-card__thumb">
						<img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy">
					</a>
					<div class="jvs-news-cat-card__cat"><?php echo esc_html(implode(' · ', $item['tags'])); ?></div>
					<h3 class="jvs-news-cat-card__title">
						<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['title']); ?></a>
					</h3>
					<div class="jvs-news-cat-card__date"><?php echo esc_html($item['date']); ?></div>
					<p class="jvs-news-cat-card__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_news_by_category', 'jvs_news_by_category_shortcode');

/**
 * SOTA / Classic JVS Component 6: Sidebar Category Posts with Small Thumbnails.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_sidebar_category_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title'    => 'Tin xem nhiều',
		'category' => '',
		'count'    => 3,
		'orderby'  => 'date',
	), $atts, 'jvs_news_sidebar_category');

	$cat_slug = sanitize_title((string) $atts['category']);
	$count    = max(1, (int) $atts['count']);
	$orderby  = in_array($atts['orderby'], array('date', 'comment_count'), true) ? $atts['orderby'] : 'date';

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'orderby'             => $orderby,
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	);
	if ($cat_slug !== '') {
		$query_args['category_name'] = $cat_slug;
	}

	$query = new WP_Query($query_args);
	if (empty($query->posts)) {
		return '<div class="jvs-news-widget"><h3 class="jvs-news-widget__title">' . esc_html((string) $atts['title']) . '</h3><p class="jvs-news-empty">Chưa có bài viết.</p></div>';
	}

	$fallback_imgs = array(
		content_url('/uploads/2026/12/ricoh-ocr-quan-ly-ho-so-dien-tu.webp'),
		content_url('/uploads/2026/12/ricoh-bao-mat-tai-lieu-kiem-soat-nguoi-dung.webp'),
		content_url('/uploads/2026/12/ricoh-tong-chi-phi-so-huu-tco.webp'),
	);

	ob_start();
	?>
	<div class="jvs-news-widget">
		<h3 class="jvs-news-widget__title"><?php echo esc_html((string) $atts['title']); ?></h3>
		<div class="jvs-news-mini-list">
			<?php foreach ($query->posts as $idx => $post) : ?>
				<?php
				$thumb = get_the_post_thumbnail_url($post->ID, 'thumbnail');
				if (!$thumb) {
					$thumb = $fallback_imgs[$idx % count($fallback_imgs)];
				}
				?>
				<a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="jvs-news-mini-item">
					<div class="jvs-news-mini-item__thumb">
						<img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($post)); ?>" loading="lazy">
					</div>
					<div class="jvs-news-mini-item__info">
						<div class="jvs-news-mini-item__title"><?php echo esc_html(get_the_title($post)); ?></div>
						<div class="jvs-news-mini-item__meta"><?php echo esc_html(get_the_date('d/m/Y', $post)); ?></div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode('jvs_news_sidebar_category', 'jvs_news_sidebar_category_shortcode');

/**
 * SOTA / Classic JVS Component 7: Sidebar Featured / Best-selling Products.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_news_sidebar_products_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title'  => 'Sản phẩm bán chạy',
		'count'  => 4,
		'source' => 'best_selling',
	), $atts, 'jvs_news_sidebar_products');

	$count  = max(1, (int) $atts['count']);
	$source = (string) $atts['source'];

	$query_args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
	);

	if ($source === 'best_selling') {
		$query_args['meta_key'] = 'total_sales';
		$query_args['orderby']  = 'meta_value_num';
		$query_args['order']    = 'DESC';
	} elseif ($source === 'featured') {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => 'featured',
			),
		);
	} else {
		$query_args['orderby'] = 'date';
		$query_args['order']   = 'DESC';
	}

	$query = new WP_Query($query_args);
	if (empty($query->posts)) {
		return '<div class="jvs-news-widget"><h3 class="jvs-news-widget__title">' . esc_html((string) $atts['title']) . '</h3><p class="jvs-news-empty">Chưa có sản phẩm.</p></div>';
	}

	ob_start();
	?>
	<div class="jvs-news-widget">
		<h3 class="jvs-news-widget__title"><?php echo esc_html((string) $atts['title']); ?></h3>
		<div class="jvs-news-mini-list">
			<?php foreach ($query->posts as $post) : ?>
				<?php
				$thumb = get_the_post_thumbnail_url($post->ID, 'thumbnail');
				if (!$thumb) {
					$thumb = function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src('thumbnail') : '';
				}
				$terms    = get_the_terms($post->ID, 'product_cat');
				$cat_name = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : 'Sản phẩm JVS';
				$product  = function_exists('wc_get_product') ? wc_get_product($post->ID) : null;
				$price    = ($product && $product->get_price() !== '') ? wp_strip_all_tags($product->get_price_html()) : 'Liên hệ';
				?>
				<a href="<?php echo esc_url(get_permalink($post->ID)); ?>" class="jvs-news-mini-item jvs-news-mini-item--product">
					<div class="jvs-news-mini-item__thumb jvs-news-mini-item__thumb--square">
						<?php if ($thumb) : ?>
							<img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($post)); ?>" loading="lazy">
						<?php endif; ?>
					</div>
					<div class="jvs-news-mini-item__info">
						<div class="jvs-news-mini-item__cat"><?php echo esc_html($cat_name); ?></div>
						<div class="jvs-news-mini-item__title"><?php echo esc_html(get_the_title($post)); ?></div>
						<div class="jvs-news-mini-item__price"><?php echo esc_html($price); ?></div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode('jvs_news_sidebar_products', 'jvs_news_sidebar_products_shortcode');

/**
 * Add dedicated "JVS - Tin tức" category to Gutenberg Block Inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
add_filter('block_categories_all', function ($categories) {
	return array_merge(
		array(
			array(
				'slug' => 'jvs-news',
				'title' => 'JVS - Tin tức',
				'icon' => 'admin-post',
			),
		),
		$categories
	);
});

/**
 * Register all 9 JVS News components as real Gutenberg Dynamic Blocks
 * with live ServerSideRender preview and Inspector controls.
 */
function jvs_register_news_dynamic_blocks()
{
	if (!function_exists('register_block_type')) {
		return;
	}

	$js_path = get_stylesheet_directory() . '/assets/js/jvs-news-blocks.js';
	$css_path = get_stylesheet_directory() . '/assets/css/jvs-news.css';

	wp_register_script(
		'jvs-news-blocks-editor',
		get_stylesheet_directory_uri() . '/assets/js/jvs-news-blocks.js',
		array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'),
		file_exists($js_path) ? (string) filemtime($js_path) : '1.0',
		true
	);

	$cat_options = array(
		array('label' => '— Tất cả chuyên mục —', 'value' => ''),
	);
	$wp_cats = get_categories(array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	));
	if (!is_wp_error($wp_cats)) {
		foreach ($wp_cats as $cat) {
			$cat_options[] = array(
				'label' => $cat->name . ' (' . $cat->count . ')',
				'value' => $cat->slug,
			);
		}
	}
	wp_localize_script('jvs-news-blocks-editor', 'jvsNewsEditorData', array(
		'categories' => $cat_options,
	));

	wp_register_style(
		'jvs-news-blocks-editor-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-news.css',
		array(),
		file_exists($css_path) ? (string) filemtime($css_path) : '1.0'
	);

	$blocks = array(
		'jvs/news-editorial' => array(
			'render_callback' => 'jvs_news_editorial_shortcode',
			'attributes' => array(
				'count' => array('type' => 'number', 'default' => 7),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-hover-zoom' => array(
			'render_callback' => 'jvs_news_hover_zoom_shortcode',
			'attributes' => array(
				'count' => array('type' => 'number', 'default' => 4),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-image-overlay' => array(
			'render_callback' => 'jvs_news_image_overlay_shortcode',
			'attributes' => array(
				'count' => array('type' => 'number', 'default' => 4),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-card-grid' => array(
			'render_callback' => 'jvs_news_card_grid_shortcode',
			'attributes' => array(
				'count' => array('type' => 'number', 'default' => 6),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-minimal-cards' => array(
			'render_callback' => 'jvs_news_minimal_cards_shortcode',
			'attributes' => array(
				'count' => array('type' => 'number', 'default' => 4),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-paged' => array(
			'render_callback' => 'jvs_news_paged_shortcode',
			'attributes' => array(
				'per_page' => array('type' => 'number', 'default' => 6),
				'columns' => array('type' => 'number', 'default' => 2),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/news-categories' => array(
			'render_callback' => 'jvs_news_categories_shortcode',
			'attributes' => array(
				'title' => array('type' => 'string', 'default' => 'Danh mục'),
			),
		),
		'jvs/news-featured-list' => array(
			'render_callback' => 'jvs_news_featured_list_shortcode',
			'attributes' => array(
				'title' => array('type' => 'string', 'default' => 'Bài viết nổi bật'),
				'count' => array('type' => 'number', 'default' => 5),
			),
		),
		'jvs/news-follow-box' => array(
			'render_callback' => 'jvs_news_follow_box_shortcode',
			'attributes' => array(
				'title' => array('type' => 'string', 'default' => 'Theo dõi chúng tôi'),
				'subtitle' => array('type' => 'string', 'default' => 'Bạn đang cần giải pháp thiết bị & phòng học thông minh?'),
				'btn_text' => array('type' => 'string', 'default' => 'Liên hệ tư vấn'),
				'btn_url' => array('type' => 'string', 'default' => '/lien-he/'),
			),
		),
		'jvs/news-by-category' => array(
			'render_callback' => 'jvs_news_by_category_shortcode',
			'attributes'      => array(
				'category'  => array('type' => 'string', 'default' => ''),
				'title'     => array('type' => 'string', 'default' => ''),
				'count'     => array('type' => 'number', 'default' => 2),
				'columns'   => array('type' => 'number', 'default' => 2),
				'show_more' => array('type' => 'boolean', 'default' => true),
			),
		),
		'jvs/news-sidebar-category' => array(
			'render_callback' => 'jvs_news_sidebar_category_shortcode',
			'attributes'      => array(
				'title'    => array('type' => 'string', 'default' => 'Tin xem nhiều'),
				'category' => array('type' => 'string', 'default' => ''),
				'count'    => array('type' => 'number', 'default' => 3),
				'orderby'  => array('type' => 'string', 'default' => 'date'),
			),
		),
		'jvs/news-sidebar-products' => array(
			'render_callback' => 'jvs_news_sidebar_products_shortcode',
			'attributes'      => array(
				'title'  => array('type' => 'string', 'default' => 'Sản phẩm bán chạy'),
				'count'  => array('type' => 'number', 'default' => 4),
				'source' => array('type' => 'string', 'default' => 'best_selling'),
			),
		),
	);

	foreach ($blocks as $block_name => $config) {
		register_block_type($block_name, array(
			'api_version' => 2,
			'editor_script' => 'jvs-news-blocks-editor',
			'editor_style' => 'jvs-news-blocks-editor-style',
			'render_callback' => $config['render_callback'],
			'attributes' => $config['attributes'],
		));
	}
}
add_action('init', 'jvs_register_news_dynamic_blocks');

/**
 * Ensure JVS News block editor script & styles are always enqueued in Gutenberg.
 */
add_action('enqueue_block_editor_assets', function () {
	wp_enqueue_script('jvs-news-blocks-editor');
	wp_enqueue_style('jvs-news-blocks-editor-style');
});

/**
 * Keep the editor enabled on the Posts Page (/tin-tuc/) and show a quick guide metabox.
 */
add_action('edit_form_after_title', function ($post) {
	if ($post && (int) $post->ID === (int) get_option('page_for_posts')) {
		add_post_type_support('page', 'editor');
	}
}, 0);

add_action('add_meta_boxes_page', function ($post) {
	if (!$post || (int) $post->ID !== (int) get_option('page_for_posts')) {
		return;
	}
	add_meta_box(
		'jvs_news_blocks_guide',
		'JVS - Hướng dẫn khối Tin tức',
		function () {
			?>
		<p style="margin-top:0">Bấm dấu <strong>+</strong> &rarr; tab <strong>Blocks</strong> &rarr; kéo xuống nhóm <strong>JVS
				- Tin tức</strong> để chọn trực quan các khối (có xem trước giao diện &amp; chỉnh số bài ở cột bên phải).</p>
		<p style="margin:6px 0 0;font-size:12px;color:#475569">Gợi ý bố cục kiểu SOTA: Chèn block <strong>Columns
				(66/33)</strong>, cột trái chọn <em>Danh sách bài viết + Phân trang</em>, cột phải kéo các block
			<em>Sidebar</em>.</p>
		<?php
		},
		'page',
		'side',
		'high'
	);
});
