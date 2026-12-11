<?php
/**
 * Options section: Blog.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Blog', 'wee-core' ),
	'icon'   => 'dashicons-admin-post',
	'order'  => 100,
	'fields' => array(
		'per_page'       => F::number( __( 'Posts per page', 'wee-core' ), 0, array( 'min' => 0, 'max' => 100, 'step' => 1, 'desc' => __( '0 uses the number from Settings > Reading.', 'wee-core' ) ) ),
		'columns'        => F::number( __( 'Columns in post lists', 'wee-core' ), 1, array( 'min' => 1, 'max' => 4, 'step' => 1 ) ),
		'excerpt_length' => F::number( __( 'Excerpt length (words)', 'wee-core' ), 0, array( 'min' => 0, 'max' => 200, 'step' => 1, 'desc' => __( '0 uses the WordPress default of 55.', 'wee-core' ) ) ),
		'read_more'      => F::text( __( 'Read more text', 'wee-core' ), '', array( 'desc' => __( 'Added after excerpts as a link to the post. Empty adds no link.', 'wee-core' ) ) ),
		'show_featured'  => F::toggle( __( 'Show featured images in post lists', 'wee-core' ), true ),
		'show_meta'      => F::toggle( __( 'Show date, author and categories', 'wee-core' ), true ),
		'comments'       => F::toggle( __( 'Allow comments', 'wee-core' ), true, array( 'desc' => __( 'Turn off to close comments on all posts and pages.', 'wee-core' ) ) ),
		'related'        => F::toggle( __( 'Related posts under each post', 'wee-core' ), false ),
		'related_title'  => F::text( __( 'Related posts heading', 'wee-core' ), 'Related posts', array( 'depends' => array( 'related' => '1' ) ) ),
		'related_count'  => F::number( __( 'Related posts to show', 'wee-core' ), 3, array( 'min' => 1, 'max' => 10, 'step' => 1, 'depends' => array( 'related' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( (int) $v['per_page'] > 0 ) {
			add_action(
				'pre_get_posts',
				static function ( $query ) use ( $v ): void {
					if ( $query instanceof WP_Query && $query->is_main_query() && ! is_admin() && ! $query->is_search() && ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_date() || $query->is_author() ) ) {
						$query->set( 'posts_per_page', (int) $v['per_page'] );
					}
				}
			);
		}

		if ( (int) $v['excerpt_length'] > 0 ) {
			add_filter(
				'excerpt_length',
				static function () use ( $v ): int {
					return (int) $v['excerpt_length'];
				},
				99
			);
		}

		if ( ! isset( $v['meta_read'] ) ? '' !== $v['read_more'] : '1' === $v['meta_read'] ) {
			add_filter(
				'excerpt_more',
				static function ( $more ) use ( $v ): string {
					// Keep the Excerpt Read More Symbol (Extras) and add the link after it.
					return rtrim( (string) $more ) . ' <a class="weelloow-more" href="' . esc_url( get_permalink() ) . '">' . esc_html( '' !== $v['read_more'] ? $v['read_more'] : __( 'Read More', 'wee-core' ) ) . '</a>';
				},
				99
			);
		}

		if ( '1' !== $v['comments'] ) {
			// Avada: blog posts only (pages and projects have their own comment options).
			add_filter(
				'comments_array',
				static function ( $comments, $post_id ) {
					return 'post' === get_post_type( (int) $post_id ) ? array() : $comments;
				},
				99,
				2
			);
			\WeeCore\Options\Parity\Posts::boot();
		}

		if ( '1' === $v['related'] ) {
			add_filter(
				'the_content',
				static function ( $content ) use ( $v ) {
					if ( ! is_string( $content ) || ! is_singular( 'post' ) || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
						return $content;
					}

					return $content . \WeeCore\Options\Parity\Extras::related( (int) get_the_ID(), 'post', 'category', (string) $v['related_title'] );
				},
				20
			);
		}
	},
	'css'    => static function ( array $v ): string {
		$css  = '';
		$list = 'body.blog .wp-block-post-template,body.archive .wp-block-post-template';

		// Columns: Parity\Posts::blog_css() (layout aware, patch 276).

		if ( '1' !== $v['show_featured'] ) {
			$css .= 'body.blog .wp-block-post-featured-image,body.archive .wp-block-post-featured-image,body.search .wp-block-post-featured-image{display:none}';
		}

		if ( '1' !== $v['show_meta'] ) {
			$css .= '.wp-block-post-date,.wp-block-post-author,.wp-block-post-author-name,.wp-block-post-terms{display:none}';
		}

		return $css;
	},
);
