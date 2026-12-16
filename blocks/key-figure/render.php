<?php
/**
 * Key figure block: front-end and editor preview markup.
 *
 * @package Beflex_Child
 * @since 5.0.0
 *
 * @var array    $attributes Block attributes, with the defaults of block.json.
 * @var string   $content    Inner content (unused: this block has none).
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$beflex_child_value = (int) $attributes['value'];

$beflex_child_wrapper = array();
if ( $attributes['animate'] ) {
	// Read by view.js, which counts from 0 up to the value.
	$beflex_child_wrapper['data-value'] = $beflex_child_value;
}
?>
<div <?php echo get_block_wrapper_attributes( $beflex_child_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<p class="wp-block-beflex-child-key-figure__number">
		<?php if ( '' !== $attributes['prefix'] ) : ?>
			<span class="wp-block-beflex-child-key-figure__affix"><?php echo esc_html( $attributes['prefix'] ); ?></span>
		<?php endif; ?>
		<span class="wp-block-beflex-child-key-figure__value"><?php echo esc_html( number_format_i18n( $beflex_child_value ) ); ?></span>
		<?php if ( '' !== $attributes['suffix'] ) : ?>
			<span class="wp-block-beflex-child-key-figure__affix"><?php echo esc_html( $attributes['suffix'] ); ?></span>
		<?php endif; ?>
	</p>
	<?php if ( '' !== $attributes['label'] ) : ?>
		<p class="wp-block-beflex-child-key-figure__label"><?php echo esc_html( $attributes['label'] ); ?></p>
	<?php endif; ?>
</div>
