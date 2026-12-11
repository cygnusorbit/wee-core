<?php
/**
 * Options section extension (Avada parity layer): authpages.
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
		'bypass' => F::text( __( 'Query name that keeps the standard screens open', 'wee-core' ), 'wee_login', array( 'desc' => __( 'Visit /wp-login.php?wee_login=1 to reach the standard sign-in if a custom page is not working.', 'wee-core' ), 'group' => '' ) ),
	),
);
