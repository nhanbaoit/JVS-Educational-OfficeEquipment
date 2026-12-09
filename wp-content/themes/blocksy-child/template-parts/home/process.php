<?php
/**
 * Block 7: Năng lực triển khai và dịch vụ (5 bước).
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$p        = $settings['process'];
?>
<section class="jvs-section jvs-process" aria-labelledby="jvs-process-heading">
	<div class="jvs-container">
		<h2 id="jvs-process-heading" class="jvs-section-title jvs-section-title--center"><?php echo esc_html($p['heading']); ?></h2>
		<div class="jvs-process__steps">
			<?php foreach ($p['steps'] as $i => $step) : ?>
				<div class="jvs-process-step">
					<span class="jvs-process-step__icon" aria-hidden="true"><?php echo (int) ($i + 1); ?></span>
					<div>
						<h3 class="jvs-process-step__title"><?php echo esc_html($step['title']); ?></h3>
						<p class="jvs-process-step__desc"><?php echo esc_html($step['desc']); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
