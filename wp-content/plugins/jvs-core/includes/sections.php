<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render JVS 3-tier Header when using Blocksy theme (matching the JVS mockup).
 */
function jvs_render_blocksy_custom_header() {
	if ( 'blocksy' !== get_stylesheet() ) {
		return;
	}

	$hotline_tech  = jvs_get_option( 'hotline_tech', '0984 899 943' );
	$hotline_sales = jvs_get_option( 'hotline_2', '0909 812 252' );
	$hotline_main  = jvs_get_option( 'hotline_sales', '0967 033 533' );
	$tagline       = jvs_get_option( 'brand_tagline', 'THIẾT BỊ GIÁO DỤC - VĂN PHÒNG' );
	$search_cats   = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'number' => 12 ) );
	$cart_count    = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$cart_url      = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/yeu-cau-bao-gia/' );
	$account_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
	$logo_id       = get_theme_mod( 'custom_logo' );
	$logo_url      = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
	?>
	<div class="jvs-header-wrap">
		<!-- 1. TOP BAR DARK -->
		<div class="jvs-topbar">
			<div class="jvs-container jvs-topbar-inner">
				<div class="jvs-topbar-phones">
					<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hotline_tech ) ); ?>">Tư vấn kỹ thuật <strong><?php echo esc_html( $hotline_tech ); ?></strong></a>
					<span aria-hidden="true">·</span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hotline_sales ) ); ?>">Tư vấn bán hàng <strong><?php echo esc_html( $hotline_sales ); ?></strong></a>
					<span aria-hidden="true">·</span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hotline_main ) ); ?>">Hotline <strong><?php echo esc_html( $hotline_main ); ?></strong></a>
				</div>
				<a href="<?php echo esc_url( is_user_logged_in() ? admin_url() : wp_login_url() ); ?>" class="jvs-topbar-login">
					<span class="material-symbols-outlined">person</span>
					<span><?php echo is_user_logged_in() ? 'Quản trị' : 'Đăng nhập'; ?></span>
				</a>
			</div>
		</div>

		<!-- 2. STICKY MAIN HEADER + 3. MAIN NAV -->
		<header class="jvs-main-header">
			<div class="jvs-header-middle">
				<div class="jvs-container jvs-header-middle-inner">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="jvs-brand-link">
						<?php if ( $logo_url ) : ?>
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="JVS Logo" class="jvs-brand-logo-img" />
						<?php else : ?>
							<div class="jvs-brand-badge">JVS</div>
						<?php endif; ?>
						<div class="jvs-brand-text">
							<span class="jvs-brand-name">JVS.VN</span>
							<span class="jvs-brand-sub"><?php echo esc_html( $tagline ); ?></span>
						</div>
					</a>

					<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="jvs-search-bar">
						<input type="hidden" name="post_type" value="product" />
						<select name="product_cat" aria-label="Chọn danh mục tìm kiếm" class="jvs-search-select">
							<option value="">Tất cả danh mục</option>
							<?php if ( ! is_wp_error( $search_cats ) && ! empty( $search_cats ) ) : ?>
								<?php foreach ( $search_cats as $sc ) : ?>
									<?php if ( 'uncategorized' === $sc->slug ) continue; ?>
									<option value="<?php echo esc_attr( $sc->slug ); ?>"><?php echo esc_html( $sc->name ); ?></option>
								<?php endforeach; ?>
							<?php endif; ?>
						</select>
						<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Tìm kiếm sản phẩm..." class="jvs-search-input" />
						<button type="submit" aria-label="Tìm kiếm" class="jvs-search-btn">
							<span class="material-symbols-outlined">search</span>
						</button>
					</form>

					<div class="jvs-header-actions">
						<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hotline_main ) ); ?>" class="jvs-header-action">
							<span class="material-symbols-outlined jvs-icon-red">call</span>
							<span class="jvs-action-text">
								<small>Hotline</small>
								<strong><?php echo esc_html( $hotline_main ); ?></strong>
							</span>
						</a>
						<a href="<?php echo esc_url( $account_url ); ?>" class="jvs-header-action">
							<span class="material-symbols-outlined">account_circle</span>
							<span>Tài khoản</span>
						</a>
						<a href="<?php echo esc_url( $cart_url ); ?>" class="jvs-header-action">
							<span class="jvs-cart-icon-wrap">
								<span class="material-symbols-outlined">shopping_cart</span>
								<span class="jvs-cart-badge"><?php echo esc_html( $cart_count ); ?></span>
							</span>
							<span>Giỏ hàng</span>
						</a>
					</div>
				</div>
			</div>

			<nav aria-label="Điều hướng chính" class="jvs-nav-bar">
				<div class="jvs-container jvs-nav-inner">
					<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jvs-cat-btn">
						<span class="material-symbols-outlined">menu</span>
						<span>Danh mục</span>
					</a>
					<?php
					if ( has_nav_menu( 'menu_1' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'menu_1',
								'container'      => false,
								'menu_class'     => 'jvs-nav-list',
								'fallback_cb'    => false,
							)
						);
					} else {
						?>
						<ul class="jvs-nav-list">
							<li class="current-menu-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a></li>
							<li><a href="<?php echo esc_url( home_url( '/gioi-thieu/' ) ); ?>">Giới Thiệu</a></li>
							<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Sản phẩm</a></li>
							<li><a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>">Giải pháp</a></li>
							<li><a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Công trình</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#tin-tuc' ) ); ?>">Tin Tức</a></li>
							<li><a href="<?php echo esc_url( home_url( '/yeu-cau-bao-gia/' ) ); ?>">Liên hệ</a></li>
						</ul>
						<?php
					}
					?>
				</div>
			</nav>
		</header>
	</div>
	<?php
}
add_action( 'wp_body_open', 'jvs_render_blocksy_custom_header' );

/**
 * Reusable JVS Homepage Section Renderers & Shortcodes.
 * Used by Blocksy (via shortcodes/Elementor) and jvs-theme.
 */

if ( ! function_exists( 'jvs_render_product_card' ) ) {
	function jvs_render_product_card( $product_id, $show_actions = true ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : null;
		if ( ! $product ) {
			return;
		}
		$permalink = get_permalink( $product_id );
		$img_url   = get_the_post_thumbnail_url( $product_id, 'medium' );
		$brands    = wp_get_post_terms( $product_id, 'jvs_brand', array( 'fields' => 'names' ) );
		$brand     = ( ! is_wp_error( $brands ) && ! empty( $brands ) ) ? $brands[0] : '';
		$in_stock  = $product->is_in_stock();
		$reg_price = $product->get_regular_price();
		$sale      = $product->get_sale_price();
		$zalo_url  = jvs_get_option( 'zalo_url', 'https://zalo.me/0967033533' );
		$quote_url = add_query_arg( 'san_pham', rawurlencode( get_the_title( $product_id ) ), home_url( '/yeu-cau-bao-gia/' ) );
		?>
		<article class="bg-light-surface rounded-lg border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm hover:border-light-primary transition-colors">
			<a href="<?php echo esc_url( $permalink ); ?>" class="relative product-img-box overflow-hidden flex items-center justify-center">
				<?php if ( $img_url ) : ?>
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title( $product_id ) ); ?>" class="w-full h-full object-contain" />
				<?php endif; ?>
				<?php if ( $in_stock ) : ?>
					<span class="absolute top-2 left-2 px-2 py-0.5 bg-success-container text-on-success-container font-label text-label-sm font-semibold">CÒN HÀNG</span>
				<?php endif; ?>
				<?php if ( $reg_price && $sale && $reg_price > $sale ) : ?>
					<?php $pct = round( ( ( $reg_price - $sale ) / $reg_price ) * 100 ); ?>
					<span class="absolute top-2 right-2 px-2 py-0.5 bg-light-primary text-light-on-primary font-label text-label-sm font-semibold">-<?php echo esc_html( $pct ); ?>%</span>
				<?php endif; ?>
			</a>

			<?php if ( $brand ) : ?>
				<span class="font-label text-label-sm text-light-on-surface-variant uppercase"><?php echo esc_html( $brand ); ?></span>
			<?php endif; ?>

			<h3 class="font-label text-label-md font-semibold text-light-secondary line-clamp-2">
				<a href="<?php echo esc_url( $permalink ); ?>" class="hover:text-light-primary"><?php echo esc_html( get_the_title( $product_id ) ); ?></a>
			</h3>

			<div class="mt-auto">
				<?php if ( $sale && $reg_price ) : ?>
					<div class="flex items-baseline gap-2">
						<span class="font-title text-title-md text-light-primary font-bold tabular-nums"><?php echo esc_html( number_format( (float) $sale, 0, ',', '.' ) ); ?>₫</span>
						<span class="font-body text-label-sm text-light-on-surface-variant line-through tabular-nums"><?php echo esc_html( number_format( (float) $reg_price, 0, ',', '.' ) ); ?>₫</span>
					</div>
				<?php elseif ( $reg_price ) : ?>
					<span class="font-title text-title-md text-light-primary font-bold tabular-nums"><?php echo esc_html( number_format( (float) $reg_price, 0, ',', '.' ) ); ?>₫</span>
				<?php else : ?>
					<span class="font-title text-title-md text-light-primary font-bold">Liên hệ</span>
				<?php endif; ?>
			</div>

			<?php if ( $show_actions ) : ?>
				<div class="pt-2 flex items-center gap-1.5">
					<a href="<?php echo esc_url( $quote_url ); ?>" class="flex-1 text-center py-2 rounded-sm bg-light-primary text-light-on-primary hover:bg-light-on-primary-container font-label text-label-sm">Yêu cầu báo giá</a>
					<a href="<?php echo esc_url( $zalo_url ); ?>" target="_blank" rel="noopener" class="px-3 py-2 rounded-sm bg-light-surface-container-low text-light-secondary hover:bg-light-surface-container font-label text-label-sm">Zalo</a>
				</div>
			<?php endif; ?>
		</article>
		<?php
	}
}

function jvs_section_hero() {
	$sidebar_items = array(
		array( 'name' => 'Máy chiếu', 'icon' => 'videocam', 'anchor' => '#may-chieu' ),
		array( 'name' => 'Màn hình tương tác', 'icon' => 'tv', 'anchor' => '#man-hinh-tuong-tac' ),
		array( 'name' => 'Màn hình cường lực', 'icon' => 'desktop_windows', 'anchor' => '#man-hinh-cuong-luc' ),
		array( 'name' => 'Màn hình quảng cáo', 'icon' => 'featured_video', 'anchor' => '#man-hinh-quang-cao' ),
		array( 'name' => 'Màn hình Digital Signage', 'icon' => 'view_carousel', 'anchor' => '#man-hinh-quang-cao' ),
		array( 'name' => 'Máy scan', 'icon' => 'document_scanner', 'anchor' => '#may-scan' ),
		array( 'name' => 'Máy hủy tài liệu', 'icon' => 'delete_sweep', 'anchor' => '#may-huy' ),
		array( 'name' => 'Camera AI', 'icon' => 'nest_cam_indoor', 'anchor' => '#cong-trinh' ),
		array( 'name' => 'Máy in', 'icon' => 'print', 'anchor' => home_url( '/shop/' ) ),
		array( 'name' => 'Bảng trượt Hàn Quốc', 'icon' => 'view_column', 'anchor' => '#bang-truot' ),
		array( 'name' => 'Phần mềm bản quyền', 'icon' => 'verified', 'anchor' => home_url( '/shop/' ) ),
		array( 'name' => 'Giải pháp', 'icon' => 'layers', 'anchor' => home_url( '/giai-phap/' ) ),
	);

	$hero_img    = jvs_get_option( 'hero_image' );
	if ( ! $hero_img && function_exists( 'get_stylesheet_directory_uri' ) ) {
		$hero_img = get_stylesheet_directory_uri() . '/assets/img/standin-1.webp';
	}
	$latest_news = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post_status'    => 'publish',
		)
	);

	ob_start();
	?>
	<section class="bg-light-surface-container-low py-gutter-lg">
		<div class="jvs-container grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
			<aside class="lg:col-span-3 bg-light-surface rounded-lg border border-light-outline-variant p-2 hidden lg:flex flex-col justify-between">
				<?php foreach ( $sidebar_items as $si ) : ?>
					<?php
					$term = get_term_by( 'name', $si['name'], 'product_cat' );
					$url  = ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : $si['anchor'];
					if ( is_wp_error( $url ) ) {
						$url = $si['anchor'];
					}
					?>
					<a href="<?php echo esc_url( $url ); ?>" class="flex items-center gap-2.5 px-3 py-2 rounded-sm hover:bg-light-surface-container-low text-light-secondary hover:text-light-primary font-label text-label-md transition-colors">
						<span class="material-symbols-outlined text-[18px]" aria-hidden="true"><?php echo esc_html( $si['icon'] ); ?></span>
						<span><?php echo esc_html( $si['name'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</aside>

			<div class="lg:col-span-6 flex flex-col gap-gutter-md">
				<div class="relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-secondary flex-1 min-h-[340px] flex items-end">
					<?php if ( $hero_img ) : ?>
						<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php echo esc_attr( jvs_get_option( 'hero_title' ) ); ?>" class="absolute inset-0 w-full h-full object-cover" />
					<?php endif; ?>
					<div class="absolute inset-0 bg-gradient-to-t from-light-secondary/95 via-light-secondary/65 to-light-secondary/30"></div>
					<div class="relative z-10 p-gutter-lg flex flex-col gap-gutter-sm">
						<span class="self-start px-2.5 py-1 rounded-sm bg-light-primary text-light-on-primary font-label text-label-sm font-semibold">
							<?php echo esc_html( jvs_get_option( 'hero_badge' ) ); ?>
						</span>
						<h1 class="font-headline text-headline-lg text-light-on-secondary text-balance">
							<?php echo esc_html( jvs_get_option( 'hero_title' ) ); ?>
						</h1>
						<p class="font-body text-body-sm text-light-on-secondary/90">
							<?php echo esc_html( jvs_get_option( 'hero_subtitle' ) ); ?>
						</p>
						<div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
							<a href="<?php echo esc_url( jvs_get_option( 'hero_btn1_url' ) ); ?>" class="px-gutter-md py-2.5 rounded-sm bg-light-primary text-light-on-primary hover:bg-light-on-primary-container font-label text-label-md">
								<?php echo esc_html( jvs_get_option( 'hero_btn1_text' ) ); ?>
							</a>
							<a href="<?php echo esc_url( jvs_get_option( 'hero_btn2_url' ) ); ?>" class="px-gutter-md py-2.5 rounded-sm bg-light-surface text-light-secondary hover:bg-light-surface-container font-label text-label-md">
								<?php echo esc_html( jvs_get_option( 'hero_btn2_text' ) ); ?>
							</a>
						</div>
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
					<a href="<?php echo esc_url( jvs_get_option( 'promo1_url' ) ); ?>" class="rounded-lg bg-light-surface border border-light-outline-variant p-3 hover:border-light-primary transition-colors flex items-center gap-2.5">
						<span class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0"><span class="material-symbols-outlined text-[22px]">videocam</span></span>
						<span class="font-label text-label-md text-light-secondary"><?php echo esc_html( jvs_get_option( 'promo1_title' ) ); ?></span>
					</a>
					<a href="<?php echo esc_url( jvs_get_option( 'promo2_url' ) ); ?>" class="rounded-lg bg-light-surface border border-light-outline-variant p-3 hover:border-light-primary transition-colors flex items-center gap-2.5">
						<span class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0"><span class="material-symbols-outlined text-[22px]">nest_cam_indoor</span></span>
						<span class="font-label text-label-md text-light-secondary"><?php echo esc_html( jvs_get_option( 'promo2_title' ) ); ?></span>
					</a>
					<a href="<?php echo esc_url( jvs_get_option( 'promo3_url' ) ); ?>" class="rounded-lg bg-light-surface border border-light-outline-variant p-3 hover:border-light-primary transition-colors flex items-center gap-2.5">
						<span class="w-10 h-10 rounded-sm bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0"><span class="material-symbols-outlined text-[22px]">verified</span></span>
						<span class="font-label text-label-md text-light-secondary"><?php echo esc_html( jvs_get_option( 'promo3_title' ) ); ?></span>
					</a>
				</div>
			</div>

			<div class="lg:col-span-3 flex flex-col gap-gutter-md">
				<a href="<?php echo esc_url( jvs_get_option( 'right_promo1_url' ) ); ?>" class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface p-3 flex items-center gap-3 hover:border-light-primary transition-colors">
					<span class="w-12 h-12 rounded-sm bg-light-primary-container text-light-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">tv</span></span>
					<div>
						<span class="font-label text-label-sm text-light-primary font-semibold"><?php echo esc_html( jvs_get_option( 'right_promo1_badge' ) ); ?></span>
						<p class="font-title text-label-md text-light-secondary"><?php echo esc_html( jvs_get_option( 'right_promo1_title' ) ); ?></p>
					</div>
				</a>
				<a href="<?php echo esc_url( jvs_get_option( 'right_promo2_url' ) ); ?>" class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface p-3 flex items-center gap-3 hover:border-light-primary transition-colors">
					<span class="w-12 h-12 rounded-sm bg-light-surface-container-low text-light-secondary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">document_scanner</span></span>
					<div>
						<span class="font-label text-label-sm text-light-primary font-semibold"><?php echo esc_html( jvs_get_option( 'right_promo2_badge' ) ); ?></span>
						<p class="font-title text-label-md text-light-secondary"><?php echo esc_html( jvs_get_option( 'right_promo2_title' ) ); ?></p>
					</div>
				</a>
				<div class="rounded-lg bg-light-surface border border-light-outline-variant p-gutter-md flex-1 flex flex-col gap-gutter-sm">
					<h2 class="font-title text-label-lg text-light-secondary pb-2 border-b border-light-outline-variant">Tin mới cập nhật</h2>
					<ul class="flex flex-col gap-gutter-sm">
						<?php foreach ( $latest_news as $news ) : ?>
							<li>
								<a href="<?php echo esc_url( get_permalink( $news->ID ) ); ?>" class="block group">
									<p class="font-label text-label-md text-light-secondary group-hover:text-light-primary line-clamp-2"><?php echo esc_html( $news->post_title ); ?></p>
									<span class="font-label text-label-sm text-light-on-surface-variant"><?php echo esc_html( get_the_date( 'j \T\h\á\n\g n, Y', $news->ID ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_hero', 'jvs_section_hero' );

function jvs_section_trust() {
	$trusts = array(
		array( 'icon' => 'verified', 'text' => jvs_get_option( 'trust_1' ) ),
		array( 'icon' => 'layers', 'text' => jvs_get_option( 'trust_2' ) ),
		array( 'icon' => 'local_shipping', 'text' => jvs_get_option( 'trust_3' ) ),
		array( 'icon' => 'support_agent', 'text' => jvs_get_option( 'trust_4' ) ),
	);
	ob_start();
	?>
	<section class="bg-light-surface border-y border-light-outline-variant py-gutter-lg">
		<div class="jvs-container grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 lg:divide-x divide-light-outline-variant gap-4 lg:gap-0">
			<?php foreach ( $trusts as $idx => $tr ) : ?>
				<div class="flex items-center gap-3 lg:px-4 <?php echo 0 === $idx ? 'lg:pl-0' : ''; ?>">
					<span class="material-symbols-outlined text-[24px] text-light-primary shrink-0" aria-hidden="true"><?php echo esc_html( $tr['icon'] ); ?></span>
					<span class="font-title text-label-lg text-light-secondary"><?php echo esc_html( $tr['text'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_trust', 'jvs_section_trust' );

function jvs_section_brands() {
	$brands = get_terms( array( 'taxonomy' => 'jvs_brand', 'hide_empty' => false, 'number' => 8 ) );
	ob_start();
	?>
	<section class="bg-light-surface py-section-md">
		<div class="jvs-container flex flex-col gap-gutter-lg">
			<div class="flex items-center gap-3">
				<span class="w-1.5 h-6 bg-light-primary rounded-sm" aria-hidden="true"></span>
				<h2 class="font-headline text-headline-lg-mobile text-light-secondary">Thương hiệu phân phối</h2>
			</div>
			<div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-gutter-sm">
				<?php if ( ! is_wp_error( $brands ) && ! empty( $brands ) ) : ?>
					<?php foreach ( $brands as $b ) : ?>
						<a href="<?php echo esc_url( get_term_link( $b ) ); ?>" class="h-16 rounded-sm border border-light-outline-variant bg-light-surface flex items-center justify-center font-headline font-bold text-label-md text-light-secondary hover:text-light-primary hover:border-light-primary transition-colors uppercase">
							<?php echo esc_html( $b->name ); ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_brands', 'jvs_section_brands' );

function jvs_section_products( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title'  => 'MÀN HÌNH TƯƠNG TÁC',
			'cat'    => 'Màn hình tương tác',
			'limit'  => 4,
			'bg'     => 'bg-light-surface-container-low',
			'banner' => 'no',
			'id'     => '',
		),
		$atts
	);

	$with_banner = ( 'yes' === $atts['banner'] );
	$limit       = (int) $atts['limit'];
	$term        = get_term_by( 'name', $atts['cat'], 'product_cat' );
	$pids        = array();
	if ( $term && ! is_wp_error( $term ) ) {
		$pids = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => $limit,
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'tax_query'      => array(
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					),
				),
			)
		);
	}
	$cat_url = ( $term && ! is_wp_error( $term ) ) ? get_term_link( $term ) : home_url( '/shop/' );

	ob_start();
	?>
	<section <?php echo $atts['id'] ? 'id="' . esc_attr( $atts['id'] ) . '"' : ''; ?> class="<?php echo esc_attr( $atts['bg'] ); ?> py-section-md">
		<div class="jvs-container flex flex-col gap-gutter-lg">
			<div class="flex items-center justify-between gap-gutter-md">
				<div class="flex items-center gap-3">
					<span class="w-1.5 h-6 bg-light-primary rounded-sm" aria-hidden="true"></span>
					<h2 class="font-headline text-headline-lg-mobile text-light-secondary"><?php echo esc_html( $atts['title'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $cat_url ); ?>" class="font-label text-label-md text-light-primary hover:underline shrink-0">Xem tất cả →</a>
			</div>

			<?php $col_count = $with_banner ? ( count( $pids ) + 1 ) : max( 1, min( 4, count( $pids ) ) ); ?>
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-<?php echo esc_attr( $col_count ); ?> gap-gutter-lg items-stretch">
				<?php if ( $with_banner ) : ?>
					<div class="rounded-lg bg-light-secondary text-light-on-secondary p-gutter-lg flex flex-col justify-between">
						<div class="flex flex-col gap-gutter-sm">
							<span class="font-label text-label-sm text-light-primary-container uppercase tracking-wider">BOXLIGHT LASER</span>
							<h3 class="font-headline text-headline-sm">Máy chiếu Laser giáo dục &amp; hội trường</h3>
							<p class="font-body text-body-sm text-light-on-secondary/80">Tuổi thọ nguồn sáng 20.000 giờ, không cần thay bóng.</p>
						</div>
						<a href="<?php echo esc_url( $cat_url ); ?>" class="self-start px-gutter-md py-2 rounded-sm bg-light-primary text-light-on-primary font-label text-label-md mt-4">Xem máy chiếu →</a>
					</div>
				<?php endif; ?>

				<?php
				if ( ! empty( $pids ) && function_exists( 'jvs_render_product_card' ) ) :
					foreach ( $pids as $pid ) :
						jvs_render_product_card( $pid );
					endforeach;
				elseif ( empty( $pids ) ) :
					echo '<p class="text-light-on-surface-variant col-span-4">Chưa có sản phẩm trong danh mục này.</p>';
				endif;
				?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_products', 'jvs_section_products' );

function jvs_section_projects() {
	$projects = get_posts(
		array(
			'post_type'      => 'jvs_project',
			'posts_per_page' => 6,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		)
	);
	ob_start();
	?>
	<section id="cong-trinh" class="bg-light-surface py-section-lg">
		<div class="jvs-container flex flex-col gap-gutter-xl">
			<div class="flex items-center justify-between">
				<div class="flex items-center gap-3">
					<span class="w-1.5 h-6 bg-light-primary rounded-sm" aria-hidden="true"></span>
					<h2 class="font-headline text-headline-lg-mobile text-light-secondary">CÔNG TRÌNH TIÊU BIỂU</h2>
				</div>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'jvs_project' ) ); ?>" class="font-label text-label-md text-light-primary hover:underline">Xem tất cả →</a>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
				<?php foreach ( $projects as $idx => $proj ) : ?>
					<?php
					$is_large = ( $idx < 2 );
					$col_cls  = $is_large ? 'md:col-span-6 h-72' : 'md:col-span-3 h-56';
					$p_img    = get_the_post_thumbnail_url( $proj->ID, 'large' );
					if ( ! $p_img && function_exists( 'get_stylesheet_directory_uri' ) ) {
						$p_img = get_stylesheet_directory_uri() . '/assets/img/standin-' . ( ( $idx % 6 ) + 1 ) . '.webp';
					}
					?>
					<a href="<?php echo esc_url( get_permalink( $proj->ID ) ); ?>" class="<?php echo esc_attr( $col_cls ); ?> relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-secondary block">
						<?php if ( $p_img ) : ?>
							<img src="<?php echo esc_url( $p_img ); ?>" alt="<?php echo esc_attr( $proj->post_title ); ?>" class="w-full h-full object-cover" />
						<?php endif; ?>
						<div class="absolute inset-0 bg-gradient-to-t from-light-secondary/95 via-light-secondary/50 to-light-secondary/20"></div>
						<h3 class="absolute bottom-4 left-4 right-4 font-headline <?php echo $is_large ? 'text-headline-sm' : 'text-label-lg'; ?> text-light-on-secondary">
							<?php echo esc_html( $proj->post_title ); ?>
						</h3>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_projects', 'jvs_section_projects' );

function jvs_section_certificates() {
	$cert_labels = array( 'Chứng nhận phân phối Ricoh', 'Chứng nhận phân phối Boxlight', 'Chứng nhận phân phối EIKI', 'Chứng nhận phân phối Plustek' );
	ob_start();
	?>
	<section class="bg-light-surface-container-low py-section-md">
		<div class="jvs-container flex flex-col gap-gutter-lg">
			<div class="flex items-center gap-3">
				<span class="w-1.5 h-6 bg-light-primary rounded-sm" aria-hidden="true"></span>
				<h2 class="font-headline text-headline-lg-mobile text-light-secondary">CHỨNG NHẬN PHÂN PHỐI</h2>
			</div>
			<div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php
					$c_img = jvs_get_option( 'cert_' . $i );
					if ( ! $c_img && function_exists( 'get_stylesheet_directory_uri' ) ) {
						$c_img = get_stylesheet_directory_uri() . '/assets/img/standin-' . $i . '.webp';
					}
					?>
					<div class="rounded-lg bg-light-surface border border-light-outline-variant p-4 flex flex-col items-center justify-center min-h-[180px] text-center">
						<img src="<?php echo esc_url( $c_img ); ?>" alt="<?php echo esc_attr( $cert_labels[ $i - 1 ] ); ?>" class="w-full h-44 object-cover rounded-sm mb-2" />
						<span class="font-label text-label-md text-light-secondary"><?php echo esc_html( $cert_labels[ $i - 1 ] ); ?></span>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_certificates', 'jvs_section_certificates' );

function jvs_section_news() {
	$news_cats = array( 'Giải pháp công nghệ', 'Tin sản phẩm', 'Tin doanh nghiệp', 'Tin thị trường', 'Hướng dẫn sử dụng' );
	$all_news  = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 5, 'post_status' => 'publish' ) );
	ob_start();
	?>
	<section id="tin-tuc" class="bg-light-surface py-section-md">
		<div class="jvs-container flex flex-col gap-gutter-lg">
			<div class="flex flex-wrap items-center justify-between gap-gutter-md">
				<div class="flex items-center gap-3">
					<span class="w-1.5 h-6 bg-light-primary rounded-sm" aria-hidden="true"></span>
					<h2 class="font-headline text-headline-lg-mobile text-light-secondary">TIN TỨC – XU HƯỚNG</h2>
				</div>
				<div class="flex flex-wrap items-center gap-gutter-xs">
					<?php foreach ( $news_cats as $nc_idx => $nc_name ) : ?>
						<?php
						$nc_term = get_term_by( 'name', $nc_name, 'category' );
						$nc_url  = ( $nc_term && ! is_wp_error( $nc_term ) ) ? get_term_link( $nc_term ) : '#tin-tuc';
						$cls     = 0 === $nc_idx ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-secondary hover:bg-light-surface-container';
						?>
						<a href="<?php echo esc_url( $nc_url ); ?>" class="px-3 py-1.5 rounded-full font-label text-label-sm <?php echo esc_attr( $cls ); ?>"><?php echo esc_html( $nc_name ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( ! empty( $all_news ) ) : ?>
				<?php
				$featured_post = $all_news[0];
				$side_posts    = array_slice( $all_news, 1 );
				$f_cats        = get_the_category( $featured_post->ID );
				$f_cat_name    = ! empty( $f_cats ) ? $f_cats[0]->name : 'Tin tức';
				$f_img         = get_the_post_thumbnail_url( $featured_post->ID, 'large' );
				if ( ! $f_img && function_exists( 'get_stylesheet_directory_uri' ) ) {
					$f_img = get_stylesheet_directory_uri() . '/assets/img/standin-2.webp';
				}
				?>
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
					<article class="lg:col-span-6 rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface flex flex-col">
						<?php if ( $f_img ) : ?>
							<img src="<?php echo esc_url( $f_img ); ?>" alt="<?php echo esc_attr( $featured_post->post_title ); ?>" class="w-full h-64 object-cover" />
						<?php endif; ?>
						<div class="p-gutter-lg flex flex-col gap-gutter-sm">
							<div class="flex items-center gap-2 font-label text-label-sm text-light-on-surface-variant">
								<span class="text-light-primary font-semibold"><?php echo esc_html( $f_cat_name ); ?></span>
								<span>•</span>
								<span><?php echo esc_html( get_the_date( 'j \T\h\á\n\g n, Y', $featured_post->ID ) ); ?></span>
							</div>
							<h3 class="font-headline text-headline-sm text-light-secondary">
								<a href="<?php echo esc_url( get_permalink( $featured_post->ID ) ); ?>" class="hover:text-light-primary"><?php echo esc_html( $featured_post->post_title ); ?></a>
							</h3>
							<p class="font-body text-body-sm text-light-on-surface-variant"><?php echo esc_html( get_the_excerpt( $featured_post->ID ) ); ?></p>
						</div>
					</article>

					<div class="lg:col-span-6 flex flex-col gap-gutter-md justify-between">
						<?php foreach ( $side_posts as $s_idx => $sp ) : ?>
							<?php
							$sp_cats = get_the_category( $sp->ID );
							$sp_cat  = ! empty( $sp_cats ) ? $sp_cats[0]->name : 'Tin tức';
							$sp_img  = get_the_post_thumbnail_url( $sp->ID, 'thumbnail' );
							if ( ! $sp_img && function_exists( 'get_stylesheet_directory_uri' ) ) {
								$sp_img = get_stylesheet_directory_uri() . '/assets/img/standin-' . ( ( $s_idx % 6 ) + 1 ) . '.webp';
							}
							?>
							<article class="rounded-lg border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md">
								<div class="flex flex-col gap-1">
									<span class="font-label text-label-sm text-light-primary"><?php echo esc_html( $sp_cat ); ?> · <?php echo esc_html( get_the_date( 'j \T\h\á\n\g n, Y', $sp->ID ) ); ?></span>
									<h3 class="font-title text-label-lg text-light-secondary">
										<a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>" class="hover:text-light-primary"><?php echo esc_html( $sp->post_title ); ?></a>
									</h3>
								</div>
								<?php if ( $sp_img ) : ?>
									<img src="<?php echo esc_url( $sp_img ); ?>" alt="<?php echo esc_attr( $sp->post_title ); ?>" class="w-20 h-16 object-cover rounded-sm shrink-0" />
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_news', 'jvs_section_news' );

function jvs_section_cta() {
	ob_start();
	?>
	<section id="bao-gia" class="bg-light-surface py-section-md">
		<div class="jvs-container">
			<div class="rounded-lg bg-gradient-to-r from-light-primary to-light-on-primary-container p-gutter-xl flex flex-col gap-gutter-lg text-light-on-primary">
				<h2 class="font-headline text-headline-lg-mobile"><?php echo esc_html( jvs_get_option( 'cta_title' ) ); ?></h2>
				<form id="jvs-home-quote-form" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
					<input type="hidden" name="action" value="jvs_submit_quote" />
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'jvs_quote_submit' ) ); ?>" />
					<div class="md:col-span-3 flex flex-col gap-1">
						<label for="cta-name" class="font-label text-label-sm text-light-on-primary">Họ tên *</label>
						<input id="cta-name" name="name" type="text" required placeholder="Nhập họ tên" class="rounded-sm border-0 bg-light-surface text-light-on-surface px-3 py-2.5 text-body-sm focus:ring-2 focus:ring-light-on-primary" />
					</div>
					<div class="md:col-span-3 flex flex-col gap-1">
						<label for="cta-phone" class="font-label text-label-sm text-light-on-primary">Số điện thoại *</label>
						<input id="cta-phone" name="phone" type="tel" required placeholder="Nhập số điện thoại" class="rounded-sm border-0 bg-light-surface text-light-on-surface px-3 py-2.5 text-body-sm focus:ring-2 focus:ring-light-on-primary" />
					</div>
					<div class="md:col-span-3 flex flex-col gap-1">
						<label for="cta-need" class="font-label text-label-sm text-light-on-primary">Nhu cầu</label>
						<input id="cta-need" name="item" type="text" placeholder="Thiết bị / Giải pháp cần tư vấn" class="rounded-sm border-0 bg-light-surface text-light-on-surface px-3 py-2.5 text-body-sm focus:ring-2 focus:ring-light-on-primary" />
					</div>
					<div class="md:col-span-3">
						<button type="submit" class="w-full py-2.5 px-gutter-md rounded-sm bg-light-secondary text-light-on-secondary hover:opacity-95 font-label text-label-lg cursor-pointer">
							<?php echo esc_html( jvs_get_option( 'cta_button_text' ) ); ?>
						</button>
					</div>
					<div id="jvs-home-quote-msg" class="md:col-span-12 font-label text-label-md"></div>
				</form>
			</div>
		</div>
	</section>
	<script>
	document.getElementById('jvs-home-quote-form')?.addEventListener('submit', async function(e) {
		e.preventDefault();
		const msg = document.getElementById('jvs-home-quote-msg');
		msg.textContent = 'Đang gửi yêu cầu...';
		const res = await fetch(<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, {
			method: 'POST',
			body: new FormData(this)
		});
		const data = await res.json();
		msg.textContent = data.data?.message || (data.success ? 'Đã tiếp nhận yêu cầu!' : 'Có lỗi xảy ra.');
		if (data.success) this.reset();
	});
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_cta', 'jvs_section_cta' );
