<?php
/**
 * Options section extension (Avada parity layer): forms.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
		'fields2' => __( 'Field Details', 'wee-core' ),
		'notices' => __( 'Form Messages', 'wee-core' ),
	),
	'assign' => array(
	),
	'fields' => array(
		'input_font' => F::d( __( 'Field font size', 'wee-core' ), 'fields2', '.wp-site-blocks input[type=text],.wp-site-blocks input[type=email],.wp-site-blocks input[type=url],.wp-site-blocks input[type=tel],.wp-site-blocks input[type=number],.wp-site-blocks input[type=password],.wp-site-blocks input[type=search],.wp-site-blocks textarea,.wp-site-blocks select', 'font-size' ),
		'input_pad' => F::d( __( 'Field padding', 'wee-core' ), 'fields2', '.wp-site-blocks input[type=text],.wp-site-blocks input[type=email],.wp-site-blocks input[type=url],.wp-site-blocks input[type=tel],.wp-site-blocks input[type=number],.wp-site-blocks input[type=password],.wp-site-blocks input[type=search],.wp-site-blocks textarea,.wp-site-blocks select', 'padding' ),
		'input_place' => F::c( __( 'Placeholder colour', 'wee-core' ), 'fields2', '.wp-site-blocks input[type=text]::placeholder,.wp-site-blocks input[type=email]::placeholder,.wp-site-blocks input[type=url]::placeholder,.wp-site-blocks input[type=tel]::placeholder,.wp-site-blocks input[type=number]::placeholder,.wp-site-blocks input[type=password]::placeholder,.wp-site-blocks input[type=search]::placeholder,.wp-site-blocks textarea::placeholder', 'color' ),
		'textarea_h' => F::d( __( 'Message box minimum height', 'wee-core' ), 'fields2', '.wp-site-blocks textarea', 'min-height' ),
		'label_color' => F::c( __( 'Label colour', 'wee-core' ), 'fields2', '.wp-site-blocks label', 'color' ),
		'label_size' => F::d( __( 'Label font size', 'wee-core' ), 'fields2', '.wp-site-blocks label', 'font-size' ),
		'ok_bg' => F::c( __( 'Success message background', 'wee-core' ), 'notices', '.weelloow-contact__notice--ok', 'background' ),
		'ok_text' => F::c( __( 'Success message text', 'wee-core' ), 'notices', '.weelloow-contact__notice--ok', 'color' ),
		'err_bg' => F::c( __( 'Error message background', 'wee-core' ), 'notices', '.weelloow-contact__notice--error', 'background' ),
		'err_text' => F::c( __( 'Error message text', 'wee-core' ), 'notices', '.weelloow-contact__notice--error', 'color' ),
		'ts_appearance' => F::choice( __( 'Turnstile appearance', 'wee-core' ), array( 'always' => __( 'Always visible', 'wee-core' ), 'execute' => __( 'Only while checking', 'wee-core' ), 'interaction-only' => __( 'Only if a visitor must interact', 'wee-core' ) ), 'always', array( 'group' => 'turnstile' ) ),
		'ts_lang' => F::text( __( 'Turnstile language code', 'wee-core' ), '', array( 'desc' => __( 'For example en or de. Leave empty to follow the visitor.', 'wee-core' ), 'group' => 'turnstile' ) ),
		'rc_size' => F::choice( __( 'reCAPTCHA size (v2)', 'wee-core' ), array( 'normal' => __( 'Normal', 'wee-core' ), 'compact' => __( 'Compact', 'wee-core' ) ), 'normal', array( 'group' => 'recaptcha' ) ),
		'rc_lang' => F::text( __( 'reCAPTCHA language code', 'wee-core' ), '', array( 'desc' => __( 'For example en or fr. Leave empty to follow the visitor.', 'wee-core' ), 'group' => 'recaptcha' ) ),
		'captcha_comments' => F::toggle( __( 'Also protect the comment form with the captcha', 'wee-core' ), false, array( 'group' => 'turnstile' ) ),
	),
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['captcha_comments'] ) && '1' === $v['captcha_comments'] && 'turnstile' === \WeeCore\Options\Captcha::provider() ) {
			\WeeCore\Options\Captcha::protect_comments();
		}
	},
);
