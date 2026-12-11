<?php
/**
 * Options section: Import / Export.
 *
 * @package WeeCore
 */

use WeeCore\Options\Transfer;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Import / Export', 'wee-core' ),
	'icon'   => 'dashicons-database-export',
	'order'  => 190,
	'fields' => array(),
	'render' => array( Transfer::class, 'panel' ),
);
