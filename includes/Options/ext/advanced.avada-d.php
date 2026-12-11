<?php
/**
 * Options section extension (Avada parity layer): advanced.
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
		'og_on' => F::toggle( __( 'Add Open Graph and Twitter card tags', 'wee-core' ), false, array( 'group' => 'features' ) ),
		'rich_on' => F::toggle( __( 'Add article rich snippet data to posts', 'wee-core' ), false, array( 'group' => 'features' ) ),
	),
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['og_on'] ) && '1' === $v['og_on'] ) {
			\WeeCore\Options\Parity\System::og_meta();
		}
	},
);
