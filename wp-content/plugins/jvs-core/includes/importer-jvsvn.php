<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Download an image from URL into WordPress Media Library and return attachment ID.
 */
function jvs_import_image_from_url( $url, $post_id = 0, $desc = '' ) {
	if ( empty( $url ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $url, 20 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}

	$filename = basename( wp_parse_url( $url, PHP_URL_PATH ) );
	if ( ! preg_match( '/\.(jpg|jpeg|png|webp|gif)$/i', $filename ) ) {
		$filename .= '.jpg';
	}

	$file_array = array(
		'name'     => sanitize_file_name( $filename ),
		'tmp_name' => $tmp,
	);

	$attach_id = media_handle_sideload( $file_array, $post_id, $desc );
	if ( is_wp_error( $attach_id ) ) {
		@unlink( $tmp );
		return 0;
	}
	return (int) $attach_id;
}

/**
 * Import real products, posts, hero and project images from https://jvs.vn/.
 */
function jvs_import_from_jvsvn() {
	$report = array( 'products' => 0, 'posts' => 0, 'hero' => '', 'projects' => 0 );

	// 1. Fetch real products from jvs.vn REST API
	$resp = wp_remote_get( 'https://jvs.vn/wp-json/wp/v2/product?per_page=20&_embed', array( 'timeout' => 25 ) );
	if ( ! is_wp_error( $resp ) && 200 === wp_remote_retrieve_response_code( $resp ) ) {
		$items = json_decode( wp_remote_retrieve_body( $resp ), true );
		if ( is_array( $items ) && class_exists( 'WC_Product_Simple' ) ) {
			foreach ( $items as $item ) {
				$title = isset( $item['title']['rendered'] ) ? html_entity_decode( wp_strip_all_tags( $item['title']['rendered'] ), ENT_QUOTES, 'UTF-8' ) : '';
				if ( ! $title ) {
					continue;
				}
				$existing = get_page_by_title( $title, OBJECT, 'product' );
				if ( $existing ) {
					$pid = $existing->ID;
				} else {
					$p = new WC_Product_Simple();
					$p->set_name( $title );
					$p->set_status( 'publish' );
					$p->set_catalog_visibility( 'visible' );
					$p->set_stock_status( 'instock' );
					$p->set_description( isset( $item['content']['rendered'] ) ? wp_kses_post( $item['content']['rendered'] ) : '' );
					$p->set_short_description( isset( $item['excerpt']['rendered'] ) ? wp_strip_all_tags( $item['excerpt']['rendered'] ) : '' );
					$pid = $p->save();
				}

				if ( $pid ) {
					// Assign category from embedded terms
					if ( ! empty( $item['_embedded']['wp:term'] ) ) {
						$cat_ids = array();
						foreach ( $item['_embedded']['wp:term'] as $tax_group ) {
							foreach ( $tax_group as $term_data ) {
								if ( isset( $term_data['taxonomy'] ) && 'product_cat' === $term_data['taxonomy'] ) {
									$t = term_exists( $term_data['name'], 'product_cat' );
									if ( ! $t ) {
										$t = wp_insert_term( $term_data['name'], 'product_cat' );
									}
									if ( ! is_wp_error( $t ) ) {
										$cat_ids[] = (int) $t['term_id'];
									}
								}
								if ( isset( $term_data['taxonomy'] ) && 'product_brand' === $term_data['taxonomy'] ) {
									$b = term_exists( $term_data['name'], 'jvs_brand' );
									if ( ! $b ) {
										$b = wp_insert_term( $term_data['name'], 'jvs_brand' );
									}
									if ( ! is_wp_error( $b ) ) {
										wp_set_object_terms( $pid, array( (int) $b['term_id'] ), 'jvs_brand' );
									}
								}
							}
						}
						if ( ! empty( $cat_ids ) ) {
							wp_set_object_terms( $pid, $cat_ids, 'product_cat' );
						}
					}

					// Download & attach featured image if missing
					if ( ! has_post_thumbnail( $pid ) && ! empty( $item['_embedded']['wp:featuredmedia'][0]['source_url'] ) ) {
						$img_url = $item['_embedded']['wp:featuredmedia'][0]['source_url'];
						$att_id  = jvs_import_image_from_url( $img_url, $pid, $title );
						if ( $att_id ) {
							set_post_thumbnail( $pid, $att_id );
						}
					}
					$report['products']++;
				}
			}
		}
	}

	// 2. Fetch real news posts from jvs.vn REST API
	$p_resp = wp_remote_get( 'https://jvs.vn/wp-json/wp/v2/posts?per_page=8&_embed', array( 'timeout' => 25 ) );
	if ( ! is_wp_error( $p_resp ) && 200 === wp_remote_retrieve_response_code( $p_resp ) ) {
		$posts = json_decode( wp_remote_retrieve_body( $p_resp ), true );
		if ( is_array( $posts ) ) {
			foreach ( $posts as $post_item ) {
				$title = isset( $post_item['title']['rendered'] ) ? html_entity_decode( wp_strip_all_tags( $post_item['title']['rendered'] ), ENT_QUOTES, 'UTF-8' ) : '';
				if ( ! $title ) {
					continue;
				}
				$existing = get_page_by_title( $title, OBJECT, 'post' );
				if ( $existing ) {
					$post_id = $existing->ID;
				} else {
					$cat_ids = array();
					if ( ! empty( $post_item['_embedded']['wp:term'][0] ) ) {
						foreach ( $post_item['_embedded']['wp:term'][0] as $ct ) {
							$t = term_exists( $ct['name'], 'category' );
							if ( ! $t ) {
								$t = wp_insert_term( $ct['name'], 'category' );
							}
							if ( ! is_wp_error( $t ) ) {
								$cat_ids[] = (int) $t['term_id'];
							}
						}
					}
					$post_id = wp_insert_post(
						array(
							'post_type'     => 'post',
							'post_title'    => $title,
							'post_excerpt'  => isset( $post_item['excerpt']['rendered'] ) ? wp_strip_all_tags( $post_item['excerpt']['rendered'] ) : '',
							'post_content'  => isset( $post_item['content']['rendered'] ) ? wp_kses_post( $post_item['content']['rendered'] ) : '',
							'post_status'   => 'publish',
							'post_category' => $cat_ids,
						)
					);
				}

				if ( $post_id && ! is_wp_error( $post_id ) ) {
					if ( ! has_post_thumbnail( $post_id ) && ! empty( $post_item['_embedded']['wp:featuredmedia'][0]['source_url'] ) ) {
						$att_id = jvs_import_image_from_url( $post_item['_embedded']['wp:featuredmedia'][0]['source_url'], $post_id, $title );
						if ( $att_id ) {
							set_post_thumbnail( $post_id, $att_id );
						}
					}
					$report['posts']++;
				}
			}
		}
	}

	// 3. Fetch Hero & Project/Certificate images from jvs.vn media library
	$m_resp = wp_remote_get( 'https://jvs.vn/wp-json/wp/v2/media?per_page=20', array( 'timeout' => 25 ) );
	if ( ! is_wp_error( $m_resp ) && 200 === wp_remote_retrieve_response_code( $m_resp ) ) {
		$media_items = json_decode( wp_remote_retrieve_body( $m_resp ), true );
		if ( is_array( $media_items ) ) {
			$imported_urls = array();
			foreach ( $media_items as $m ) {
				if ( ! empty( $m['source_url'] ) && preg_match( '/\.(jpg|jpeg|png|webp)$/i', $m['source_url'] ) ) {
					$att_id = jvs_import_image_from_url( $m['source_url'], 0, isset( $m['title']['rendered'] ) ? $m['title']['rendered'] : '' );
					if ( $att_id ) {
						$imported_urls[] = array( 'id' => $att_id, 'url' => wp_get_attachment_url( $att_id ) );
					}
					if ( count( $imported_urls ) >= 10 ) {
						break;
					}
				}
			}

			if ( ! empty( $imported_urls ) ) {
				$settings = get_option( 'jvs_company_settings', array() );
				if ( empty( $settings['hero_image'] ) ) {
					$settings['hero_image'] = $imported_urls[0]['url'];
					$report['hero']         = $imported_urls[0]['url'];
				}
				for ( $i = 1; $i <= 4; $i++ ) {
					if ( empty( $settings[ 'cert_' . $i ] ) && isset( $imported_urls[ $i ] ) ) {
						$settings[ 'cert_' . $i ] = $imported_urls[ $i ]['url'];
					}
				}
				update_option( 'jvs_company_settings', $settings );

				// Attach real images to jvs_project posts without thumbnails
				$projects = get_posts( array( 'post_type' => 'jvs_project', 'posts_per_page' => 6, 'post_status' => 'publish' ) );
				foreach ( $projects as $idx => $proj ) {
					if ( ! has_post_thumbnail( $proj->ID ) && isset( $imported_urls[ ( $idx + 1 ) % count( $imported_urls ) ] ) ) {
						set_post_thumbnail( $proj->ID, $imported_urls[ ( $idx + 1 ) % count( $imported_urls ) ]['id'] );
						$report['projects']++;
					}
				}
			}
		}
	}

	return $report;
}
