<?php
/**
 * Page title bar and breadcrumbs, printed right after the header template part.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Chrome {

	private static bool $registered = false;

	public static function reset(): void {
		self::$registered = false;
	}

	/** Called by the Title Bar and Breadcrumbs sections; registers once. */
	public static function register(): void {
		if ( self::$registered ) {
			return;
		}

		self::$registered = true;
		Features::inject( 'header', 'after', array( self::class, 'after_header' ), 20 );
	}

	public static function page_title(): string {
		if ( is_search() ) {
			/* translators: %s: search query. */
			return sprintf( __( 'Search results for: %s', 'wee-core' ), get_search_query() );
		}

		if ( is_404() ) {
			return __( 'Page not found', 'wee-core' );
		}

		if ( is_home() && ! is_front_page() ) {
			$all = Store::values();
			$own = isset( $all['blog']['blog_title'] ) ? (string) $all['blog']['blog_title'] : '';

			return '' !== $own ? $own : (string) get_the_title( (int) get_option( 'page_for_posts' ) );
		}

		if ( is_home() || is_front_page() ) {
			return (string) get_bloginfo( 'name' );
		}

		if ( is_singular() ) {
			return (string) get_the_title( (int) get_queried_object_id() );
		}

		if ( is_archive() ) {
			return wp_strip_all_tags( (string) get_the_archive_title() );
		}

		return (string) get_bloginfo( 'name' );
	}

	/**
	 * @param array<string,string> $tb Title bar values.
	 */
	public static function titlebar_applies( array $tb ): bool {
		$mode = \WeeCore\Options\Parity\Posts::tb_mode();

		if ( 'hide' === $mode ) {
			return false;
		}

		if ( '' !== $mode ) {
			return true;
		}

		if ( ! \WeeCore\Options\Parity\Bars::titlebar_on( $tb ) || ( '1' === $tb['hide_on_front'] && is_front_page() ) ) {
			return false;
		}

		switch ( $tb['show_on'] ) {
			case 'pages':
				return is_page();
			case 'posts':
				return is_singular( 'post' );
			case 'archives':
				return is_archive() || is_home() || is_search();
			default:
				return true;
		}
	}

	/**
	 * @param array<string,string> $bc Breadcrumb values.
	 * @return array<int,array{0:string,1:string}> Label and url (empty url for the current page).
	 */
	public static function trail( array $bc ): array {
		$t = array();

		if ( '1' === $bc['show_home'] ) {
			$t[] = array( '' !== (string) $bc['home_label'] ? (string) $bc['home_label'] : __( 'Home', 'wee-core' ), home_url( '/' ) );
		}

		if ( is_front_page() ) {
			return $t;
		}

		if ( is_home() ) {
			$t[] = array( self::page_title(), '' );
		} elseif ( is_search() ) {
			$t[] = array( __( 'Search results', 'wee-core' ), '' );
		} elseif ( is_404() ) {
			$t[] = array( '404', '' );
		} elseif ( is_singular() ) {
			$post = get_queried_object();

			if ( $post instanceof \WP_Post ) {
				if ( 'post' === $post->post_type ) {
					$cats = get_the_category( $post->ID );

					if ( ! empty( $cats ) && '0' !== ( $bc['show_cats'] ?? '1' ) ) {
						$t[] = array( $cats[0]->name, (string) get_category_link( $cats[0] ) );
					}
				} elseif ( is_post_type_hierarchical( $post->post_type ) ) {
					foreach ( array_reverse( get_post_ancestors( $post ) ) as $parent ) {
						$t[] = array( (string) get_the_title( $parent ), (string) get_permalink( $parent ) );
					}
				} else {
					$type = get_post_type_object( $post->post_type );

					if ( $type && $type->has_archive && '0' !== ( $bc['show_archive'] ?? '1' ) ) {
						$t[] = array( (string) $type->labels->name, (string) get_post_type_archive_link( $post->post_type ) );
					}
				}

				$t[] = array( (string) get_the_title( $post ), '' );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();

			if ( $term instanceof \WP_Term ) {
				foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $parent_id ) {
					$parent = get_term( $parent_id, $term->taxonomy );

					if ( $parent instanceof \WP_Term ) {
						$t[] = array( $parent->name, (string) get_term_link( $parent ) );
					}
				}

				$t[] = array( $term->name, '' );
			}
		} elseif ( is_post_type_archive() ) {
			$t[] = array( (string) post_type_archive_title( '', false ), '' );
		} else {
			$t[] = array( self::page_title(), '' );
		}

		if ( '1' !== $bc['show_current'] && ! empty( $t ) && '' === end( $t )[1] ) {
			array_pop( $t );
		}

		return $t;
	}

	/**
	 * @param array<string,string> $bc Breadcrumb values.
	 */
	public static function breadcrumbs_html( array $bc ): string {
		$trail = self::trail( $bc );

		if ( array() === $trail ) {
			return '';
		}

		$out = '<nav class="weelloow-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'wee-core' ) . '">';

		if ( '' !== $bc['prefix'] ) {
			$out .= '<span class="weelloow-breadcrumbs__prefix">' . esc_html( $bc['prefix'] ) . '</span>';
		}

		$out .= '<ol>';

		foreach ( $trail as $item ) {
			$out .= '<li>' . ( '' !== $item[1] ? '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>' : '<span aria-current="page">' . esc_html( $item[0] ) . '</span>' ) . '</li>';
		}

		return $out . '</ol></nav>';
	}

	/** Optional line under the title on the posts page. */
	public static function subtitle(): string {
		if ( ! is_home() || is_front_page() ) {
			return '';
		}

		$all = Store::values();
		$sub = isset( $all['blog']['blog_subtitle'] ) ? (string) $all['blog']['blog_subtitle'] : '';

		return '' === $sub ? '' : '<p class="weelloow-titlebar__sub">' . esc_html( $sub ) . '</p>';
	}

	public static function after_header(): string {
		$all = Store::values();

		if ( ! isset( $all['titlebar'], $all['breadcrumbs'] ) ) {
			return '';
		}

		$tb      = $all['titlebar'];
		$bc      = $all['breadcrumbs'];
		$show_tb = self::titlebar_applies( $tb );
		$show_bc = '1' === $bc['enabled'] && ! ( '1' === $bc['hide_on_front'] && is_front_page() );
		$crumbs  = $show_bc ? self::breadcrumbs_html( $bc ) : '';

		if ( ! $show_tb ) {
			return '' === $crumbs ? '' : '<div class="weelloow-crumbbar">' . $crumbs . '</div>';
		}

		$extra  = isset( $tb['bar_extra'] ) ? (string) $tb['bar_extra'] : 'crumbs';
		$crumbs = 'search' === $extra ? '<form role="search" method="get" class="weelloow-search-form weelloow-titlebar__search" action="' . esc_url( home_url( '/' ) ) . '"><label class="screen-reader-text" for="weelloow-tb-s">' . esc_html__( 'Search', 'wee-core' ) . '</label><input type="search" id="weelloow-tb-s" name="s" placeholder="' . esc_attr__( 'Search', 'wee-core' ) . '"></form>' : ( 'none' === $extra ? '' : $crumbs );
		$inside = '' !== $crumbs && ( 'search' === $extra || 'titlebar' === $bc['position'] );
		$head   = isset( $tb['headings'] ) && '0' === (string) $tb['headings'] ? '' : '<div class="weelloow-titlebar__text"><h1 class="weelloow-titlebar__title">' . esc_html( self::page_title() ) . '</h1>' . self::subtitle() . '</div>';
		$cls    = 'weelloow-titlebar weelloow-titlebar--' . $tb['align'] . ( 'content_only' === \WeeCore\Options\Parity\Posts::tb_mode() || ( '' === \WeeCore\Options\Parity\Posts::tb_mode() && 'content' === (string) $tb['enabled'] ) ? ' weelloow-titlebar--content-only' : '' );
		$out    = '<div class="' . esc_attr( $cls ) . '"><div class="weelloow-titlebar__inner">' . $head . ( $inside ? '<div class="weelloow-titlebar__extra">' . $crumbs . '</div>' : '' ) . '</div></div>';

		return $out . ( '' === $crumbs || $inside ? '' : '<div class="weelloow-crumbbar">' . $crumbs . '</div>' );
	}
}
