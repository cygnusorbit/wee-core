<?php
/**
 * Options section extension (Lattice clone, patch 342): Layout > smooth scrolling.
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
		'smooth_scroll' => F::tj( __( 'Smooth scrolling', 'wee-core' ), 'general', 'smoothScroll', false, array( 'desc' => __( 'Eases the mouse wheel so the page glides. Off on touch screens, for visitors who reduce motion, and inside the editor.', 'wee-core' ) ) ),
		'smooth_speed'  => F::nj( __( 'Smooth scroll speed', 'wee-core' ), 'general', 'smoothEase', '0.1', array( 'min' => 0.04, 'max' => 0.3, 'step' => 0.01, 'desc' => __( 'Lower is slower and floatier (0.04), higher is snappier (0.3). Default 0.1.', 'wee-core' ), 'depends' => array( 'smooth_scroll' => '1' ) ) ),
	),
);
