<?php
/**
 * Options section extension (Avada parity layer E, patch 287): Custom Auth Pages, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Auth;

defined( 'ABSPATH' ) || exit;

$weeo_pages = Auth::pages();

return array(
	// avada-auth v1
	'fields' => array(
		'note_auth'     => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'When creating custom auth pages, put the matching form on each page with the [weelloow_auth_form type="login"] shortcode (type: login, register, lostpassword or resetpass). Otherwise users will not be able to sign in.', 'wee-core' ), '' ),
		'login_id'      => F::select( __( 'Login Page', 'wee-core' ), $weeo_pages, '0' ),
		'register_id'   => F::select( __( 'Registration Page', 'wee-core' ), $weeo_pages, '0' ),
		'lost_id'       => F::select( __( 'Lost Password Page', 'wee-core' ), $weeo_pages, '0' ),
		'reset_id'      => F::select( __( 'Reset Password Page', 'wee-core' ), $weeo_pages, '0' ),
		'redirect_mode' => F::select( __( 'WordPress Authentication Pages Redirect', 'wee-core' ), array( 'auth_pages' => __( 'Auth Pages', 'wee-core' ), 'homepage' => __( 'Homepage', 'wee-core' ), '404' => __( '404 Page', 'wee-core' ), 'custom_page' => __( 'Custom Page', 'wee-core' ) ), 'auth_pages' ),
		'redirect_page' => F::select( __( 'Custom Redirect Page', 'wee-core' ), $weeo_pages, '0', array( 'depends' => array( 'redirect_mode' => 'custom_page' ) ) ),
	),
	'fields_override' => array(
		'bypass' => F::text( __( 'Query name that keeps the standard screens open', 'wee-core' ), '' ),
	),
	'descs' => array(
		'login_id'      => __( 'Select which page you want as custom login page.', 'wee-core' ),
		'register_id'   => __( 'Select which page you want as custom registration page.', 'wee-core' ),
		'lost_id'       => __( 'Select which page you want as custom lost password page.', 'wee-core' ),
		'reset_id'      => __( 'Select which page you want as custom reset password page.', 'wee-core' ),
		'redirect_mode' => __( 'Choose what should happen if a site user visits a default WordPress authentication page/URL (wp-login.php).', 'wee-core' ),
		'redirect_page' => __( 'Select to which page you want to redirect site users visiting a default WordPress authentication page/URL (wp-login.php).', 'wee-core' ),
		'bypass'        => __( 'Set a value here, if you want to use that as a query var for bypassing the custom authentication pages. E.g. my-secret-login (https://example.com/wp-login.php?my-secret-login=1). The default login will be valid for 5 minutes, or until successful log in.', 'wee-core' ),
	),
	'field_order' => array( 'note_auth', 'login_id', 'register_id', 'lost_id', 'reset_id', 'redirect_mode', 'redirect_page', 'bypass' ),
	'hooks' => static function ( array $v ): void {
		Auth::boot( $v );
	},
);
