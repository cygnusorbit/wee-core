<?php
/**
 * Run-time helpers for the content options (dates, search, pagination, view counts).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Content {

	/** Keep only characters a PHP date format can use. */
	public static function clean_date_format( string $format ): string {
		return substr( (string) preg_replace( '/[^A-Za-z0-9 ,.\-\/:\\\\]/', '', $format ), 0, 40 );
	}

	/** Show dates on the public site in another format. */
	public static function date_format( string $format ): void {
		$format = self::clean_date_format( $format );

		if ( '' === $format ) {
			return;
		}

		add_filter(
			'option_date_format',
			static function ( $value ) use ( $format ) {
				return is_admin() ? $value : $format;
			}
		);
	}

	/** Search WooCommerce product SKUs as well as titles and content. */
	public static function sku_search(): void {
		add_filter(
			'posts_search',
			static function ( $search, $query ) {
				global $wpdb;

				if ( ! is_string( $search ) || '' === $search || ! $query instanceof \WP_Query || ! $query->is_search() || ! $query->is_main_query() || is_admin() ) {
					return $search;
				}

				$term = (string) $query->get( 's' );

				if ( '' === $term ) {
					return $search;
				}

				$like = '%' . $wpdb->esc_like( $term ) . '%';
				$sku  = $wpdb->prepare( " OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} weelloow_sku WHERE weelloow_sku.post_id = {$wpdb->posts}.ID AND weelloow_sku.meta_key = '_sku' AND weelloow_sku.meta_value LIKE %s)", $like ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$pw   = '';

				if ( 0 !== strpos( $search, ' AND ' ) ) {
					return $search;
				}

				// The password check at the end must stay outside the new OR.
				if ( 1 === preg_match( '/ AND \(\w+\.post_password = \'\'\)\s*$/', $search, $m ) ) {
					$pw     = $m[0];
					$search = substr( $search, 0, -strlen( $m[0] ) );
				}

				return ' AND ( ' . substr( $search, 5 ) . $sku . ' )' . $pw;
			},
			10,
			2
		);
	}

	/** Number of page links shown either side of the current page. */
	public static function page_range( int $range ): void {
		if ( $range < 1 ) {
			return;
		}

		add_filter(
			'render_block_data',
			static function ( $block ) use ( $range ) {
				if ( is_array( $block ) && 'core/query-pagination-numbers' === ( $block['blockName'] ?? '' ) ) {
					$block['attrs']['midSize'] = $range;
				}

				return $block;
			}
		);
	}

	/** Excerpt length on the search results page. */
	public static function search_excerpt( int $words ): void {
		if ( $words < 1 ) {
			return;
		}

		add_filter(
			'excerpt_length',
			static function ( $len ) use ( $words ) {
				return is_search() ? $words : $len;
			},
			20
		);
	}

	/** Show a steady made-up number between two limits instead of the real view count. */
	public static function fuzzy_views( int $min, int $max ): void {
		$max = max( $min, $max );

		add_filter(
			'weelloow_view_count',
			static function ( $count, $post_id ) use ( $min, $max ) {
				return $min + ( absint( crc32( 'weelloow-views-' . (int) $post_id ) ) % ( $max - $min + 1 ) );
			},
			10,
			2
		);
	}
}
