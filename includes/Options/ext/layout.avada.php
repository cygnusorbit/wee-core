<?php
/**
 * Options section extension (Avada parity layer): layout.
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
		'hundredp_padding' => F::d( __( '100% width side padding', 'wee-core' ), 'general', '.wp-site-blocks>.alignfull,.wp-site-blocks>.wp-block-group.alignfull', 'padding-inline', '', array( 'desc' => __( 'Left and right padding of full-width blocks.', 'wee-core' ) ) ),
	),
);
