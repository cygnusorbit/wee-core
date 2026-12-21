<?php
/**
 * Options section extension: colors.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

// Dark values (patch 405): a slide switch per colour, and the colour it switches on.
$weelloow_dark_assign = array();
$weelloow_dark_fields = array();
$weelloow_dark_saved  = array();

if ( class_exists( '\\WeeBuilder\\Style\\GlobalStyles' ) ) {
	foreach ( (array) ( \WeeBuilder\Style\GlobalStyles::get()['colors'] ?? array() ) as $weelloow_item ) {
		if ( is_array( $weelloow_item ) && isset( $weelloow_item['slug'], $weelloow_item['dark'] ) ) {
			$weelloow_dark_saved[ (string) $weelloow_item['slug'] ] = (string) $weelloow_item['dark'];
		}
	}
}

foreach ( array(
	'primary'    => __( 'Primary colour', 'wee-core' ),
	'secondary'  => __( 'Secondary colour', 'wee-core' ),
	'accent'     => __( 'Accent colour', 'wee-core' ),
	'light'      => __( 'Light colour', 'wee-core' ),
	'text'       => __( 'Text colour', 'wee-core' ),
	'background' => __( 'Page background', 'wee-core' ),
	'surface'    => __( 'Surface colour', 'wee-core' ),
	'muted'      => __( 'Muted text colour', 'wee-core' ),
	'line'       => __( 'Border colour', 'wee-core' ),
) as $weelloow_id => $weelloow_label ) {
	$weelloow_start = $weelloow_dark_saved[ 'background' === $weelloow_id ? 'bg' : $weelloow_id ] ?? '';
	$weelloow_dark_assign[ 'dark_' . $weelloow_id . '_on' ] = 'dark';
	$weelloow_dark_assign[ 'dark_' . $weelloow_id ]         = 'dark';
	$weelloow_dark_fields[ 'dark_' . $weelloow_id . '_on' ] = array(
		'type'    => 'toggle',
		'group'   => 'dark',
		/* translators: %s: colour name */
		'label'   => sprintf( __( '%s has a dark value', 'wee-core' ), $weelloow_label ),
		'default' => '' !== $weelloow_start ? '1' : '0',
	);
	$weelloow_dark_fields[ 'dark_' . $weelloow_id ]         = array(
		'type'    => 'color',
		'group'   => 'dark',
		/* translators: %s: colour name */
		'label'   => sprintf( __( '%s in dark mode', 'wee-core' ), $weelloow_label ),
		'default' => $weelloow_start,
		'depends' => array( 'dark_' . $weelloow_id . '_on' => '1' ),
	);
}


return array(
	'groups' => array(
		'palette' => __( 'Color Palette', 'wee-core' ),
		'global' => __( 'Global Colors', 'wee-core' ),
		'ui' => __( 'Buttons and Forms', 'wee-core' ),
		'dark' => __( 'Dark Mode Colors', 'wee-core' ),
	),
	'assign' => array(
		'primary' => 'palette',
		'secondary' => 'palette',
		'accent' => 'palette',
		'text' => 'palette',
		'background' => 'palette',
		'heading' => 'global',
		'link' => 'global',
		'link_hover' => 'global',
	) + $weelloow_dark_assign,
	'fields' => $weelloow_dark_fields + array(
		'border' => F::c( __( 'Border colour', 'wee-core' ), 'global', ':root', '--weelloow-color-border' ),
		'hr' => F::c( __( 'Divider line colour', 'wee-core' ), 'global', 'hr,.wp-block-separator', 'border-color' ),
		'quote' => F::c( __( 'Quote bar colour', 'wee-core' ), 'global', 'blockquote,.wp-block-quote', 'border-left-color' ),
		'code_bg' => F::c( __( 'Code background', 'wee-core' ), 'global', 'code,pre', 'background' ),
		'btn_bg' => F::c( __( 'Button background', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'background-color' ),
		'btn_text' => F::c( __( 'Button text colour', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'color' ),
		'btn_hover_bg' => F::c( __( 'Button hover background', 'wee-core' ), 'ui', '.wp-element-button:hover,.wp-block-button__link:hover,button[type=submit]:hover,input[type=submit]:hover', 'background-color' ),
		'btn_hover_text' => F::c( __( 'Button hover text colour', 'wee-core' ), 'ui', '.wp-element-button:hover,.wp-block-button__link:hover,button[type=submit]:hover,input[type=submit]:hover', 'color' ),
		'btn_radius' => F::d( __( 'Button corner radius', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'border-radius' ),
		'btn_border' => F::c( __( 'Button border colour', 'wee-core' ), 'ui', '.wp-element-button,.wp-block-button__link,button[type=submit],input[type=submit]', 'border-color' ),
		'input_bg' => F::c( __( 'Form field background', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'background-color' ),
		'input_text' => F::c( __( 'Form field text colour', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'color' ),
		'input_border' => F::c( __( 'Form field border colour', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'border-color' ),
		'input_radius' => F::d( __( 'Form field corner radius', 'wee-core' ), 'ui', 'input[type=text],input[type=email],input[type=url],input[type=search],input[type=tel],input[type=number],input[type=password],textarea,select', 'border-radius' ),
		'placeholder' => F::c( __( 'Placeholder colour', 'wee-core' ), 'ui', 'input::placeholder,textarea::placeholder', 'color' ),
	),
);
