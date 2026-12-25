<?php
/**
 * Options section extension (Avada parity layer): responsive.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	'fields' => array(
		'break_grid' => F::n( __( 'Grid breakpoint (px)', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 320, 'max' => 1920, 'desc' => __( 'Post grids drop to one column at this screen width. Empty keeps the theme default.', 'wee-core' ) ) ),
		'break_header' => F::n( __( 'Header breakpoint (px)', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 320, 'max' => 1920, 'desc' => __( 'The menu turns into the mobile menu at this screen width.', 'wee-core' ) ) ),
		'break_content' => F::n( __( 'Site content breakpoint (px)', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 320, 'max' => 1920, 'desc' => __( 'Columns stack at this screen width.', 'wee-core' ) ) ),
		'break_sidebar' => F::n( __( 'Sidebar breakpoint (px)', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 320, 'max' => 1920, 'desc' => __( 'A sidebar (class weelloow-sidebar) goes full width at this screen width.', 'wee-core' ) ) ),
		'small_max' => F::n( __( 'Small screens are up to (px)', 'wee-core' ), 'general', '640', '', '', '', array( 'min' => 320, 'max' => 1200, 'desc' => __( 'Used by the helper classes weelloow-hide-small, weelloow-hide-medium and weelloow-hide-large.', 'wee-core' ) ) ),
		'medium_max' => F::n( __( 'Medium screens are up to (px)', 'wee-core' ), 'general', '1024', '', '', '', array( 'min' => 600, 'max' => 1800 ) ),
		'zoom' => F::toggle( __( 'Allow pinch-zoom on phones', 'wee-core' ), true, array( 'desc' => __( 'Switch off to stop visitors zooming the page on touch screens. This can make the site harder to use for some people.', 'wee-core' ), 'group' => 'general' ) ),
		'fluid_sens' => F::n( __( 'Responsive text sensitivity (0 to 1)', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 0, 'max' => 1, 'desc' => __( 'How quickly the root text size shrinks on small screens. 0 turns it off.', 'wee-core' ), 'step' => 0.05 ) ),
		'fluid_min' => F::n( __( 'Smallest text scale (0.5 to 1)', 'wee-core' ), 'general', '1', '', '', '', array( 'min' => 0.5, 'max' => 1, 'desc' => __( 'The root text size never goes below this share of the normal size.', 'wee-core' ), 'step' => 0.05 ) ),
	),
	'css' => static function ( array $v ): string {
		$px  = static function ( string $k, int $d = 0 ) use ( $v ): int {
			$n = isset( $v[ $k ] ) && is_numeric( $v[ $k ] ) ? (int) $v[ $k ] : $d;

			return $n > 0 ? $n : 0;
		};
		$css = '';

		if ( $px( 'break_grid' ) ) {
			$css .= '@media(max-width:' . $px( 'break_grid' ) . 'px){.wp-block-post-template.is-layout-grid{grid-template-columns:1fr!important}}';
		}

		if ( $px( 'break_header' ) ) {
			$css .= '@media(min-width:601px) and (max-width:' . $px( 'break_header' ) . 'px){.wp-block-navigation__responsive-container-open:not(.always-shown){display:flex!important}.wp-block-navigation__responsive-container:not(.hidden-by-default):not(.is-menu-open){display:none!important}}';
		}

		if ( $px( 'break_content' ) ) {
			$css .= '@media(max-width:' . $px( 'break_content' ) . 'px){.wp-block-columns:not(.is-not-stacked-on-mobile){flex-wrap:wrap!important}.wp-block-columns:not(.is-not-stacked-on-mobile)>.wp-block-column{flex-basis:100%!important}}';
		}

		if ( $px( 'break_sidebar' ) ) {
			$css .= '@media(max-width:' . $px( 'break_sidebar' ) . 'px){.weelloow-sidebar{flex-basis:100%!important;width:100%!important}}';
		}

		$s    = $px( 'small_max', 640 );
		$m    = max( $s + 1, $px( 'medium_max', 1024 ) );
		$css .= '@media(max-width:' . $s . 'px){.weelloow-hide-small{display:none!important}}';
		$css .= '@media(min-width:' . ( $s + 1 ) . 'px) and (max-width:' . $m . 'px){.weelloow-hide-medium{display:none!important}}';
		$css .= '@media(min-width:' . ( $m + 1 ) . 'px){.weelloow-hide-large{display:none!important}}';

		$sens = isset( $v['fluid_sens'] ) && is_numeric( $v['fluid_sens'] ) ? (float) $v['fluid_sens'] : 0.0;
		$min  = isset( $v['fluid_min'] ) && is_numeric( $v['fluid_min'] ) ? (float) $v['fluid_min'] : 1.0;

		if ( $sens > 0 && $min < 1 ) {
			$css .= 'html{font-size:clamp(' . round( 16 * $min, 2 ) . 'px,calc(' . round( 16 * ( 1 - $sens ), 2 ) . 'px + ' . round( $sens * 2, 3 ) . 'vw),16px)}';
		}

		// Headings shrink between 1024px and 360px, as Avada does. wee-patch-1265.
		if ( $sens > 0 && class_exists( '\WeeCore\Options\Store' ) ) {
			$body = (float) \WeeCore\Options\Store::get( 'typography', 'body_size' );
			$base = ( $body > 0 ? $body : 16.0 ) * 1.15;

			for ( $i = 1; $i <= 6; $i++ ) {
				$set = (string) \WeeCore\Options\Store::get( 'typography', 'h' . $i . '_size' );

				if ( 1 !== preg_match( '/^(\d+(?:\.\d+)?)px$/', $set, $m ) || (float) $m[1] <= $base ) {
					continue;
				}

				$size  = (float) $m[1];
				$low   = $size - ( $size - $base ) * min( 1.0, $sens );
				$slope = ( $size - $low ) / 664;
				$css  .= 'body h' . $i . '{font-size:clamp(' . round( $low, 2 ) . 'px,calc(' . round( $low - $slope * 360, 2 ) . 'px + ' . round( $slope * 100, 4 ) . 'vw),' . $m[1] . 'px)}';
			}
		}

		return $css;
	},
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['zoom'] ) && '0' === $v['zoom'] ) {
			\WeeCore\Options\Parity\ThemeCore::no_zoom();
		}
	},
);
