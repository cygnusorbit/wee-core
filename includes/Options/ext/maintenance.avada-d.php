<?php
/**
 * Options section extension (Avada parity layer): maintenance.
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
		'redirect_to' => F::url( __( 'Send visitors to this address instead of showing the page', 'wee-core' ), '', array( 'group' => '' ) ),
		'exclude' => F::area( __( 'Paths that stay open (one per line)', 'wee-core' ), 'text', '', array( 'rows' => 3, 'desc' => __( 'For example /contact/ or /wp-login.php. A path also opens everything below it.', 'wee-core' ), 'group' => '' ) ),
	),
);
