<?php
/**
 * Options section: Portfolio (adds a Portfolio post type).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Portfolio', 'wee-core' ),
	'icon'   => 'dashicons-portfolio',
	'order'  => 105,
	'fields' => array(
		'enabled'  => F::toggle( __( 'Enable the Portfolio post type', 'wee-core' ), false ),
		'slug'     => F::text( __( 'URL slug', 'wee-core' ), 'portfolio', array( 'desc' => __( 'Letters, numbers and dashes.', 'wee-core' ), 'depends' => array( 'enabled' => '1' ) ) ),
		'category' => F::toggle( __( 'Portfolio categories', 'wee-core' ), true, array( 'depends' => array( 'enabled' => '1' ) ) ),
		'per_page' => F::number( __( 'Items per page', 'wee-core' ), 12, array( 'min' => 1, 'max' => 100, 'step' => 1, 'depends' => array( 'enabled' => '1' ) ) ),
		'columns'  => F::number( __( 'Columns in the archive', 'wee-core' ), 3, array( 'min' => 1, 'max' => 4, 'step' => 1, 'depends' => array( 'enabled' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		$v['enabled'] = \WeeCore\Options\Store::get( 'advanced', 'enabled' );
		$slug = '1' === $v['enabled'] ? sanitize_title( $v['slug'] ) : '';
		$slug = '1' === $v['enabled'] && '' === $slug ? 'portfolio' : $slug;

		if ( '1' === $v['enabled'] ) {
			register_post_type(
				'weelloow_portfolio',
				array(
					'labels'       => array(
						'name'          => __( 'Portfolio', 'wee-core' ),
						'singular_name' => __( 'Portfolio item', 'wee-core' ),
						'add_new_item'  => __( 'Add new portfolio item', 'wee-core' ),
					),
					'public'       => true,
					'has_archive'  => true,
					'show_in_rest' => true,
					'menu_icon'    => 'dashicons-portfolio',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
					'rewrite'      => array( 'slug' => $slug, 'with_front' => ! isset( $v['with_front'] ) || '1' === $v['with_front'] ),
				)
			);

			if ( '1' === $v['category'] ) {
				register_taxonomy(
					'weelloow_portfolio_cat',
					'weelloow_portfolio',
					array(
						'labels'       => array( 'name' => __( 'Portfolio categories', 'wee-core' ) ),
						'hierarchical' => true,
						'public'       => true,
						'show_in_rest' => true,
						'rewrite'      => array( 'slug' => $slug . '-category' ),
					)
				);
			}

			add_action(
				'pre_get_posts',
				static function ( $query ) use ( $v ): void {
					if ( $query instanceof WP_Query && $query->is_main_query() && ! is_admin() && ( $query->is_post_type_archive( 'weelloow_portfolio' ) || $query->is_tax( 'weelloow_portfolio_cat' ) ) ) {
						if ( 0 !== (int) $v['per_page'] ) {
							$query->set( 'posts_per_page', (int) $v['per_page'] );
						}
					}
				}
			);
		}

		// Rewrite rules change with the slug, so rebuild them once when it changes.
		add_action(
			'init',
			static function () use ( $slug, $v ): void {
				$key = $slug . '|' . $v['category'];

				if ( get_option( 'weelloow_portfolio_rewrite' ) !== $key ) {
					update_option( 'weelloow_portfolio_rewrite', $key, false );
					flush_rewrite_rules( false );
				}
			},
			99
		);
	},
	// css: Parity\Posts::portfolio_css() (patch 276).
);
