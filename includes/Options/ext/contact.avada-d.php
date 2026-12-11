<?php
/**
 * Options section extension (Avada parity layer): contact.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'privacy' => __( 'Privacy', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'privacy_on' => F::toggle( __( 'Ask visitors to agree to the privacy policy', 'wee-core' ), false, array( 'group' => 'privacy' ) ),
		'privacy_label' => F::text( __( 'Agreement text', 'wee-core' ), 'I agree to the {privacy}.', array( 'desc' => __( '{privacy} becomes a link to your privacy policy page.', 'wee-core' ), 'depends' => array( 'privacy_on' => '1' ), 'group' => 'privacy' ) ),
		'switch_on' => F::c( __( 'Agreement switch colour when on', 'wee-core' ), 'privacy', '.weelloow-switch input:checked + .weelloow-switch__track', 'background' ),
		'map_overlay' => F::c( __( 'Colour laid over the map', 'wee-core' ), 'mapstyle', '.weelloow-map::after', 'background' ),
		'map_margin_top' => F::d( __( 'Space above the map', 'wee-core' ), 'mapstyle', '.weelloow-map', 'margin-top' ),
		'map_click' => F::tb( __( 'Scroll past the map until it is clicked', 'wee-core' ), 'map', 'weelloow-map-clickfirst', false ),
	),
	'css' => static function ( array $v ): string {
		$o = isset( $v['map_overlay'] ) ? trim( (string) $v['map_overlay'] ) : '';

		return '' === $o ? '' : '.weelloow-map{position:relative}.weelloow-map::after{content:"";position:absolute;top:0;right:0;bottom:0;left:0;pointer-events:none}';
	},
);
