<?php
/**
 * Options section: Maintenance Mode.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Maintenance;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Maintenance Mode', 'wee-core' ),
	'icon'   => 'dashicons-hammer',
	'order'  => 165,
	'fields' => array(
		'retry'        => F::number( __( 'Ask search engines to retry after (seconds)', 'wee-core' ), 3600, array( 'min' => 60, 'max' => 604800, 'step' => 60, 'depends' => array( 'enabled' => '1' ) ) ),
		'title'        => F::text( __( 'Page title', 'wee-core' ), 'Under maintenance', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'message'      => F::area( __( 'Message', 'wee-core' ), 'html', 'We are doing some scheduled maintenance. Please check back soon.', array( 'rows' => 4, 'depends' => array( 'enabled' => '1' ) ) ),
		'bg'           => F::color( __( 'Background colour', 'wee-core' ), '#f3f4f6', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'text'         => F::color( __( 'Text colour', 'wee-core' ), '#111827', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'allow_ips'    => F::text( __( 'Always allow these IP addresses', 'wee-core' ), '', array( 'desc' => __( 'Comma separated.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		$mode        = isset( $v['mode'] ) ? (string) $v['mode'] : '';
		$v['enabled'] = '' !== $mode ? '1' : '0';
		$v['status']  = 'coming_soon' === $mode ? '200' : '503';

		if ( '1' === $v['enabled'] ) {
			add_action(
				'template_redirect',
				static function () use ( $v ): void {
					Maintenance::serve( $v );
				},
				0
			);
		}
	},
);
