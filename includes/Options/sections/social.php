<?php
/**
 * Options section: Social Media.
 *
 * Network links live in the Social Media Icons repeater (patch 276, ext/social.avada-d.php).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Features;
use WeeCore\Options\Social;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Social Media', 'wee-core' ),
	'icon'   => 'dashicons-share',
	'order'  => 110,
	'fields' => array(
		'new_tab'     => F::toggle( __( 'Open links in a new tab', 'wee-core' ), true ),
		'in_header'   => F::toggle( __( 'Show icons in the header', 'wee-core' ), false ),
		'in_footer'   => F::toggle( __( 'Show icons in the footer', 'wee-core' ), false ),
		'share_title' => F::text( __( 'Share heading', 'wee-core' ), 'Share This Story, Choose Your Platform!' ),
	),
	'hooks'  => static function ( array $v ): void {
		add_shortcode(
			'weelloow_social',
			static function () use ( $v ): string {
				return Social::html( $v, 'hdr' );
			}
		);

		foreach ( array( 'header' => array( 'in_header', 'hdr' ), 'footer' => array( 'in_footer', 'ftr' ) ) as $slug => $k ) {
			if ( '1' === $v[ $k[0] ] ) {
				Features::inject(
					$slug,
					'after',
					static function () use ( $v, $k ): string {
						return Social::html( $v, $k[1] );
					},
					15
				);
			}
		}
	},
);
