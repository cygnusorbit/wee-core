<?php
/**
 * Options section extension (Avada parity layer E, patch 289): Custom CSS.
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

return array(
	// avada-customcss v1
	'descs'       => array(
		'css' => __( 'Enter your CSS code in the field below. Do not include any tags or HTML in the field. Custom CSS entered here will override the theme CSS. In some cases, the !important tag may be needed. Don\'t URL encode image or svg paths.', 'wee-core' ),
	),
	'field_order' => array( 'css', 'css_tablet', 'css_mobile', 'js' ),
);
