<?php
/**
 * Avada parity (patch 281): Search form and search results page options.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class SearchX {

	/** @return array<string,string> Post types offered in "Search Results Content". */
	public static function types(): array {
		$out = array(
			'post'               => __( 'Posts', 'wee-core' ),
			'page'               => __( 'Pages', 'wee-core' ),
			'weelloow_portfolio' => __( 'Portfolio Items', 'wee-core' ),
			'product'            => __( 'WooCommerce Products', 'wee-core' ),
		);

		if ( function_exists( 'get_post_types' ) ) {
			foreach ( get_post_types( array( 'public' => true, 'exclude_from_search' => false ), 'objects' ) as $name => $obj ) {
				if ( 'attachment' !== $name && ! isset( $out[ $name ] ) ) {
					$out[ $name ] = isset( $obj->labels->name ) ? (string) $obj->labels->name : $name;
				}
			}
		}

		return $out;
	}

	/** @return array<string,string> */
	public static function meta_choices(): array {
		return array(
			'author'     => __( 'Author', 'wee-core' ),
			'date'       => __( 'Date', 'wee-core' ),
			'categories' => __( 'Categories', 'wee-core' ),
			'tags'       => __( 'Tags', 'wee-core' ),
			'comments'   => __( 'Comments', 'wee-core' ),
			'read_more'  => __( 'Read More Link', 'wee-core' ),
			'post_type'  => __( 'Post Type', 'wee-core' ),
		);
	}

	/** @return array<string,mixed> */
	private static function v(): array {
		$all = Store::values();

		return isset( $all['search'] ) ? $all['search'] : array();
	}

	/** @param array<string,mixed> $v Search values. @return array<int,string> */
	public static function chosen_types( array $v ): array {
		return array_values( array_filter( explode( ',', (string) ( $v['types'] ?? 'post,page' ) ), 'post_type_exists' ) );
	}

	/** Query: post types, titles only, results per page. @param array<string,mixed> $v Search values. */
	public static function boot( array $v ): void {
		add_action(
			'pre_get_posts',
			static function ( $query ) use ( $v ): void {
				if ( ! $query instanceof \WP_Query || is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
					return;
				}

				if ( isset( $v['limit_types'] ) && '1' === (string) $v['limit_types'] ) {
					$types = self::chosen_types( $v );
					$query->set( 'post_type', array() === $types ? 'any' : $types );
				} else {
					$query->set( 'post_type', 'any' );
				}
			},
			20
		);

		if ( isset( $v['titles_only'] ) && '1' === (string) $v['titles_only'] ) {
			add_filter(
				'posts_search',
				static function ( $search, $query ) {
					if ( ! $query instanceof \WP_Query || ! $query->is_search() || '' === (string) $search ) {
						return $search;
					}

					global $wpdb;
					$terms = (array) $query->get( 'search_terms' );
					$parts = array();

					foreach ( $terms as $term ) {
						$parts[] = $wpdb->prepare( "({$wpdb->posts}.post_title LIKE %s)", '%' . $wpdb->esc_like( (string) $term ) . '%' );
					}

					if ( array() === $parts ) {
						return $search;
					}

					$extra = '';

					if ( ! is_user_logged_in() ) {
						$extra = " AND ({$wpdb->posts}.post_password = '') ";
					}

					return ' AND (' . implode( ' AND ', $parts ) . ')' . $extra;
				},
				5,
				2
			);
		}

		add_action( 'rest_api_init', array( self::class, 'rest' ) );
	}

	public static function rest(): void {
		register_rest_route(
			'weelloow/v1',
			'/search',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					's' => array( 'type' => 'string', 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
				),
				'callback'            => static function ( $req ) {
					$v     = self::v();
					$n     = max( 10, min( 500, (int) ( $v['live_count'] ?? 100 ) ) );
					$types = isset( $v['limit_types'] ) && '1' === (string) $v['limit_types'] ? self::chosen_types( $v ) : array();
					$q     = new \WP_Query(
						array(
							's'                   => (string) $req['s'],
							'post_type'           => array() === $types ? 'any' : $types,
							'post_status'         => 'publish',
							'posts_per_page'      => $n,
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
						)
					);
					$rows  = array();

					foreach ( $q->posts as $p ) {
						$obj    = get_post_type_object( $p->post_type );
						$rows[] = array(
							'title' => html_entity_decode( get_the_title( $p ), ENT_QUOTES ),
							'url'   => (string) get_permalink( $p ),
							'type'  => $obj ? (string) $obj->labels->singular_name : $p->post_type,
							'thumb' => (string) get_the_post_thumbnail_url( $p, 'thumbnail' ),
						);
					}

					return rest_ensure_response( $rows );
				},
			)
		);
	}

	/** @param array<string,mixed> $v Search values. */
	public static function css( array $v ): string {
		$layout = (string) ( $v['res_layout'] ?? 'large' );
		$cols   = is_numeric( $v['res_columns'] ?? '' ) ? (int) $v['res_columns'] : 3;
		$css    = Posts::list_css(
			array( 'body.search' ),
			$layout,
			$cols,
			array(
				'grid_gap'   => $v['res_gap'] ?? '',
				'card_pad'   => '',
				'equal'      => '0',
				'text_align' => '',
			)
		);
		$pos    = (string) ( $v['res_field_pos'] ?? 'top' );

		if ( 'hidden' === $pos ) {
			$css .= 'body.search main .wp-block-search{display:none}';
		} elseif ( 'bottom' === $pos ) {
			$css .= 'body.search main.wp-block-group{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column}body.search main.wp-block-group>.wp-block-search{-webkit-box-ordinal-group:11;-ms-flex-order:10;order:10;margin-top:2em}';
		}

		$design = (string) ( $v['form_design'] ?? 'clean' );

		if ( 'clean' === $design ) {
			$css .= '.wp-block-search__inside-wrapper{position:relative}.wp-block-search.wp-block-search__button-outside .wp-block-search__inside-wrapper .wp-block-search__input{padding-right:3em}.wp-block-search .wp-block-search__button{position:absolute;top:0;right:0;bottom:0;margin:0;background:transparent;color:inherit;border:0}';
		}

		$h = (int) ( $v['live_height'] ?? 250 );
		$css .= '.weelloow-live{max-height:' . max( 100, $h ) . 'px}';

		return $css;
	}

	/** @param array<string,mixed> $v Search values. @return array<string,mixed> */
	public static function js( array $v ): array {
		return array(
			'liveRest'   => esc_url_raw( rest_url( 'weelloow/v1/search' ) ),
			'liveType'   => isset( $v['live_type'] ) && '1' === (string) $v['live_type'],
			'liveImage'  => isset( $v['live_image'] ) && '1' === (string) $v['live_image'],
			'liveHeight' => (int) ( $v['live_height'] ?? 250 ),
		);
	}

	/* ------------------------------------------------------------ results */

	/** @param array<string,mixed> $v Search values. */
	private static function meta( int $id, array $v ): string {
		$items = array_filter( explode( ',', (string) ( $v['res_meta_items'] ?? 'author,date,categories,comments,read_more' ) ) );
		$parts = array();
		$type  = get_post_type( $id );

		foreach ( $items as $item ) {
			switch ( $item ) {
				case 'author':
					$a       = (int) get_post_field( 'post_author', $id );
					$parts[] = '<span class="wp-block-post-author-name weelloow-meta__author">' . sprintf( /* translators: %s: author link */ esc_html__( 'By %s', 'wee-core' ), '<a href="' . esc_url( get_author_posts_url( $a ) ) . '">' . esc_html( (string) get_the_author_meta( 'display_name', $a ) ) . '</a>' ) . '</span>';
					break;
				case 'date':
					$parts[] = '<span class="wp-block-post-date weelloow-meta__date"><time datetime="' . esc_attr( (string) get_the_date( 'c', $id ) ) . '">' . esc_html( (string) get_the_date( '', $id ) ) . '</time></span>';
					break;
				case 'categories':
					$c = 'post' === $type ? get_the_category_list( ', ', '', $id ) : '';
					if ( is_string( $c ) && '' !== $c ) {
						$parts[] = '<span class="wp-block-post-terms taxonomy-category weelloow-meta__cats">' . $c . '</span>';
					}
					break;
				case 'tags':
					$t = get_the_tag_list( '', ', ', '', $id );
					if ( is_string( $t ) && '' !== $t ) {
						$parts[] = '<span class="wp-block-post-terms taxonomy-post_tag weelloow-meta__tags">' . $t . '</span>';
					}
					break;
				case 'comments':
					if ( comments_open( $id ) || get_comments_number( $id ) > 0 ) {
						$n       = (int) get_comments_number( $id );
						$parts[] = '<span class="wp-block-post-comments-count weelloow-meta__comments"><a href="' . esc_url( (string) get_comments_link( $id ) ) . '">' . esc_html( sprintf( /* translators: %s: number */ _n( '%s Comment', '%s Comments', $n, 'wee-core' ), number_format_i18n( $n ) ) ) . '</a></span>';
					}
					break;
				case 'post_type':
					$o       = get_post_type_object( (string) $type );
					$parts[] = '<span class="weelloow-meta__type">' . esc_html( $o ? (string) $o->labels->singular_name : (string) $type ) . '</span>';
					break;
			}
		}

		return array() === $parts ? '' : '<div class="weelloow-meta">' . implode( '<span class="weelloow-meta__sep" aria-hidden="true">|</span>', $parts ) . '</div>';
	}

	/** Result item: featured image, date box, meta. */
	public static function title( string $html, int $id ): string {
		$v      = self::v();
		$layout = (string) ( $v['res_layout'] ?? 'large' );
		$pre    = ( ! isset( $v['res_featured'] ) || '1' === (string) $v['res_featured'] ) ? Posts::image( $id, true ) : '';

		if ( in_array( $layout, array( 'large_alternate', 'medium_alternate' ), true ) ) {
			$pre .= '<div class="weelloow-datebox"><span class="weelloow-datebox__day">' . esc_html( (string) get_the_date( 'j', $id ) ) . '</span><span class="weelloow-datebox__my">' . esc_html( (string) get_the_date( 'm, Y', $id ) ) . '</span></div>';
		}

		return $pre . $html . self::meta( $id, $v );
	}

	/** Result text: excerpt, full content or none; HTML kept when asked; Read More link. */
	public static function excerpt( string $html, int $id ): string {
		$v    = self::v();
		$mode = (string) ( $v['res_content'] ?? 'excerpt' );
		$more = in_array( 'read_more', explode( ',', (string) ( $v['res_meta_items'] ?? '' ) ), true ) ? '<p class="weelloow-more-link"><a class="weelloow-more" href="' . esc_url( (string) get_permalink( $id ) ) . '">' . esc_html__( 'Read More', 'wee-core' ) . '</a></p>' : '';

		if ( 'no_text' === $mode ) {
			return $more;
		}

		$raw = (string) get_post_field( 'post_content', $id );

		if ( 'full_content' === $mode ) {
			return '<div class="wp-block-post-excerpt weelloow-full-content">' . apply_filters( 'the_content', $raw ) . '</div>' . $more;
		}

		if ( isset( $v['res_strip'] ) && '0' === (string) $v['res_strip'] && ! has_excerpt( $id ) ) {
			$words = is_numeric( $v['res_excerpt_words'] ?? '' ) && (int) $v['res_excerpt_words'] > 0 ? (int) $v['res_excerpt_words'] : 55;

			return '<div class="wp-block-post-excerpt"><div class="wp-block-post-excerpt__excerpt">' . Posts::html_excerpt( wpautop( wp_kses_post( strip_shortcodes( excerpt_remove_blocks( $raw ) ) ) ), $words, ' [&hellip;]' ) . '</div></div>' . $more;
		}

		return $html . $more;
	}
}
