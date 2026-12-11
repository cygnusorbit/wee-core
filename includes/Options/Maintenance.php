<?php
/**
 * Maintenance mode: visitors get a 503 page, signed-in administrators and
 * allowed IP addresses see the site as usual.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Maintenance {

	/**
	 * Is the page being asked for on the open list?
	 *
	 * @param array<string,string> $v    Maintenance section values.
	 * @param string               $path Request path. Empty reads the current request.
	 */
	public static function excluded( array $v, string $path = '' ): bool {
		if ( empty( $v['exclude'] ) ) {
			return false;
		}

		if ( '' === $path ) {
			$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
		}

		foreach ( preg_split( '/\R/', (string) $v['exclude'] ) as $line ) {
			$line = trim( $line );
			$line = 0 === strpos( $line, 'http' ) ? (string) wp_parse_url( $line, PHP_URL_PATH ) : $line;
			$line = '/' . ltrim( $line, '/' );

			if ( '/' !== $line && 0 === strpos( $path, $line ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @param array<string,string> $v  Maintenance section values.
	 * @param string               $ip Visitor IP address.
	 */
	public static function blocks( array $v, string $ip ): bool {
		if ( '1' !== $v['enabled'] || is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return false;
		}

		// Avada: administrators always have access.
		if ( current_user_can( 'manage_options' ) ) {
			return false;
		}

		$user = wp_get_current_user();

		if ( $user instanceof \WP_User && array() !== array_intersect( (array) $user->roles, array_filter( explode( ',', (string) ( $v['roles'] ?? '' ) ) ) ) ) {
			return false;
		}

		if ( self::excluded( $v ) ) {
			return false;
		}

		foreach ( explode( ',', $v['allow_ips'] ) as $allowed ) {
			$allowed = trim( $allowed );

			if ( '' !== $allowed && false !== filter_var( $allowed, FILTER_VALIDATE_IP ) && $allowed === $ip ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * @param array<string,string> $v Maintenance section values.
	 */
	public static function html( array $v ): string {
		$title = esc_html( '' !== trim( (string) $v['title'] ) ? (string) $v['title'] : ( 'coming_soon' === ( $v['mode'] ?? '' ) ? __( 'Coming Soon', 'wee-core' ) : __( 'Maintenance', 'wee-core' ) ) . ' - ' . get_bloginfo( 'name' ) );
		$tpl   = isset( $v['template'] ) ? (int) $v['template'] : 0;

		if ( $tpl > 0 && 'publish' === get_post_status( $tpl ) && ! defined( 'WEE_CORE_TESTING_NO_TEMPLATE' ) ) {
			$robots = 'index' === ( $v['robots'] ?? 'noindex' ) ? 'index,follow' : 'noindex,nofollow';
			add_filter( 'wp_robots', static function () use ( $robots ) { return array_fill_keys( explode( ',', $robots ), true ); }, 99 );
			add_filter( 'pre_get_document_title', static function () use ( $title ) { return wp_specialchars_decode( $title ); }, 99 );
			ob_start();
			echo '<!DOCTYPE html><html ' . get_language_attributes() . '><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			wp_head();
			echo '</head><body class="' . esc_attr( implode( ' ', get_body_class( 'weelloow-maintenance' ) ) ) . '"><div class="wp-site-blocks"><main class="wp-block-group">' . apply_filters( 'the_content', (string) get_post_field( 'post_content', $tpl ) ) . '</main></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			wp_footer();
			echo '</body></html>';

			return (string) ob_get_clean();
		}

		return '<!DOCTYPE html><html lang="' . esc_attr( get_bloginfo( 'language' ) ) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="' . ( 'index' === ( $v['robots'] ?? 'noindex' ) ? 'index,follow' : 'noindex,nofollow' ) . '"><title>' . $title . '</title>'
			. '<style>html,body{margin:0;height:100%}body{display:flex;align-items:center;justify-content:center;background:' . $v['bg'] . ';color:' . $v['text'] . ';font:16px/1.6 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:24px;box-sizing:border-box}main{max-width:560px}h1{margin:0 0 .5em;font-size:2rem}a{color:inherit}</style></head>'
			. '<body><main><h1>' . $title . '</h1>' . wp_kses_post( wpautop( $v['message'] ) ) . '</main></body></html>';
	}

	/**
	 * @param array<string,string> $v Maintenance section values.
	 */
	public static function serve( array $v ): void {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		if ( ! self::blocks( $v, $ip ) ) {
			return;
		}

		$to = isset( $v['redirect_to'] ) ? esc_url_raw( (string) $v['redirect_to'] ) : '';

		if ( '' !== $to && 0 === strpos( $to, 'http' ) && untrailingslashit( (string) wp_parse_url( $to, PHP_URL_PATH ) ) !== untrailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ) ) ) {
			wp_redirect( $to, 302 ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- the address is chosen by the site owner.

			if ( ! defined( 'WEE_CORE_TESTING' ) ) {
				exit;
			}

			return;
		}

		status_header( (int) $v['status'] );
		nocache_headers();
		header( 'Content-Type: text/html; charset=utf-8' );

		if ( 503 === (int) $v['status'] ) {
			header( 'Retry-After: ' . (int) $v['retry'] );
		}

		echo self::html( $v ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built and escaped in html().

		if ( ! defined( 'WEE_CORE_TESTING' ) ) {
			exit;
		}
	}
}
