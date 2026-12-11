<?php
/**
 * Options section extension: blog.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'general' => __( 'General Blog', 'wee-core' ),
		'single' => __( 'Blog Single Post', 'wee-core' ),
		'meta' => __( 'Blog Meta', 'wee-core' ),
	),
	'assign' => array(
		'per_page' => 'general',
		'columns' => 'general',
		'excerpt_length' => 'general',
		'read_more' => 'general',
		'show_featured' => 'general',
		'comments' => 'general',
		'related' => 'general',
		'related_title' => 'general',
		'related_count' => 'general',
		'show_meta' => 'meta',
	),
	'fields' => array(
		'grid_gap' => F::d( __( 'Gap between posts', 'wee-core' ), 'general', 'body.blog .wp-block-post-template,body.archive .wp-block-post-template', 'gap' ),
		'card_bg' => F::c( __( 'Post card background', 'wee-core' ), 'general', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'background' ),
		'card_border' => F::c( __( 'Post card border colour', 'wee-core' ), 'general', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'border-color' ),
		'card_pad' => F::d( __( 'Post card padding', 'wee-core' ), 'general', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'padding' ),
		'card_radius' => F::d( __( 'Post card corner radius', 'wee-core' ), 'general', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'border-radius' ),
		'card_shadow' => F::t( __( 'Post card shadow', 'wee-core' ), 'general', false, 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'box-shadow:0 2px 16px rgba(0,0,0,.08)' ),
		'title_size' => F::d( __( 'Post title size in lists', 'wee-core' ), 'general', 'body.blog .wp-block-post-title,body.archive .wp-block-post-title', 'font-size' ),
		'title_color' => F::c( __( 'Post title colour in lists', 'wee-core' ), 'general', 'body.blog .wp-block-post-title a,body.archive .wp-block-post-title a', 'color' ),
		'title_hover' => F::c( __( 'Post title hover colour in lists', 'wee-core' ), 'general', 'body.blog .wp-block-post-title a:hover,body.archive .wp-block-post-title a:hover', 'color' ),
		'excerpt_color' => F::c( __( 'Excerpt colour', 'wee-core' ), 'general', 'body.blog .wp-block-post-excerpt,body.archive .wp-block-post-excerpt', 'color' ),
		'featured_ratio' => F::s( __( 'Featured image shape', 'wee-core' ), 'general', array( '' => __( 'Original', 'wee-core' ), '16/9' => __( 'Wide (16:9)', 'wee-core' ), '4/3' => __( 'Landscape (4:3)', 'wee-core' ), '1/1' => __( 'Square', 'wee-core' ), '3/4' => __( 'Portrait', 'wee-core' ) ), '', 'body.blog .wp-block-post-featured-image img,body.archive .wp-block-post-featured-image img', 'aspect-ratio' ),
		'featured_radius' => F::d( __( 'Featured image corner radius', 'wee-core' ), 'general', 'body.blog .wp-block-post-featured-image img,body.archive .wp-block-post-featured-image img', 'border-radius' ),
		'featured_zoom' => F::t( __( 'Zoom the featured image on hover', 'wee-core' ), 'general', false, 'body.blog .wp-block-post-featured-image img:hover,body.archive .wp-block-post-featured-image img:hover', 'transform:scale(1.04)' ),
		'pagination_align' => F::s( __( 'Pagination alignment', 'wee-core' ), 'general', array( '' => __( 'Theme default', 'wee-core' ), 'flex-start' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'flex-end' => __( 'Right', 'wee-core' ) ), '', '.wp-block-query-pagination', 'justify-content' ),
		'single_title_size' => F::d( __( 'Post title size', 'wee-core' ), 'single', 'body.single-post .wp-block-post-title', 'font-size' ),
		'single_width' => F::d( __( 'Content width', 'wee-core' ), 'single', 'body.single-post .wp-block-post-content', 'max-width' ),
		'single_size' => F::d( __( 'Content font size', 'wee-core' ), 'single', 'body.single-post .wp-block-post-content', 'font-size' ),
		'single_line' => F::n( __( 'Content line height', 'wee-core' ), 'single', '', 'body.single-post .wp-block-post-content', 'line-height', '', array( 'min' => 1, 'max' => 3, 'step' => 0.05 ) ),
		'show_tags' => F::t( __( 'Show tags under the post', 'wee-core' ), 'single', false ),
		'author_box' => F::t( __( 'Show an author box under the post', 'wee-core' ), 'single', false ),
		'post_nav' => F::t( __( 'Show previous and next post links', 'wee-core' ), 'single', false ),
		'meta_date' => F::t( __( 'Show the date', 'wee-core' ), 'meta', true, '.wp-block-post-date', '', 'display:none' ),
		'meta_author' => F::t( __( 'Show the author', 'wee-core' ), 'meta', true, '.wp-block-post-author,.wp-block-post-author-name', '', 'display:none' ),
		'meta_cats' => F::t( __( 'Show the categories', 'wee-core' ), 'meta', true, '.taxonomy-category', '', 'display:none' ),
		'meta_tags' => F::t( __( 'Show the tags', 'wee-core' ), 'meta', true, '.taxonomy-post_tag', '', 'display:none' ),
		'meta_comments' => F::t( __( 'Show the comment count', 'wee-core' ), 'meta', true, '.wp-block-post-comments-count', '', 'display:none' ),
		'meta_size' => F::d( __( 'Meta font size', 'wee-core' ), 'meta', '.wp-block-post-date,.wp-block-post-author,.wp-block-post-author-name,.wp-block-post-terms,.wp-block-post-comments-count', 'font-size' ),
		'meta_color' => F::c( __( 'Meta colour', 'wee-core' ), 'meta', '.wp-block-post-date,.wp-block-post-author,.wp-block-post-author-name,.wp-block-post-terms,.wp-block-post-comments-count', 'color' ),
		'meta_link' => F::c( __( 'Meta link colour', 'wee-core' ), 'meta', '.wp-block-post-terms a,.wp-block-post-author a', 'color' ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' !== $v['show_tags'] && '1' !== $v['author_box'] && '1' !== $v['post_nav'] ) {
			return;
		}

		add_filter(
			'the_content',
			static function ( $content ) use ( $v ) {
				if ( ! is_string( $content ) || ! is_singular( 'post' ) || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
					return $content;
				}

				$out = '';

				if ( '1' === $v['show_tags'] ) {
					$tags = get_the_tag_list( '<div class="weelloow-tags">', ' ', '</div>' );
					$out .= is_string( $tags ) ? $tags : '';
				}

				if ( '1' === $v['author_box'] ) {
					$author = (int) get_post_field( 'post_author', get_the_ID() );
					$bio    = (string) get_the_author_meta( 'description', $author );
					$out   .= '<aside class="weelloow-author">' . get_avatar( $author, 64 ) . '<div><strong>' . esc_html( (string) get_the_author_meta( 'display_name', $author ) ) . '</strong>' . ( '' !== $bio ? '<p>' . esc_html( $bio ) . '</p>' : '' ) . '</div></aside>';
				}

				if ( '1' === $v['post_nav'] ) {
					$prev = get_previous_post();
					$next = get_next_post();
					$nav  = '';
					$nav .= $prev instanceof WP_Post ? '<a rel="prev" href="' . esc_url( get_permalink( $prev ) ) . '">&larr; ' . esc_html( get_the_title( $prev ) ) . '</a>' : '';
					$nav .= $next instanceof WP_Post ? '<a rel="next" href="' . esc_url( get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' &rarr;</a>' : '';
					$out .= '' !== $nav ? '<nav class="weelloow-postnav" aria-label="' . esc_attr__( 'Post navigation', 'wee-core' ) . '">' . $nav . '</nav>' : '';
				}

				return $content . $out;
			},
			30
		);
	},
);
