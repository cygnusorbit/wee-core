<?php
/**
 * Options section extension (Avada parity layer): privacy.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'design' => __( 'Consent Bar Design', 'wee-core' ),
		'buttons' => __( 'Consent Buttons', 'wee-core' ),
		'panel' => __( 'Preferences Panel Design', 'wee-core' ),
		'embeds' => __( 'Embedded Content', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'layout' => F::m( __( 'Layout', 'wee-core' ), 'design', array( '' => __( 'Full width bar', 'wee-core' ), 'modal' => __( 'Box in the centre', 'wee-core' ) ), '', '.weelloow-cookie', array( 'modal' => 'top:50%;bottom:auto;left:50%;right:auto;transform:translate(-50%,-50%);width:min(92vw,520px);border-radius:10px;flex-direction:column;text-align:center' ) ),
		'dim' => F::tb( __( 'Dim the page behind the banner', 'wee-core' ), 'design', 'weelloow-cookie-dim', false ),
		'width' => F::d( __( 'Maximum width', 'wee-core' ), 'design', '.weelloow-cookie', 'max-width' ),
		'border_c' => F::c( __( 'Border colour', 'wee-core' ), 'design', '.weelloow-cookie', 'border-color' ),
		'border_w' => F::d( __( 'Border thickness', 'wee-core' ), 'design', '.weelloow-cookie', 'border-width' ),
		'align' => F::m( __( 'Text alignment', 'wee-core' ), 'design', array( '' => __( 'Centred', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ) ), '', '.weelloow-cookie', array( 'left' => 'justify-content:flex-start;text-align:left' ) ),
		'gap' => F::d( __( 'Space between text and buttons', 'wee-core' ), 'design', '.weelloow-cookie', 'gap' ),
		'accept_hover_bg' => F::c( __( 'Accept button hover background', 'wee-core' ), 'buttons', '.weelloow-cookie [data-weelloow-consent=accepted]:hover', 'background' ),
		'accept_hover_text' => F::c( __( 'Accept button hover text', 'wee-core' ), 'buttons', '.weelloow-cookie [data-weelloow-consent=accepted]:hover', 'color' ),
		'btn_weight' => F::s( __( 'Button font weight', 'wee-core' ), 'buttons', array( '' => __( 'Theme default', 'wee-core' ), '500' => __( 'Medium', 'wee-core' ), '600' => __( 'Semi-bold', 'wee-core' ), '700' => __( 'Bold', 'wee-core' ) ), '', '.weelloow-cookie button', 'font-weight' ),
		'btn_pad' => F::d( __( 'Button padding', 'wee-core' ), 'buttons', '.weelloow-cookie button', 'padding' ),
		'btn_case' => F::m( __( 'Button text', 'wee-core' ), 'buttons', array( '' => __( 'As typed', 'wee-core' ), 'upper' => __( 'Capitals', 'wee-core' ) ), '', '.weelloow-cookie button', array( 'upper' => 'text-transform:uppercase;letter-spacing:.04em' ) ),
		'decline_style' => F::m( __( 'Decline button style', 'wee-core' ), 'buttons', array( '' => __( 'Underlined text', 'wee-core' ), 'outline' => __( 'Outline', 'wee-core' ), 'filled' => __( 'Soft fill', 'wee-core' ) ), '', '.weelloow-cookie__decline', array( 'outline' => 'text-decoration:none;border:1px solid currentColor', 'filled' => 'text-decoration:none;background:rgba(128,128,128,.25)' ) ),
		'prefs_btn_bg' => F::c( __( 'Preferences button background', 'wee-core' ), 'buttons', '.weelloow-cookie__prefs', 'background' ),
		'prefs_btn_color' => F::c( __( 'Preferences button text', 'wee-core' ), 'buttons', '.weelloow-cookie__prefs', 'color' ),
		'prefs_btn_border' => F::c( __( 'Preferences button border', 'wee-core' ), 'buttons', '.weelloow-cookie__prefs', 'border-color' ),
		'reopen_bg' => F::c( __( 'Cookie settings button background', 'wee-core' ), 'buttons', '.weelloow-cookie-reopen', 'background' ),
		'reopen_color' => F::c( __( 'Cookie settings button text', 'wee-core' ), 'buttons', '.weelloow-cookie-reopen', 'color' ),
		'reopen_radius' => F::d( __( 'Cookie settings button corner radius', 'wee-core' ), 'buttons', '.weelloow-cookie-reopen', 'border-radius' ),
		'reopen_side' => F::m( __( 'Cookie settings button side', 'wee-core' ), 'buttons', array( '' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', '.weelloow-cookie-reopen', array( 'right' => 'left:auto;right:12px' ) ),
		'panel_title_size' => F::d( __( 'Panel title size', 'wee-core' ), 'panel', '.weelloow-prefs__box h2', 'font-size' ),
		'panel_title_color' => F::c( __( 'Panel title colour', 'wee-core' ), 'panel', '.weelloow-prefs__box h2', 'color' ),
		'row_desc' => F::c( __( 'Category description colour', 'wee-core' ), 'panel', '.weelloow-prefs__row p', 'color' ),
		'switch_on' => F::c( __( 'Slide switch colour when on', 'wee-core' ), 'panel', '.weelloow-prefs .wee-switch[aria-checked=true]', 'background' ),
		'switch_off' => F::c( __( 'Slide switch colour when off', 'wee-core' ), 'panel', '.weelloow-prefs .wee-switch', 'background' ),
		'cat_fn_code' => F::area( __( 'Functional code', 'wee-core' ), 'raw', '', array( 'desc' => __( 'Runs only with functional consent.', 'wee-core' ), 'rows' => 4, 'depends' => array( 'cat_fn_on' => '1' ), 'group' => 'categories' ) ),
		'embed_gate' => F::toggle( __( 'Ask before loading YouTube, Vimeo, maps and social embeds', 'wee-core' ), false, array( 'group' => 'embeds' ) ),
		'embed_text' => F::text( __( 'Placeholder message', 'wee-core' ), 'This content is hosted by a third party. Loading it shares your visit with them.', array( 'depends' => array( 'embed_gate' => '1' ), 'group' => 'embeds' ) ),
		'embed_btn' => F::text( __( 'Placeholder button text', 'wee-core' ), 'Load content', array( 'depends' => array( 'embed_gate' => '1' ), 'group' => 'embeds' ) ),
		'embed_bg' => F::c( __( 'Placeholder background', 'wee-core' ), 'embeds', '.weelloow-embed-gate', 'background' ),
		'embed_color' => F::c( __( 'Placeholder text colour', 'wee-core' ), 'embeds', '.weelloow-embed-gate', 'color' ),
		'embed_radius' => F::d( __( 'Placeholder corner radius', 'wee-core' ), 'embeds', '.weelloow-embed-gate', 'border-radius' ),
		'embed_btn_bg' => F::c( __( 'Placeholder button background', 'wee-core' ), 'embeds', '.weelloow-embed-gate__btn', 'background' ),
		'embed_btn_color' => F::c( __( 'Placeholder button text', 'wee-core' ), 'embeds', '.weelloow-embed-gate__btn', 'color' ),
	),
	'css' => static function ( array $v ): string {
		$w = isset( $v['border_w'] ) ? trim( (string) $v['border_w'] ) : '';

		return '' !== $w && '0' !== $w && '0px' !== $w ? '.weelloow-cookie{border-style:solid}' : '';
	},
);
