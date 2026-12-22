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
						'singular_name' => __( 'Portfolio Post', 'wee-core' ),
						'menu_name'     => __( 'Portfolio', 'wee-core' ),
						'all_items'     => __( 'Portfolio', 'wee-core' ),
						'add_new'       => __( 'Add New Portfolio Post', 'wee-core' ),
						'edit_item'     => __( 'Edit Portfolio Post', 'wee-core' ),
						'view_item'     => __( 'View Portfolio Post', 'wee-core' ),
						'search_items'  => __( 'Search Portfolio', 'wee-core' ),
						'not_found'     => __( 'No portfolio posts found.', 'wee-core' ),
						'add_new_item'  => __( 'Add New Portfolio Post', 'wee-core' ),
					),
					'public'       => true,
					'has_archive'  => true,
					'show_in_rest' => true,
					'menu_icon'    => 'dashicons-portfolio',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments', 'page-attributes', 'revisions', 'post-formats', 'custom-fields' ),
					'rewrite'      => array( 'slug' => $slug, 'with_front' => ! isset( $v['with_front'] ) || '1' === $v['with_front'] ),
				)
			);

			\WeeCore\Options\Parity\PortfolioMeta::boot();

			// Format box on projects and posts, with the same seven formats as Avada.
			if ( ! current_theme_supports( 'post-formats' ) ) {
				add_theme_support( 'post-formats', array( 'gallery', 'link', 'image', 'quote', 'video', 'audio', 'chat' ) );
			}

			register_taxonomy_for_object_type( 'post_format', 'weelloow_portfolio' );

			if ( '1' === $v['category'] ) {
				register_taxonomy(
					'weelloow_portfolio_cat',
					'weelloow_portfolio',
					array(
						'labels'       => array(
							'name'          => __( 'Portfolio Categories', 'wee-core' ),
							'singular_name' => __( 'Portfolio Category', 'wee-core' ),
						),
						'hierarchical' => true,
						'show_admin_column' => true,
						'public'       => true,
						'show_in_rest' => true,
						'rewrite'      => array( 'slug' => $slug . '-category' ),
					)
				);
			}

			// Avada also has Portfolio Skills and Portfolio Tags (patch 381).
			foreach ( array(
				'weelloow_portfolio_skill' => array( __( 'Portfolio Skills', 'wee-core' ), __( 'Portfolio Skill', 'wee-core' ), true, '-skills' ),
				'weelloow_portfolio_tag'   => array( __( 'Portfolio Tags', 'wee-core' ), __( 'Portfolio Tag', 'wee-core' ), false, '-tags' ),
			) as $weeo_tax => $weeo_t ) {
				register_taxonomy(
					$weeo_tax,
					'weelloow_portfolio',
					array(
						'labels'            => array(
							'name'          => $weeo_t[0],
							'singular_name' => $weeo_t[1],
							'menu_name'     => $weeo_t[0],
						),
						'hierarchical'      => $weeo_t[2],
						'public'            => true,
						'show_in_rest'      => true,
						'show_admin_column' => true,
						'rewrite'           => array( 'slug' => $slug . $weeo_t[3] ),
					)
				);
			}

			add_action(
				'pre_get_posts',
				static function ( $query ) use ( $v ): void {
					if ( $query instanceof WP_Query && $query->is_main_query() && ! is_admin() && ( $query->is_post_type_archive( 'weelloow_portfolio' ) || $query->is_tax( array( 'weelloow_portfolio_cat', 'weelloow_portfolio_skill', 'weelloow_portfolio_tag' ) ) ) ) {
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
				$key = $slug . '|' . $v['category'] . '|st'; // + skills and tags (patch 381).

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
