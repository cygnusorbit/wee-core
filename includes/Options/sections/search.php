<?php
/**
 * Options section: Search.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Search', 'wee-core' ),
	'icon'   => 'dashicons-search',
	'order'  => 135,
	'fields' => array(
		'per_page'    => F::number( __( 'Results per page', 'wee-core' ), 0, array( 'min' => 0, 'max' => 100, 'step' => 1, 'desc' => __( '0 uses the number from Settings > Reading.', 'wee-core' ) ) ),
		'exclude_ids' => F::text( __( 'Hide these post IDs from results', 'wee-core' ), '', array( 'desc' => __( 'Comma separated, for example 12, 48.', 'wee-core' ) ) ),
		'placeholder' => F::text( __( 'Search box placeholder', 'wee-core' ), '', array( 'desc' => __( 'Empty keeps the theme text.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		add_action(
			'pre_get_posts',
			static function ( $query ) use ( $v ): void {
				if ( ! $query instanceof WP_Query || is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
					return;
				}

				// Post types: Parity\SearchX (patch 281).

				if ( (int) $v['per_page'] > 0 ) {
					$query->set( 'posts_per_page', (int) $v['per_page'] );
				}

				$ids = array_filter( array_map( 'absint', explode( ',', $v['exclude_ids'] ) ) );

				if ( array() !== $ids ) {
					$query->set( 'post__not_in', array_values( $ids ) );
				}
			}
		);

		if ( '' !== $v['placeholder'] ) {
			add_filter(
				'render_block_core/search',
				static function ( $html ) use ( $v ) {
					if ( ! is_string( $html ) ) {
						return $html;
					}

					$new = 'placeholder="' . esc_attr( $v['placeholder'] ) . '"';

					return (string) preg_replace_callback(
						'#placeholder="[^"]*"#',
						static function () use ( $new ): string {
							return $new;
						},
						$html
					);
				}
			);
		}
	},
);
