<?php
/**
 * Avada parity, phase C: runtime helpers for components and extras.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Components {

	/** Keep the "read more" symbol short and free of markup. */
	public static function clean_more( string $more ): string {
		return mb_substr( wp_strip_all_tags( $more ), 0, 12 );
	}

	/**
	 * Excerpt length (in words or characters) and the symbol after it.
	 *
	 * @param string $more Symbol after the excerpt. Empty keeps the default.
	 * @param int    $len  Length. Zero keeps the default.
	 * @param string $base words or chars.
	 */
	public static function excerpt( string $more, int $len, string $base ): void {
		$more = self::clean_more( $more );

		if ( '' !== $more ) {
			add_filter(
				'excerpt_more',
				static function () use ( $more ) {
					return ' ' . $more;
				},
				20
			);
		}

		if ( $len < 1 ) {
			return;
		}

		if ( 'chars' === $base ) {
			add_filter(
				'wp_trim_words',
				static function ( $text, $num_words, $more_text, $original ) use ( $len, $more ) {
					$plain = trim( (string) wp_strip_all_tags( (string) $original ) );

					if ( mb_strlen( $plain ) <= $len ) {
						return $plain;
					}

					return rtrim( mb_substr( $plain, 0, $len ) ) . ( '' !== $more ? ' ' . $more : '…' );
				},
				20,
				4
			);

			return;
		}

		add_filter(
			'excerpt_length',
			static function () use ( $len ) {
				return $len;
			},
			15
		);
	}

	/** Comments can be switched on for pages. */
	public static function page_comments(): void {
		add_filter(
			'comments_open',
			static function ( $open, $post_id ) {
				return $open || 'page' === get_post_type( (int) $post_id ) ? true : $open;
			},
			10,
			2
		);
	}

	/** Hide the admin bar for everyone who cannot edit other people's posts. */
	public static function admin_bar_staff_only(): void {
		add_filter(
			'show_admin_bar',
			static function ( $show ) {
				return current_user_can( 'edit_others_posts' ) ? $show : false;
			}
		);
	}
}
