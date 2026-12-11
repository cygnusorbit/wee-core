<?php
/**
 * Options section: Header.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Header', 'wee-core' ),
	'icon'   => 'dashicons-align-wide',
	'order'  => 50,
	'fields' => array(
		'layout'       => F::img( __( 'Header layout', 'wee-core' ), 'content', \WeeCore\Options\Parity\ThemeCore::layout_choices(), \WeeCore\Options\Parity\ThemeCore::layout_images(), 'split' ),
		'full_width'   => F::toggle( __( 'Full-width header', 'wee-core' ), false, array( 'desc' => __( 'Let the header content run edge to edge instead of the content width.', 'wee-core' ) ) ),
		'sticky'       => F::toggle( __( 'Sticky header', 'wee-core' ), false, array( 'desc' => __( 'Keep the header at the top while scrolling.', 'wee-core' ) ) ),
		'padding'      => F::sp( __( 'Header padding', 'wee-core' ), 'styling', 'header.wp-block-template-part', 'padding', '16px||16px|' ),
		'bg'           => F::color( __( 'Background colour', 'wee-core' ) ),
		'text'         => F::color( __( 'Text and link colour', 'wee-core' ) ),
		'border_width' => F::dim( __( 'Bottom border width', 'wee-core' ), '0px' ),
		'border_color' => F::color( __( 'Bottom border colour', 'wee-core' ), '#e5e7eb' ),
		'shadow'       => F::toggle( __( 'Shadow under the header', 'wee-core' ), false ),
	),
	'css'    => static function ( array $v ): string {
		$h   = 'header.wp-block-template-part';
		$css = '';

		if ( '' !== $v['bg'] ) {
			$css .= $h . '{background:' . $v['bg'] . '}';
		}

		if ( '' !== $v['text'] ) {
			$css .= $h . ' .wp-block-site-title a,' . $h . ' .wp-block-navigation a{color:' . $v['text'] . '}';
		}

		if ( '0px' !== $v['border_width'] && '0' !== $v['border_width'] ) {
			$css .= $h . '{border-bottom:' . $v['border_width'] . ' solid ' . $v['border_color'] . '}';
		}

		if ( '1' === $v['shadow'] ) {
			$css .= $h . '{box-shadow:0 2px 12px rgba(0,0,0,.08)}';
		}

		$flex = $h . ' .is-layout-flex';

		switch ( $v['layout'] ) {
			case 'center':
			case 'v5':
				$css .= $flex . '{justify-content:center;flex-direction:column;align-items:center;text-align:center}';
				break;

			case 'v4':
				$css .= $flex . '{justify-content:flex-start;flex-direction:column;align-items:flex-start}';
				break;

			case 'v7':
				$css .= $flex . '{justify-content:space-between;flex-direction:row-reverse;align-items:center}';
				break;

			case 'v6':
				$css .= $flex . '{justify-content:space-between;align-items:center}' . $h . ' .wp-block-navigation__submenu-container{display:none!important}';
				break;

			default:
				$css .= $flex . '{justify-content:space-between;align-items:center}';
		}

		if ( in_array( $v['layout'], array( 'v2', 'center', 'v4', 'v5' ), true ) ) {
			$css .= $h . '{display:flex;flex-direction:column}' . $h . '>*{width:100%;box-sizing:border-box}';
		}

		if ( '1' === $v['full_width'] ) {
			$css .= $h . ' .is-layout-constrained>*{max-width:none!important}';
		}

		if ( '1' === $v['sticky'] ) {
			$css .= $h . '{position:-webkit-sticky;position:sticky;top:0;z-index:100}body.admin-bar ' . $h . '{top:32px}@media(max-width:782px){body.admin-bar ' . $h . '{top:46px}}';
		}

		return $css;
	},
);
