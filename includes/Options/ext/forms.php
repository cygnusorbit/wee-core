<?php
/**
 * Options section extension: forms.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'styling' => __( 'Forms Styling', 'wee-core' ),
		'turnstile' => __( 'Cloudflare Turnstile', 'wee-core' ),
		'recaptcha' => __( 'Google reCaptcha', 'wee-core' ),
		'hubspot' => __( 'HubSpot', 'wee-core' ),
		'mailchimp' => __( 'Mailchimp', 'wee-core' ),
	),
	'assign' => array(
		'input_bg' => 'styling',
		'input_text' => 'styling',
		'border_color' => 'styling',
		'border_width' => 'styling',
		'radius' => 'styling',
		'height' => 'styling',
		'focus' => 'styling',
		'label_weight' => 'styling',
		'btn_bg' => 'styling',
		'btn_text' => 'styling',
		'btn_hover_bg' => 'styling',
		'btn_hover_text' => 'styling',
		'btn_radius' => 'styling',
		'btn_pad_y' => 'styling',
		'btn_pad_x' => 'styling',
	),
	'fields' => array(
		'ts_on' => F::t( __( 'Protect the contact form with Turnstile', 'wee-core' ), 'turnstile', false, '', '', '', array( 'desc' => __( 'Needs a site key and secret key from the Cloudflare dashboard. If reCAPTCHA is also on, Turnstile is used.', 'wee-core' ) ) ),
		'ts_site' => F::text( __( 'Site key', 'wee-core' ), '', array( 'group' => 'turnstile' ) ),
		'ts_secret' => F::text( __( 'Secret key', 'wee-core' ), '', array( 'group' => 'turnstile' ) ),
		'ts_theme' => F::s( __( 'Theme', 'wee-core' ), 'turnstile', array( 'auto' => __( 'Automatic', 'wee-core' ), 'light' => __( 'Light', 'wee-core' ), 'dark' => __( 'Dark', 'wee-core' ) ), 'auto' ),
		'ts_size' => F::s( __( 'Size', 'wee-core' ), 'turnstile', array( 'normal' => __( 'Normal', 'wee-core' ), 'flexible' => __( 'Flexible', 'wee-core' ), 'compact' => __( 'Compact', 'wee-core' ) ), 'normal' ),
		'rc_on' => F::t( __( 'Protect the contact form with reCAPTCHA', 'wee-core' ), 'recaptcha', false ),
		'rc_version' => F::choice( __( 'Version', 'wee-core' ), array( 'v2' => __( 'v2 checkbox', 'wee-core' ), 'v3' => __( 'v3 invisible', 'wee-core' ) ), 'v2', array( 'group' => 'recaptcha' ) ),
		'rc_site' => F::text( __( 'Site key', 'wee-core' ), '', array( 'group' => 'recaptcha' ) ),
		'rc_secret' => F::text( __( 'Secret key', 'wee-core' ), '', array( 'group' => 'recaptcha' ) ),
		'rc_theme' => F::s( __( 'Theme (v2)', 'wee-core' ), 'recaptcha', array( 'light' => __( 'Light', 'wee-core' ), 'dark' => __( 'Dark', 'wee-core' ) ), 'light' ),
		'rc_score' => F::n( __( 'Lowest accepted score (v3)', 'wee-core' ), 'recaptcha', 0.5, '', '', '', array( 'min' => 0.1, 'max' => 0.9, 'step' => 0.1 ) ),
		'hs_on' => F::t( __( 'Add the HubSpot tracking code', 'wee-core' ), 'hubspot', false ),
		'hs_portal' => F::text( __( 'HubSpot portal (hub) ID', 'wee-core' ), '', array( 'desc' => __( 'The number from your HubSpot account.', 'wee-core' ), 'group' => 'hubspot' ) ),
		'hs_gate' => F::t( __( 'Load only after cookie consent is accepted', 'wee-core' ), 'hubspot', true ),
		'mc_on' => F::t( __( 'Enable the [weelloow_mailchimp] sign-up form', 'wee-core' ), 'mailchimp', false ),
		'mc_action' => F::url( __( 'Mailchimp form action URL', 'wee-core' ), '', array( 'desc' => __( 'From Mailchimp: Audience > Signup forms > Embedded forms, the form action address (list-manage.com).', 'wee-core' ), 'group' => 'mailchimp' ) ),
		'mc_title' => F::text( __( 'Heading', 'wee-core' ), '', array( 'group' => 'mailchimp' ) ),
		'mc_placeholder' => F::text( __( 'Email field placeholder', 'wee-core' ), 'Your email', array( 'group' => 'mailchimp' ) ),
		'mc_button' => F::text( __( 'Button text', 'wee-core' ), 'Subscribe', array( 'group' => 'mailchimp' ) ),
	),
	'hooks'  => static function ( array $v ): void {
		$portal = preg_replace( '/\D/', '', $v['hs_portal'] );

		if ( '1' === $v['hs_on'] && '' !== $portal && '1' !== $v['hs_gate'] ) {
			add_action(
				'wp_footer',
				static function () use ( $portal ): void {
					echo '<script id="hs-script-loader" async defer src="https://js.hs-scripts.com/' . esc_attr( $portal ) . '.js"></script>' . "\n"; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- third-party tracker, added only when the site owner asks.
				}
			);
		}

		if ( ( '1' === $v['mc_on'] || 'key' === (string) ( $v['mailchimp_api'] ?? '' ) ) && \WeeCore\Options\Parity\Advanced::flag( 'pt_forms', true ) ) {
			add_shortcode(
				'weelloow_mailchimp',
				static function () use ( $v ): string {
					if ( \WeeCore\Options\Parity\FormsX::mc_api_ready() ) {
						return \WeeCore\Options\Parity\FormsX::mc_form( $v );
					}

					$parts = wp_parse_url( $v['mc_action'] );
					$host  = is_array( $parts ) && isset( $parts['host'] ) ? $parts['host'] : '';

					if ( 'https' !== ( is_array( $parts ) && isset( $parts['scheme'] ) ? $parts['scheme'] : '' ) || ! preg_match( '/(^|\.)list-manage\.com$/', $host ) ) {
						return '';
					}

					$q = array();
					wp_parse_str( isset( $parts['query'] ) ? (string) $parts['query'] : '', $q );
					$trap = 'b_' . ( isset( $q['u'] ) ? preg_replace( '/[^a-z0-9]/i', '', (string) $q['u'] ) : '' ) . '_' . ( isset( $q['id'] ) ? preg_replace( '/[^a-z0-9]/i', '', (string) $q['id'] ) : '' );

					return '<form class="weelloow-mailchimp" action="' . esc_url( $v['mc_action'] ) . '" method="post" target="_blank" novalidate>'
						. ( '' !== $v['mc_title'] ? '<h3>' . esc_html( $v['mc_title'] ) . '</h3>' : '' )
						. '<input type="email" name="EMAIL" required placeholder="' . esc_attr( $v['mc_placeholder'] ) . '" aria-label="' . esc_attr__( 'Email address', 'wee-core' ) . '">'
						. '<div style="position:absolute;left:-5000px" aria-hidden="true"><input type="text" name="' . esc_attr( $trap ) . '" tabindex="-1" value=""></div>'
						. '<button type="submit" class="wp-element-button">' . esc_html( $v['mc_button'] ) . '</button></form>';
				}
			);
		}
	},
	'js'     => static function ( array $v ): array {
		$portal = preg_replace( '/\D/', '', $v['hs_portal'] );

		return '1' === $v['hs_on'] && '' !== $portal && '1' === $v['hs_gate'] ? array( 'hubspot' => $portal ) : array();
	},
	'css'    => static function ( array $v ): string {
		return '1' === $v['mc_on'] || 'key' === (string) ( $v['mailchimp_api'] ?? '' ) ? '.weelloow-mailchimp{display:flex;flex-wrap:wrap;gap:8px;align-items:center;position:relative}.weelloow-mailchimp h3{flex:1 0 100%;margin:0}' : '';
	},
);
