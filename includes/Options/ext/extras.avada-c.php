<?php
/**
 * Options section extension (Avada parity layer): extras.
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
		'pt_out' => F::tj( __( 'Fade the page out when leaving', 'wee-core' ), 'transitions', 'ptOut', false, array( 'depends' => array( 'pt_on' => '1' ) ) ),
		'pt_bar' => F::tj( __( 'Show a loading bar while the next page opens', 'wee-core' ), 'transitions', 'ptBar', false, array( 'depends' => array( 'pt_on' => '1' ) ) ),
		'pt_bar_color' => F::c( __( 'Loading bar colour', 'wee-core' ), 'transitions', '.weelloow-ptbar', 'background' ),
		'ph_color' => F::c( __( 'Image Placeholders', 'wee-core' ), 'misc', '.wp-block-post-content img,.wp-block-post-featured-image img', 'background-color' ),
		'ex_base' => F::choice( __( 'Measure excerpt length in', 'wee-core' ), array( 'words' => __( 'Words', 'wee-core' ), 'chars' => __( 'Characters', 'wee-core' ) ), 'words', array( 'group' => 'misc' ) ),
		'ex_len' => F::n( __( 'Excerpt length', 'wee-core' ), 'misc', '', '', '', '', array( 'min' => 5, 'max' => 500, 'step' => 1 ) ),
		'ex_more' => F::text( __( 'Excerpt Read More Symbol', 'wee-core' ), '', array( 'desc' => __( 'Up to 12 characters. Leave empty for the theme default.', 'wee-core' ), 'group' => 'misc' ) ),
		'avatar' => F::m( __( 'Avatar shape', 'wee-core' ), 'misc', array( '' => __( 'Theme default', 'wee-core' ), 'round' => __( 'Round', 'wee-core' ), 'square' => __( 'Square', 'wee-core' ) ), '', '.avatar', array( 'round' => 'border-radius:50%', 'square' => 'border-radius:0' ) ),
		'page_comments' => F::toggle( __( 'Allow comments on pages', 'wee-core' ), false, array( 'group' => 'misc' ) ),
		'admin_bar_staff' => F::toggle( __( 'Hide the admin bar from non-editors', 'wee-core' ), false, array( 'group' => 'misc' ) ),
		'focus_color' => F::c( __( 'Keyboard focus outline colour', 'wee-core' ), 'misc', ':focus-visible', 'outline-color' ),
		'focus_width' => F::d( __( 'Keyboard focus outline thickness', 'wee-core' ), 'misc', ':focus-visible', 'outline-width' ),
	),
	'hooks' => static function ( array $v ): void {
		$len  = isset( $v['ex_len'] ) && is_numeric( $v['ex_len'] ) ? (int) $v['ex_len'] : 0;
		$more = isset( $v['ex_more'] ) ? (string) $v['ex_more'] : '';

		if ( $len > 0 || '' !== $more ) {
			\WeeCore\Options\Parity\Components::excerpt( $more, $len, isset( $v['ex_base'] ) ? (string) $v['ex_base'] : 'words' );
		}

		if ( isset( $v['page_comments'] ) && '1' === $v['page_comments'] ) {
			\WeeCore\Options\Parity\Components::page_comments();
		}

		if ( isset( $v['admin_bar_staff'] ) && '1' === $v['admin_bar_staff'] ) {
			\WeeCore\Options\Parity\Components::admin_bar_staff_only();
		}
	},
);
