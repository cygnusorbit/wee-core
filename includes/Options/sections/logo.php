<?php
/**
 * Options section: Logo (image logo in the header, site icon).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Features;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Logo', 'wee-core' ),
	'icon'   => 'dashicons-format-image',
	'order'  => 60,
	'fields' => array(
		'logo'          => F::image( __( 'Logo', 'wee-core' ), array( 'desc' => __( 'Shown in the header instead of the site title.', 'wee-core' ) ) ),
		'logo_retina'   => F::image( __( 'Retina logo (2x)', 'wee-core' ), array( 'desc' => __( 'Optional. Twice the size of the logo, for sharp screens.', 'wee-core' ) ) ),
		'width'         => F::dim( __( 'Logo width', 'wee-core' ), '100%' ),
		'margin'        => F::sp( __( 'Logo Margins', 'wee-core' ), 'logo', '.wp-block-site-logo,.weelloow-logo,.wee-site-logo__link', 'margin', '' ), // wee-patch-1389
		'show_title'    => F::toggle( __( 'Keep the site title next to the logo', 'wee-core' ), false ),
		'favicon'       => F::image( __( 'Favicon (site icon)', 'wee-core' ), array( 'desc' => __( 'Used when no site icon is set in the Customizer or Site Editor.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '' !== $v['logo'] ) {
			// wee-patch-1374: the builder's Site Logo element shows this logo too.
			add_filter(
				'wee_builder_site_logo_img',
				static function ( $html, $name = '' ) use ( $v ) {
					$img  = '<img class="wee-site-logo__img" src="' . esc_url( $v['logo'] ) . '" alt="' . esc_attr( (string) $name ) . '" decoding="async"';
					$img .= '' !== $v['logo_retina'] ? ' srcset="' . esc_url( $v['logo'] ) . ' 1x, ' . esc_url( $v['logo_retina'] ) . ' 2x"' : '';
					// wee-patch-1425: with other logo versions set, send them along.
					$more = \WeeCore\Options\Parity\Logo::extras( $v );
					if ( '' === $more ) {
						return $img . '>';
					}
					return str_replace( 'class="wee-site-logo__img"', 'class="wee-site-logo__img weelloow-logo__img weelloow-logo__img--default"', $img ) . '>'
						. str_replace( 'class="weelloow-logo__img ', 'class="wee-site-logo__img weelloow-logo__img ', $more );
				},
				10,
				2
			);

			Features::inject(
				'header',
				'transform',
				static function ( string $html ) use ( $v ): string {
					$img  = '<img class="weelloow-logo__img weelloow-logo__img--default" src="' . esc_url( $v['logo'] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '"';
					$img .= '' !== $v['logo_retina'] ? ' srcset="' . esc_url( $v['logo'] ) . ' 1x, ' . esc_url( $v['logo_retina'] ) . ' 2x"' : '';
					$logo = '<a class="weelloow-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $img . '>' . \WeeCore\Options\Parity\Logo::extras( $v ) . '</a>';
					return \WeeCore\Options\Parity\Logo::place( $html, $v, $logo );
				}
			);
		}

		if ( '' !== $v['favicon'] ) {
			add_filter(
				'get_site_icon_url',
				static function ( $url ) use ( $v ) {
					return '' === (string) $url ? $v['favicon'] : $url;
				}
			);
		}
	},
	'css'    => static function ( array $v ): string {
		// wee-patch-1382: one rule for the theme logo and the builder's Site Logo element.
		// At 100% the logo keeps its shape at the set height and may use the full width.
		$width  = in_array( (string) $v['width'], array( '', '100%' ), true ) ? 'auto' : $v['width'];
		$height = isset( $v['max_height'] ) && '' !== (string) $v['max_height'] ? $v['max_height'] : 'auto';

		return '.weelloow-logo{display:inline-block;max-width:100%}.weelloow-logo img,.wee-site-logo img{display:block;width:' . $width . ';height:' . $height . ';max-width:100%;object-fit:contain;object-position:left center}';
	},
);
