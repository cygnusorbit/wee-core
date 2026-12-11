<?php
/**
 * Avada parity (patch 281): Forms options - form views counter, date picker language,
 * reCAPTCHA badge / login / comments, HubSpot and Mailchimp API connections.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Captcha;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class FormsX {

	public const VIEWS = 'weelloow_form_views';

	/** @return array<string,mixed> */
	private static function v(): array {
		$all = Store::values();

		return isset( $all['forms'] ) ? $all['forms'] : array();
	}

	/** True when this visitor counts for the views counter. */
	public static function counts(): bool {
		$mode = (string) ( self::v()['views_counting'] ?? 'all' );

		if ( 'logged_out' === $mode ) {
			return ! is_user_logged_in();
		}

		if ( 'non_admins' === $mode ) {
			return ! current_user_can( 'manage_options' );
		}

		return true;
	}

	public static function views(): int {
		return (int) get_option( self::VIEWS, 0 );
	}

	public static function bump(): void {
		update_option( self::VIEWS, self::views() + 1, false );
	}

	/** Markup added to the contact form for the views counter. */
	public static function view_mark(): string {
		$mode = (string) ( self::v()['form_views'] ?? 'ajax' );

		if ( 'disabled' === $mode || ! self::counts() ) {
			return '';
		}

		if ( 'page_load' === $mode ) {
			static $counted = false;

			if ( ! $counted ) {
				$counted = true;
				self::bump();
			}

			return '';
		}

		static $marked = false;

		if ( $marked ) {
			return '';
		}

		$marked = true;

		return '<span class="weelloow-form-view" hidden data-url="' . esc_url( admin_url( 'admin-ajax.php?action=weelloow_form_view&_wpnonce=' . wp_create_nonce( 'weelloow_form_view' ) ) ) . '"></span>';
	}

	public static function ajax_view(): void {
		check_ajax_referer( 'weelloow_form_view' );

		if ( 'ajax' === (string) ( self::v()['form_views'] ?? 'ajax' ) && self::counts() ) {
			self::bump();
		}

		wp_send_json_success( array( 'views' => self::views() ) );
	}

	/** reCAPTCHA badge CSS / placement. @param array<string,mixed> $v Forms values. */
	public static function css( array $v ): string {
		$badge = (string) ( $v['rc_badge'] ?? 'inline' );
		$css   = '';

		if ( 'hide' === $badge ) {
			$css .= '.grecaptcha-badge{visibility:hidden!important}';
		} elseif ( 'bottomleft' === $badge ) {
			$css .= '.grecaptcha-badge{left:4px!important;right:auto!important;width:70px!important;overflow:hidden!important;-webkit-transition:width .3s!important;transition:width .3s!important}.grecaptcha-badge:hover{width:256px!important}';
		} elseif ( 'inline' === $badge ) {
			$css .= '.weelloow-rc-badge .grecaptcha-badge{position:static!important;box-shadow:0 0 4px rgba(0,0,0,.2)!important;margin:8px 0}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Forms values. @return array<string,mixed> */
	public static function js( array $v ): array {
		$out = array( 'badge' => (string) ( $v['rc_badge'] ?? 'inline' ) );

		if ( isset( $v['date_l10n'] ) && '1' === (string) $v['date_l10n'] ) {
			$out['dateLang'] = str_replace( '_', '-', (string) get_locale() );
		}

		return $out;
	}

	/** @param array<string,mixed> $v Forms values. */
	public static function boot( array $v ): void {
		add_action( 'wp_ajax_weelloow_form_view', array( self::class, 'ajax_view' ) );
		add_action( 'wp_ajax_nopriv_weelloow_form_view', array( self::class, 'ajax_view' ) );
		add_action( 'wp_ajax_weelloow_reset_cache', array( self::class, 'ajax_reset' ) );
		add_action( 'admin_post_nopriv_weelloow_mc_subscribe', array( self::class, 'mc_subscribe' ) );
		add_action( 'admin_post_weelloow_mc_subscribe', array( self::class, 'mc_subscribe' ) );

		if ( isset( $v['rc_login'] ) && '1' === (string) $v['rc_login'] && 'recaptcha' === Captcha::provider() ) {
			foreach ( array( 'login_form', 'lostpassword_form', 'register_form' ) as $hook ) {
				add_action(
					$hook,
					static function (): void {
						echo Captcha::widget(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
					}
				);
			}

			add_filter(
				'authenticate',
				static function ( $user, $username = '' ) {
					if ( '' === (string) $username || ! isset( $_POST['log'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
						return $user;
					}

					return Captcha::passes() ? $user : new \WP_Error( 'weelloow_captcha', __( '<strong>Error:</strong> The captcha check failed.', 'wee-core' ) );
				},
				30,
				2
			);
			add_action(
				'lostpassword_post',
				static function ( $errors ) {
					if ( $errors instanceof \WP_Error && ! Captcha::passes() ) {
						$errors->add( 'weelloow_captcha', __( '<strong>Error:</strong> The captcha check failed.', 'wee-core' ) );
					}
				}
			);
			add_filter(
				'registration_errors',
				static function ( $errors ) {
					if ( $errors instanceof \WP_Error && ! Captcha::passes() ) {
						$errors->add( 'weelloow_captcha', __( '<strong>Error:</strong> The captcha check failed.', 'wee-core' ) );
					}

					return $errors;
				}
			);
		}

		if ( isset( $v['rc_comments'] ) && '1' === (string) $v['rc_comments'] && 'recaptcha' === Captcha::provider() ) {
			Captcha::protect_comments();
		}
	}

	/* ------------------------------------------------------------ HubSpot */

	/**
	 * Add or update the sender as a HubSpot contact (API key / private app token mode).
	 *
	 * @param array<string,string> $in Sent form values.
	 */
	public static function hubspot( array $in ): bool {
		$v   = self::v();
		$key = trim( (string) ( $v['hs_key'] ?? '' ) );

		if ( 'key' !== (string) ( $v['hs_api'] ?? 'off' ) || '' === $key || ! is_email( $in['email'] ?? '' ) ) {
			return false;
		}

		$known = self::hubspot_props( $key );
		$name  = preg_split( '/\s+/', trim( (string) ( $in['name'] ?? '' ) ), 2 );
		$props = array(
			'email'     => (string) $in['email'],
			'firstname' => isset( $name[0] ) ? $name[0] : '',
			'lastname'  => isset( $name[1] ) ? $name[1] : '',
			'phone'     => (string) ( $in['phone'] ?? '' ),
			'message'   => (string) ( $in['message'] ?? '' ),
		);
		$props = array_filter(
			$props,
			static function ( $val, $prop ) use ( $known ) {
				return '' !== $val && ( array() === $known || in_array( $prop, $known, true ) );
			},
			ARRAY_FILTER_USE_BOTH
		);
		$args  = array(
			'timeout' => 10,
			'headers' => array(
				'Authorization' => 'Bearer ' . $key,
				'Content-Type'  => 'application/json',
			),
			'body'    => (string) wp_json_encode( array( 'properties' => $props ) ),
		);
		$resp  = wp_remote_post( 'https://api.hubapi.com/crm/v3/objects/contacts', $args );
		$code  = is_wp_error( $resp ) ? 0 : (int) wp_remote_retrieve_response_code( $resp );

		if ( 409 === $code ) {
			$args['method'] = 'PATCH';
			$resp           = wp_remote_request( 'https://api.hubapi.com/crm/v3/objects/contacts/' . rawurlencode( (string) $in['email'] ) . '?idProperty=email', $args );
			$code           = is_wp_error( $resp ) ? 0 : (int) wp_remote_retrieve_response_code( $resp );
		}

		return $code >= 200 && $code < 300;
	}

	/** @return array<int,string> Contact property names (cached for a day). */
	public static function hubspot_props( string $key ): array {
		$cached = get_transient( 'weelloow_hubspot_props' );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$resp  = wp_remote_get( 'https://api.hubapi.com/crm/v3/properties/contacts', array( 'timeout' => 10, 'headers' => array( 'Authorization' => 'Bearer ' . $key ) ) );
		$body  = is_wp_error( $resp ) ? null : json_decode( (string) wp_remote_retrieve_body( $resp ), true );
		$names = array();

		foreach ( is_array( $body ) && isset( $body['results'] ) && is_array( $body['results'] ) ? $body['results'] : array() as $p ) {
			if ( isset( $p['name'] ) ) {
				$names[] = (string) $p['name'];
			}
		}

		set_transient( 'weelloow_hubspot_props', $names, DAY_IN_SECONDS );

		return $names;
	}

	/* ------------------------------------------------------------ Mailchimp */

	/** Data center from an API key ("abc123-us21" -> "us21"). */
	public static function mc_dc( string $key ): string {
		$p = explode( '-', trim( $key ) );

		return 2 === count( $p ) ? (string) preg_replace( '/[^a-z0-9]/', '', strtolower( $p[1] ) ) : '';
	}

	/** True when the [weelloow_mailchimp] form should post through the API. */
	public static function mc_api_ready(): bool {
		$v = self::v();

		return 'key' === (string) ( $v['mailchimp_api'] ?? 'off' ) && '' !== self::mc_dc( (string) ( $v['mc_key'] ?? '' ) ) && '' !== trim( (string) ( $v['mc_list'] ?? '' ) );
	}

	public static function mc_subscribe(): void {
		check_admin_referer( 'weelloow_mc' );

		$v     = self::v();
		$email = isset( $_POST['EMAIL'] ) ? sanitize_email( wp_unslash( (string) $_POST['EMAIL'] ) ) : '';
		$back  = isset( $_POST['weelloow_back'] ) ? esc_url_raw( wp_unslash( (string) $_POST['weelloow_back'] ) ) : '';
		$back  = wp_validate_redirect( $back, home_url( '/' ) );
		$state = 'invalid';

		if ( is_email( $email ) && self::mc_api_ready() ) {
			$key  = trim( (string) $v['mc_key'] );
			$list = preg_replace( '/[^a-z0-9]/i', '', (string) $v['mc_list'] );
			$hash = md5( strtolower( $email ) );
			$resp = wp_remote_request(
				'https://' . self::mc_dc( $key ) . '.api.mailchimp.com/3.0/lists/' . $list . '/members/' . $hash,
				array(
					'method'  => 'PUT',
					'timeout' => 10,
					'headers' => array(
						'Authorization' => 'Basic ' . base64_encode( 'weelloow:' . $key ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- HTTP basic auth.
						'Content-Type'  => 'application/json',
					),
					'body'    => (string) wp_json_encode(
						array(
							'email_address' => $email,
							'status_if_new' => 'pending',
						)
					),
				)
			);
			$code  = is_wp_error( $resp ) ? 0 : (int) wp_remote_retrieve_response_code( $resp );
			$state = $code >= 200 && $code < 300 ? 'subscribed' : 'error';
		}

		wp_safe_redirect( add_query_arg( 'weelloow_mc', $state, $back ) );

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}

	/** @param array<string,mixed> $v Forms values. */
	public static function mc_form( array $v ): string {
		$state = isset( $_GET['weelloow_mc'] ) ? sanitize_key( wp_unslash( (string) $_GET['weelloow_mc'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$note  = '';

		if ( 'subscribed' === $state ) {
			$note = '<p class="weelloow-mailchimp__note" role="status">' . esc_html__( 'Thank you. Please check your inbox to confirm.', 'wee-core' ) . '</p>';
		} elseif ( '' !== $state ) {
			$note = '<p class="weelloow-mailchimp__note weelloow-mailchimp__note--error" role="alert">' . esc_html__( 'Sorry, that did not work. Please check the address and try again.', 'wee-core' ) . '</p>';
		}

		return '<form class="weelloow-mailchimp" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post">' . $note
			. ( '' !== (string) ( $v['mc_title'] ?? '' ) ? '<h3>' . esc_html( (string) $v['mc_title'] ) . '</h3>' : '' )
			. '<input type="hidden" name="action" value="weelloow_mc_subscribe">' . wp_nonce_field( 'weelloow_mc', '_wpnonce', true, false )
			. '<input type="hidden" name="weelloow_back" value="' . esc_url( get_permalink() ? (string) get_permalink() : home_url( '/' ) ) . '">'
			. '<input type="email" name="EMAIL" required placeholder="' . esc_attr( (string) ( $v['mc_placeholder'] ?? '' ) ) . '" aria-label="' . esc_attr__( 'Email address', 'wee-core' ) . '">'
			. '<button type="submit" class="wp-element-button">' . esc_html( (string) ( $v['mc_button'] ?? __( 'Subscribe', 'wee-core' ) ) ) . '</button></form>';
	}

	/** Reset HubSpot / Mailchimp cached data. */
	public static function ajax_reset(): void {
		check_ajax_referer( 'weelloow_reset_cache' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		$which = isset( $_POST['which'] ) ? sanitize_key( wp_unslash( (string) $_POST['which'] ) ) : '';

		if ( 'hubspot' === $which ) {
			delete_transient( 'weelloow_hubspot_props' );
		} elseif ( 'mailchimp' === $which ) {
			delete_transient( 'weelloow_mailchimp_lists' );
		} elseif ( 'caches' === $which ) {
			Perf::reset();
		} elseif ( 'instagram' === $which ) {
			delete_transient( 'weelloow_ig_media' );
			delete_option( 'weelloow_ig_token' );
		} elseif ( 'stripe_test' === $which || 'stripe_live' === $which ) {
			$ok = ElementsF::stripe_test( (string) \WeeCore\Options\Store::get( 'builder', 'stripe_test' === $which ? 'stripe_button_test_secret_key' : 'stripe_button_live_secret_key' ) );

			if ( true !== $ok ) {
				wp_send_json_error( $ok );
			}
		}

		wp_send_json_success();
	}

	/** Note row with a reset button (admin). */
	public static function reset_note( string $which, string $title, string $text, string $button ): string {
		return '<strong>' . esc_html( $title ) . '</strong> ' . esc_html( $text ) . ' <button type="button" class="button button-secondary" data-weeo-reset="' . esc_attr( $which ) . '" data-nonce="' . esc_attr( function_exists( 'wp_create_nonce' ) ? wp_create_nonce( 'weelloow_reset_cache' ) : '' ) . '">' . esc_html( $button ) . '</button>';
	}
}
