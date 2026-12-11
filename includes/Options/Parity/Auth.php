<?php
/**
 * Avada parity (patch 287): Custom Auth Pages and Maintenance Mode helpers.
 *
 * Custom login / registration / lost password / reset password pages, what happens on
 * wp-login.php (auth pages, homepage, 404 or a custom page), a bypass query var that keeps the
 * standard screens open for 5 minutes, and the [weelloow_auth_form] shortcode the pages use.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Auth {

	/** Page choices: 0 = WP Default. @return array<string,string> */
	public static function pages( string $zero = '' ): array {
		$out = array( '0' => '' !== $zero ? $zero : __( 'WP Default', 'wee-core' ) );

		if ( function_exists( 'get_pages' ) && did_action( 'init' ) ) {
			foreach ( get_pages( array( 'post_status' => 'publish', 'number' => 300 ) ) as $p ) {
				$out[ (string) $p->ID ] = '' !== $p->post_title ? $p->post_title : '#' . $p->ID;
			}
		}

		return $out;
	}

	/** @return array<string,mixed> */
	private static function v(): array {
		$all = Store::values();

		return isset( $all['authpages'] ) ? $all['authpages'] : array();
	}

	private static function url( array $v, string $k ): string {
		$id = isset( $v[ $k ] ) ? (int) $v[ $k ] : 0;

		return $id > 0 && 'publish' === get_post_status( $id ) ? (string) get_permalink( $id ) : '';
	}

	/** True while the standard screens are allowed (bypass var used in the last 5 minutes). */
	private static function bypassed( array $v ): bool {
		$param = sanitize_key( (string) ( $v['bypass'] ?? '' ) );

		if ( '' === $param ) {
			return false;
		}

		if ( isset( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			if ( ! headers_sent() ) {
				setcookie( 'weelloow_auth_bypass', '1', time() + 5 * MINUTE_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			}

			return true;
		}

		return isset( $_COOKIE['weelloow_auth_bypass'] );
	}

	/** @param array<string,mixed> $v Auth values. */
	public static function boot( array $v ): void {
		$pages = array(
			'login'    => self::url( $v, 'login_id' ),
			'register' => self::url( $v, 'register_id' ),
			'lost'     => self::url( $v, 'lost_id' ),
			'reset'    => self::url( $v, 'reset_id' ),
		);

		add_shortcode( 'weelloow_auth_form', array( self::class, 'form' ) );

		if ( '' !== $pages['login'] ) {
			add_filter(
				'login_url',
				static function ( $url, $redirect ) use ( $pages ) {
					return $redirect ? add_query_arg( 'redirect_to', rawurlencode( (string) $redirect ), $pages['login'] ) : $pages['login'];
				},
				20,
				2
			);
		}

		if ( '' !== $pages['register'] ) {
			add_filter(
				'register_url',
				static function () use ( $pages ) {
					return $pages['register'];
				},
				20
			);
		}

		if ( '' !== $pages['lost'] ) {
			add_filter(
				'lostpassword_url',
				static function () use ( $pages ) {
					return $pages['lost'];
				},
				20
			);
		}

		add_action(
			'login_init',
			static function () use ( $v, $pages ): void {
				$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
				$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification

				if ( 'GET' !== $method || self::bypassed( $v ) || in_array( $action, array( 'logout', 'postpass', 'confirmaction', 'confirm_admin_email', 'checkemail' ), true ) || is_user_logged_in() ) {
					return;
				}

				$mode = (string) ( $v['redirect_mode'] ?? 'auth_pages' );
				$to   = '';

				if ( 'homepage' === $mode ) {
					$to = home_url( '/' );
				} elseif ( 'custom_page' === $mode ) {
					$to = self::url( $v, 'redirect_page' );
				} elseif ( '404' === $mode ) {
					global $wp_query;
					status_header( 404 );
					nocache_headers();
					$wp_query->set_404();
					$tpl = get_404_template();

					if ( '' !== $tpl && ! defined( 'WEE_CORE_TESTING' ) ) {
						include $tpl;
						exit;
					}

					wp_die( esc_html__( 'Page not found.', 'wee-core' ), '', array( 'response' => 404 ) );
				} else {
					$map = array(
						'login'        => 'login',
						'register'     => 'register',
						'lostpassword' => 'lost',
						'retrievepassword' => 'lost',
						'rp'           => 'reset',
						'resetpass'    => 'reset',
					);
					$key = isset( $map[ $action ] ) ? $map[ $action ] : 'login';
					$to  = $pages[ $key ];

					if ( 'login' === $key && '' !== $to ) {
						foreach ( array( 'checkemail', 'password', 'loggedout', 'redirect_to' ) as $arg ) {
							if ( isset( $_GET[ $arg ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
								$to = add_query_arg( $arg, rawurlencode( sanitize_text_field( wp_unslash( $_GET[ $arg ] ) ) ), $to ); // phpcs:ignore WordPress.Security.NonceVerification
							}
						}
					}

					if ( 'reset' === $key && '' !== $to ) {
						$to = add_query_arg(
							array(
								'key'   => isset( $_GET['key'] ) ? rawurlencode( sanitize_text_field( wp_unslash( $_GET['key'] ) ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
								'login' => isset( $_GET['login'] ) ? rawurlencode( sanitize_user( wp_unslash( $_GET['login'] ) ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
							),
							$to
						);
					}
				}

				if ( '' !== $to ) {
					wp_safe_redirect( $to );

					if ( ! defined( 'WEE_CORE_TESTING' ) ) {
						exit;
					}
				}
			},
			1
		);
	}

	/**
	 * Forms for custom auth pages: [weelloow_auth_form type="login|register|lostpassword|resetpass"].
	 *
	 * @param mixed $atts Attributes.
	 */
	public static function form( $atts ): string {
		$atts = shortcode_atts( array( 'type' => 'login' ), is_array( $atts ) ? $atts : array() );
		$type = sanitize_key( (string) $atts['type'] );
		$v    = self::v();
		$by   = sanitize_key( (string) ( $v['bypass'] ?? '' ) );
		$post = site_url( 'wp-login.php', 'login_post' );

		if ( is_user_logged_in() && 'resetpass' !== $type ) {
			return '<p class="weelloow-auth__done">' . esc_html__( 'You are signed in.', 'wee-core' ) . ' <a href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">' . esc_html__( 'Sign out', 'wee-core' ) . '</a></p>';
		}

		if ( 'register' === $type ) {
			if ( ! get_option( 'users_can_register' ) ) {
				return '<p>' . esc_html__( 'User registration is currently not allowed.', 'wee-core' ) . '</p>';
			}

			return '<form class="weelloow-auth weelloow-auth--register" method="post" action="' . esc_url( add_query_arg( 'action', 'register', $post ) ) . '"><p><label>' . esc_html__( 'Username', 'wee-core' ) . '<input type="text" name="user_login" autocomplete="username" required></label></p><p><label>' . esc_html__( 'Email', 'wee-core' ) . '<input type="email" name="user_email" autocomplete="email" required></label></p><p><button type="submit" class="wp-element-button">' . esc_html__( 'Register', 'wee-core' ) . '</button></p></form>';
		}

		if ( 'lostpassword' === $type ) {
			return '<form class="weelloow-auth weelloow-auth--lost" method="post" action="' . esc_url( add_query_arg( 'action', 'lostpassword', $post ) ) . '"><p><label>' . esc_html__( 'Username or Email Address', 'wee-core' ) . '<input type="text" name="user_login" autocomplete="username" required></label></p><p><button type="submit" class="wp-element-button">' . esc_html__( 'Get New Password', 'wee-core' ) . '</button></p></form>';
		}

		if ( 'resetpass' === $type ) {
			$key   = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			$login = isset( $_GET['login'] ) ? sanitize_user( wp_unslash( $_GET['login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

			if ( '' === $key || '' === $login || ! check_password_reset_key( $key, $login ) instanceof \WP_User ) {
				return '<p class="weelloow-auth__error">' . esc_html__( 'Your password reset link appears to be invalid. Please request a new link.', 'wee-core' ) . '</p>';
			}

			if ( ! headers_sent() ) {
				setcookie( 'wp-resetpass-' . COOKIEHASH, $login . ':' . $key, 0, '/' . ltrim( (string) wp_parse_url( site_url( 'wp-login.php' ), PHP_URL_PATH ), '/' ), COOKIE_DOMAIN, is_ssl(), true );
			}

			return '<form class="weelloow-auth weelloow-auth--reset" method="post" action="' . esc_url( add_query_arg( array( 'action' => 'resetpass', $by => '' !== $by ? '1' : null ), $post ) ) . '"><input type="hidden" name="rp_key" value="' . esc_attr( $key ) . '"><p><label>' . esc_html__( 'New password', 'wee-core' ) . '<input type="password" name="pass1" autocomplete="new-password" required></label></p><input type="hidden" name="pass2" value=""><p><button type="submit" class="wp-element-button">' . esc_html__( 'Save Password', 'wee-core' ) . '</button></p></form><script>(function(f){if(!f){return;}f.addEventListener("submit",function(){f.pass2.value=f.pass1.value;});})(document.currentScript.previousElementSibling);</script>';
		}

		$note = '';

		if ( isset( $_GET['checkemail'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$note = __( 'Check your email for the confirmation link, then come back to sign in.', 'wee-core' );
		} elseif ( isset( $_GET['password'] ) && 'changed' === $_GET['password'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$note = __( 'Your password has been reset. You can sign in now.', 'wee-core' );
		}

		return ( '' !== $note ? '<p class="weelloow-auth__note" role="status">' . esc_html( $note ) . '</p>' : '' ) . (string) wp_login_form(
			array(
				'echo'     => false,
				'redirect' => isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : home_url( '/' ), // phpcs:ignore WordPress.Security.NonceVerification
			)
		);
	}
}
