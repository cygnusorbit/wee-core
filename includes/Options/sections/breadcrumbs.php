<?php
/**
 * Options section: Breadcrumbs.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Breadcrumbs', 'wee-core' ),
	'icon'   => 'dashicons-arrow-right-alt2',
	'order'  => 70,
	'fields' => array(
		'enabled'       => F::toggle( __( 'Show breadcrumbs', 'wee-core' ), false ),
		'position'      => F::choice(
			__( 'Position', 'wee-core' ),
			array(
				'titlebar' => __( 'Inside the title bar', 'wee-core' ),
				'below'    => __( 'Below the header', 'wee-core' ),
			),
			'titlebar',
			array( 'desc' => __( 'Falls back to below the header when the title bar is off.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) )
		),
		'hide_on_front' => F::toggle( __( 'Hide on the front page', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'show_home'     => F::toggle( __( 'Show the home link', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'home_label'    => F::text( __( 'Home label', 'wee-core' ), 'Home', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'show_current'  => F::toggle( __( 'Show the current page', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'prefix'        => F::text( __( 'Text before the trail', 'wee-core' ), '', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'separator'     => F::select(
			__( 'Separator', 'wee-core' ),
			array(
				'slash'  => '/',
				'gt'     => '>',
				'raquo'  => '»',
				'dash'   => '–',
			),
			'slash',
			array( 'depends' => array( 'enabled' => '1' ) )
		),
		'text'          => F::color( __( 'Text colour', 'wee-core' ), '', array( 'depends' => array( 'enabled' => '1' ) ) ),
		'link'          => F::color( __( 'Link colour', 'wee-core' ), '', array( 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		Chrome::register();
	},
	'css'    => static function ( array $v ): string {
		$sep = array(
			'slash' => '/',
			'gt'    => '>',
			'raquo' => '»',
			'dash'  => '–',
		);
		$css = ':root{--weelloow-bc-sep:"' . \WeeCore\Options\Parity\Bars::sep( (string) $v['separator'] ) . '"}';

		if ( '' !== $v['text'] ) {
			$css .= '.weelloow-breadcrumbs{color:' . $v['text'] . '}';
		}

		if ( '' !== $v['link'] ) {
			$css .= '.weelloow-breadcrumbs a{color:' . $v['link'] . '}';
		}

		return $css;
	},
);
