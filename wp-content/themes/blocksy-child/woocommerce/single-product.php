<?php
/**
 * JVS B2B Single Product Template (Chi tiết sản phẩm).
 *
 * Overrides WooCommerce single-product.php inside Blocksy Child theme.
 * Supports two states from real WooCommerce data:
 *   A) Priced & purchasable: WooCommerce price/sale + qty + Add to Cart
 *   B) Quote-only (no price set): "Liên hệ báo giá" + "Yêu cầu báo giá" + "In báo giá"
 * Stock status is always rendered independently of price.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header('shop');

while (have_posts()) :
	the_post();
	global $product;
	if (!$product instanceof WC_Product) {
		$product = wc_get_product(get_the_ID());
	}
	if (!$product instanceof WC_Product) {
		continue;
	}

	$product_id   = $product->get_id();
	$product_name = $product->get_name();
	$sku          = $product->get_sku();
	$brand_label  = function_exists('jvs_catalog_get_brand_label') ? jvs_catalog_get_brand_label($product_id) : '';
	$primary_cat  = jvs_pdp_get_primary_category($product_id);
	$shop_url     = (function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0) ? get_permalink(wc_get_page_id('shop')) : home_url('/san-pham/');

	$gallery      = jvs_pdp_get_gallery_images($product);
	$has_price    = jvs_pdp_has_price($product);
	$price_html   = $has_price ? jvs_catalog_get_price_html($product) : 'Liên hệ báo giá';
	$stock_badge  = jvs_catalog_get_stock_badge($product);

	$all_specs    = jvs_pdp_parse_specs($product);
	$bullet_specs = empty($all_specs) ? jvs_pdp_parse_bullet_specs($product) : array();
	$quick_specs  = jvs_pdp_get_quick_specs($all_specs, 4);
	$linked_parts = jvs_pdp_get_linked_parts($product);
	$docs         = jvs_pdp_get_documents($product);
	$related_ids  = function_exists('wc_get_related_products') ? wc_get_related_products($product_id, 4) : array();

	$clean_name   = html_entity_decode(wp_strip_all_tags($product_name), ENT_QUOTES, 'UTF-8');
	$clean_sku    = html_entity_decode(wp_strip_all_tags($sku), ENT_QUOTES, 'UTF-8');
	$quote_url    = add_query_arg(
		array(
			'san-pham' => rawurlencode($clean_name),
			'model'    => rawurlencode($clean_sku !== '' ? $clean_sku : $clean_name),
		),
		home_url('/lien-he/')
	);
	$tech_phone    = '0984 899 963';
	$tech_digits   = '0984899963';
	$sales_phone   = '0909 612 352';
	$sales_digits  = '0909612352';
	$zalo_url      = 'https://zalo.me/' . $sales_digits;

	// Split specs into 2 balanced groups for desktop 2-col display.
	$spec_half     = !empty($all_specs) ? (int) ceil(count($all_specs) / 2) : 0;
	$specs_left    = $spec_half > 0 ? array_slice($all_specs, 0, $spec_half) : array();
	$specs_right   = $spec_half > 0 ? array_slice($all_specs, $spec_half) : array();
	$bullet_half   = !empty($bullet_specs) ? (int) ceil(count($bullet_specs) / 2) : 0;
	$bullets_left  = $bullet_half > 0 ? array_slice($bullet_specs, 0, $bullet_half) : array();
	$bullets_right = $bullet_half > 0 ? array_slice($bullet_specs, $bullet_half) : array();
	?>
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class('jvs-pdp', $product); ?>>
		<div class="jvs-container" style="padding-top: 12px;">
			<?php do_action('woocommerce_before_single_product'); ?>
		</div>

		<!-- Breadcrumb -->
		<section class="jvs-pdp-head">
			<div class="jvs-container">
				<nav class="jvs-pdp-breadcrumb" aria-label="Breadcrumb">
					<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
					<span>/</span>
					<a href="<?php echo esc_url($shop_url); ?>">Sản phẩm</a>
					<?php if ($primary_cat instanceof WP_Term) :
						$cat_link = get_term_link($primary_cat);
						if (!is_wp_error($cat_link)) :
					?>
						<span>/</span>
						<a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($primary_cat->name); ?></a>
					<?php endif; endif; ?>
					<span>/</span>
					<span class="jvs-pdp-breadcrumb-current"><?php echo esc_html($product_name); ?></span>
				</nav>
			</div>
		</section>

		<!-- Phần đầu trang sản phẩm: 2 cột 50/50 -->
		<section class="jvs-pdp-section">
			<div class="jvs-container jvs-pdp-top">
				<!-- Cột trái: Gallery ảnh -->
				<div class="jvs-pdp-gallery">
					<div class="jvs-pdp-main-img">
						<?php if (!empty($gallery)) : ?>
							<img id="jvs-pdp-main-img" src="<?php echo esc_url($gallery[0]['full']); ?>" alt="<?php echo esc_attr($gallery[0]['alt']); ?>">
							<button type="button" class="jvs-pdp-zoom-btn" onclick="jvsPdpOpenZoom()" aria-label="Phóng to ảnh sản phẩm">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<circle cx="11" cy="11" r="8"></circle>
									<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
									<line x1="11" y1="8" x2="11" y2="14"></line>
									<line x1="8" y1="11" x2="14" y2="11"></line>
								</svg>
							</button>
						<?php endif; ?>
					</div>

					<?php if (count($gallery) > 1) : ?>
						<div class="jvs-pdp-thumbs" role="list" aria-label="Ảnh thu nhỏ sản phẩm">
							<?php foreach ($gallery as $idx => $g) : ?>
								<button
									type="button"
									class="jvs-pdp-thumb<?php echo $idx === 0 ? ' is-active' : ''; ?>"
									onclick="jvsPdpSwapImg(this, '<?php echo esc_url($g['full']); ?>')"
									aria-label="<?php echo esc_attr($product_name . ' - ảnh ' . ($idx + 1)); ?>"
								>
									<img src="<?php echo esc_url($g['thumb']); ?>" alt="<?php echo esc_attr($g['alt']); ?>">
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<!-- Cột phải: Thông tin & Hành động -->
				<div class="jvs-pdp-info">
					<div class="jvs-pdp-meta">
						<?php if ($brand_label !== '') : ?>
							<span class="jvs-pdp-brand"><?php echo esc_html($brand_label); ?></span>
						<?php endif; ?>
						<?php if ($sku !== '') : ?>
							<span class="jvs-pdp-sku">Model / SKU: <?php echo esc_html($sku); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="jvs-pdp-title"><?php echo esc_html($product_name); ?></h1>

					<!-- Giá hoặc Liên hệ báo giá -->
					<div class="jvs-pdp-price-box">
						<span class="jvs-pdp-price-now"><?php echo wp_kses_post($price_html); ?></span>
					</div>

					<!-- Tình trạng kho ở dòng riêng (độc lập với giá) -->
					<div>
						<span class="jvs-badge <?php echo esc_attr($stock_badge['class']); ?>">
							<?php echo esc_html($stock_badge['label']); ?>
						</span>
					</div>

					<!-- 3-5 thông số nổi bật -->
					<?php if (!empty($quick_specs)) : ?>
						<div class="jvs-pdp-quick-specs">
							<?php foreach ($quick_specs as $qs) : ?>
								<div class="jvs-pdp-spec-row">
									<span class="jvs-pdp-spec-key"><?php echo esc_html($qs['label']); ?></span>
									<span class="jvs-pdp-spec-val"><?php echo esc_html($qs['value']); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<!-- Vùng hành động chính -->
					<div class="jvs-pdp-actions">
						<?php if ($has_price) :
							$buy_now_url = function_exists('wc_get_checkout_url')
								? add_query_arg('add-to-cart', $product_id, wc_get_checkout_url())
								: $quote_url;
						?>
							<div class="jvs-pdp-cart-row">
								<?php woocommerce_template_single_add_to_cart(); ?>
							</div>
							<a href="<?php echo esc_url($buy_now_url); ?>" class="jvs-btn jvs-btn-quote-outline">
								Mua ngay
							</a>
						<?php else : ?>
							<a href="<?php echo esc_url($quote_url); ?>" class="jvs-btn jvs-btn-quote">
								+ Thêm vào danh sách báo giá
							</a>
						<?php endif; ?>

						<button type="button" class="jvs-btn jvs-btn-print" onclick="jvsPdpOpenQuoteModal()">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
							In báo giá
						</button>
					</div>

					<!-- Box Đầu mối hỗ trợ B2B -->
					<div class="jvs-pdp-support-box">
						<div class="jvs-pdp-support-title">Đầu mối hỗ trợ B2B</div>
						<div class="jvs-pdp-support-rows">
							<div class="jvs-pdp-support-row">
								<span>Tư vấn kỹ thuật:</span>
								<a href="tel:<?php echo esc_attr($tech_digits); ?>"><?php echo esc_html($tech_phone); ?></a>
							</div>
							<div class="jvs-pdp-support-row">
								<span>Kinh doanh dự án:</span>
								<a href="tel:<?php echo esc_attr($sales_digits); ?>"><?php echo esc_html($sales_phone); ?></a>
							</div>
						</div>
						<div class="jvs-pdp-support-actions">
							<a href="<?php echo esc_url($zalo_url); ?>" target="_blank" rel="noopener noreferrer" class="jvs-pdp-zalo-btn">
								Chat Zalo B2B
							</a>
							<a href="<?php echo esc_url($quote_url); ?>" class="jvs-link">
								Yêu cầu khảo sát &amp; lắp đặt →
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Thông tin chi tiết bên dưới (Tab Desktop + Accordion Mobile) -->
		<section class="jvs-pdp-section jvs-pdp-section--low">
			<div class="jvs-container">
				<!-- Desktop Tabs -->
				<div class="jvs-pdp-tabs-wrap">
					<div class="jvs-tabs-bar" role="tablist">
						<button type="button" class="jvs-tab-btn is-active" onclick="jvsPdpSwitchTab('specs', this)" role="tab" aria-selected="true">Thông số kỹ thuật</button>
						<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('desc', this)" role="tab" aria-selected="false">Mô tả sản phẩm</button>
						<?php if (!empty($linked_parts)) : ?>
							<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('parts', this)" role="tab" aria-selected="false">Vật tư, linh kiện</button>
						<?php endif; ?>
						<?php if (!empty($docs)) : ?>
							<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('docs', this)" role="tab" aria-selected="false">Tài liệu kỹ thuật</button>
						<?php endif; ?>
					</div>

					<!-- Tab 1: Thông số kỹ thuật (mở sẵn) -->
					<div id="jvs-pdp-tab-specs" class="jvs-tab-panel is-active">
						<?php if (!empty($all_specs)) : ?>
							<div class="jvs-specs-groups">
								<table class="jvs-specs-table">
									<tbody>
										<?php foreach ($specs_left as $row) : ?>
											<tr>
												<th><?php echo esc_html($row['label']); ?></th>
												<td><?php echo esc_html($row['value']); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
								<?php if (!empty($specs_right)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($specs_right as $row) : ?>
												<tr>
													<th><?php echo esc_html($row['label']); ?></th>
													<td><?php echo esc_html($row['value']); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php endif; ?>
							</div>
						<?php elseif (!empty($bullet_specs)) : ?>
							<div class="jvs-specs-groups">
								<table class="jvs-specs-table">
									<tbody>
										<?php foreach ($bullets_left as $item) : ?>
											<tr>
												<td><?php echo esc_html($item); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
								<?php if (!empty($bullets_right)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($bullets_right as $item) : ?>
												<tr>
													<td><?php echo esc_html($item); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php endif; ?>
							</div>
						<?php else : ?>
							<div class="jvs-desc-card">
								<?php echo wp_kses_post(wpautop($product->get_short_description())); ?>
							</div>
						<?php endif; ?>
					</div>

					<!-- Tab 2: Mô tả sản phẩm -->
					<div id="jvs-pdp-tab-desc" class="jvs-tab-panel">
						<div class="jvs-desc-card">
							<?php
							$desc_html = apply_filters('the_content', get_the_content());
							echo wp_kses_post(jvs_pdp_format_description($desc_html, $product));
							?>
						</div>
					</div>

					<!-- Tab 3: Vật tư, linh kiện (chỉ hiện khi có sản phẩm liên kết) -->
					<?php if (!empty($linked_parts)) : ?>
						<div id="jvs-pdp-tab-parts" class="jvs-tab-panel">
							<div class="jvs-b2b-grid">
								<?php foreach ($linked_parts as $part) :
									$card = jvs_pdp_get_card_data($part);
								?>
									<article class="jvs-b2b-card">
										<a class="jvs-b2b-card__media" href="<?php echo esc_url($card['url']); ?>">
											<span class="jvs-b2b-card__badge"><?php echo esc_html($card['badge']); ?></span>
											<?php if ($card['image'] !== '') : ?>
												<img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['title']); ?>" loading="lazy">
											<?php endif; ?>
										</a>
										<div class="jvs-b2b-card__body">
											<div class="jvs-b2b-card__meta"><?php echo esc_html($card['meta']); ?></div>
											<h3 class="jvs-b2b-card__title">
												<a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a>
											</h3>
											<?php if (!empty($card['specs'])) : ?>
												<ul class="jvs-b2b-card__specs">
													<?php foreach ($card['specs'] as $sp) : ?>
														<li><?php echo esc_html($sp); ?></li>
													<?php endforeach; ?>
												</ul>
											<?php endif; ?>
										</div>
										<div class="jvs-b2b-card__footer">
											<div class="jvs-b2b-card__price-col">
												<?php if ($card['has_price']) : ?>
													<div class="jvs-b2b-card__price"><?php echo wp_kses_post($card['price_html']); ?></div>
												<?php else : ?>
													<span class="jvs-b2b-card__price-label">Giá tham khảo</span>
													<span class="jvs-b2b-card__price-contact">Liên hệ</span>
												<?php endif; ?>
											</div>
											<a href="<?php echo esc_url($card['quote_url']); ?>" class="jvs-b2b-card__quote-btn">+ Báo giá</a>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<!-- Tab 4: Tài liệu kỹ thuật (chỉ hiện khi có tài liệu thật) -->
					<?php if (!empty($docs)) : ?>
						<div id="jvs-pdp-tab-docs" class="jvs-tab-panel">
							<div class="jvs-desc-card">
								<ul style="margin: 0; padding-left: 18px;">
									<?php foreach ($docs as $doc) : ?>
										<li style="margin-bottom: 8px;">
											<a href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener noreferrer" class="jvs-link">
												<?php echo esc_html($doc['title']); ?> (PDF)
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<!-- Mobile Accordion (<= 768px) -->
				<div class="jvs-pdp-accordion-wrap">
					<div class="jvs-accordion-list">
						<details class="jvs-accordion-item" open>
							<summary class="jvs-accordion-summary">Thông số kỹ thuật</summary>
							<div class="jvs-accordion-body">
								<?php if (!empty($all_specs)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($all_specs as $row) : ?>
												<tr>
													<th><?php echo esc_html($row['label']); ?></th>
													<td><?php echo esc_html($row['value']); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php elseif (!empty($bullet_specs)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($bullet_specs as $item) : ?>
												<tr>
													<td><?php echo esc_html($item); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php else : ?>
									<?php echo wp_kses_post(wpautop($product->get_short_description())); ?>
								<?php endif; ?>
							</div>
						</details>

						<details class="jvs-accordion-item">
							<summary class="jvs-accordion-summary">Mô tả sản phẩm</summary>
							<div class="jvs-accordion-body">
								<?php
								$desc_html_mob = apply_filters('the_content', get_the_content());
								echo wp_kses_post(jvs_pdp_format_description($desc_html_mob, $product));
								?>
							</div>
						</details>

						<?php if (!empty($linked_parts)) : ?>
							<details class="jvs-accordion-item">
								<summary class="jvs-accordion-summary">Vật tư, linh kiện</summary>
								<div class="jvs-accordion-body">
									<ul style="margin:0; padding-left:18px;">
										<?php foreach ($linked_parts as $part) : ?>
											<li style="margin-bottom:8px;">
												<a href="<?php echo esc_url($part->get_permalink()); ?>" class="jvs-link"><?php echo esc_html($part->get_name()); ?></a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</details>
						<?php endif; ?>

						<?php if (!empty($docs)) : ?>
							<details class="jvs-accordion-item">
								<summary class="jvs-accordion-summary">Tài liệu kỹ thuật</summary>
								<div class="jvs-accordion-body">
									<ul style="margin:0; padding-left:18px;">
										<?php foreach ($docs as $doc) : ?>
											<li style="margin-bottom:8px;">
												<a href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener noreferrer" class="jvs-link"><?php echo esc_html($doc['title']); ?> (PDF)</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</details>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Sản phẩm liên quan (đồng bộ Card sản phẩm B2B trang chủ) -->
		<?php if (!empty($related_ids)) : ?>
			<section class="jvs-pdp-section jvs-pdp-related">
				<div class="jvs-container">
					<div class="jvs-related-head">
						<h2 class="jvs-related-title">Sản phẩm liên quan</h2>
						<a href="<?php echo esc_url($shop_url); ?>" class="jvs-link">Xem tất cả &rarr;</a>
					</div>

					<div class="jvs-b2b-grid">
						<?php foreach ($related_ids as $rel_id) :
							$rel = wc_get_product($rel_id);
							if (!$rel instanceof WC_Product) {
								continue;
							}
							$card = jvs_pdp_get_card_data($rel);
						?>
							<article class="jvs-b2b-card">
								<a class="jvs-b2b-card__media" href="<?php echo esc_url($card['url']); ?>">
									<span class="jvs-b2b-card__badge"><?php echo esc_html($card['badge']); ?></span>
									<?php if ($card['image'] !== '') : ?>
										<img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['title']); ?>" loading="lazy">
									<?php endif; ?>
								</a>
								<div class="jvs-b2b-card__body">
									<div class="jvs-b2b-card__meta"><?php echo esc_html($card['meta']); ?></div>
									<h3 class="jvs-b2b-card__title">
										<a href="<?php echo esc_url($card['url']); ?>"><?php echo esc_html($card['title']); ?></a>
									</h3>
									<?php if (!empty($card['specs'])) : ?>
										<ul class="jvs-b2b-card__specs">
											<?php foreach ($card['specs'] as $sp) : ?>
												<li><?php echo esc_html($sp); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
								<div class="jvs-b2b-card__footer">
									<div class="jvs-b2b-card__price-col">
										<?php if ($card['has_price']) : ?>
											<div class="jvs-b2b-card__price"><?php echo wp_kses_post($card['price_html']); ?></div>
										<?php else : ?>
											<span class="jvs-b2b-card__price-label">Giá tham khảo</span>
											<span class="jvs-b2b-card__price-contact">Liên hệ</span>
										<?php endif; ?>
									</div>
									<a href="<?php echo esc_url($card['quote_url']); ?>" class="jvs-b2b-card__quote-btn">+ Báo giá</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- Lightbox Zoom Modal -->
		<div id="jvs-pdp-lightbox" class="jvs-pdp-lightbox" role="dialog" aria-modal="true" aria-label="Xem ảnh phóng to" onclick="if(event.target===this)jvsPdpCloseZoom()">
			<button type="button" class="jvs-pdp-lightbox-close" onclick="jvsPdpCloseZoom()" aria-label="Đóng">&times;</button>
			<img id="jvs-pdp-lightbox-img" src="" alt="<?php echo esc_attr($product_name); ?>">
		</div>

		<!-- Modal Thông tin khách hàng (In báo giá) -->
		<div id="jvs-quote-modal" class="jvs-quote-modal" role="dialog" aria-modal="true" aria-labelledby="jvs-quote-modal-title" hidden>
			<div class="jvs-quote-modal__backdrop" onclick="jvsPdpCloseQuoteModal()"></div>
			<div class="jvs-quote-modal__dialog">
				<button type="button" class="jvs-quote-modal__close" onclick="jvsPdpCloseQuoteModal()" aria-label="Đóng">&times;</button>
				<h2 id="jvs-quote-modal-title" class="jvs-quote-modal__title">Thông tin khách hàng</h2>
				<form id="jvs-quote-modal-form" class="jvs-quote-modal__form" novalidate>
					<input type="hidden" name="action" value="jvs_pdp_print_quote">
					<input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('jvs_pdp_quote_nonce')); ?>">
					<input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
					<input type="hidden" name="product_name" value="<?php echo esc_attr($clean_name); ?>">
					<input type="hidden" name="product_sku" value="<?php echo esc_attr($clean_sku); ?>">

					<label class="jvs-quote-modal__field">
						<span>Tên khách hàng: <strong style="color:#E11D48;">*</strong></span>
						<input type="text" name="customer_name" id="jvs-qm-name" required placeholder="Nhập họ tên hoặc tên đơn vị">
					</label>

					<label class="jvs-quote-modal__field">
						<span>Số điện thoại: <strong style="color:#E11D48;">*</strong></span>
						<input type="tel" name="customer_phone" id="jvs-qm-phone" required placeholder="Nhập số điện thoại liên hệ">
					</label>

					<label class="jvs-quote-modal__field">
						<span>Email:</span>
						<input type="email" name="customer_email" id="jvs-qm-email" placeholder="Nhập email nhận báo giá (không bắt buộc)">
					</label>

					<p id="jvs-quote-modal-error" class="jvs-quote-modal__error" hidden></p>

					<button type="submit" id="jvs-quote-modal-submit" class="jvs-quote-modal__submit">
						XÁC NHẬN VÀ IN BÁO GIÁ
					</button>
				</form>
			</div>
		</div>

		<!-- Mẫu Phiếu Báo Giá A4 (chỉ hiển thị khi in / Save as PDF) -->
		<div id="jvs-print-sheet" class="jvs-print-sheet" aria-hidden="true">
			<div class="jvs-print-sheet__header">
				<img src="<?php echo esc_url(content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png')); ?>" alt="JVS" class="jvs-print-sheet__logo">
				<div class="jvs-print-sheet__company">
					<strong>CÔNG TY CỔ PHẦN PHÂN PHỐI QUỐC TẾ JVS</strong>
					<div>Thiết bị giáo dục, thiết bị văn phòng &amp; giải pháp công nghệ B2B</div>
					<div>Tư vấn kỹ thuật: <?php echo esc_html($tech_phone); ?> | Kinh doanh dự án: <?php echo esc_html($sales_phone); ?></div>
				</div>
			</div>

			<h1 class="jvs-print-sheet__heading">BẢNG BÁO GIÁ THIẾT BỊ</h1>
			<div class="jvs-print-sheet__date">Ngày lập: <?php echo esc_html(wp_date('d/m/Y')); ?></div>

			<div class="jvs-print-sheet__customer">
				<div><strong>Kính gửi:</strong> <span id="jvs-ps-name">—</span></div>
				<div><strong>Điện thoại:</strong> <span id="jvs-ps-phone">—</span></div>
				<div><strong>Email:</strong> <span id="jvs-ps-email">—</span></div>
			</div>

			<table class="jvs-print-sheet__table">
				<thead>
					<tr>
						<th>Tên thiết bị</th>
						<th>Model / SKU</th>
						<th>Đơn giá</th>
						<th>Tình trạng</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><?php echo esc_html($product_name); ?></td>
						<td><?php echo esc_html($sku !== '' ? $sku : '—'); ?></td>
						<td><?php echo wp_kses_post($price_html); ?></td>
						<td><?php echo esc_html($stock_badge['label']); ?></td>
					</tr>
				</tbody>
			</table>

			<?php if (!empty($all_specs)) : ?>
				<div class="jvs-print-sheet__specs-title">Thông số kỹ thuật chi tiết</div>
				<table class="jvs-print-sheet__specs">
					<tbody>
						<?php foreach (array_slice($all_specs, 0, 14) as $row) : ?>
							<tr>
								<th><?php echo esc_html($row['label']); ?></th>
								<td><?php echo esc_html($row['value']); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>

		<?php do_action('woocommerce_after_single_product'); ?>
	</div>

	<script>
	function jvsPdpOpenQuoteModal() {
		var modal = document.getElementById('jvs-quote-modal');
		if (!modal) return;
		modal.hidden = false;
		document.body.style.overflow = 'hidden';
		var nameInput = document.getElementById('jvs-qm-name');
		if (nameInput) setTimeout(function () { nameInput.focus(); }, 30);
	}

	function jvsPdpCloseQuoteModal() {
		var modal = document.getElementById('jvs-quote-modal');
		if (!modal) return;
		modal.hidden = true;
		document.body.style.overflow = '';
	}

	(function () {
		var form = document.getElementById('jvs-quote-modal-form');
		var errEl = document.getElementById('jvs-quote-modal-error');
		var submitBtn = document.getElementById('jvs-quote-modal-submit');
		if (!form) return;

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var name = document.getElementById('jvs-qm-name').value.trim();
			var phone = document.getElementById('jvs-qm-phone').value.trim();
			var email = document.getElementById('jvs-qm-email').value.trim();

			if (!name || !phone) {
				errEl.textContent = 'Vui lòng nhập đầy đủ Tên khách hàng và Số điện thoại.';
				errEl.hidden = false;
				return;
			}
			errEl.hidden = true;
			submitBtn.disabled = true;
			submitBtn.textContent = 'ĐANG XỬ LÝ...';

			document.getElementById('jvs-ps-name').textContent = name;
			document.getElementById('jvs-ps-phone').textContent = phone;
			document.getElementById('jvs-ps-email').textContent = email || '—';

			fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
				method: 'POST',
				credentials: 'same-origin',
				body: new FormData(form)
			})
				.catch(function () { return null; })
				.finally(function () {
					submitBtn.disabled = false;
					submitBtn.textContent = 'XÁC NHẬN VÀ IN BÁO GIÁ';
					jvsPdpCloseQuoteModal();
					setTimeout(function () { window.print(); }, 150);
				});
		});

		document.addEventListener('keydown', function (e) {
			var modal = document.getElementById('jvs-quote-modal');
			if (e.key === 'Escape' && modal && !modal.hidden) {
				jvsPdpCloseQuoteModal();
			}
		});
	})();
	</script>

	<script>
	function jvsPdpSwapImg(btn, fullSrc) {
		var main = document.getElementById('jvs-pdp-main-img');
		if (main) main.src = fullSrc;
		var thumbs = btn.parentElement.querySelectorAll('.jvs-pdp-thumb');
		for (var i = 0; i < thumbs.length; i++) thumbs[i].classList.remove('is-active');
		btn.classList.add('is-active');
	}
	function jvsPdpOpenZoom() {
		var main = document.getElementById('jvs-pdp-main-img');
		var lb = document.getElementById('jvs-pdp-lightbox');
		var lbImg = document.getElementById('jvs-pdp-lightbox-img');
		if (main && lb && lbImg) {
			if (lb.parentElement !== document.body) {
				document.body.appendChild(lb);
			}
			lbImg.src = main.src;
			lb.classList.add('is-open');
		}
	}
	function jvsPdpCloseZoom() {
		var lb = document.getElementById('jvs-pdp-lightbox');
		if (lb) lb.classList.remove('is-open');
	}
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') jvsPdpCloseZoom();
	});
	function jvsPdpSwitchTab(key, btn) {
		var bar = btn.parentElement.querySelectorAll('.jvs-tab-btn');
		for (var i = 0; i < bar.length; i++) {
			bar[i].classList.remove('is-active');
			bar[i].setAttribute('aria-selected', 'false');
		}
		btn.classList.add('is-active');
		btn.setAttribute('aria-selected', 'true');
		var panels = document.querySelectorAll('.jvs-pdp-tabs-wrap .jvs-tab-panel');
		for (var j = 0; j < panels.length; j++) {
			panels[j].classList.toggle('is-active', panels[j].id === 'jvs-pdp-tab-' + key);
		}
	}
	document.addEventListener('DOMContentLoaded', function() {
		var qtyWrap = document.querySelector('.jvs-pdp form.cart .quantity');
		var qtyInput = qtyWrap ? qtyWrap.querySelector('input.qty') : null;
		if (qtyWrap && qtyInput && !qtyWrap.querySelector('.jvs-qty-btn')) {
			var minus = document.createElement('button');
			minus.type = 'button';
			minus.className = 'jvs-qty-btn';
			minus.textContent = '−';
			minus.setAttribute('aria-label', 'Giảm số lượng');
			minus.onclick = function() {
				var min = parseInt(qtyInput.min || '1', 10);
				var val = parseInt(qtyInput.value || '1', 10) - 1;
				qtyInput.value = val < min ? min : val;
			};
			var plus = document.createElement('button');
			plus.type = 'button';
			plus.className = 'jvs-qty-btn';
			plus.textContent = '+';
			plus.setAttribute('aria-label', 'Tăng số lượng');
			plus.onclick = function() {
				var max = qtyInput.max ? parseInt(qtyInput.max, 10) : Infinity;
				var val = parseInt(qtyInput.value || '1', 10) + 1;
				qtyInput.value = val > max ? max : val;
			};
			qtyWrap.insertBefore(minus, qtyInput);
			qtyWrap.appendChild(plus);
		}
	});
	</script>
	<?php
endwhile;

// Suppress Blocksy Companion's generic "Trending now" carousel on B2B product detail pages.
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer('shop');
