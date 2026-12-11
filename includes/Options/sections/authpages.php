<?php
/**
 * Options section: Custom Auth Pages (the login, register and password screens).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

$login_css = static function ( array $v ): string {
	$css = '';

	if ( '' !== $v['logo'] ) {
		$css .= 'body.login h1 a{background-image:url("' . str_replace( array( '\\', '"' ), array( '%5C', '%22' ), $v['logo'] ) . '");background-size:contain;background-repeat:no-repeat;background-position:center;width:' . $v['logo_width'] . ';height:' . $v['logo_height'] . '}';
	}

	$css .= F::rule( 'body.login', array( 'background-color' => $v['bg'] ) );

	if ( '' !== $v['bg_image'] ) {
		$css .= 'body.login{background-image:url("' . str_replace( array( '\\', '"' ), array( '%5C', '%22' ), $v['bg_image'] ) . '");background-size:cover;background-position:center}';
	}

	$css .= F::rule( '.login form', array( 'background' => $v['form_bg'], 'color' => $v['form_text'] ) );
	$css .= F::rule( '.login form label', array( 'color' => $v['form_text'] ) );
	$css .= F::rule( '.wp-core-ui .button-primary', array( 'background' => $v['button_bg'], 'border-color' => $v['button_bg'], 'color' => $v['button_text'] ) );
	$css .= F::rule( '.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a', array( 'color' => $v['link'] ) );
	$css .= '1' === $v['hide_back'] ? '#backtoblog{display:none}' : '';

	return $css;
};

return array(
	'title'  => __( 'Custom Auth Pages', 'wee-core' ),
	'icon'   => 'dashicons-lock',
	'order'  => 170,
	'fields' => array(
		'logo'        => F::image( __( 'Login logo', 'wee-core' ) ),
		'logo_width'  => F::dim( __( 'Logo width', 'wee-core' ), '84px' ),
		'logo_height' => F::dim( __( 'Logo height', 'wee-core' ), '84px' ),
		'logo_home'   => F::toggle( __( 'Logo links to the site home page', 'wee-core' ), true ),
		'bg'          => F::color( __( 'Page background colour', 'wee-core' ) ),
		'bg_image'    => F::image( __( 'Page background image', 'wee-core' ) ),
		'form_bg'     => F::color( __( 'Form background', 'wee-core' ) ),
		'form_text'   => F::color( __( 'Form text colour', 'wee-core' ) ),
		'button_bg'   => F::color( __( 'Button colour', 'wee-core' ) ),
		'button_text' => F::color( __( 'Button text colour', 'wee-core' ) ),
		'link'        => F::color( __( 'Link colour', 'wee-core' ) ),
		'message'     => F::area( __( 'Message above the form', 'wee-core' ), 'html', '', array( 'rows' => 3 ) ),
		'hide_back'   => F::toggle( __( 'Hide the "Back to site" link', 'wee-core' ), false ),
		'hide_lang'   => F::toggle( __( 'Hide the language picker', 'wee-core' ), false ),
		'redirect'    => F::url( __( 'Send non-administrators here after login', 'wee-core' ), '', array( 'desc' => __( 'Empty keeps the WordPress default.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ) use ( $login_css ): void {
		add_action(
			'login_head',
			static function () use ( $v, $login_css ): void {
				$css = str_replace( '</', '<\/', $login_css( $v ) );

				if ( '' !== $css ) {
					echo '<style id="weelloow-login-css">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value is validated on save.
				}
			}
		);

		if ( '1' === $v['logo_home'] ) {
			add_filter(
				'login_headerurl',
				static function () {
					return home_url( '/' );
				}
			);
			add_filter(
				'login_headertext',
				static function () {
					return get_bloginfo( 'name' );
				}
			);
		}

		if ( '' !== trim( $v['message'] ) ) {
			add_filter(
				'login_message',
				static function ( $message ) use ( $v ) {
					return '<p class="message weelloow-login-message">' . wp_kses_post( $v['message'] ) . '</p>' . $message;
				}
			);
		}

		if ( '1' === $v['hide_lang'] ) {
			add_filter( 'login_display_language_dropdown', '__return_false' );
		}

		if ( '' !== $v['redirect'] ) {
			add_filter(
				'login_redirect',
				static function ( $to, $request, $user ) use ( $v ) {
					return $user instanceof WP_User && ! user_can( $user, 'manage_options' ) ? $v['redirect'] : $to;
				},
				10,
				3
			);
		}
	},
);
