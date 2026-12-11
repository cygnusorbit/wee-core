<?php
/**
 * Options section: Sliding Bar (a panel that slides down from the top of the page).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Sliding Bar', 'wee-core' ),
	'icon'   => 'dashicons-arrow-down-alt2',
	'order'  => 75,
	'fields' => array(
		'enabled' => F::toggle( __( 'Enable the sliding bar', 'wee-core' ), false ),
		'content' => F::area( __( 'Content', 'wee-core' ), 'html', '', array( 'desc' => __( 'Text, links and basic HTML.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
		'open'    => F::toggle( __( 'Open when the page loads', 'wee-core' ), false, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'label'   => F::text( __( 'Toggle button text', 'wee-core' ), 'Info', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'bg'      => F::color( __( 'Background colour', 'wee-core' ), '#111827', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'text'    => F::color( __( 'Text colour', 'wee-core' ), '#ffffff', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'link'    => F::color( __( 'Link colour', 'wee-core' ), '#93c5fd', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'padding' => F::dim( __( 'Padding', 'wee-core' ), '24px', array( 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( ! \WeeCore\Options\Parity\Bars::sliding_on( $v ) || '' === trim( $v['content'] ) ) {
			return;
		}

		add_action(
			'wp_body_open',
			static function () use ( $v ): void {
				echo \WeeCore\Options\Parity\Bars::sliding_html( $v ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			}
		);
	},
	'css'    => static function ( array $v ): string {
		if ( ! \WeeCore\Options\Parity\Bars::sliding_on( $v ) ) {
			return '';
		}

		return '.weelloow-sliding__panel{background:' . $v['bg'] . ';color:' . $v['text'] . '}.weelloow-sliding__inner a{color:' . $v['link'] . '}.weelloow-sliding__toggle{background:' . $v['bg'] . ';color:' . $v['text'] . '}';
	},
);
