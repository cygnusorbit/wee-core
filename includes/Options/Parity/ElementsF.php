<?php
/**
 * Avada parity: Builder Elements batch 2d (patch 297): Google Map, Instagram, Portfolio and
 * Stripe Button. WeellooW does the server work for the Wee-Builder elements:
 * - Google Map: drawn by Parity\Map with the Contact Template key and look.
 * - Instagram: posts from the Instagram API (long-lived token, refreshed every 30 days), cached.
 * - Stripe Button: a signed form; admin-post creates the Stripe Checkout session.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class ElementsF {

	/** Fields kept out of the public Export URL. */
	public const SECRETS = array( 'stripe_button_test_secret_key', 'stripe_button_live_secret_key', 'instagram_access_token' );

	private const ZERO_DECIMAL = array( 'jpy', 'krw', 'vnd', 'clp', 'pyg', 'xaf', 'xof', 'bif', 'djf', 'gnf', 'kmf', 'mga', 'rwf', 'ugx', 'vuv', 'xpf' );

	private const VARS = array(
		'portfolio_element_load_more_posts_button_bg_color'       => '--wee-pf-more-bg',
		'portfolio_element_load_more_posts_button_text_color'     => '--wee-pf-more-color',
		'portfolio_element_load_more_posts_hover_button_bg_color' => '--wee-pf-more-bg-hover',
		'portfolio_element_load_more_posts_hover_button_text_color' => '--wee-pf-more-color-hover',
	);

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				if ( ! is_array( $d ) ) {
					return $d;
				}

				if ( 'google-map' === $type && in_array( $v['google_map_api_type'] ?? '', array( 'js', 'embed', 'static' ), true ) ) {
					$d['api'] = $v['google_map_api_type'];
				} elseif ( 'portfolio' === $type ) {
					$map = array(
						'portfolio_featured_image_size' => array( 'imageSize', array( 'cropped', 'full' ) ),
						'portfolio_text_layout'         => array( 'textLayout', array( 'no_text', 'boxed', 'unboxed' ) ),
						'portfolio_content_length'      => array( 'content', array( 'full_content', 'excerpt', 'no_text' ) ),
						'portfolio_title_display'       => array( 'titleDisplay', array( 'all', 'title', 'cats', 'none' ) ),
						'portfolio_text_alignment'      => array( 'align', array( 'left', 'center', 'right' ) ),
						'portfolio_pagination_type'     => array( 'pagination', array( 'pagination', 'infinite_scroll', 'load_more_button' ) ),
					);

					foreach ( $map as $opt => $spec ) {
						if ( in_array( $v[ $opt ] ?? '', $spec[1], true ) ) {
							$d[ $spec[0] ] = $v[ $opt ];
						}
					}

					foreach ( array( 'portfolio_columns' => 'columns', 'portfolio_column_spacing' => 'spacing', 'portfolio_items' => 'number', 'portfolio_excerpt_length' => 'excerptLength' ) as $opt => $key ) {
						if ( preg_match( '/^-?\d+$/', trim( (string) ( $v[ $opt ] ?? '' ) ) ) ) {
							$d[ $key ] = (int) $v[ $opt ];
						}
					}

					$d['stripHtml'] = '0' !== ( $v['portfolio_strip_html_excerpt'] ?? '1' );
				}

				return $d;
			},
			13,
			2
		);

		add_filter( 'wee_builder_google_map', array( self::class, 'google_map' ), 10, 2 );
		add_filter(
			'wee_builder_instagram_media',
			static function ( $media, $limit ) use ( $v ) {
				return self::instagram( $v, (int) $limit );
			},
			10,
			2
		);
		add_filter(
			'wee_builder_stripe_button',
			static function ( $html, $args ) use ( $v ) {
				return self::stripe_form( $v, is_array( $args ) ? $args : array() );
			},
			10,
			2
		);
		add_action( 'admin_post_weelloow_stripe_checkout', array( self::class, 'stripe_checkout' ) );
		add_action( 'admin_post_nopriv_weelloow_stripe_checkout', array( self::class, 'stripe_checkout' ) );
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$vars = '';

		foreach ( self::VARS as $opt => $var ) {
			$val   = trim( (string) ( $v[ $opt ] ?? '' ) );
			$vars .= '' !== $val ? $var . ':' . $val . ';' : '';
		}

		$pad = array_map( 'trim', array_pad( explode( '|', (string) ( $v['portfolio_layout_padding'] ?? '' ) ), 4, '' ) );

		if ( '' !== implode( '', $pad ) ) {
			$vars .= '--wee-pf-pad:' . implode( ' ', array_map( static fn( $p ) => '' !== $p ? $p : '0', $pad ) ) . ';';
		}

		return '' !== $vars ? ':root{' . $vars . '}' : '';
	}

	/**
	 * Google Map element markup.
	 *
	 * @param string              $html Empty.
	 * @param array<string,mixed> $a    address, zoom, type, api.
	 */
	public static function google_map( $html, $a ): string {
		$a     = is_array( $a ) ? $a : array();
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", (string) ( $a['address'] ?? '' ) ) ), 'strlen' ) );

		if ( array() === $lines || ! class_exists( Map::class ) ) {
			return '';
		}

		$values = Store::values();
		$v      = isset( $values['contact'] ) && is_array( $values['contact'] ) ? $values['contact'] : array();
		$v      = array_merge(
			$v,
			array(
				'map_api_type'  => (string) ( $a['api'] ?? 'js' ),
				'map_zoom'      => (string) (int) ( $a['zoom'] ?? 14 ),
				'map_type'      => (string) ( $a['type'] ?? 'roadmap' ),
				'map_address'   => $lines[0],
				'map_addresses' => implode( '|', $lines ),
			)
		);

		return Map::html( $v );
	}

	/**
	 * Latest Instagram posts, cached.
	 *
	 * @param array<string,string> $v Section values.
	 * @return array<int,array<string,string>>|null Null when no account is connected.
	 */
	public static function instagram( array $v, int $limit ): ?array {
		$token = self::ig_token( trim( (string) ( $v['instagram_access_token'] ?? '' ) ) );

		if ( '' === $token ) {
			return null;
		}

		$cached = get_transient( 'weelloow_ig_media' );

		if ( is_array( $cached ) ) {
			return array_slice( $cached, 0, max( 1, $limit ) );
		}

		$ttl = array(
			'half_hour' => 1800,
			'hour'      => 3600,
			'six_hours' => 21600,
			'half_day'  => 43200,
			'day'       => 86400,
		);
		$res = wp_remote_get( 'https://graph.instagram.com/me/media?fields=id,caption,media_type,media_url,thumbnail_url,permalink&limit=50&access_token=' . rawurlencode( $token ), array( 'timeout' => 15 ) );
		$out = array();

		if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
			$data = json_decode( wp_remote_retrieve_body( $res ), true );

			foreach ( is_array( $data ) && isset( $data['data'] ) && is_array( $data['data'] ) ? $data['data'] : array() as $m ) {
				$type  = (string) ( $m['media_type'] ?? '' );
				$image = 'VIDEO' === $type ? (string) ( $m['thumbnail_url'] ?? '' ) : (string) ( $m['media_url'] ?? '' );

				if ( '' !== $image && ! empty( $m['permalink'] ) ) {
					$out[] = array(
						'url'     => (string) $m['permalink'],
						'image'   => $image,
						'caption' => (string) ( $m['caption'] ?? '' ),
						'type'    => $type,
					);
				}
			}

			set_transient( 'weelloow_ig_media', $out, $ttl[ $v['instagram_cache_timeout'] ?? 'hour' ] ?? 3600 );
		} else {
			set_transient( 'weelloow_ig_media', array(), 600 ); // Try again in 10 minutes.
		}

		return array_slice( $out, 0, max( 1, $limit ) );
	}

	/** The saved token, or its refreshed copy (long-lived tokens last 60 days; refreshed after 30). */
	private static function ig_token( string $saved ): string {
		if ( '' === $saved ) {
			return '';
		}

		$t = get_option( 'weelloow_ig_token' );
		$t = is_array( $t ) ? $t : array();

		if ( ( $t['src'] ?? '' ) !== md5( $saved ) ) {
			$t = array( 'src' => md5( $saved ), 'token' => $saved, 'time' => time() );
			update_option( 'weelloow_ig_token', $t, false );
		}

		if ( (int) $t['time'] < time() - 30 * DAY_IN_SECONDS ) {
			$res  = wp_remote_get( 'https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token=' . rawurlencode( (string) $t['token'] ), array( 'timeout' => 15 ) );
			$data = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );

			if ( is_array( $data ) && ! empty( $data['access_token'] ) ) {
				$t['token'] = (string) $data['access_token'];
			}

			$t['time'] = time();
			update_option( 'weelloow_ig_token', $t, false );
		}

		return (string) $t['token'];
	}

	/** Secret key for the chosen mode. @param array<string,string> $v Values. */
	private static function stripe_key( array $v ): string {
		return trim( (string) ( 'live' === ( $v['stripe_button_api_mode'] ?? 'test' ) ? ( $v['stripe_button_live_secret_key'] ?? '' ) : ( $v['stripe_button_test_secret_key'] ?? '' ) ) );
	}

	/** @param array<int|string,string> $f Fields. */
	private static function sign( array $f ): string {
		return hash_hmac( 'sha256', implode( '|', $f ), wp_salt( 'auth' ) . '|weelloow-stripe' );
	}

	/**
	 * Signed Checkout form.
	 *
	 * @param array<string,string> $v Values.
	 * @param array<string,mixed>  $a Element settings.
	 */
	public static function stripe_form( array $v, array $a ): string {
		$currency = strtolower( (string) ( $a['currency'] ?? 'usd' ) );
		$amount   = (float) str_replace( ',', '.', (string) ( $a['amount'] ?? '0' ) );
		$minor    = in_array( $currency, self::ZERO_DECIMAL, true ) ? (int) round( $amount ) : (int) round( $amount * 100 );
		$product  = trim( wp_strip_all_tags( (string) ( $a['product'] ?? '' ) ) );

		if ( '' === self::stripe_key( $v ) || $minor <= 0 || '' === $product || ! preg_match( '/^[a-z]{3}$/', $currency ) ) {
			return '';
		}

		$f = array(
			'p' => $product,
			'a' => (string) $minor,
			'c' => $currency,
			'q' => (string) max( 1, min( 100, (int) ( $a['quantity'] ?? 1 ) ) ),
			's' => esc_url_raw( (string) ( $a['success'] ?? '' ) ),
			'x' => esc_url_raw( (string) ( $a['cancel'] ?? '' ) ),
		);

		$html = '<form class="wee-stripe__form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="weelloow_stripe_checkout">';

		foreach ( $f as $k => $val ) {
			$html .= '<input type="hidden" name="' . $k . '" value="' . esc_attr( $val ) . '">';
		}

		return $html . '<input type="hidden" name="sig" value="' . esc_attr( self::sign( $f ) ) . '"><button type="submit" class="wee-button wee-stripe__button">' . esc_html( '' !== trim( (string) ( $a['text'] ?? '' ) ) ? (string) $a['text'] : __( 'Buy now', 'wee-core' ) ) . '</button></form>';
	}

	/** admin-post: create the Checkout session and send the visitor to it. */
	public static function stripe_checkout(): void {
		$f = array();

		foreach ( array( 'p', 'a', 'c', 'q', 's', 'x' ) as $k ) {
			$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- checked by the signature below.
		}

		$sig = isset( $_POST['sig'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['sig'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$v   = Store::values()['builder'] ?? array();
		$key = self::stripe_key( is_array( $v ) ? $v : array() );

		if ( '' === $key || ! hash_equals( self::sign( $f ), $sig ) ) {
			wp_die( esc_html__( 'This payment link is not valid.', 'wee-core' ), '', array( 'response' => 400 ) );
		}

		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$res  = wp_remote_post(
			'https://api.stripe.com/v1/checkout/sessions',
			array(
				'timeout' => 20,
				'headers' => array( 'Authorization' => 'Bearer ' . $key ),
				'body'    => array(
					'mode'                                         => 'payment',
					'success_url'                                  => '' !== $f['s'] ? $f['s'] : $back,
					'cancel_url'                                   => '' !== $f['x'] ? $f['x'] : $back,
					'line_items[0][quantity]'                      => (int) $f['q'],
					'line_items[0][price_data][currency]'          => $f['c'],
					'line_items[0][price_data][unit_amount]'       => (int) $f['a'],
					'line_items[0][price_data][product_data][name]' => $f['p'],
				),
			)
		);
		$data = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );

		if ( is_array( $data ) && ! empty( $data['url'] ) ) {
			wp_redirect( esc_url_raw( (string) $data['url'] ), 303 ); // phpcs:ignore WordPress.Security.SafeRedirect -- Stripe Checkout.
			exit;
		}

		$why = is_array( $data ) && isset( $data['error']['message'] ) ? (string) $data['error']['message'] : ( is_wp_error( $res ) ? $res->get_error_message() : '' );

		wp_die( esc_html( current_user_can( 'manage_options' ) && '' !== $why ? 'Stripe: ' . $why : __( 'The payment page could not be opened. Please try again later.', 'wee-core' ) ), '', array( 'response' => 502 ) );
	}

	/** Admin "Test Connection" for a secret key. @return true|string */
	public static function stripe_test( string $key ) {
		if ( '' === trim( $key ) ) {
			return __( 'No key saved.', 'wee-core' );
		}

		$res = wp_remote_get( 'https://api.stripe.com/v1/balance', array( 'timeout' => 15, 'headers' => array( 'Authorization' => 'Bearer ' . trim( $key ) ) ) );

		if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
			return true;
		}

		$data = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );

		return is_array( $data ) && isset( $data['error']['message'] ) ? (string) $data['error']['message'] : ( is_wp_error( $res ) ? $res->get_error_message() : __( 'Connection failed.', 'wee-core' ) );
	}
}
