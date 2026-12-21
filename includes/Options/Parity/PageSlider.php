<?php
/**
 * Page slider: a per-page shortcode/HTML box shown above or below the header (Header > Slider Position).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Features;

defined( 'ABSPATH' ) || exit;

final class PageSlider {

	public const META = 'weelloow_page_slider';

	/** Register the meta box + render hook. $pos is "above" or "below" (default below, as Avada). */
	public static function boot( string $pos ): void {
		// Per page the Sliders tab of Page Options may override the position, so print in both places and let html() decide.
		foreach ( array( 'above' => 'before', 'below' => 'after' ) as $slot => $where ) {
			Features::inject(
				'header',
				$where,
				static function () use ( $slot, $pos ): string {
					return self::html( $slot, 'above' === $pos ? 'above' : 'below' );
				},
				20
			);
		}
	}

	/** Slider markup for the current singular request ('' when none). */
	public static function html( string $slot = 'below', string $global = 'below' ): string {
		if ( ! is_singular() ) {
			return '';
		}

		$id   = (int) get_queried_object_id();
		$o    = \WeeCore\Options\PageOptions::values( $id );
		$type = $o['slider_type'] ?? '';
		$code = 'code' === $type ? (string) ( $o['slider_code'] ?? '' ) : ( '' === $type ? (string) get_post_meta( $id, self::META, true ) : '' );

		if ( '' === trim( $code ) || ( $o['slider_pos'] ?? $global ) !== $slot ) {
			return '';
		}

		$vis = isset( $o['slider_vis'] ) ? explode( ',', $o['slider_vis'] ) : array( 'small', 'medium', 'large' );
		$cls = 'weelloow-page-slider';

		foreach ( array( 'small', 'medium', 'large' ) as $size ) {
			$cls .= in_array( $size, $vis, true ) ? '' : ' weelloow-ps-hide-' . $size;
		}

		$fb  = isset( $o['slider_fallback'] ) ? '<img class="weelloow-page-slider__fallback" src="' . esc_url( $o['slider_fallback'] ) . '" alt="">' : '';
		$css = '<style id="weelloow-page-slider-css">.weelloow-page-slider__fallback{display:none;width:100%;height:auto}@media(max-width:640px){.weelloow-ps-hide-small{display:none}' . ( '' !== $fb ? '.weelloow-page-slider__fallback{display:block}.weelloow-page-slider>.weelloow-ps-live{display:none}' : '' ) . '}@media(min-width:641px) and (max-width:1024px){.weelloow-ps-hide-medium{display:none}}@media(min-width:1025px){.weelloow-ps-hide-large{display:none}}</style>';

		return $css . '<div class="' . esc_attr( $cls ) . '">' . $fb . '<div class="weelloow-ps-live">' . do_shortcode( $code ) . '</div></div>';
	}
}
