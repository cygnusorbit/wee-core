<?php
/**
 * Avada parity (patch 276): blog and portfolio archives and single posts.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;
use WeeCore\Options\Social;

defined( 'ABSPATH' ) || exit;

final class Posts {

	/** Blog archives that are not portfolio archives. */
	public const ARCH = 'body.archive:not(.post-type-archive-weelloow_portfolio):not(.tax-weelloow_portfolio_cat):not(.tax-weelloow_portfolio_skill):not(.tax-weelloow_portfolio_tag)';

	/** @var array<int,string> Portfolio archive body classes. */
	public const PF = array( 'body.post-type-archive-weelloow_portfolio', 'body.tax-weelloow_portfolio_cat', 'body.tax-weelloow_portfolio_skill', 'body.tax-weelloow_portfolio_tag' );

	/** @var array<string,bool> Blocks found inside the current post template. */
	private static array $tpl = array();

	/** Post Template blocks being rendered right now (core gives their items no queryId). */
	private static int $depth = 0;

	/** Month label printed last in a timeline list. */
	private static string $month = '';

	/** @return array<string,string> */
	public static function layouts(): array {
		return array(
			'large'            => __( 'Large', 'wee-core' ),
			'medium'           => __( 'Medium', 'wee-core' ),
			'large_alternate'  => __( 'Large Alternate', 'wee-core' ),
			'medium_alternate' => __( 'Medium Alternate', 'wee-core' ),
			'grid'             => __( 'Grid', 'wee-core' ),
			'timeline'         => __( 'Timeline', 'wee-core' ),
			'masonry'          => __( 'Masonry', 'wee-core' ),
		);
	}

	/** @return array<string,string> */
	public static function title_bar_choices(): array {
		return array(
			''                => __( 'Default', 'wee-core' ),
			'bar_and_content' => __( 'Show Bar and Content', 'wee-core' ),
			'content_only'    => __( 'Show Content Only', 'wee-core' ),
			'hide'            => __( 'Hide', 'wee-core' ),
		);
	}

	/** @param array<int,string> $scopes Prefixes. */
	public static function scope( array $scopes, string $suffix ): string {
		return implode(
			',',
			array_map(
				static function ( $s ) use ( $suffix ) {
					return $s . $suffix;
				},
				$scopes
			)
		);
	}

	/** "t|r|b|l" -> four CSS lengths (fallbacks for empty sides). @return array<int,string> */
	public static function sides( string $value, array $fallback ): array {
		$p   = array_pad( explode( '|', $value ), 4, '' );
		$out = array();

		foreach ( array( 0, 1, 2, 3 ) as $i ) {
			$s       = trim( (string) $p[ $i ] );
			$out[ $i ] = '' === $s ? $fallback[ $i ] : ( is_numeric( $s ) ? $s . 'px' : $s );
		}

		return $out;
	}

	/** Blog archive or the posts page (not search, not portfolio). */
	public static function is_blog_list(): bool {
		return ( is_home() || is_category() || is_tag() || is_date() || is_author() ) && ! is_search();
	}

	public static function is_pf_list(): bool {
		return is_post_type_archive( 'weelloow_portfolio' ) || is_tax( array( 'weelloow_portfolio_cat', 'weelloow_portfolio_skill', 'weelloow_portfolio_tag' ) );
	}

	/** Blog page title bar override for this request: '', bar_and_content, content_only or hide. */
	public static function tb_mode(): string {
		$all = Store::values();
		$b   = isset( $all['blog'] ) ? $all['blog'] : array();

		if ( is_home() && ! is_front_page() ) {
			return isset( $b['ptb_home'] ) ? (string) $b['ptb_home'] : '';
		}

		if ( is_singular( 'post' ) || ( ( is_category() || is_tag() || is_date() || is_author() ) && ! is_search() ) ) {
			return isset( $b['ptb'] ) ? (string) $b['ptb'] : '';
		}

		return '';
	}

	/** True when a blog title bar override can show the bar even if the global bar is off. */
	public static function tb_forced(): bool {
		$all = Store::values();
		$b   = isset( $all['blog'] ) ? $all['blog'] : array();

		foreach ( array( 'ptb', 'ptb_home' ) as $k ) {
			if ( isset( $b[ $k ] ) && in_array( (string) $b[ $k ], array( 'bar_and_content', 'content_only' ), true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Layout CSS for one list.
	 *
	 * @param array<int,string>   $scopes Body selectors.
	 * @param array<string,mixed> $v      Values.
	 */
	public static function list_css( array $scopes, string $layout, int $cols, array $v, bool $portfolio = false ): string {
		$ul    = self::scope( $scopes, ' .wp-block-post-template' );
		$li    = self::scope( $scopes, ' .wp-block-post-template>li' );
		$img   = self::scope( $scopes, ' .wp-block-post-template>li>.wp-block-post-featured-image' );
		$kids  = self::scope( $scopes, ' .wp-block-post-template>li>*' );
		$gap   = isset( $v['grid_gap'] ) && is_numeric( $v['grid_gap'] ) ? (float) $v['grid_gap'] : ( $portfolio ? 20 : 40 );
		$cols  = max( 1, min( 6, $cols ) );
		$eq    = isset( $v['equal'] ) && '1' === (string) $v['equal'];
		$boxed = in_array( $layout, array( 'grid', 'masonry', 'timeline' ), true );
		$css   = $ul . '{list-style:none;padding-left:0}';

		switch ( $layout ) {
			case 'grid':
				$css .= $ul . '{display:-ms-grid!important;display:grid!important;grid-template-columns:repeat(' . $cols . ',minmax(0,1fr));gap:' . $gap . 'px;-webkit-box-align:' . ( $eq ? 'stretch' : 'start' ) . ';-ms-flex-align:' . ( $eq ? 'stretch' : 'start' ) . ';align-items:' . ( $eq ? 'stretch' : 'start' ) . '}' . $li . '{margin:0!important}';
				$css .= '@media(max-width:781px){' . $ul . '{grid-template-columns:1fr}}';
				break;

			case 'masonry':
				$c    = $portfolio ? max( 1, $cols ) : max( 2, $cols );
				$css .= $ul . '{display:block!important;-webkit-column-count:' . $c . ';-moz-column-count:' . $c . ';column-count:' . $c . ';-webkit-column-gap:' . $gap . 'px;-moz-column-gap:' . $gap . 'px;column-gap:' . $gap . 'px}' . $li . '{display:inline-block;width:100%;margin:0 0 ' . $gap . 'px!important;-webkit-column-break-inside:avoid;page-break-inside:avoid;break-inside:avoid}';
				$css .= '@media(max-width:781px){' . $ul . '{-webkit-column-count:1;-moz-column-count:1;column-count:1}}';
				break;

			case 'timeline':
				$css .= $ul . '{position:relative;display:-ms-grid!important;display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));-webkit-column-gap:80px;-moz-column-gap:80px;column-gap:80px;row-gap:' . $gap . 'px;-webkit-box-align:start;-ms-flex-align:start;align-items:start}';
				$css .= $ul . '::before{content:"";position:absolute;top:0;bottom:0;left:50%;border-left:1px solid rgba(128,128,128,.35)}' . $li . '{position:relative;margin:0!important}' . self::scope( $scopes, ' .wp-block-post-template>li:nth-child(even)' ) . '{margin-top:80px!important}';
				$css .= '@media(max-width:781px){' . $ul . '{grid-template-columns:1fr}' . $ul . '::before{display:none}' . self::scope( $scopes, ' .wp-block-post-template>li:nth-child(even)' ) . '{margin-top:0!important}}';
				break;

			case 'medium':
			case 'medium_alternate':
				$css .= $li . '{display:-ms-grid;display:grid;grid-template-columns:minmax(0,2fr) minmax(0,3fr);-webkit-column-gap:25px;-moz-column-gap:25px;column-gap:25px;-ms-flex-line-pack:start;align-content:start}' . $kids . '{grid-column:2}' . $img . '{grid-column:1;grid-row:1/span 9;margin:0}' . self::scope( $scopes, ' .wp-block-post-template>li+li' ) . '{margin-top:50px}';
				$css .= '@media(max-width:781px){' . $li . '{grid-template-columns:1fr}' . $kids . ',' . $img . '{grid-column:1;grid-row:auto}}';
				break;

			default:
				$css .= self::scope( $scopes, ' .wp-block-post-template>li+li' ) . '{margin-top:50px}';
		}

		if ( in_array( $layout, array( 'large_alternate', 'medium_alternate' ), true ) ) {
			$css .= self::scope( $scopes, ' .weelloow-datebox' ) . '{display:block}' . ( 'large_alternate' === $layout ? $li . '{display:flow-root}' . self::scope( $scopes, ' .weelloow-datebox' ) . '{float:left;margin:0 20px 10px 0}' : '' );
		}

		if ( 'timeline' === $layout ) {
			$css .= self::scope( $scopes, ' .weelloow-timeline-date' ) . '{display:inline-block}';
		}

		if ( $boxed ) {
			$fallback = $portfolio ? array( '25px', '25px', '25px', '25px' ) : array( '30px', '25px', '20px', '25px' );
			$p        = self::sides( isset( $v['card_pad'] ) ? (string) $v['card_pad'] : '', $fallback );
			$box      = ! $portfolio || ( isset( $v['text_layout'] ) && 'boxed' === (string) $v['text_layout'] );

			if ( $box ) {
				$css .= $li . '{padding:' . implode( ' ', $p ) . ';border:1px solid rgba(128,128,128,.2);-webkit-box-sizing:border-box;box-sizing:border-box}';
				$css .= $img . '{margin:calc(-1 * ' . $p[0] . ') calc(-1 * ' . $p[1] . ') ' . $p[0] . ' calc(-1 * ' . $p[3] . ')!important}';
			}
		}

		$align = isset( $v['text_align'] ) ? (string) $v['text_align'] : '';

		if ( in_array( $align, array( 'left', 'center', 'right' ), true ) && ( $boxed || $portfolio ) ) {
			$css .= $li . '{text-align:' . $align . '}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Blog values. */
	public static function blog_css( array $v ): string {
		$cols  = isset( $v['columns'] ) && is_numeric( $v['columns'] ) ? (int) $v['columns'] : 3;
		$acols = isset( $v['archive_columns'] ) && is_numeric( $v['archive_columns'] ) && (int) $v['archive_columns'] > 0 ? (int) $v['archive_columns'] : $cols;
		$css   = self::list_css( array( 'body.blog' ), isset( $v['layout'] ) ? (string) $v['layout'] : 'large', $cols, $v );
		$css  .= self::list_css( array( self::ARCH ), isset( $v['archive_layout'] ) ? (string) $v['archive_layout'] : 'large', $acols, $v );

		if ( isset( $v['comments'] ) && '1' !== (string) $v['comments'] ) {
			$css .= 'body.single-post .wp-block-comments,body.single-post .wp-block-post-comments-form{display:none}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Portfolio values. */
	public static function portfolio_css( array $v ): string {
		$layout = isset( $v['layout'] ) && 'masonry' === (string) $v['layout'] ? 'masonry' : 'grid';
		$cols   = isset( $v['columns'] ) && is_numeric( $v['columns'] ) ? (int) $v['columns'] : 1;
		$css    = self::list_css( self::PF, $layout, $cols, $v, true );
		$li     = self::scope( self::PF, ' .wp-block-post-template>li' );
		$kids   = self::scope( self::PF, ' .wp-block-post-template>li>*' );
		$img    = self::scope( self::PF, ' .wp-block-post-template>li>.wp-block-post-featured-image' );

		if ( isset( $v['image_size'] ) && 'cropped' === (string) $v['image_size'] ) {
			$ratio = isset( $v['image_ratio'] ) && '' !== (string) $v['image_ratio'] ? (string) $v['image_ratio'] : '4/3';
			$css  .= self::scope( self::PF, ' .wp-block-post-featured-image img' ) . '{width:100%;aspect-ratio:' . $ratio . ';-o-object-fit:cover;object-fit:cover}';
		} else {
			$css .= self::scope( self::PF, ' .wp-block-post-featured-image img' ) . '{aspect-ratio:auto!important;height:auto}';
		}

		if ( isset( $v['text_position'] ) && 'floated' === (string) $v['text_position'] ) {
			$css .= $li . '{display:-ms-grid;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);-webkit-column-gap:30px;-moz-column-gap:30px;column-gap:30px;-ms-flex-line-pack:start;align-content:start}' . $kids . '{grid-column:2}' . $img . '{grid-column:1;grid-row:1/span 9;margin:0!important}';
			$css .= '@media(max-width:781px){' . $li . '{grid-template-columns:1fr}' . $kids . ',' . $img . '{grid-column:1;grid-row:auto}}';
		}

		if ( isset( $v['comments'] ) && '1' !== (string) $v['comments'] ) {
			$css .= 'body.single-weelloow_portfolio .wp-block-comments,body.single-weelloow_portfolio .wp-block-post-comments-form{display:none}';
		}

		return $css;
	}

	/** @param array<int,array<string,mixed>> $blocks Parsed blocks. */
	private static function has_block( array $blocks, string $name ): bool {
		foreach ( $blocks as $b ) {
			if ( isset( $b['blockName'] ) && $name === $b['blockName'] ) {
				return true;
			}

			if ( ! empty( $b['innerBlocks'] ) && self::has_block( (array) $b['innerBlocks'], $name ) ) {
				return true;
			}
		}

		return false;
	}

	/** Featured image markup (empty when the post has none). */
	public static function image( int $id, bool $link, string $size = 'large', bool $blank = false ): string {
		return Extras::image( $id, $link, $size, $blank );
	}

	/**
	 * Meta line: author, date, categories, comments, tags.
	 *
	 * @param array<string,mixed> $v Blog values.
	 */
	public static function meta_html( int $id, array $v ): string {
		if ( isset( $v['show_meta'] ) && '1' !== (string) $v['show_meta'] ) {
			return '';
		}

		$on    = static function ( string $k ) use ( $v ): bool {
			return ! isset( $v[ $k ] ) || '1' === (string) $v[ $k ];
		};
		$parts = array();

		if ( $on( 'meta_author' ) ) {
			$author  = (int) get_post_field( 'post_author', $id );
			$parts[] = '<span class="wp-block-post-author-name weelloow-meta__author">' . sprintf( /* translators: %s: author link */ esc_html__( 'By %s', 'wee-core' ), '<a href="' . esc_url( get_author_posts_url( $author ) ) . '">' . esc_html( (string) get_the_author_meta( 'display_name', $author ) ) . '</a>' ) . '</span>';
		}

		if ( $on( 'meta_date' ) ) {
			$parts[] = '<span class="wp-block-post-date weelloow-meta__date"><time datetime="' . esc_attr( (string) get_the_date( 'c', $id ) ) . '">' . esc_html( (string) get_the_date( '', $id ) ) . '</time></span>';
		}

		if ( $on( 'meta_cats' ) ) {
			$cats = get_the_category_list( ', ', '', $id );

			if ( is_string( $cats ) && '' !== $cats ) {
				$parts[] = '<span class="wp-block-post-terms taxonomy-category weelloow-meta__cats">' . $cats . '</span>';
			}
		}

		if ( $on( 'meta_comments' ) && ( comments_open( $id ) || get_comments_number( $id ) > 0 ) ) {
			$n       = (int) get_comments_number( $id );
			$parts[] = '<span class="wp-block-post-comments-count weelloow-meta__comments"><a href="' . esc_url( (string) get_comments_link( $id ) ) . '">' . esc_html( sprintf( /* translators: %s: number of comments */ _n( '%s Comment', '%s Comments', $n, 'wee-core' ), number_format_i18n( $n ) ) ) . '</a></span>';
		}

		if ( isset( $v['meta_tags'] ) && '1' === (string) $v['meta_tags'] ) {
			$tags = get_the_tag_list( '', ', ', '', $id );

			if ( is_string( $tags ) && '' !== $tags ) {
				$parts[] = '<span class="wp-block-post-terms taxonomy-post_tag weelloow-meta__tags">' . $tags . '</span>';
			}
		}

		return array() === $parts ? '' : '<div class="weelloow-meta">' . implode( '<span class="weelloow-meta__sep" aria-hidden="true">|</span>', $parts ) . '</div>';
	}

	/**
	 * Excerpt that keeps its HTML (Strip HTML from Excerpt off).
	 */
	public static function html_excerpt( string $html, int $words, string $more ): string {
		$html   = preg_replace( '#<(script|style)[^>]*>.*?</\1>#is', '', $html );
		$parts  = preg_split( '/(<[^>]+>)/', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
		$out    = '';
		$count  = 0;
		$cut    = false;

		foreach ( is_array( $parts ) ? $parts : array() as $part ) {
			if ( '' !== $part && '<' === $part[0] ) {
				$out .= $part;
				continue;
			}

			$tokens = preg_split( '/(\s+)/u', $part, -1, PREG_SPLIT_DELIM_CAPTURE );

			foreach ( is_array( $tokens ) ? $tokens : array() as $tok ) {
				if ( '' !== trim( $tok ) ) {
					if ( $count >= $words ) {
						$cut = true;
						break 2;
					}

					++$count;
				}

				$out .= $tok;
			}
		}

		return force_balance_tags( rtrim( $out ) . ( $cut ? $more : '' ) );
	}

	/** @param array<string,mixed> $v Blog values. */
	private static function datebox( int $id, array $v ): string {
		$day = isset( $v['alt_day'] ) && '' !== (string) $v['alt_day'] ? (string) $v['alt_day'] : 'j';
		$my  = isset( $v['alt_month_year'] ) && '' !== (string) $v['alt_month_year'] ? (string) $v['alt_month_year'] : 'm, Y';

		return '<div class="weelloow-datebox"><span class="weelloow-datebox__day">' . esc_html( (string) get_the_date( $day, $id ) ) . '</span><span class="weelloow-datebox__my">' . esc_html( (string) get_the_date( $my, $id ) ) . '</span></div>';
	}

	/** @param array<string,mixed> $v Blog values. */
	private static function timeline_label( int $id, array $v ): string {
		$f     = isset( $v['timeline_date'] ) && '' !== (string) $v['timeline_date'] ? (string) $v['timeline_date'] : 'F Y';
		$label = (string) get_the_date( $f, $id );

		if ( $label === self::$month ) {
			return '';
		}

		self::$month = $label;

		return '<div class="weelloow-timeline-date">' . esc_html( $label ) . '</div>';
	}

	/** Current list layout for the blog page or a blog archive. @param array<string,mixed> $v Blog values. */
	public static function current_layout( array $v ): string {
		$key = is_home() ? 'layout' : 'archive_layout';

		return isset( $v[ $key ] ) ? (string) $v[ $key ] : 'large';
	}

	/**
	 * Post template item: featured image, date box, timeline label, meta.
	 *
	 * @param array<string,mixed> $b Blog values.
	 * @param array<string,mixed> $p Portfolio values.
	 */
	public static function list_title( string $html, int $id, array $b, array $p ): string {
		if ( is_search() ) {
			return SearchX::title( $html, $id );
		}

		$type = get_post_type( $id );

		if ( 'post' === $type && self::is_blog_list() ) {
			$layout = self::current_layout( $b );
			$pre    = 'timeline' === $layout ? self::timeline_label( $id, $b ) : '';
			$pre   .= ( ! isset( $b['show_featured'] ) || '1' === (string) $b['show_featured'] ) && empty( self::$tpl['core/post-featured-image'] ) ? self::image( $id, true ) : '';
			$pre   .= in_array( $layout, array( 'large_alternate', 'medium_alternate' ), true ) ? self::datebox( $id, $b ) : '';
			$post   = empty( self::$tpl['core/post-date'] ) ? self::meta_html( $id, $b ) : '';

			return $pre . $html . $post;
		}

		if ( 'weelloow_portfolio' === $type && self::is_pf_list() ) {
			$blank   = isset( $p['new_window'] ) && '1' === (string) $p['new_window'];
			$img     = empty( self::$tpl['core/post-featured-image'] ) ? self::image( $id, true, 'large', $blank ) : '';
			$show    = isset( $p['title_display'] ) ? (string) $p['title_display'] : 'all';
			$no_text = isset( $p['text_layout'] ) && 'no_text' === (string) $p['text_layout'];

			if ( $blank ) {
				$html = str_replace( '<a href=', '<a target="_blank" rel="noopener" href=', $html );
			}

			$custom = PortfolioMeta::get( $id, 'link_url' );

			if ( '' !== $custom ) {
				$html = str_replace( 'href="' . esc_url( (string) get_permalink( $id ) ) . '"', 'href="' . esc_url( $custom ) . '"', $html );
			}

			if ( $no_text ) {
				return $img;
			}

			$terms = get_the_term_list( $id, 'weelloow_portfolio_cat', '<div class="weelloow-pf-terms">', ', ', '</div>' );
			$terms = is_string( $terms ) ? $terms : '';
			$title = in_array( $show, array( 'all', 'title' ), true ) ? $html : '';
			$terms = in_array( $show, array( 'all', 'cats' ), true ) ? $terms : '';

			return $img . $title . $terms;
		}

		return $html;
	}

	/**
	 * Post excerpt block in a list: full content, no text, or HTML kept.
	 *
	 * @param array<string,mixed> $b Blog values.
	 * @param array<string,mixed> $p Portfolio values.
	 */
	public static function list_excerpt( string $html, int $id, array $b, array $p ): string {
		if ( is_search() ) {
			return SearchX::excerpt( $html, $id );
		}

		$type = get_post_type( $id );

		if ( 'post' === $type && self::is_blog_list() ) {
			$v = $b;
		} elseif ( 'weelloow_portfolio' === $type && self::is_pf_list() ) {
			$v = $p;

			if ( isset( $p['text_layout'] ) && 'no_text' === (string) $p['text_layout'] ) {
				return '';
			}
		} else {
			return $html;
		}

		$mode = isset( $v['content_display'] ) ? (string) $v['content_display'] : 'excerpt';

		if ( in_array( $mode, array( 'hide', 'no_text' ), true ) ) {
			return '';
		}

		$raw = (string) get_post_field( 'post_content', $id );

		if ( 'full_content' === $mode ) {
			return '<div class="wp-block-post-excerpt weelloow-full-content">' . apply_filters( 'the_content', $raw ) . '</div>';
		}

		if ( isset( $v['strip_html'] ) && '0' === (string) $v['strip_html'] && ! has_excerpt( $id ) ) {
			$words = isset( $v['excerpt_length'] ) && (int) $v['excerpt_length'] > 0 ? (int) $v['excerpt_length'] : 55;
			$body  = wp_kses_post( strip_shortcodes( excerpt_remove_blocks( $raw ) ) );

			return '<div class="wp-block-post-excerpt"><div class="wp-block-post-excerpt__excerpt">' . self::html_excerpt( wpautop( $body ), $words, (string) apply_filters( 'excerpt_more', ' [&hellip;]' ) ) . '</div></div>';
		}

		return $html;
	}

	/**
	 * Single post title: featured image above or below, meta below the title, title off.
	 *
	 * @param array<string,mixed> $b Blog values.
	 */
	public static function single_title( string $html, int $id, array $b ): string {
		$pos  = isset( $b['post_title'] ) ? (string) $b['post_title'] : 'below';
		$img  = ( ! isset( $b['featured_single'] ) || '1' === (string) $b['featured_single'] ) ? Gallery::html( Gallery::ids( $id ) ) : '';
		$meta = isset( $b['meta_position'] ) && 'below_title' === (string) $b['meta_position'] ? self::meta_html( $id, $b ) : '';
		$head = 'disabled' === $pos ? '' : $html;

		return 'above' === $pos ? $head . $meta . $img : $img . $head . $meta;
	}

	/**
	 * Single project content: featured image, description title, project details, share, related.
	 *
	 * @param array<string,mixed> $p Portfolio values.
	 * @param array<string,mixed> $s Social values.
	 */
	public static function project( string $html, int $id, array $p, array $s ): string {
		$map  = array( 'first_image' => 'first_image', 'desc_title' => 'desc_title', 'details' => 'details', 'show_author' => 'author', 'show_share' => 'share', 'show_related' => 'related' );
		$on   = static function ( string $k, bool $def ) use ( $p, $id, $map ): bool {
			$global = isset( $p[ $k ] ) ? '1' === (string) $p[ $k ] : $def;

			return isset( $map[ $k ] ) ? PortfolioMeta::show( $id, $map[ $k ], $global ) : $global;
		};
		$ids  = $on( 'featured_single', true ) ? Gallery::ids( $id ) : array();

		if ( ! $on( 'first_image', true ) && has_post_thumbnail( $id ) ) {
			array_shift( $ids );
		}

		$img  = Gallery::html( $ids );
		$wmeta = PortfolioMeta::get( $id, 'image_width' );
		$half  = '' !== $img && ( '' !== $wmeta ? 'half' === $wmeta : isset( $p['image_width'] ) && 'half' === (string) $p['image_width'] );
		$video = PortfolioMeta::get( $id, 'video' );
		$vurl  = PortfolioMeta::get( $id, 'video_url' );
		$img   = '' !== $video ? '<div class="weelloow-project__video">' . $video . '</div>' . $img : $img;
		$img  .= '' !== $vurl && '' === $video ? '<p class="weelloow-project__videolink"><a href="' . esc_url( $vurl ) . '" target="_blank" rel="noopener">' . esc_html__( 'Watch the video', 'wee-core' ) . '</a></p>' : '';
		$desc = $on( 'desc_title', true ) ? '<h3 class="weelloow-project__heading">' . esc_html__( 'Project Description', 'wee-core' ) . '</h3>' : '';
		$det  = '';

		if ( $on( 'details', true ) ) {
			$rows  = '';
			$terms = get_the_term_list( $id, 'weelloow_portfolio_cat', '', ', ', '' );

			if ( is_string( $terms ) && '' !== $terms ) {
				$rows .= '<div class="weelloow-project__row"><h4>' . esc_html__( 'Categories:', 'wee-core' ) . '</h4><div>' . $terms . '</div></div>';
			}

			foreach ( array( 'weelloow_portfolio_skill' => __( 'Skills:', 'wee-core' ), 'weelloow_portfolio_tag' => __( 'Tags:', 'wee-core' ) ) as $tax => $label ) {
				$list = get_the_term_list( $id, $tax, '', ', ', '' );

				if ( is_string( $list ) && '' !== $list ) {
					$rows .= '<div class="weelloow-project__row"><h4>' . esc_html( $label ) . '</h4><div>' . $list . '</div></div>';
				}
			}

			$purl = PortfolioMeta::get( $id, 'project_url' );

			if ( '' !== $purl ) {
				$ptxt  = PortfolioMeta::get( $id, 'project_text' );
				$rows .= '<div class="weelloow-project__row"><h4>' . esc_html__( 'Project URL:', 'wee-core' ) . '</h4><div><a href="' . esc_url( $purl ) . '" target="_blank" rel="noopener">' . esc_html( '' !== $ptxt ? $ptxt : $purl ) . '</a></div></div>';
			}

			$curl = PortfolioMeta::get( $id, 'copy_url' );
			$ctxt = PortfolioMeta::get( $id, 'copy_text' );

			if ( '' !== $curl || '' !== $ctxt ) {
				$rows .= '<div class="weelloow-project__row"><h4>' . esc_html__( 'Copyright:', 'wee-core' ) . '</h4><div>' . ( '' !== $curl ? '<a href="' . esc_url( $curl ) . '" target="_blank" rel="noopener">' . esc_html( '' !== $ctxt ? $ctxt : $curl ) . '</a>' : esc_html( $ctxt ) ) . '</div></div>';
			}

			if ( $on( 'show_author', false ) ) {
				$author = (int) get_post_field( 'post_author', $id );
				$rows  .= '<div class="weelloow-project__row"><h4>' . esc_html__( 'By:', 'wee-core' ) . '</h4><div><a href="' . esc_url( get_author_posts_url( $author ) ) . '">' . esc_html( (string) get_the_author_meta( 'display_name', $author ) ) . '</a></div></div>';
			}

			$det = '<div class="weelloow-project__details"><h3 class="weelloow-project__heading">' . esc_html__( 'Project Details', 'wee-core' ) . '</h3>' . $rows . '</div>';
		}

		$out = '<div class="weelloow-project' . ( $half ? ' weelloow-project--half' : '' ) . ( '' !== $det ? ' has-details' : '' ) . '">' . ( '' !== $img ? '<div class="weelloow-project__media">' . $img . '</div>' : '' ) . '<div class="weelloow-project__body"><div class="weelloow-project__desc">' . $desc . $html . '</div>' . $det . '</div></div>';

		if ( $on( 'show_share', true ) ) {
			$out .= Social::share_html( $s, (string) get_permalink( $id ), (string) get_the_title( $id ) );
		}

		if ( PortfolioMeta::show( $id, 'pn_nav', true ) ) {
			$prev = get_adjacent_post( false, '', true, 'weelloow_portfolio_cat' );
			$next = get_adjacent_post( false, '', false, 'weelloow_portfolio_cat' );
			$nav  = ( $prev instanceof \WP_Post ? '<a class="weelloow-project__prev" rel="prev" href="' . esc_url( (string) get_permalink( $prev ) ) . '">&larr; ' . esc_html( get_the_title( $prev ) ) . '</a>' : '' )
				. ( $next instanceof \WP_Post ? '<a class="weelloow-project__next" rel="next" href="' . esc_url( (string) get_permalink( $next ) ) . '">' . esc_html( get_the_title( $next ) ) . ' &rarr;</a>' : '' );
			$out .= '' !== $nav ? '<nav class="weelloow-project__pn" aria-label="' . esc_attr__( 'Project navigation', 'wee-core' ) . '">' . $nav . '</nav>' : '';
		}

		if ( $on( 'show_related', true ) ) {
			$out .= self::related( $id, 'weelloow_portfolio', 'weelloow_portfolio_cat', __( 'Related Projects', 'wee-core' ), 3 );
		}

		return $out;
	}

	/** Related items sharing a term. */
	public static function related( int $id, string $type, string $tax, string $title, int $count ): string {
		return Extras::related( $id, $type, $tax, $title );
	}

	/** Hooks for blog and portfolio output. Static callbacks, so adding them twice keeps one copy. */
	public static function boot(): void {
		add_filter( 'render_block_data', array( self::class, 'f_data' ) );
		add_filter( 'render_block_core/post-template', array( self::class, 'f_tpl_done' ), 1 );
		add_filter( 'render_block_core/post-title', array( self::class, 'f_title' ), 10, 3 );
		add_filter( 'render_block_core/post-excerpt', array( self::class, 'f_excerpt' ), 10, 3 );
		add_filter( 'render_block_core/post-content', array( self::class, 'f_project' ), 10, 3 );
		add_filter( 'the_content', array( self::class, 'f_single' ), 15 );
		add_filter( 'comments_open', array( self::class, 'f_comments' ), 99, 2 );
		add_filter( 'excerpt_length', array( self::class, 'f_pf_length' ), 100 );
	}

	/** @param mixed $parsed Parsed block. @return mixed */
	public static function f_data( $parsed ) {
		if ( is_array( $parsed ) && isset( $parsed['blockName'] ) && 'core/post-template' === $parsed['blockName'] ) {
			$inner       = isset( $parsed['innerBlocks'] ) ? (array) $parsed['innerBlocks'] : array();
			self::$tpl   = array(
				'core/post-featured-image' => self::has_block( $inner, 'core/post-featured-image' ),
				'core/post-date'           => self::has_block( $inner, 'core/post-date' ),
			);
			self::$month = '';
			++self::$depth;
		}

		return $parsed;
	}

	/** @param mixed $html Post Template html. @return mixed */
	public static function f_tpl_done( $html ) {
		self::$depth = max( 0, self::$depth - 1 );

		return $html;
	}

	/** True while a Post Template (query loop) renders its items. */
	public static function in_list(): bool {
		return self::$depth > 0;
	}

	/** @param mixed $instance Block instance. @return array<string,mixed> */
	private static function ctx( $instance ): array {
		return is_object( $instance ) && isset( $instance->context ) && is_array( $instance->context ) ? $instance->context : array();
	}

	/** @param mixed $html Block html. @param mixed $parsed Parsed block. @param mixed $instance Block instance. @return mixed */
	public static function f_title( $html, $parsed = null, $instance = null ) {
		if ( ! is_string( $html ) || is_admin() ) {
			return $html;
		}

		$ctx = self::ctx( $instance );
		$id  = isset( $ctx['postId'] ) ? (int) $ctx['postId'] : (int) get_the_ID();
		$all = Store::values();
		$b   = isset( $all['blog'] ) ? $all['blog'] : array();
		$p   = isset( $all['portfolio'] ) ? $all['portfolio'] : array();

		if ( isset( $ctx['queryId'] ) || self::in_list() ) {
			return self::list_title( $html, $id, $b, $p );
		}

		if ( is_singular( 'post' ) && $id === (int) get_queried_object_id() ) {
			return self::single_title( $html, $id, $b );
		}

		return $html;
	}

	/** @param mixed $html Block html. @param mixed $parsed Parsed block. @param mixed $instance Block instance. @return mixed */
	public static function f_excerpt( $html, $parsed = null, $instance = null ) {
		$ctx = self::ctx( $instance );

		if ( ! is_string( $html ) || is_admin() || ! ( isset( $ctx['queryId'] ) || self::in_list() ) ) {
			return $html;
		}

		$all = Store::values();

		return self::list_excerpt( $html, isset( $ctx['postId'] ) ? (int) $ctx['postId'] : (int) get_the_ID(), isset( $all['blog'] ) ? $all['blog'] : array(), isset( $all['portfolio'] ) ? $all['portfolio'] : array() );
	}

	/** @param mixed $html Block html. @param mixed $parsed Parsed block. @param mixed $instance Block instance. @return mixed */
	public static function f_project( $html, $parsed = null, $instance = null ) {
		if ( ! is_string( $html ) || is_admin() || ! is_singular( 'weelloow_portfolio' ) ) {
			return $html;
		}

		$ctx = self::ctx( $instance );
		$id  = isset( $ctx['postId'] ) ? (int) $ctx['postId'] : (int) get_the_ID();

		if ( $id !== (int) get_queried_object_id() ) {
			return $html;
		}

		$all = Store::values();

		return self::project( $html, $id, isset( $all['portfolio'] ) ? $all['portfolio'] : array(), isset( $all['social'] ) ? $all['social'] : array() );
	}

	/** Single post: meta below the article and the sharing box. @param mixed $content Content. @return mixed */
	public static function f_single( $content ) {
		if ( ! is_string( $content ) || ! is_singular( 'post' ) || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || get_the_ID() !== get_queried_object_id() ) {
			return $content;
		}

		$all = Store::values();
		$b   = isset( $all['blog'] ) ? $all['blog'] : array();
		$out = $content;

		if ( ! isset( $b['meta_position'] ) || 'below_article' === (string) $b['meta_position'] ) {
			$out .= self::meta_html( (int) get_the_ID(), $b );
		}

		if ( isset( $b['share_box'] ) && '1' === (string) $b['share_box'] ) {
			$out .= Social::share_html( isset( $all['social'] ) ? $all['social'] : array(), (string) get_permalink(), (string) get_the_title() );
		}

		return $out;
	}

	/** @param mixed $open Open. @param mixed $post_id Post id. @return mixed */
	public static function f_comments( $open, $post_id = 0 ) {
		$type = get_post_type( (int) $post_id );
		$all  = Store::values();

		if ( 'post' === $type && isset( $all['blog']['comments'] ) && '1' !== (string) $all['blog']['comments'] ) {
			return false;
		}

		if ( 'weelloow_portfolio' === $type ) {
			$global = ! isset( $all['portfolio']['comments'] ) || '1' === (string) $all['portfolio']['comments'];

			if ( ! PortfolioMeta::show( (int) $post_id, 'comments', $global ) ) {
				return false;
			}
		}

		return $open;
	}

	/** @param mixed $len Length. @return mixed */
	public static function f_pf_length( $len ) {
		if ( ! self::is_pf_list() ) {
			return $len;
		}

		$n = (int) Store::get( 'portfolio', 'excerpt_length' );

		return $n > 0 ? $n : $len;
	}
}
