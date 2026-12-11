<?php
/**
 * Cloudflare Turnstile and Google reCAPTCHA for the contact form.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Captcha {

	/**
	 * @return array<string,string>
	 */
	private static function settings(): array {
		$all = Store::values();

		return isset( $all['forms'] ) ? $all['forms'] : array();
	}

	/** turnstile, recaptcha or empty. */
	public static function provider(): string {
		$f = self::settings();

		if ( isset( $f['ts_on'] ) && '1' === $f['ts_on'] && '' !== $f['ts_site'] && '' !== $f['ts_secret'] ) {
			return 'turnstile';
		}

		if ( isset( $f['rc_on'] ) && '1' === $f['rc_on'] && '' !== $f['rc_site'] && '' !== $f['rc_secret'] ) {
			return 'recaptcha';
		}

		return '';
	}

	/** A language code made of letters and a dash only. */
	public static function lang( string $code ): string {
		return substr( (string) preg_replace( '/[^A-Za-z\-]/', '', $code ), 0, 8 );
	}

	private static function attr( string $name, string $value ): string {
		$value = 'data-language' === $name ? self::lang( $value ) : $value;

		return '' === $value ? '' : ' ' . $name . '="' . esc_attr( $value ) . '"';
	}

	/** Show the captcha above the comment button and check it before a comment is accepted. */
	public static function protect_comments(): void {
		if ( '' === self::provider() ) {
			return;
		}

		add_filter(
			'comment_form_submit_field',
			static function ( $field ) {
				return self::widget() . $field;
			}
		);

		add_filter(
			'preprocess_comment',
			static function ( $data ) {
				if ( is_user_logged_in() || self::passes() ) {
					return $data;
				}

				wp_die( esc_html__( 'The captcha check failed. Go back and try again.', 'wee-core' ), '', array( 'response' => 403, 'back_link' => true ) );
			}
		);
	}

	public static function widget(): string {
		$f = self::settings();

		switch ( self::provider() ) {
			case 'turnstile':
				return '<div class="cf-turnstile" data-sitekey="' . esc_attr( $f['ts_site'] ) . '" data-theme="' . esc_attr( $f['ts_theme'] ) . '" data-size="' . esc_attr( $f['ts_size'] ) . '"' . self::attr( 'data-appearance', isset( $f['ts_appearance'] ) && 'always' !== $f['ts_appearance'] ? $f['ts_appearance'] : '' ) . self::attr( 'data-language', isset( $f['ts_lang'] ) ? $f['ts_lang'] : '' ) . '></div><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';

			case 'recaptcha':
				if ( 'v3' === $f['rc_version'] ) {
					return '<div class="weelloow-rc-badge"></div><input type="hidden" name="g-recaptcha-response" class="weelloow-rc" value=""><script src="https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $f['rc_site'] ) . '"></script>'
						. '<script>(function(){var s=' . wp_json_encode( $f['rc_site'] ) . ',i=document.querySelectorAll(".weelloow-rc"),f=function(){grecaptcha.execute(s,{action:"contact"}).then(function(t){i.forEach(function(x){x.value=t;});});};if(window.grecaptcha){grecaptcha.ready(function(){f();setInterval(f,90000);});}})();</script>';
				}

				return '<div class="g-recaptcha" data-sitekey="' . esc_attr( $f['rc_site'] ) . '" data-theme="' . esc_attr( $f['rc_theme'] ) . '"' . self::attr( 'data-size', isset( $f['rc_size'] ) && 'compact' === $f['rc_size'] ? 'compact' : '' ) . '></div><script src="https://www.google.com/recaptcha/api.js' . ( isset( $f['rc_lang'] ) && '' !== self::lang( $f['rc_lang'] ) ? '?hl=' . rawurlencode( self::lang( $f['rc_lang'] ) ) : '' ) . '" async defer></script>';
		}

		return '';
	}

	/** True when no captcha is on, or the visitor passed it. */
	public static function passes(): bool {
		$provider = self::provider();

		if ( '' === $provider ) {
			return true;
		}

		$f     = self::settings();
		$field = 'turnstile' === $provider ? 'cf-turnstile-response' : 'g-recaptcha-response';
		$token = isset( $_POST[ $field ] ) && is_scalar( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $field ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- checked by the caller.

		if ( '' === $token ) {
			return false;
		}

		$url  = 'turnstile' === $provider ? 'https://challenges.cloudflare.com/turnstile/v0/siteverify' : 'https://www.google.com/recaptcha/api/siteverify';
		$key  = 'turnstile' === $provider ? $f['ts_secret'] : $f['rc_secret'];
		$resp = wp_remote_post(
			$url,
			array(
				'timeout' => 10,
				'body'    => array(
					'secret'   => $key,
					'response' => $token,
				),
			)
		);

		if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
			return false;
		}

		$body = json_decode( (string) wp_remote_retrieve_body( $resp ), true );

		if ( ! is_array( $body ) || empty( $body['success'] ) ) {
			return false;
		}

		if ( 'recaptcha' === $provider && 'v3' === $f['rc_version'] ) {
			return isset( $body['score'] ) && (float) $body['score'] >= (float) $f['rc_score'];
		}

		return true;
	}
}
