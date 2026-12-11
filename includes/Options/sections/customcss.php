<?php
/**
 * Options section: Custom CSS and JavaScript.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Custom CSS', 'wee-core' ),
	'icon'   => 'dashicons-editor-code',
	'order'  => 180,
	'fields' => array(
		'css'        => F::area( __( 'CSS for every screen', 'wee-core' ), 'css', '', array( 'rows' => 10 ) ),
		'css_tablet' => F::area( __( 'CSS for tablets and smaller', 'wee-core' ), 'css', '', array( 'rows' => 6, 'desc' => __( 'Used up to the tablet breakpoint set in Responsive.', 'wee-core' ) ) ),
		'css_mobile' => F::area( __( 'CSS for phones', 'wee-core' ), 'css', '', array( 'rows' => 6, 'desc' => __( 'Used up to the mobile breakpoint set in Responsive.', 'wee-core' ) ) ),
		'js'         => F::area( __( 'JavaScript (runs in the footer)', 'wee-core' ), 'js', '', array( 'rows' => 8 ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '' === trim( $v['js'] ) ) {
			return;
		}

		add_action(
			'wp_footer',
			static function () use ( $v ): void {
				echo '<script id="weelloow-custom-js">' . $v['js'] . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- script the site owner chose to add; "</script" is neutralised on save.
			},
			99
		);
	},
	'css'    => static function ( array $v ): string {
		$css = $v['css'];

		if ( '' !== $v['css_tablet'] ) {
			$css .= '@media(max-width:' . (int) Store::get( 'responsive', 'tablet_breakpoint' ) . 'px){' . $v['css_tablet'] . '}';
		}

		if ( '' !== $v['css_mobile'] ) {
			$css .= '@media(max-width:' . (int) Store::get( 'responsive', 'mobile_breakpoint' ) . 'px){' . $v['css_mobile'] . '}';
		}

		return $css;
	},
);
