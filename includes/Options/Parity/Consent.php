<?php
/**
 * Avada parity, phase D: hold back third-party embeds until the visitor agrees.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Consent {

	/** @var string[] Hosts whose iframes wait for consent. */
	public const HOSTS = array( 'youtube.com', 'youtube-nocookie.com', 'youtu.be', 'vimeo.com', 'google.com/maps', 'maps.google.', 'facebook.com', 'instagram.com', 'tiktok.com', 'spotify.com', 'soundcloud.com', 'twitter.com', 'platform.twitter', 'x.com' );

	/** Categories a gate can wait for. */
	public const CATS = array( 'analytics', 'marketing', 'functional' );

	public static function is_embed_url( string $src ): bool {
		$lower = strtolower( $src );

		if ( 0 === strpos( $lower, '//' ) ) {
			$lower = 'https:' . $lower;
		}

		$host = (string) wp_parse_url( $lower, PHP_URL_HOST );
		$path = (string) wp_parse_url( $lower, PHP_URL_PATH );

		if ( '' === $host ) {
			return false;
		}

		foreach ( self::HOSTS as $h ) {
			if ( false !== strpos( $h, '/' ) ) {
				list( $hh, $pp ) = explode( '/', $h, 2 );

				if ( ( $host === $hh || substr( $host, -strlen( '.' . $hh ) ) === '.' . $hh ) && 0 === strpos( ltrim( $path, '/' ), $pp ) ) {
					return true;
				}

				continue;
			}

			if ( '.' === substr( $h, -1 ) ) {
				if ( 0 === strpos( $host, $h ) ) {
					return true;
				}

				continue;
			}

			if ( $host === $h || substr( $host, -strlen( '.' . $h ) ) === '.' . $h ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Wrap each matching iframe in a placeholder. The iframe stays inert inside a template until it is loaded.
	 *
	 * @param string $html   Post content.
	 * @param string $text   Placeholder message.
	 * @param string $button Button label.
	 * @param string $cat    Category that unlocks it.
	 */
	public static function gate( string $html, string $text, string $button, string $cat ): string {
		if ( '' === $html || false === stripos( $html, '<iframe' ) ) {
			return $html;
		}

		$cat   = in_array( $cat, self::CATS, true ) ? $cat : 'marketing';
		$parts = preg_split( '#(<div class="weelloow-embed-gate".*?</template></div>)#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			return $html;
		}

		foreach ( $parts as $i => $part ) {
			if ( 1 === $i % 2 ) {
				continue;
			}

			$parts[ $i ] = (string) preg_replace_callback(
				'#<iframe\b[^>]*\bsrc=(["\'])(.*?)\1[^>]*>.*?</iframe>#is',
				static function ( array $m ) use ( $text, $button, $cat ): string {
					if ( ! self::is_embed_url( html_entity_decode( $m[2] ) ) ) {
						return $m[0];
					}

					return '<div class="weelloow-embed-gate" data-cat="' . esc_attr( $cat ) . '"><p>' . esc_html( $text ) . '</p><button type="button" class="weelloow-embed-gate__btn">' . esc_html( $button ) . '</button><template>' . $m[0] . '</template></div>';
				},
				$part
			);
		}

		return implode( '', $parts );
	}

	/** Run the gate over post content on the public site. */
	public static function gate_content( string $text, string $button, string $cat ): void {
		add_filter(
			'the_content',
			static function ( $content ) use ( $text, $button, $cat ) {
				if ( ! is_string( $content ) || is_admin() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
					return $content;
				}

				return self::gate( $content, $text, $button, $cat );
			},
			25
		);
	}
}
