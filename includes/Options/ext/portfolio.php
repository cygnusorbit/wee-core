<?php
/**
 * Options section extension: portfolio.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General Portfolio', 'wee-core' ),
		'single' => __( 'Portfolio Single Post', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'general',
		'slug' => 'general',
		'category' => 'general',
		'per_page' => 'general',
		'columns' => 'general',
	),
	'fields' => array(
		'orderby' => F::s( __( 'Order projects by', 'wee-core' ), 'general', array( 'date' => __( 'Date', 'wee-core' ), 'title' => __( 'Title', 'wee-core' ), 'menu_order' => __( 'Menu order', 'wee-core' ) ), 'date' ),
		'order' => F::choice( __( 'Order', 'wee-core' ), array( 'DESC' => __( 'Newest first', 'wee-core' ), 'ASC' => __( 'Oldest first', 'wee-core' ) ), 'DESC', array( 'group' => 'general' ) ),
		'grid_gap' => F::d( __( 'Gap between projects', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template', 'gap' ),
		'card_bg' => F::c( __( 'Project card background', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'background' ),
		'card_pad' => F::d( __( 'Project card padding', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'padding' ),
		'card_radius' => F::d( __( 'Project card corner radius', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'border-radius' ),
		'card_shadow' => F::t( __( 'Project card shadow', 'wee-core' ), 'general', false, 'body.post-type-archive-weelloow_portfolio .wp-block-post-template>li', 'box-shadow:0 2px 16px rgba(0,0,0,.08)' ),
		'title_size' => F::d( __( 'Project title size', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-title', 'font-size' ),
		'title_color' => F::c( __( 'Project title colour', 'wee-core' ), 'general', 'body.post-type-archive-weelloow_portfolio .wp-block-post-title a', 'color' ),
		'image_ratio' => F::s( __( 'Image shape', 'wee-core' ), 'general', array( '' => __( 'Original', 'wee-core' ), '16/9' => __( 'Wide (16:9)', 'wee-core' ), '4/3' => __( 'Landscape (4:3)', 'wee-core' ), '1/1' => __( 'Square', 'wee-core' ) ), '', 'body.post-type-archive-weelloow_portfolio .wp-block-post-featured-image img', 'aspect-ratio' ),
		'image_zoom' => F::t( __( 'Zoom the image on hover', 'wee-core' ), 'general', false, 'body.post-type-archive-weelloow_portfolio .wp-block-post-featured-image img:hover', 'transform:scale(1.04)' ),
		'single_hide_title' => F::t( __( 'Hide the project title', 'wee-core' ), 'single', false, 'body.single-weelloow_portfolio .wp-block-post-title', 'display:none' ),
		'single_title_size' => F::d( __( 'Project title size', 'wee-core' ), 'single', 'body.single-weelloow_portfolio .wp-block-post-title', 'font-size' ),
		'single_width' => F::d( __( 'Content width', 'wee-core' ), 'single', 'body.single-weelloow_portfolio .wp-block-post-content', 'max-width' ),
		'single_size' => F::d( __( 'Content font size', 'wee-core' ), 'single', 'body.single-weelloow_portfolio .wp-block-post-content', 'font-size' ),
		'single_nav' => F::t( __( 'Show previous and next project links', 'wee-core' ), 'single', false ),
	),
	'hooks'  => static function ( array $v ): void {
		add_action(
			'pre_get_posts',
			static function ( $query ) use ( $v ): void {
				if ( ! $query instanceof WP_Query || is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'weelloow_portfolio' ) ) {
					return;
				}

				$query->set( 'orderby', $v['orderby'] );
				$query->set( 'order', $v['order'] );
			}
		);

		if ( '1' !== $v['single_nav'] ) {
			return;
		}

		add_filter(
			'the_content',
			static function ( $content ) use ( $v ) {
				if ( ! is_string( $content ) || ! is_singular( 'weelloow_portfolio' ) || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
					return $content;
				}

				$out = '';

				if ( '1' === $v['single_nav'] ) {
					$prev = get_previous_post();
					$next = get_next_post();
					$nav  = '';
					$nav .= $prev instanceof WP_Post ? '<a rel="prev" href="' . esc_url( get_permalink( $prev ) ) . '">&larr; ' . esc_html( get_the_title( $prev ) ) . '</a>' : '';
					$nav .= $next instanceof WP_Post ? '<a rel="next" href="' . esc_url( get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' &rarr;</a>' : '';
					$out .= '' !== $nav ? '<nav class="weelloow-postnav" aria-label="' . esc_attr__( 'Project navigation', 'wee-core' ) . '">' . $nav . '</nav>' : '';
				}

				return $content . $out;
			},
			30
		);
	},
);
