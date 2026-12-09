<?php
/**
 * Template for the About page (/gioi-thieu/).
 *
 * Uses shared JVS header & footer. Page body comes directly from Gutenberg
 * blocks (the_content) so JVS staff can edit headings, copy, images and links.
 * Styles are scoped to .jvs-about in assets/css/jvs-about.css.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>
<div class="jvs-about">
	<?php
	while (have_posts()) {
		the_post();
		the_content();
	}
	?>
</div>
<?php
// Suppress Blocksy Companion's generic "Trending now" carousel on the B2B About page.
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
