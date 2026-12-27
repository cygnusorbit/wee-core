<?php
/**
 * Avada parity (patch 285): Extras - miscellaneous, page transitions, related posts carousel,
 * featured image rollover, pagination, grid / masonry, ToTop button, post views and the
 * current post visitor counter.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Extras {

	/** @return array<string,mixed> */
	public static function v(): array {
		$all = Store::values();

		return isset( $all['extras'] ) ? $all['extras'] : array();
	}

	private static function on( array $v, string $k, bool $def = false ): bool {
		return isset( $v[ $k ] ) ? '1' === (string) $v[ $k ] : $def;
	}

	private static function str( array $v, string $k, string $def = '' ): string {
		return isset( $v[ $k ] ) && '' !== (string) $v[ $k ] ? (string) $v[ $k ] : $def;
	}

	private static function num( array $v, string $k, float $def ): float {
		return isset( $v[ $k ] ) && is_numeric( $v[ $k ] ) ? (float) $v[ $k ] : $def;
	}

	/** @return array<string,string> */
	public static function clone_types(): array {
		$out = array(
			'post' => __( 'Posts', 'wee-core' ),
			'page' => __( 'Pages', 'wee-core' ),
		);

		if ( function_exists( 'get_post_types' ) && did_action( 'init' ) ) {
			foreach ( get_post_types( array( 'show_ui' => true ), 'objects' ) as $name => $obj ) {
				if ( ! in_array( $name, array( 'attachment', 'product', 'wp_block', 'wp_template', 'wp_template_part', 'wp_navigation', 'wp_global_styles', 'wp_font_family', 'wp_font_face' ), true ) ) {
					$out[ $name ] = (string) $obj->labels->name;
				}
			}
		}

		return $out;
	}

	/* ============================================================ images */

	/** Featured image markup for lists: placeholder, rollover and masonry ratio. */
	public static function image( int $id, bool $link, string $size, bool $blank ): string {
		$v     = self::v();
		$has   = has_post_thumbnail( $id );
		$url   = (string) get_permalink( $id );
		$tgt   = $blank ? ' target="_blank" rel="noopener"' : '';

		if ( ! $has && ! self::on( $v, 'img_placeholder', true ) ) {
			return '';
		}

		$img = $has ? (string) get_the_post_thumbnail( $id, $size ) : '<span class="weelloow-ph" role="img" aria-label="' . esc_attr( get_the_title( $id ) ) . '"><svg viewBox="0 0 24 24" width="48" height="48" aria-hidden="true"><path fill="currentColor" d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2zM8.5 13.5l2.5 3 3.5-4.5 4.5 6H5l3.5-4.5z"/></svg></span>';
		$cls = 'wp-block-post-featured-image weelloow-featured' . self::mz_class( $id );

		if ( ! self::on( $v, 'ro_on', true ) || ! $link ) {
			return '<figure class="' . esc_attr( $cls ) . '">' . ( $link ? '<a href="' . esc_url( $url ) . '"' . $tgt . '>' . $img . '</a>' : $img ) . '</figure>';
		}

		$icons = self::str( $v, 'ro_icon', 'linkzoom' );
		$full  = $has ? (string) wp_get_attachment_image_url( (int) get_post_thumbnail_id( $id ), 'full' ) : '';
		$html  = '';

		if ( in_array( $icons, array( 'linkzoom', 'link' ), true ) ) {
			$html .= '<a class="weelloow-ro__icon weelloow-ro__link" href="' . esc_url( $url ) . '"' . $tgt . ' aria-label="' . esc_attr( get_the_title( $id ) ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M10.6 13.4a1 1 0 0 1 0-1.4l3.5-3.5a1 1 0 1 1 1.4 1.4L12 13.4a1 1 0 0 1-1.4 0zM8.5 18.4a3.5 3.5 0 0 1-2.5-6l2.1-2.1a1 1 0 1 1 1.4 1.4L7.4 13.8a1.5 1.5 0 0 0 2.1 2.1l2.1-2.1a1 1 0 1 1 1.4 1.4L11 17.4a3.5 3.5 0 0 1-2.5 1zm7.5-4.7a1 1 0 0 1-.7-1.7l2.1-2.1a1.5 1.5 0 0 0-2.1-2.1l-2.1 2.1a1 1 0 1 1-1.4-1.4L13.9 6.4a3.5 3.5 0 0 1 4.9 4.9l-2.1 2.1a1 1 0 0 1-.7.3z"/></svg></a>';
		}

		if ( '' !== $full && in_array( $icons, array( 'linkzoom', 'zoom' ), true ) ) {
			$html .= '<a class="weelloow-ro__icon weelloow-ro__zoom" href="' . esc_url( $full ) . '" data-weelloow-zoom aria-label="' . esc_attr__( 'View larger image', 'wee-core' ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M10 3a7 7 0 0 1 5.6 11.2l4.6 4.6a1 1 0 0 1-1.4 1.4l-4.6-4.6A7 7 0 1 1 10 3zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2a1 1 0 0 1 1 1v1h1a1 1 0 1 1 0 2h-1v1a1 1 0 1 1-2 0v-1H8a1 1 0 1 1 0-2h1V8a1 1 0 0 1 1-1z"/></svg></a>';
		}

		$title = self::on( $v, 'ro_title', true ) ? '<h4 class="weelloow-ro__title"><a href="' . esc_url( $url ) . '"' . $tgt . '>' . esc_html( get_the_title( $id ) ) . '</a></h4>' : '';
		$tax   = 'weelloow_portfolio' === get_post_type( $id ) ? 'weelloow_portfolio_cat' : 'category';
		$cats  = self::on( $v, 'ro_cats', true ) ? get_the_term_list( $id, $tax, '', ', ', '' ) : '';
		$cats  = is_string( $cats ) && '' !== $cats ? '<div class="weelloow-ro__cats">' . $cats . '</div>' : '';
		$dir   = self::str( $v, 'ro_direction', 'left' );

		return '<figure class="' . esc_attr( $cls . ' weelloow-ro weelloow-ro--' . $dir . ( self::on( $v, 'ro_circle', true ) ? ' weelloow-ro--circle' : '' ) ) . '">' . $img
			. '<div class="weelloow-ro__layer"><a class="weelloow-ro__cover" href="' . esc_url( $url ) . '"' . $tgt . ' tabindex="-1" aria-hidden="true"></a><div class="weelloow-ro__inner">'
			. ( '' !== $html ? '<div class="weelloow-ro__icons">' . $html . '</div>' : '' ) . $title . $cats . '</div></div></figure>';
	}

	/** Masonry aspect class from the image ratio (landscape, portrait, 2x2 or regular). */
	public static function mz_class( int $id ): string {
		$meta = has_post_thumbnail( $id ) ? wp_get_attachment_metadata( (int) get_post_thumbnail_id( $id ) ) : false;

		if ( ! is_array( $meta ) || empty( $meta['width'] ) || empty( $meta['height'] ) ) {
			return '';
		}

		$v     = self::v();
		$ratio = max( 1, self::num( $v, 'mz_ratio', 1.5 ) );
		$w     = (float) $meta['width'];
		$h     = (float) $meta['height'];

		if ( $w / $h >= $ratio ) {
			return ' weelloow-mz--landscape';
		}

		if ( $h / $w >= $ratio ) {
			return ' weelloow-mz--portrait';
		}

		return $w >= self::num( $v, 'mz_double', 2000 ) ? ' weelloow-mz--double' : ' weelloow-mz--regular';
	}

	/* ============================================================ related */

	/** Related posts / projects carousel. */
	public static function related( int $id, string $type, string $tax, string $title ): string {
		$v     = self::v();
		$count = (int) self::num( $v, 'rel_number', 4 );
		$terms = wp_get_post_terms( $id, $tax, array( 'fields' => 'ids' ) );

		if ( $count < 1 || ! is_array( $terms ) || array() === $terms ) {
			return '';
		}

		$ckey  = 'rel_' . md5( $id . '|' . $type . '|' . $count . '|' . implode( ',', $terms ) );
		$keep  = '1' === (string) ( Perf::v()['persist_cache'] ?? '0' );
		$hit   = $keep ? wp_cache_get( $ckey, 'weelloow' ) : false;
		$posts = is_array( $hit ) ? $hit : get_posts(
			array(
				'post_type'           => $type,
				'post__not_in'        => array( $id ),
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'tax_query'           => array( array( 'taxonomy' => $tax, 'terms' => $terms ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			)
		);

		if ( $keep && ! is_array( $hit ) ) {
			wp_cache_set( $ckey, $posts, 'weelloow', HOUR_IN_SECONDS );
		}

		if ( array() === $posts ) {
			return '';
		}

		$below = 'title_below_image' === self::str( $v, 'rel_layout', 'title_on_rollover' );
		$crop  = 'full' !== self::str( $v, 'rel_img', 'cropped' );
		$cfg   = array(
			'autoplay' => self::on( $v, 'rel_autoplay' ),
			'speed'    => (int) self::num( $v, 'rel_speed', 2500 ),
			'drag'     => self::on( $v, 'rel_swipe' ),
			'step'     => (int) self::num( $v, 'rel_swipe_items', 0 ),
		);
		$out   = '<aside class="weelloow-related weelloow-rel' . ( $crop ? ' weelloow-rel--cropped' : '' ) . ( $below ? ' weelloow-rel--below' : ' weelloow-rel--rollover' ) . '" data-rel="' . esc_attr( (string) wp_json_encode( $cfg ) ) . '"><h2>' . esc_html( $title ) . '</h2><div class="weelloow-rel__wrap"><ul class="weelloow-rel__track">';

		foreach ( $posts as $post ) {
			$link  = (string) get_permalink( $post );
			$thumb = has_post_thumbnail( $post ) ? (string) get_the_post_thumbnail( $post, $crop ? 'medium_large' : 'large' ) : '<span class="weelloow-ph" aria-hidden="true"></span>';
			$out  .= '<li class="weelloow-rel__item"><a class="weelloow-rel__img" href="' . esc_url( $link ) . '">' . $thumb . ( $below ? '' : '<span class="weelloow-rel__over"><span>' . esc_html( get_the_title( $post ) ) . '</span></span>' ) . '</a>'
				. ( $below ? '<h3 class="weelloow-rel__title"><a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3>' : '' ) . '</li>';
		}

		$out .= '</ul>';

		if ( self::on( $v, 'rel_nav', true ) && count( $posts ) > 1 ) {
			$out .= '<button type="button" class="weelloow-rel__nav weelloow-rel__prev" aria-label="' . esc_attr__( 'Previous', 'wee-core' ) . '">&#8249;</button><button type="button" class="weelloow-rel__nav weelloow-rel__next" aria-label="' . esc_attr__( 'Next', 'wee-core' ) . '">&#8250;</button>';
		}

		return $out . '</div></aside>';
	}

	/* ============================================================ pagination */

	/** Page numbers of the main query with Avada's range and start / end range. */
	public static function numbers( $html, $block ) {
		if ( ! is_string( $html ) || is_admin() || ! is_array( $block ) || empty( $block['attrs']['_weelloowInherit'] ) ) {
			return $html;
		}

		global $wp_query;
		$total = (int) $wp_query->max_num_pages;

		if ( $total < 2 ) {
			return $html;
		}

		$v     = self::v();
		$links = paginate_links(
			array(
				'total'     => $total,
				'current'   => max( 1, (int) get_query_var( 'paged' ) ),
				'mid_size'  => (int) self::num( $v, 'pg_range', 1 ),
				'end_size'  => (int) self::num( $v, 'pg_end', 0 ),
				'prev_next' => false,
			)
		);

		return is_string( $links ) ? (string) preg_replace( '#(<div[^>]*class="[^"]*wp-block-query-pagination-numbers[^"]*"[^>]*>).*(</div>)#s', '$1' . str_replace( '$', '\$', $links ) . '$2', $html, 1 ) : $html;
	}

	/* ============================================================ ToTop */

	public static function totop_html( array $v ): string {
		$text = self::str( $v, 'totop_text' );
		$icon = self::str( $v, 'top_icon', 'arrow' );
		$sym  = 'chevron' === $icon ? '&#8963;' : ( 'text' === $icon && '' !== $text ? '' : '&#8593;' );
		$ring = self::on( $v, 'totop_progress' ) ? '<svg class="weelloow-totop__ring" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="16" pathLength="100"/></svg>' : '';

		return '<button type="button" class="weelloow-top weelloow-totop weelloow-totop--' . esc_attr( self::str( $v, 'totop_position', 'right' ) ) . ' weelloow-totop--' . esc_attr( self::str( $v, 'totop_text_layout', 'before' ) ) . ( '' !== $text ? ' has-text' : '' ) . '" aria-label="' . esc_attr__( 'Back to top', 'wee-core' ) . '" hidden>'
			. $ring . ( '' !== $sym ? '<span class="weelloow-totop__icon" aria-hidden="true">' . $sym . '</span>' : '' ) . ( '' !== $text ? '<span class="weelloow-totop__text">' . esc_html( $text ) . '</span>' : '' ) . '</button>';
	}

	/* ============================================================ views + visitors */

	/** True when this visitor is counted. */
	public static function counted( array $v ): bool {
		$mode = self::str( $v, 'pv_counting', 'all' );

		if ( 'logged_out' === $mode && is_user_logged_in() ) {
			return false;
		}

		if ( 'non_admins' === $mode && current_user_can( 'manage_options' ) ) {
			return false;
		}

		$agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		return ! ( self::on( $v, 'pv_skip_bots', true ) && ( '' === $agent || preg_match( '/bot|crawl|spider|slurp|facebookexternalhit|preview|monitor/i', $agent ) ) );
	}

	public static function bump_views( int $id, array $v ): void {
		$cookie = 'weelloow_pv_' . $id;

		if ( self::on( $v, 'pv_unique', true ) ) {
			if ( isset( $_COOKIE[ $cookie ] ) ) {
				return;
			}

			if ( ! headers_sent() ) {
				setcookie( $cookie, '1', time() + DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			}
		}

		update_post_meta( $id, 'weelloow_views', (int) get_post_meta( $id, 'weelloow_views', true ) + 1 );
	}

	/** Current visitors of a post (records this visitor when $track). */
	public static function visitors( int $id, array $v, bool $track ): int {
		if ( 'fuzzy' === self::str( $v, 'pv_mode', 'real' ) ) {
			$p   = array_pad( explode( '|', self::str( $v, 'pv_fuzzy', '25||10|' ) ), 4, '' );
			// wee-patch-1429: values saved earlier carry "px"; the leading number counts.
			$max = 1 === preg_match( '/^\s*\d/', $p[0] ) ? (int) $p[0] : 25;
			$min = 1 === preg_match( '/^\s*\d/', $p[2] ) ? (int) $p[2] : 10;

			return wp_rand( min( $min, $max ), max( $min, $max ) );
		}

		$key  = 'weelloow_visitors_' . $id;
		$list = get_transient( $key );
		$list = is_array( $list ) ? $list : array();
		$now  = time();

		foreach ( $list as $who => $at ) {
			if ( $now - (int) $at > 5 * MINUTE_IN_SECONDS ) {
				unset( $list[ $who ] );
			}
		}

		if ( $track ) {
			$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
			$who = self::on( $v, 'vis_hash' ) ? substr( wp_hash( $ip . '|weelloow-visitor' ), 0, 16 ) : $ip;

			if ( '' !== $who ) {
				$list[ $who ] = $now;
			}

			set_transient( $key, $list, 10 * MINUTE_IN_SECONDS );
		}

		return max( 1, count( $list ) );
	}

	public static function ajax(): void {
		$id = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- public counter, nonce checked below.
		check_ajax_referer( 'weelloow_pv_' . $id );
		$v  = self::v();
		$do = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';

		if ( ! $id || ! get_post( $id ) ) {
			wp_send_json_error();
		}

		if ( 'view' === $do && 'ajax' === self::str( $v, 'pv_method', 'page_load' ) && self::counted( $v ) ) {
			self::bump_views( $id, $v );
		}

		$track = 'disabled' !== self::str( $v, 'vis_method', 'disabled' ) && self::counted( $v );

		wp_send_json_success( array( 'visitors' => $track ? self::visitors( $id, $v, true ) : 0 ) );
	}

	/* ============================================================ CSS + JS */

	/** @param array<string,mixed> $v Extras values. */
	public static function css( array $v ): string {
		$css = '';
		$px  = static function ( $n ): string {
			return is_numeric( $n ) ? $n . 'px' : (string) $n;
		};

		// Avatar shape.
		$css .= '.avatar{border-radius:' . ( 'circle' === self::str( $v, 'avatar', 'circle' ) ? '50%' : '0' ) . '}';

		// Scrollbar.
		if ( self::on( $v, 'scrollbar_on' ) ) {
			$track = self::str( $v, 'scroll_track', '#f2f2f2' );
			$thumb = self::str( $v, 'scroll_thumb', '#888888' );
			$css  .= 'html{scrollbar-color:' . $thumb . ' ' . $track . '}html::-webkit-scrollbar{width:12px;height:12px;background:' . $track . '}html::-webkit-scrollbar-thumb{background:' . $thumb . ';border-radius:6px}html::-webkit-scrollbar-track{background:' . $track . '}';
		}

		// Page transitions (View Transitions API).
		$fx = self::str( $v, 'pt_effect', 'none' );

		if ( 'none' !== $fx ) {
			$ms   = max( 100, (int) self::num( $v, 'pt_ms', 300 ) );
			$out  = array(
				'fade'       => array( 'opacity:1', 'opacity:0' ),
				'slide_up'   => array( 'transform:translateY(0)', 'transform:translateY(-40px);opacity:0' ),
				'slide_down' => array( 'transform:translateY(0)', 'transform:translateY(40px);opacity:0' ),
				'zoom'       => array( 'transform:scale(1)', 'transform:scale(.92);opacity:0' ),
				'blur'       => array( 'filter:blur(0)', 'filter:blur(12px);opacity:0' ),
				'reveal'     => array( 'clip-path:inset(0 0 0 0)', 'clip-path:inset(0 0 100% 0)' ),
			);
			$in   = array(
				'fade'       => 'opacity:0',
				'slide_up'   => 'transform:translateY(40px);opacity:0',
				'slide_down' => 'transform:translateY(-40px);opacity:0',
				'zoom'       => 'transform:scale(1.08);opacity:0',
				'blur'       => 'filter:blur(12px);opacity:0',
				'reveal'     => 'clip-path:inset(100% 0 0 0)',
			);
			$o    = isset( $out[ $fx ] ) ? $out[ $fx ] : $out['fade'];
			$i    = isset( $in[ $fx ] ) ? $in[ $fx ] : $in['fade'];
			$css .= '@view-transition{navigation:auto}@keyframes weelloow-vt-out{from{' . $o[0] . '}to{' . $o[1] . '}}@keyframes weelloow-vt-in{from{' . $i . '}}::view-transition-old(root){animation:weelloow-vt-out ' . $ms . 'ms ease both}::view-transition-new(root){animation:weelloow-vt-in ' . $ms . 'ms ease both}';
			$keep = array(
				'header'         => 'header.wp-block-template-part',
				'page_title_bar' => '.weelloow-titlebar',
				'footer'         => 'footer.wp-block-template-part',
			);

			foreach ( array_filter( explode( ',', self::str( $v, 'pt_exclude' ) ) ) as $area ) {
				if ( isset( $keep[ $area ] ) ) {
					$name = 'weelloow-' . str_replace( '_', '-', $area );
					$css .= $keep[ $area ] . '{view-transition-name:' . $name . '}::view-transition-group(' . $name . '),::view-transition-old(' . $name . '),::view-transition-new(' . $name . '){animation:none}';
				}
			}

			$css .= '@media(prefers-reduced-motion:reduce){::view-transition-group(*),::view-transition-old(*),::view-transition-new(*){animation:none!important}}';
		}

		// Related carousel.
		$cols = max( 1, (int) self::num( $v, 'rel_columns', 4 ) );
		$gap  = (int) self::num( $v, 'rel_spacing', 48 );
		$css .= '.weelloow-rel{--rel-cols:' . $cols . ';--rel-gap:' . $gap . 'px}';

		// Featured image rollover.
		$top  = self::str( $v, 'ro_grad_top' );
		$bot  = self::str( $v, 'ro_grad_bottom' );
		$css .= '.weelloow-ro{--ro-bg:' . ( '' !== $top || '' !== $bot ? 'linear-gradient(to bottom,' . ( '' !== $top ? $top : 'transparent' ) . ',' . ( '' !== $bot ? $bot : 'transparent' ) . ')' : 'linear-gradient(to bottom,rgba(0,0,0,.35),rgba(0,0,0,.6))' ) . ';--ro-el:' . self::str( $v, 'ro_bg', '#ffffff' ) . ';--ro-icon:' . self::str( $v, 'ro_icon_color', '#333333' ) . ';--ro-size:' . self::str( $v, 'ro_icon_size', '15px' ) . ';--ro-ms:' . max( 0, (int) self::num( $v, 'ro_speed', 250 ) ) . 'ms;--ro-op:' . self::str( $v, 'ro_opacity', '1' ) . '}';

		// Pagination.
		$pg   = '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers';
		$size = (int) self::num( $v, 'pg_box', 30 );

		if ( 'padding' === self::str( $v, 'pg_sizing', 'width_height' ) ) {
			$d    = array_pad( explode( '|', self::str( $v, 'pg_pad', '6px|2px' ) ), 2, '' );
			$css .= $pg . '{display:inline-flex;align-items:center;justify-content:center;padding:' . ( '' !== $d[1] ? $d[1] : '2px' ) . ' ' . ( '' !== $d[0] ? $d[0] : '6px' ) . '}';
		} else {
			$css .= $pg . '{display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;min-width:' . $size . 'px;height:' . $size . 'px;padding:0 4px}';
		}

		$css .= $pg . '{border-radius:' . (int) self::num( $v, 'pg_radius', 0 ) . 'px}';

		if ( ! self::on( $v, 'pg_nextprev', true ) ) {
			$css .= '.wp-block-query-pagination-previous,.wp-block-query-pagination-next{font-size:0!important}.wp-block-query-pagination-previous::before{content:"\2039"}.wp-block-query-pagination-next::after{content:"\203A"}.wp-block-query-pagination-previous::before,.wp-block-query-pagination-next::after{font-size:' . self::str( $v, 'pg_font', '13px' ) . '}.wp-block-query-pagination-previous-arrow,.wp-block-query-pagination-next-arrow{display:none}';
		}

		// Grid / masonry.
		$lists = 'body.blog,body.archive,body.search,body.post-type-archive-weelloow_portfolio,body.tax-weelloow_portfolio_cat';
		$el    = self::str( $v, 'gm_element' );

		if ( '' !== $el ) {
			$css .= Posts::scope( explode( ',', $lists ), ' .wp-block-post-template>li' ) . '{border-color:' . $el . '!important}' . Posts::scope( explode( ',', $lists ), ' .weelloow-datebox' ) . '{background:' . $el . '}' . Posts::scope( explode( ',', $lists ), ' .wp-block-post-template::before' ) . '{border-color:' . $el . '!important}';
		}

		$sep = self::str( $v, 'gm_sep_style', 'double|solid' );

		if ( 'none' !== $sep ) {
			$meta  = Posts::scope( explode( ',', $lists ), ' .wp-block-post-template>li .weelloow-meta' );
			$color = self::str( $v, 'gm_sep_color', 'rgba(128,128,128,.35)' );
			$parts = explode( '|', $sep );
			$css  .= 'shadow' === $sep ? $meta . '{margin-top:16px;padding-top:12px;box-shadow:0 -6px 6px -6px rgba(0,0,0,.3)}' : $meta . '{margin-top:16px;padding-top:12px;border-top:' . ( 'double' === $parts[0] ? '3px double ' : '1px ' . ( isset( $parts[1] ) ? $parts[1] : 'solid' ) . ' ' ) . $color . '}';
		}

		// ToTop.
		$off  = array_pad( explode( '|', self::str( $v, 'totop_offset', '75px|30px' ) ), 2, '' );
		$css .= '.weelloow-totop{--tt-bottom:' . ( '' !== $off[0] ? $off[0] : '75px' ) . ';--tt-side:' . ( '' !== $off[1] ? $off[1] : '30px' ) . ';--tt-radius:' . $px( (int) self::num( $v, 'totop_radius', 6 ) ) . ';--tt-bg:' . self::str( $v, 'totop_bg', '#333333' ) . ';--tt-bg-h:' . self::str( $v, 'totop_bg_hover', self::str( $v, 'totop_bg', '#333333' ) ) . ';--tt-fg:' . self::str( $v, 'totop_icon_color', '#ffffff' ) . ';--tt-fg-h:' . self::str( $v, 'totop_icon_hover', self::str( $v, 'totop_icon_color', '#ffffff' ) ) . '}';
		$st   = self::str( $v, 'totop_status', 'desktop' );

		if ( 'desktop' === $st ) {
			$css .= '@media(max-width:800px){.weelloow-totop{display:none!important}}';
		} elseif ( 'mobile' === $st ) {
			$css .= '@media(min-width:801px){.weelloow-totop{display:none!important}}';
		}

		if ( ! self::on( $v, 'totop_text_mobile' ) ) {
			$css .= '@media(max-width:800px){.weelloow-totop__text{display:none}}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Extras values. @return array<string,mixed> */
	public static function js( array $v ): array {
		$out = array(
			'totop'    => 'off' !== self::str( $v, 'totop_status', 'desktop' ),
			'topDown'  => self::on( $v, 'totop_down_only', true ),
			'topRing'  => self::on( $v, 'totop_progress' ),
		);

		if ( is_singular() ) {
			$id  = (int) get_queried_object_id();
			$pv  = 'ajax' === self::str( $v, 'pv_method', 'page_load' ) && self::views_here( $v );
			$vis = 'ajax' === self::str( $v, 'vis_method', 'disabled' ) || ( 'disabled' !== self::str( $v, 'vis_method', 'disabled' ) && self::on( $v, 'vis_live' ) );

			if ( $pv || $vis ) {
				$out['pv'] = array(
					'url'      => admin_url( 'admin-ajax.php' ),
					'post'     => $id,
					'nonce'    => wp_create_nonce( 'weelloow_pv_' . $id ),
					'view'     => $pv,
					'live'     => self::on( $v, 'vis_live' ) && 'disabled' !== self::str( $v, 'vis_method', 'disabled' ),
					'interval' => max( 15, (int) self::num( $v, 'vis_interval', 60 ) ),
				);
			}
		}

		return $out;
	}

	private static function views_here( array $v ): bool {
		$type = (string) get_post_type();
		$want = self::str( $v, 'pv_types', 'post' );

		return is_singular() && ( 'both' === $want ? in_array( $type, array( 'post', 'page' ), true ) : $type === $want );
	}

	/* ============================================================ hooks */

	/** @param array<string,mixed> $v Extras values. */
	public static function boot( array $v ): void {
		// Excerpt read more symbol: on / off and linked.
		add_filter(
			'excerpt_more',
			static function ( $more ) use ( $v ) {
				if ( ! self::on( $v, 'ex_more_on', true ) ) {
					return '';
				}

				$sym = self::str( $v, 'ex_more' );
				$sym = '' !== $sym ? wp_kses_post( $sym ) : (string) $more;

				return self::on( $v, 'ex_more_link' ) && ! is_admin() ? ' <a class="weelloow-more-symbol" href="' . esc_url( (string) get_permalink() ) . '">' . trim( $sym ) . '</a>' : ' ' . trim( $sym );
			},
			30
		);

		if ( ! self::on( $v, 'page_featured', true ) ) {
			add_filter(
				'render_block_core/post-featured-image',
				static function ( $html ) {
					return is_page() && get_the_ID() === get_queried_object_id() ? '' : $html;
				}
			);
		}

		add_filter(
			'register_post_type_args',
			static function ( $args, $type ) use ( $v ) {
				if ( 'weelloow_faq' === $type && is_array( $args ) ) {
					$args['rewrite'] = array(
						'slug'       => sanitize_title( self::str( $v, 'faq_slug', 'faq' ) ),
						'with_front' => self::on( $v, 'faq_front', true ),
					);
				}

				return $args;
			},
			10,
			2
		);

		add_filter(
			'wee_builder_rendering_logic_binding',
			static function () use ( $v ) {
				return self::str( $v, 'rendering_binding', 'or' );
			}
		);

		if ( self::on( $v, 'clone_on', true ) ) {
			self::cloning( array_filter( explode( ',', self::str( $v, 'clone_types', 'post,page' ) ) ) );
		}

		if ( '' !== self::str( $v, 'pg_range' ) || '' !== self::str( $v, 'pg_end' ) ) {
			add_filter(
				'render_block_data',
				static function ( $block ) {
					if ( is_array( $block ) && 'core/query' === ( $block['blockName'] ?? '' ) && ! empty( $block['attrs']['query']['inherit'] ) && isset( $block['innerBlocks'] ) ) {
						$mark = static function ( array $blocks ) use ( &$mark ): array {
							foreach ( $blocks as $i => $b ) {
								if ( 'core/query-pagination-numbers' === ( $b['blockName'] ?? '' ) ) {
									$blocks[ $i ]['attrs']['_weelloowInherit'] = true;
								}

								if ( ! empty( $b['innerBlocks'] ) ) {
									$blocks[ $i ]['innerBlocks'] = $mark( $b['innerBlocks'] );
								}
							}

							return $blocks;
						};
						$block['innerBlocks'] = $mark( (array) $block['innerBlocks'] );
					}

					return $block;
				}
			);
			add_filter( 'render_block_core/query-pagination-numbers', array( self::class, 'numbers' ), 10, 2 );
		}

		if ( 'off' !== self::str( $v, 'totop_status', 'desktop' ) ) {
			add_action(
				'wp_footer',
				static function () use ( $v ): void {
					echo self::totop_html( $v ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				},
				5
			);
		}

		// Post views and current visitors.
		add_action( 'wp_ajax_weelloow_pv', array( self::class, 'ajax' ) );
		add_action( 'wp_ajax_nopriv_weelloow_pv', array( self::class, 'ajax' ) );

		add_action(
			'template_redirect',
			static function () use ( $v ): void {
				if ( is_admin() || is_preview() || ! is_singular() || ! self::counted( $v ) ) {
					return;
				}

				$id = (int) get_queried_object_id();

				if ( 'page_load' === self::str( $v, 'pv_method', 'page_load' ) && self::views_here( $v ) ) {
					self::bump_views( $id, $v );
				}

				if ( 'page_load' === self::str( $v, 'vis_method', 'disabled' ) ) {
					self::visitors( $id, $v, true );
				}
			}
		);

		add_shortcode(
			'weelloow_visitors',
			static function () use ( $v ): string {
				$id = (int) get_queried_object_id();

				return 'disabled' === self::str( $v, 'vis_method', 'disabled' ) || ! $id ? '' : '<span class="weelloow-visitors"><span class="weelloow-visitors__count">' . (int) self::visitors( $id, $v, false ) . '</span> ' . esc_html__( 'people viewing', 'wee-core' ) . '</span>';
			}
		);

		if ( self::on( $v, 'pv_show' ) && 'disabled' !== self::str( $v, 'pv_method', 'page_load' ) ) {
			add_filter(
				'the_content',
				static function ( $content ) use ( $v ) {
					if ( ! is_string( $content ) || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || ! self::views_here( $v ) || get_the_ID() !== get_queried_object_id() ) {
						return $content;
					}

					$line = '<p class="weelloow-views">' . esc_html( self::str( $v, 'pv_label', 'Views' ) ) . ': ' . number_format_i18n( (int) apply_filters( 'weelloow_view_count', (int) get_post_meta( get_the_ID(), 'weelloow_views', true ), get_the_ID() ) )
						. ( 'disabled' !== self::str( $v, 'vis_method', 'disabled' ) ? ' &middot; ' . do_shortcode( '[weelloow_visitors]' ) : '' ) . '</p>';

					return 'before' === self::str( $v, 'pv_position', 'after' ) ? $line . $content : $content . $line;
				},
				35
			);
		}
	}

	/** "Clone" link in the admin lists of the chosen post types. @param array<int,string> $types Post types. */
	private static function cloning( array $types ): void {
		$row = static function ( $actions, $post ) use ( $types ) {
			if ( is_array( $actions ) && $post instanceof \WP_Post && in_array( $post->post_type, $types, true ) && current_user_can( 'edit_post', $post->ID ) ) {
				$actions['weelloow_clone'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=weelloow_clone&post=' . $post->ID ), 'weelloow_clone_' . $post->ID ) ) . '">' . esc_html__( 'Clone', 'wee-core' ) . '</a>';
			}

			return $actions;
		};

		add_filter( 'post_row_actions', $row, 10, 2 );
		add_filter( 'page_row_actions', $row, 10, 2 );
		add_action(
			'admin_post_weelloow_clone',
			static function () use ( $types ): void {
				$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;

				check_admin_referer( 'weelloow_clone_' . $id );

				$post = get_post( $id );

				if ( ! $post instanceof \WP_Post || ! in_array( $post->post_type, $types, true ) || ! current_user_can( 'edit_post', $id ) ) {
					wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'wee-core' ), '', array( 'response' => 403 ) );
				}

				$new = wp_insert_post(
					wp_slash(
						array(
							'post_title'     => $post->post_title . ' (' . __( 'Clone', 'wee-core' ) . ')',
							'post_content'   => $post->post_content,
							'post_excerpt'   => $post->post_excerpt,
							'post_type'      => $post->post_type,
							'post_status'    => 'draft',
							'post_author'    => get_current_user_id(),
							'post_parent'    => $post->post_parent,
							'menu_order'     => $post->menu_order,
							'comment_status' => $post->comment_status,
							'ping_status'    => $post->ping_status,
						)
					)
				);

				if ( $new && ! is_wp_error( $new ) ) {
					foreach ( get_object_taxonomies( $post->post_type ) as $tax ) {
						$terms = wp_get_object_terms( $id, $tax, array( 'fields' => 'ids' ) );

						if ( is_array( $terms ) ) {
							wp_set_object_terms( (int) $new, $terms, $tax );
						}
					}

					foreach ( (array) get_post_meta( $id ) as $key => $vals ) {
						if ( in_array( $key, array( '_edit_lock', '_edit_last', 'weelloow_views', '_wp_old_slug' ), true ) ) {
							continue;
						}

						foreach ( (array) $vals as $val ) {
							add_post_meta( (int) $new, $key, wp_slash( maybe_unserialize( $val ) ) );
						}
					}
				}

				wp_safe_redirect( $new && ! is_wp_error( $new ) ? (string) get_edit_post_link( (int) $new, 'raw' ) : admin_url( 'edit.php' ) );

				if ( ! defined( 'WEE_CORE_TESTING' ) ) {
					exit;
				}
			}
		);
	}
}
