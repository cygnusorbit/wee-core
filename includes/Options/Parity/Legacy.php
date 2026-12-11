<?php
/**
 * Maps values saved by older Header options onto the Avada-style fields (read-time, never destructive).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Legacy {

	/** Old slot value => new slot value. Values that are already valid today are not listed. */
	private const SLOT = array(
		'contact' => 'contact_info',
		'social'  => 'social_links',
		'none'    => 'leave_empty',
		''        => 'leave_empty',
	);

	/** Old content-1/2 choices that no longer exist for those slots. */
	private const ONLY_TOP = array( 'tagline', 'search', 'banner', 'tagline_and_search' );

	/**
	 * @param array<string,mixed> $h Saved header values.
	 * @return array<string,mixed>
	 */
	public static function header( array $h ): array {
		foreach ( array( 'slot_left', 'slot_right' ) as $k ) {
			if ( ! array_key_exists( $k, $h ) ) {
				continue;
			}

			$v = (string) $h[ $k ];

			if ( isset( self::SLOT[ $v ] ) ) {
				$h[ $k ] = self::SLOT[ $v ];
			} elseif ( in_array( $v, self::ONLY_TOP, true ) ) {
				$h[ $k ] = 'leave_empty';
			}
		}

		if ( isset( $h['slot_below'] ) && in_array( (string) $h['slot_below'], array( 'contact', 'social', 'contact_info', 'social_links', 'navigation' ), true ) ) {
			$h['slot_below'] = 'none';
		}

		if ( ! array_key_exists( 'padding', $h ) && ( isset( $h['pad_top'] ) || isset( $h['pad_bottom'] ) || isset( $h['pad_side'] ) ) ) {
			$top  = isset( $h['pad_top'] ) ? (string) $h['pad_top'] : '16px';
			$bot  = isset( $h['pad_bottom'] ) ? (string) $h['pad_bottom'] : '16px';
			$side = isset( $h['pad_side'] ) ? (string) $h['pad_side'] : '';

			$h['padding'] = $top . '|' . $side . '|' . $bot . '|' . $side;
		}

		if ( ! array_key_exists( 'sticky_mobile', $h ) && array_key_exists( 'sticky_off_mobile', $h ) && ! empty( $h['sticky'] ) ) {
			$on                  = empty( $h['sticky_off_mobile'] ) ? '1' : '';
			$h['sticky_mobile']  = $on;
			$h['sticky_tablet']  = array_key_exists( 'sticky_tablet', $h ) ? $h['sticky_tablet'] : $on;
		}

		if ( isset( $h['side_width'] ) && ! is_numeric( $h['side_width'] ) ) {
			$n = (float) $h['side_width'];

			if ( $n > 0 ) {
				$h['side_width'] = (string) $n;
			} else {
				unset( $h['side_width'] );
			}
		}

		return $h;
	}

	/**
	 * Old logo values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $l Saved logo values.
	 * @return array<string,mixed>
	 */
	public static function logo( array $l ): array {
		if ( ! array_key_exists( 'margin', $l ) && ( isset( $l['margin_top'] ) || isset( $l['margin_bottom'] ) || isset( $l['logo_margin_x'] ) ) ) {
			$top = isset( $l['margin_top'] ) ? (string) $l['margin_top'] : '';
			$bot = isset( $l['margin_bottom'] ) ? (string) $l['margin_bottom'] : '';
			$x   = isset( $l['logo_margin_x'] ) ? (string) $l['logo_margin_x'] : '';

			if ( '' !== $top . $bot . $x ) {
				$l['margin'] = $top . '|' . $x . '|' . $bot . '|' . $x;
			}
		}

		if ( isset( $l['logo_align'] ) && '' === (string) $l['logo_align'] ) {
			unset( $l['logo_align'] );
		}

		return $l;
	}

	/**
	 * Old title bar values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $t Saved title bar values.
	 * @return array<string,mixed>
	 */
	public static function titlebar( array $t ): array {
		if ( ! array_key_exists( 'headings', $t ) && isset( $t['hide_title'] ) ) {
			$t['headings'] = '1' === (string) $t['hide_title'] ? '0' : '1';
		}

		return $t;
	}

	/**
	 * Old breadcrumb values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $b Saved breadcrumb values.
	 * @return array<string,mixed>
	 */
	public static function breadcrumbs( array $b ): array {
		$slugs = array( 'slash' => '/', 'gt' => '>', 'raquo' => "\u{BB}", 'dash' => "\u{2013}" );

		if ( isset( $b['separator'] ) && isset( $slugs[ (string) $b['separator'] ] ) ) {
			$b['separator'] = isset( $b['sep_custom'] ) && '' !== trim( (string) $b['sep_custom'] ) ? (string) $b['sep_custom'] : $slugs[ (string) $b['separator'] ];
		}

		if ( ! array_key_exists( 'on_mobile', $b ) && ( isset( $b['hide_mobile'] ) || isset( $b['enabled'] ) ) ) {
			$b['on_mobile'] = isset( $b['hide_mobile'] ) && '1' === (string) $b['hide_mobile'] ? '0' : '1';
		}

		return $b;
	}

	/**
	 * Old sliding bar values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $s Saved sliding bar values.
	 * @return array<string,mixed>
	 */
	public static function sliding( array $s ): array {
		if ( ! array_key_exists( 'on_mobile', $s ) && ( isset( $s['hide_mobile'] ) || isset( $s['enabled'] ) ) ) {
			$s['on_mobile'] = '1' === (string) ( $s['enabled'] ?? '' ) && ! ( isset( $s['hide_mobile'] ) && '1' === (string) $s['hide_mobile'] ) ? '1' : '0';
		}

		if ( isset( $s['padding'] ) && '' !== (string) $s['padding'] && false === strpos( (string) $s['padding'], '|' ) ) {
			$p            = (string) $s['padding'];
			$s['padding'] = $p . '|' . $p . '|' . $p . '|' . $p;
		}

		if ( isset( $s['text_align'] ) && '' === (string) $s['text_align'] ) {
			unset( $s['text_align'] );
		}

		return $s;
	}

	/**
	 * Old footer values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $f Saved footer values.
	 * @return array<string,mixed>
	 */
	public static function footer( array $f ): array {
		$fx  = isset( $f['parallax'] ) && '1' === (string) $f['parallax'];
		$map = array(
			''       => $fx ? 'footer_area_bg_parallax' : 'none',
			'reveal' => 'footer_parallax_effect',
			'sticky' => $fx ? 'footer_sticky_with_parallax_bg_image' : 'footer_sticky',
		);

		if ( isset( $f['effect'] ) && isset( $map[ (string) $f['effect'] ] ) ) {
			$f['effect'] = $map[ (string) $f['effect'] ];
		} elseif ( ! isset( $f['effect'] ) && $fx ) {
			$f['effect'] = 'footer_area_bg_parallax';
		}

		if ( ! array_key_exists( 'padding', $f ) && ( isset( $f['pad_top'] ) || isset( $f['pad_bottom'] ) || isset( $f['pad_x'] ) ) ) {
			$x            = isset( $f['pad_x'] ) ? (string) $f['pad_x'] : '';
			$f['padding'] = ( isset( $f['pad_top'] ) ? (string) $f['pad_top'] : '32px' ) . '|' . $x . '|' . ( isset( $f['pad_bottom'] ) ? (string) $f['pad_bottom'] : '32px' ) . '|' . $x;
		}

		foreach ( array( 'border_width', 'divider_size' ) as $k ) {
			if ( isset( $f[ $k ] ) && '' !== (string) $f[ $k ] && ! is_numeric( $f[ $k ] ) ) {
				$f[ $k ] = (string) (float) $f[ $k ];
			}
		}

		if ( ! array_key_exists( 'copy_center', $f ) && isset( $f['copy_align'] ) ) {
			$f['copy_center'] = 'center' === (string) $f['copy_align'] ? '1' : '0';
		}

		if ( isset( $f['copy_pad'] ) && '' !== (string) $f['copy_pad'] && false === strpos( (string) $f['copy_pad'], '|' ) ) {
			$p             = preg_split( '/\s+/', trim( (string) $f['copy_pad'] ) );
			$f['copy_pad'] = $p[0] . '||' . ( isset( $p[1] ) ? $p[1] : $p[0] ) . '|';
		}

		foreach ( array( 'bg_repeat', 'bg_position', 'divider_style' ) as $k ) {
			if ( isset( $f[ $k ] ) && '' === (string) $f[ $k ] ) {
				unset( $f[ $k ] );
			}
		}

		return $f;
	}

	/**
	 * Old background values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $b Saved background values.
	 * @return array<string,mixed>
	 */
	public static function background( array $b ): array {
		if ( ! array_key_exists( 'pattern_on', $b ) && isset( $b['pattern'] ) ) {
			$b['pattern_on'] = '' === (string) $b['pattern'] ? '0' : '1';
		}

		foreach ( array( 'pattern', 'content_repeat' ) as $k ) {
			if ( isset( $b[ $k ] ) && '' === (string) $b[ $k ] ) {
				unset( $b[ $k ] );
			}
		}

		return $b;
	}

	/**
	 * Old typography values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $t Saved typography values.
	 * @return array<string,mixed>
	 */
	public static function typography( array $t ): array {
		// The font picker now wins over the preset stack; a stale custom stack was ignored before.
		foreach ( array( 'body', 'heading' ) as $p ) {
			if ( isset( $t[ $p . '_font' ], $t[ $p . '_font_custom' ] ) && 'custom' !== (string) $t[ $p . '_font' ] ) {
				$t[ $p . '_font_custom' ] = '';
			}
		}

		if ( ! array_key_exists( 'link_exclusions', $t ) && isset( $t['link_exclude_nav'] ) ) {
			$t['link_exclusions'] = '1' === (string) $t['link_exclude_nav'] ? 'buttons,menus' : 'buttons';
		}

		if ( ! array_key_exists( 'custom_fonts', $t ) && ! empty( $t['cf_name'] ) && ( ! empty( $t['cf_woff2'] ) || ! empty( $t['cf_woff'] ) ) ) {
			$t['custom_fonts'] = (string) wp_json_encode(
				array(
					array(
						'name'   => (string) $t['cf_name'],
						'weight' => '',
						'style'  => '',
						'woff2'  => isset( $t['cf_woff2'] ) ? (string) $t['cf_woff2'] : '',
						'woff'   => isset( $t['cf_woff'] ) ? (string) $t['cf_woff'] : '',
						'ttf'    => '',
						'eot'    => '',
						'svg'    => '',
					),
				)
			);
		}

		foreach ( array( 'link_line', 'link_style', 'link_line_hover', 'link_style_hover' ) as $k ) {
			if ( isset( $t[ $k ] ) && '' === (string) $t[ $k ] ) {
				unset( $t[ $k ] );
			}
		}

		return $t;
	}

	/** Old menu values -> Avada-style values (read-time, never destructive). */
	public static function menu( array $m ): array {
		$map = array(
			'nav_search_layout' => array( 'drop' => 'dropdown', 'inline' => 'overlay' ),
			'highlight'         => array( '' => 'bar', 'bar_top' => 'bar', 'bar_bottom' => 'bottombar', 'fill' => 'background', 'dot' => 'textcolor' ),
			'drop_anim'         => array( '' => 'fade', 'none' => 'fade' ),
			'mob_design'        => array( '' => 'classic', 'dropdown' => 'classic', 'centered' => 'modern' ),
			'icon_pos'          => array( '' => 'left', 'row-reverse' => 'right', 'column' => 'top' ),
		);

		foreach ( $map as $k => $pairs ) {
			if ( array_key_exists( $k, $m ) && isset( $pairs[ (string) $m[ $k ] ] ) ) {
				$m[ $k ] = $pairs[ (string) $m[ $k ] ];
			}
		}

		foreach ( array( 'nav_height', 'drop_width', 'icon_size', 'mega_width', 'mob_icon_top', 'top_drop_width' ) as $k ) {
			if ( isset( $m[ $k ] ) && is_string( $m[ $k ] ) && preg_match( '/^(\d+(?:\.\d+)?)px$/', $m[ $k ], $r ) ) {
				$m[ $k ] = $r[1];
			}
		}

		return $m;
	}

	/**
	 * Values saved in other sections that moved (read-time, never destructive).
	 *
	 * @param array<string,mixed> $saved All saved sections.
	 * @return array<string,mixed>
	 */
	public static function cross( array $saved ): array {
		if ( isset( $saved['blog'] ) && is_array( $saved['blog'] ) && ! array_key_exists( 'share_box', $saved['blog'] ) && isset( $saved['social'] ) && is_array( $saved['social'] ) ) {
			$saved['blog']['share_box'] = isset( $saved['social']['share'] ) && '1' === (string) $saved['social']['share'] ? '1' : '0';
		} elseif ( ! isset( $saved['blog'] ) && isset( $saved['social']['share'] ) ) {
			$saved['blog'] = array( 'share_box' => '1' === (string) $saved['social']['share'] ? '1' : '0' );
		}

		return $saved;
	}

	/**
	 * Old blog values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $b Saved blog values.
	 * @return array<string,mixed>
	 */
	public static function blog( array $b ): array {
		if ( ! array_key_exists( 'archive_layout', $b ) ) {
			$cols  = isset( $b['columns'] ) && is_numeric( $b['columns'] ) ? (int) $b['columns'] : 1;
			$old   = isset( $b['layout'] ) ? (string) $b['layout'] : '';
			$map   = array( 'list' => 'large', 'medium' => 'medium' );
			$main  = isset( $map[ $old ] ) ? $map[ $old ] : ( $cols > 1 ? 'grid' : 'large' );
			$acols = isset( $b['archive_columns'] ) && is_numeric( $b['archive_columns'] ) ? (int) $b['archive_columns'] : $cols;

			$b['layout']         = $main;
			$b['archive_layout'] = isset( $map[ $old ] ) ? $map[ $old ] : ( $acols > 1 ? 'grid' : 'large' );
		}

		if ( isset( $b['page_type'] ) && 'prevnext' === (string) $b['page_type'] ) {
			$b['page_type'] = 'numbers';
		}

		if ( isset( $b['text_align'] ) && ! in_array( (string) $b['text_align'], array( '', 'left', 'center', 'right' ), true ) ) {
			$b['text_align'] = '';
		}

		if ( isset( $b['grid_gap'] ) && '' !== (string) $b['grid_gap'] && ! is_numeric( $b['grid_gap'] ) ) {
			$b['grid_gap'] = preg_match( '/^(\d+(?:\.\d+)?)px$/', trim( (string) $b['grid_gap'] ), $m ) ? $m[1] : ( preg_match( '/^(\d+(?:\.\d+)?)r?em$/', trim( (string) $b['grid_gap'] ), $m ) ? (string) ( (float) $m[1] * 16 ) : '' );
		}

		if ( isset( $b['card_pad'] ) && '' !== (string) $b['card_pad'] && false === strpos( (string) $b['card_pad'], '|' ) ) {
			$p             = preg_split( '/\s+/', trim( (string) $b['card_pad'] ) );
			$p             = array( $p[0], isset( $p[1] ) ? $p[1] : $p[0], isset( $p[2] ) ? $p[2] : $p[0], isset( $p[3] ) ? $p[3] : ( isset( $p[1] ) ? $p[1] : $p[0] ) );
			$b['card_pad'] = implode( '|', $p );
		}

		if ( ! array_key_exists( 'content_display', $b ) && isset( $b['show_excerpt'] ) ) {
			$b['content_display'] = '1' === (string) $b['show_excerpt'] ? 'excerpt' : 'hide';
		}

		if ( ! array_key_exists( 'featured_single', $b ) && isset( $b['single_hide_featured'] ) ) {
			$b['featured_single'] = '1' === (string) $b['single_hide_featured'] ? '0' : '1';
		}

		if ( ! array_key_exists( 'post_title', $b ) && isset( $b['single_hide_title'] ) && '1' === (string) $b['single_hide_title'] ) {
			$b['post_title'] = 'disabled';
		}

		if ( ! array_key_exists( 'meta_read', $b ) ) {
			$b['meta_read'] = isset( $b['read_more'] ) && '' !== trim( (string) $b['read_more'] ) ? '1' : '0';
		}

		return $b;
	}

	/**
	 * Old portfolio values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $p Saved portfolio values.
	 * @return array<string,mixed>
	 */
	public static function portfolio( array $p ): array {
		if ( isset( $p['layout'] ) && ! in_array( (string) $p['layout'], array( 'grid', 'masonry' ), true ) ) {
			if ( 'list' === (string) $p['layout'] ) {
				$p['columns'] = '1';
			}

			$p['layout'] = 'grid';
		}

		if ( isset( $p['page_type'] ) && 'prevnext' === (string) $p['page_type'] ) {
			$p['page_type'] = 'numbers';
		}

		if ( isset( $p['text_layout'] ) && ! in_array( (string) $p['text_layout'], array( 'no_text', 'boxed', 'unboxed' ), true ) ) {
			$p['text_layout'] = 'boxed' === (string) $p['text_layout'] ? 'boxed' : 'unboxed';
		}

		if ( isset( $p['text_align'] ) && '' === (string) $p['text_align'] ) {
			unset( $p['text_align'] );
		}

		if ( isset( $p['grid_gap'] ) && '' !== (string) $p['grid_gap'] && ! is_numeric( $p['grid_gap'] ) ) {
			$p['grid_gap'] = preg_match( '/^(\d+(?:\.\d+)?)px$/', trim( (string) $p['grid_gap'] ), $m ) ? $m[1] : ( preg_match( '/^(\d+(?:\.\d+)?)r?em$/', trim( (string) $p['grid_gap'] ), $m ) ? (string) ( (float) $m[1] * 16 ) : '' );
		}

		if ( isset( $p['card_pad'] ) && '' !== (string) $p['card_pad'] && false === strpos( (string) $p['card_pad'], '|' ) ) {
			$s             = preg_split( '/\s+/', trim( (string) $p['card_pad'] ) );
			$s             = array( $s[0], isset( $s[1] ) ? $s[1] : $s[0], isset( $s[2] ) ? $s[2] : $s[0], isset( $s[3] ) ? $s[3] : ( isset( $s[1] ) ? $s[1] : $s[0] ) );
			$p['card_pad'] = implode( '|', $s );
		}

		if ( ! array_key_exists( 'image_size', $p ) ) {
			$p['image_size'] = isset( $p['image_ratio'] ) && '' !== (string) $p['image_ratio'] ? 'cropped' : 'full';
		}

		if ( ! array_key_exists( 'content_display', $p ) && isset( $p['show_excerpt'] ) ) {
			$p['content_display'] = '1' === (string) $p['show_excerpt'] ? 'excerpt' : 'no_text';
		}

		if ( ! array_key_exists( 'title_display', $p ) && ( isset( $p['show_title'] ) || isset( $p['show_terms'] ) ) ) {
			$t                  = ! isset( $p['show_title'] ) || '1' === (string) $p['show_title'];
			$c                  = ! isset( $p['show_terms'] ) || '1' === (string) $p['show_terms'];
			$p['title_display'] = $t && $c ? 'all' : ( $t ? 'title' : ( $c ? 'cats' : 'none' ) );
		}

		if ( ! array_key_exists( 'featured_single', $p ) && isset( $p['single_hide_featured'] ) ) {
			$p['featured_single'] = '1' === (string) $p['single_hide_featured'] ? '0' : '1';
		}

		if ( ! array_key_exists( 'comments', $p ) && isset( $p['single_hide_comments'] ) ) {
			$p['comments'] = '1' === (string) $p['single_hide_comments'] ? '0' : '1';
		}

		if ( ! array_key_exists( 'details', $p ) ) {
			$p['details']    = isset( $p['single_cats'] ) && '1' === (string) $p['single_cats'] ? '1' : '0';
			$p['desc_title'] = isset( $p['desc_title'] ) ? $p['desc_title'] : '0';
		}

		return $p;
	}

	/**
	 * Old social values -> Avada-style values (read-time, never destructive).
	 * Network link fields become the Social Media Icons repeater; the one icon
	 * style becomes header, footer and sharing styling.
	 *
	 * @param array<string,mixed> $s Saved social values.
	 * @return array<string,mixed>
	 */
	public static function social( array $s ): array {
		if ( array_key_exists( 'icons', $s ) ) {
			return $s;
		}

		$rows = array();
		$old  = array( 'facebook', 'x', 'instagram', 'youtube', 'linkedin', 'tiktok', 'pinterest', 'github', 'telegram', 'whatsapp', 'reddit', 'snapchat', 'vimeo', 'spotify', 'discord', 'twitch', 'dribbble', 'behance', 'medium', 'threads', 'bluesky', 'mastodon', 'rss', 'email' );

		foreach ( $old as $id ) {
			$url = isset( $s[ $id ] ) ? trim( (string) $s[ $id ] ) : '';

			if ( '' !== $url ) {
				$rows[] = array( 'icon' => 'x' === $id ? 'twitter' : $id, 'url' => $url, 'title' => '', 'image' => '' );
			}
		}

		for ( $i = 1; $i <= 3; $i++ ) {
			$url   = isset( $s[ 'custom' . $i . '_url' ] ) ? trim( (string) $s[ 'custom' . $i . '_url' ] ) : '';
			$label = isset( $s[ 'custom' . $i . '_label' ] ) ? trim( (string) $s[ 'custom' . $i . '_label' ] ) : '';

			if ( '' !== $url && '' !== $label ) {
				$rows[] = array( 'icon' => 'custom', 'url' => $url, 'title' => $label, 'image' => '' );
			}
		}

		$s['icons'] = (string) wp_json_encode( $rows );

		$style  = isset( $s['style'] ) ? (string) $s['style'] : 'circle';
		$bg     = isset( $s['bg'] ) ? (string) $s['bg'] : '#111827';
		$color  = isset( $s['color'] ) ? (string) $s['color'] : '#ffffff';
		$radius = isset( $s['icon_radius'] ) && '' !== (string) $s['icon_radius'] ? (string) $s['icon_radius'] : ( 'circle' === $style ? '50%' : ( 'square' === $style ? '4px' : '0' ) );
		$tip    = isset( $s['tip'] ) && in_array( (string) $s['tip'], array( 'top', 'bottom' ), true ) ? (string) $s['tip'] : 'none';
		$map    = array(
			'hdr'   => array( 'hdr_boxed', 'hdr_radius', 'hdr_pad', 'hdr_tip', 'hdr_color', 'hdr_bg', 'hdr_size' ),
			'ftr'   => array( 'ftr_boxed', 'ftr_radius', 'ftr_pad', 'ftr_tip', 'ftr_color', 'ftr_bg', 'ftr_size' ),
			'share' => array( 'share_boxed', 'share_icon_radius', 'share_icon_pad', 'share_tip', 'share_icon_color', 'share_box_color', 'share_icon_size' ),
		);

		foreach ( $map as $k ) {
			$s[ $k[0] ] = 'plain' === $style ? '0' : '1';
			$s[ $k[1] ] = $radius;
			$s[ $k[2] ] = isset( $s['icon_pad'] ) && '' !== (string) $s['icon_pad'] ? (string) $s['icon_pad'] : '0 6px';
			$s[ $k[3] ] = $tip;

			if ( ! isset( $s[ $k[4] ] ) || '' === (string) $s[ $k[4] ] ) {
				$s[ $k[4] ] = 'plain' === $style ? $bg : $color;
			}

			if ( ( ! isset( $s[ $k[5] ] ) || '' === (string) $s[ $k[5] ] ) && 'plain' !== $style ) {
				$s[ $k[5] ] = $bg;
			}

			if ( ! isset( $s[ $k[6] ] ) || '' === (string) $s[ $k[6] ] ) {
				$s[ $k[6] ] = isset( $s['size'] ) && '' !== (string) $s['size'] ? (string) $s['size'] : '36px';
			}

			$s[ str_replace( array( '_boxed' ), array( '_font' ), $k[0] ) ] = '13px';
		}

		if ( ! array_key_exists( 'share_networks', $s ) ) {
			$keys = array( 'facebook' => array( 'share_facebook', true ), 'twitter' => array( 'share_x', true ), 'reddit' => array( 'share_reddit', false ), 'linkedin' => array( 'share_linkedin', true ), 'whatsapp' => array( 'share_whatsapp', false ), 'telegram' => array( 'share_telegram', false ), 'pinterest' => array( 'share_pinterest', false ), 'email' => array( 'share_email', true ) );
			$pick = array();

			foreach ( $keys as $net => $k ) {
				if ( isset( $s[ $k[0] ] ) ? '1' === (string) $s[ $k[0] ] : $k[1] ) {
					$pick[] = $net;
				}
			}

			$s['share_networks'] = implode( ',', $pick );
		}

		return $s;
	}

	/** "12px" -> "12"; anything else -> null. */
	private static function px( $value ): ?string {
		$s = trim( (string) $value );

		if ( is_numeric( $s ) ) {
			return $s;
		}

		return 1 === preg_match( '/^(\d+(?:\.\d+)?)px$/', $s, $m ) ? $m[1] : null;
	}

	/**
	 * Old slideshow values -> Avada-style values (read-time, never destructive).
	 *
	 * @param array<string,mixed> $s Saved slideshow values.
	 * @return array<string,mixed>
	 */
	public static function slideshows( array $s ): array {
		if ( ! array_key_exists( 'nav_box', $s ) && ( ! empty( $s['arrow_w'] ) || ! empty( $s['arrow_h'] ) ) ) {
			$s['nav_box'] = ( isset( $s['arrow_w'] ) ? (string) $s['arrow_w'] : '' ) . '|' . ( isset( $s['arrow_h'] ) ? (string) $s['arrow_h'] : '' );
		}

		return $s;
	}

	/**
	 * Old elastic values (saved under slideshows before the split) -> Elastic Slider dimensions.
	 *
	 * @param array<string,mixed> $saved All saved sections.
	 * @return array<string,mixed>
	 */
	public static function elastic_cross( array $saved ): array {
		$e = isset( $saved['elastic'] ) && is_array( $saved['elastic'] ) ? $saved['elastic'] : array();

		if ( array_key_exists( 'el_dims', $e ) ) {
			return $saved;
		}

		$s = isset( $saved['slideshows'] ) && is_array( $saved['slideshows'] ) ? $saved['slideshows'] : array();
		$w = isset( $e['el_width'] ) ? (string) $e['el_width'] : ( isset( $s['el_width'] ) ? (string) $s['el_width'] : '' );
		$h = isset( $e['el_height'] ) ? (string) $e['el_height'] : ( isset( $s['el_height'] ) ? (string) $s['el_height'] : '' );

		if ( '' !== $w || '' !== $h ) {
			$e['el_dims']     = $w . '|' . $h;
			$saved['elastic'] = $e;
		}

		return $saved;
	}

	/**
	 * Old lightbox values -> lightbox v3 values (read-time, never destructive).
	 * Only for values saved before patch 279 (no thumbs_pos yet): new options that would
	 * change the look start the way the old lightbox looked.
	 *
	 * @param array<string,mixed> $l Saved lightbox values.
	 * @return array<string,mixed>
	 */
	public static function lightbox( array $l ): array {
		if ( array_key_exists( 'thumbs_pos', $l ) ) {
			return $l;
		}

		$on = static function ( string $k ) use ( $l ): bool {
			return isset( $l[ $k ] ) && '1' === (string) $l[ $k ];
		};

		$l['loop']         = $on( 'no_loop' ) ? '0' : '1';
		$l['mousewheel']   = 'navigate';
		$l['progress_pos'] = $on( 'progress' ) ? 'bottom' : 'off';
		$l['thumbs_pos']   = $on( 'thumbs' ) ? ( isset( $l['thumb_pos'] ) && 'top' === (string) $l['thumb_pos'] ? 'top' : 'bottom' ) : 'none';
		$l['cap_layout']   = isset( $l['cap_over'] ) && 'over' === (string) $l['cap_over'] ? 'overlay' : 'outside';
		$l['post_images']  = isset( $l['scope'] ) && 'galleries' === (string) $l['scope'] ? '0' : '1';
		$l['bar_align']    = 'left';
		$l['play_btn']     = '0';
		$l['bar_bg']       = '0';
		$l['arrow_bg_on']  = isset( $l['arrow_bg'] ) && '' !== (string) $l['arrow_bg'] ? '1' : '0';
		$l['zoom']         = '1';

		if ( ! isset( $l['cap_align'] ) || ! in_array( (string) $l['cap_align'], array( 'left', 'center', 'right' ), true ) ) {
			$l['cap_align'] = 'center';
		}

		$tr = isset( $l['transition'] ) ? (string) $l['transition'] : '';

		if ( 'none' === $tr ) {
			$l['slide_ms'] = '0';
		}

		if ( ! in_array( $tr, array( 'slide', 'fade', 'zoom' ), true ) ) {
			$l['transition'] = 'fade';
		}

		foreach ( array( 'overlay_color', 'text_color', 'accent' ) as $k ) {
			if ( isset( $l[ $k ] ) && '' !== (string) $l[ $k ] ) {
				$l['skin'] = 'colors';
			}
		}

		foreach ( array( 'icon_size', 'bar_gap', 'arrow_size', 'arrow_radius', 'thumb_size', 'thumb_radius' ) as $k ) {
			if ( isset( $l[ $k ] ) && '' !== (string) $l[ $k ] ) {
				$n = self::px( $l[ $k ] );

				if ( null === $n ) {
					unset( $l[ $k ] );
				} else {
					$l[ $k ] = $n;
				}
			}
		}

		if ( isset( $l['vid_width'] ) && '' !== (string) $l['vid_width'] ) {
			$w             = self::px( $l['vid_width'] );
			$l['vid_dims'] = null !== $w ? $w . 'px|' . round( (float) $w * 9 / 16 ) . 'px' : (string) $l['vid_width'] . '|';
		}

		if ( isset( $l['cap_size'] ) && '' !== (string) $l['cap_size'] ) {
			$l['lb_cap_size'] = (string) $l['cap_size'];
		}

		return $l;
	}

	/**
	 * Forms values saved before patch 281 (Avada parity).
	 *
	 * @param array<string,mixed> $f Saved forms values.
	 * @return array<string,mixed>
	 */
	public static function forms( array $f ): array {
		if ( isset( $f['radius'] ) && '' !== (string) $f['radius'] && ! is_numeric( $f['radius'] ) ) {
			$n = self::px( $f['radius'] );

			if ( null === $n ) {
				unset( $f['radius'] );
			} else {
				$f['radius'] = $n;
			}
		}

		if ( isset( $f['border_width'] ) && '' !== trim( (string) $f['border_width'] ) && false === strpos( (string) $f['border_width'], '|' ) ) {
			$w                 = trim( (string) $f['border_width'] );
			$f['border_width'] = $w . '|' . $w . '|' . $w . '|' . $w;
		}

		if ( isset( $f['ts_appearance'] ) && 'execute' === (string) $f['ts_appearance'] ) {
			$f['ts_appearance'] = 'interaction-only';
		}

		if ( isset( $f['ts_lang'] ) && 'auto' !== (string) $f['ts_lang'] ) {
			$code = strtolower( trim( (string) $f['ts_lang'] ) );
			$out  = 'auto';

			if ( '' !== $code ) {
				foreach ( array( 'ar-eg', 'bg-bg', 'zh-cn', 'zh-tw', 'hr-hr', 'cs-cz', 'da-dk', 'nl-nl', 'en-us', 'fa-ir', 'fi-fi', 'fr-fr', 'de-de', 'el-gr', 'he-il', 'hi-in', 'hu-hu', 'id-id', 'it-it', 'ja-jp', 'tlh', 'ko-kr', 'lt-lt', 'ms-my', 'nb-no', 'pl-pl', 'pt-br', 'ro-ro', 'ru-ru', 'sr-ba', 'sk-sk', 'sl-si', 'es-es', 'sv-se', 'tl-ph', 'th-th', 'tr-tr', 'uk-ua', 'vi-vn' ) as $opt ) {
					if ( $opt === $code || 0 === strpos( $opt, $code . '-' ) ) {
						$out = $opt;
						break;
					}
				}
			}

			$f['ts_lang'] = $out;
		}

		if ( ! isset( $f['rc_badge'] ) && isset( $f['rc_hide_badge'] ) && '1' === (string) $f['rc_hide_badge'] ) {
			$f['rc_badge'] = 'hide';
		}

		if ( ! isset( $f['rc_comments'] ) && isset( $f['captcha_comments'] ) && '1' === (string) $f['captcha_comments'] ) {
			$ts = isset( $f['ts_on'] ) && '1' === (string) $f['ts_on'] && '' !== (string) ( $f['ts_site'] ?? '' ) && '' !== (string) ( $f['ts_secret'] ?? '' );

			if ( ! $ts ) {
				$f['rc_comments'] = '1';
			}
		}

		return $f;
	}

	/**
	 * Contact values saved before patch 281.
	 *
	 * @param array<string,mixed> $c Saved contact values.
	 * @return array<string,mixed>
	 */
	public static function contact( array $c ): array {
		$codes = array( 'm' => 'roadmap', 'k' => 'satellite', 'h' => 'hybrid', 'p' => 'terrain' );

		if ( isset( $c['map_type'] ) && isset( $codes[ (string) $c['map_type'] ] ) ) {
			$c['map_type'] = $codes[ (string) $c['map_type'] ];
		}

		if ( ! isset( $c['map_dims'] ) && ( '' !== (string) ( $c['map_width'] ?? '' ) || '' !== (string) ( $c['map_height'] ?? '' ) ) ) {
			$w             = '' !== (string) ( $c['map_width'] ?? '' ) ? (string) $c['map_width'] : '100%';
			$h             = '' !== (string) ( $c['map_height'] ?? '' ) ? (string) $c['map_height'] : '400px';
			$c['map_dims'] = $w . '|' . $h;
		}

		return $c;
	}

	/**
	 * Search values saved before patch 281.
	 *
	 * @param array<string,mixed> $s Saved search values.
	 * @return array<string,mixed>
	 */
	public static function search( array $s ): array {
		if ( ! isset( $s['types'] ) && ( isset( $s['posts'] ) || isset( $s['pages'] ) || isset( $s['portfolio'] ) ) ) {
			$types = array();

			foreach ( array( 'posts' => 'post', 'pages' => 'page', 'portfolio' => 'weelloow_portfolio' ) as $k => $type ) {
				if ( '1' === (string) ( $s[ $k ] ?? ( 'portfolio' === $k ? '0' : '1' ) ) ) {
					$types[] = $type;
				}
			}

			$s['types']       = implode( ',', $types );
			$s['limit_types'] = array() === $types ? '0' : '1';
		}

		if ( isset( $s['form_design'] ) && in_array( (string) $s['form_design'], array( '', 'pill', 'line', 'square' ), true ) ) {
			if ( ! isset( $s['form_shape'] ) ) {
				$s['form_shape'] = (string) $s['form_design'];
			}

			$s['form_design'] = 'classic';
		}

		if ( isset( $s['per_page'] ) && is_numeric( $s['per_page'] ) && (int) $s['per_page'] < 1 ) {
			$s['per_page'] = (string) max( 1, min( 100, (int) get_option( 'posts_per_page', 10 ) ) );
		}

		if ( isset( $s['res_columns'] ) && ! is_numeric( $s['res_columns'] ) ) {
			unset( $s['res_columns'] );
		} elseif ( ! isset( $s['res_layout'] ) && isset( $s['res_columns'] ) && (int) $s['res_columns'] > 1 ) {
			$s['res_layout'] = 'grid';
		}

		if ( isset( $s['res_gap'] ) && '' !== (string) $s['res_gap'] && ! is_numeric( $s['res_gap'] ) ) {
			$n = self::px( $s['res_gap'] );

			if ( null === $n && 1 === preg_match( '/^(\d+(?:\.\d+)?)r?em$/', trim( (string) $s['res_gap'] ), $m ) ) {
				$n = (string) round( (float) $m[1] * 16 );
			}

			if ( null === $n ) {
				unset( $s['res_gap'] );
			} else {
				$s['res_gap'] = $n;
			}
		}

		if ( ! isset( $s['res_featured'] ) && isset( $s['res_hide_thumb'] ) && '1' === (string) $s['res_hide_thumb'] ) {
			$s['res_featured'] = '0';
		}

		if ( ! isset( $s['res_content'] ) && isset( $s['res_hide_excerpt'] ) && '1' === (string) $s['res_hide_excerpt'] ) {
			$s['res_content'] = 'no_text';
		}

		if ( ! isset( $s['res_meta_items'] ) ) {
			$meta = (string) ( $s['res_meta'] ?? '' );

			if ( ( isset( $s['res_hide_meta'] ) && '1' === (string) $s['res_hide_meta'] ) || 'none' === $meta ) {
				$s['res_meta_items'] = '';
			} elseif ( 'date' === $meta || 'author' === $meta ) {
				$s['res_meta_items'] = $meta;
			}
		}

		if ( isset( $s['res_page_type'] ) && 'prevnext' === (string) $s['res_page_type'] ) {
			$s['res_page_type'] = 'numbers';
		}

		return $s;
	}

	/**
	 * Privacy values saved before patch 283 (Avada consent bar).
	 *
	 * @param array<string,mixed> $p Saved privacy values.
	 * @return array<string,mixed>
	 */
	public static function privacy( array $p ): array {
		if ( isset( $p['days'] ) && is_numeric( $p['days'] ) && (int) $p['days'] > 366 ) {
			$p['days'] = '366';
		}

		if ( isset( $p['pad'] ) && '' !== trim( (string) $p['pad'] ) && false === strpos( (string) $p['pad'], '|' ) ) {
			$s = preg_split( '/\s+/', trim( (string) $p['pad'] ) );
			$s = is_array( $s ) ? $s : array();

			switch ( count( $s ) ) {
				case 1:
					$s = array( $s[0], $s[0], $s[0], $s[0] );
					break;
				case 2:
					$s = array( $s[0], $s[1], $s[0], $s[1] );
					break;
				case 3:
					$s = array( $s[0], $s[1], $s[2], $s[1] );
					break;
			}

			$p['pad'] = implode( '|', array_slice( array_pad( $s, 4, '' ), 0, 4 ) );
		}

		if ( ! isset( $p['more'] ) && ( '1' === (string) ( $p['cat_on'] ?? '' ) || '1' === (string) ( $p['prefs_btn'] ?? '' ) ) ) {
			$p['more']       = '1';
			$p['more_style'] = 'button';
		}

		$codes = '' !== trim( (string) ( $p['cat_an_code'] ?? '' ) . (string) ( $p['cat_mk_code'] ?? '' ) . (string) ( $p['cat_fn_code'] ?? '' ) );

		if ( ! isset( $p['embed_types'] ) && ( isset( $p['embed_gate'] ) || $codes ) ) {
			$p['embed_types'] = '1' === (string) ( $p['embed_gate'] ?? '' ) ? 'youtube,vimeo,soundcloud,facebook,flickr,twitter,gmaps,openstreetmap,instagram' : '';

			if ( $codes && '1' === (string) ( $p['cat_on'] ?? '' ) ) {
				$p['embed_gate'] = '1';
			}
		}

		// The old Accept button allowed everything: keep that as "Accept All".
		if ( ! isset( $p['btn_action'] ) && isset( $p['enabled'] ) ) {
			$p['accept_all']      = '1';
			$p['accept_all_text'] = '' !== (string) ( $p['accept'] ?? '' ) ? (string) $p['accept'] : 'Accept';
			$p['accept']          = 'OK';
			$p['btn_action']      = 'dismiss';
		}

		return $p;
	}

	/**
	 * Extras values saved before patch 285 (Avada Extras).
	 *
	 * @param array<string,mixed> $e Saved extras values.
	 * @return array<string,mixed>
	 */
	public static function extras( array $e ): array {
		if ( ! isset( $e['pt_effect'] ) && ( isset( $e['pt_on'] ) || isset( $e['view_transition'] ) ) ) {
			$on              = '1' === (string) ( $e['pt_on'] ?? '' ) || '1' === (string) ( $e['view_transition'] ?? '' );
			$e['pt_effect'] = $on ? ( 'up' === (string) ( $e['pt_type'] ?? '' ) ? 'slide_up' : 'fade' ) : 'none';
		}

		if ( isset( $e['pt_ms'] ) && is_numeric( $e['pt_ms'] ) && (int) $e['pt_ms'] > 1500 ) {
			$e['pt_ms'] = '1500';
		}

		if ( isset( $e['rel_layout'] ) && in_array( (string) $e['rel_layout'], array( '', '2', '3' ), true ) ) {
			if ( ! isset( $e['rel_columns'] ) ) {
				$e['rel_columns'] = '' === (string) $e['rel_layout'] ? '3' : (string) $e['rel_layout'];
			}

			$e['rel_layout'] = 'title_below_image';
		}

		if ( ! isset( $e['ro_direction'] ) && isset( $e['ro_on'] ) ) {
			$e['ro_direction'] = 'fade';
			$e['ro_title']     = '0';
			$e['ro_cats']      = '0';
			$e['ro_circle']    = '0';
			$e['ro_icon']      = '' === trim( (string) ( $e['ro_icon'] ?? '' ) ) ? 'no' : 'link';

			if ( '' !== (string) ( $e['ro_bg'] ?? '' ) && '' === (string) ( $e['ro_grad_top'] ?? '' ) && '' === (string) ( $e['ro_grad_bottom'] ?? '' ) ) {
				$e['ro_grad_top']    = (string) $e['ro_bg'];
				$e['ro_grad_bottom'] = (string) $e['ro_bg'];
			}

			$e['ro_bg'] = '#ffffff';
		}

		if ( isset( $e['avatar'] ) && ! in_array( (string) $e['avatar'], array( 'square', 'circle' ), true ) ) {
			$e['avatar'] = 'round' === (string) $e['avatar'] ? 'circle' : 'square';
		}

		if ( isset( $e['pg_pad'] ) && '' !== trim( (string) $e['pg_pad'] ) && false === strpos( (string) $e['pg_pad'], '|' ) ) {
			$s           = preg_split( '/\s+/', trim( (string) $e['pg_pad'] ) );
			$s           = is_array( $s ) ? $s : array();
			$e['pg_pad'] = ( isset( $s[1] ) ? $s[1] : $s[0] ) . '|' . $s[0];

			if ( ! isset( $e['pg_sizing'] ) ) {
				$e['pg_sizing'] = 'padding';
			}
		}

		foreach ( array( 'pg_width', 'pg_height' ) as $k ) {
			if ( ! isset( $e['pg_box'] ) && '' !== (string) ( $e[ $k ] ?? '' ) && null !== self::px( $e[ $k ] ) ) {
				$e['pg_box']    = self::px( $e[ $k ] );
				$e['pg_sizing'] = 'width_height';
			}
		}

		if ( isset( $e['pg_radius'] ) && '' !== (string) $e['pg_radius'] && ! is_numeric( $e['pg_radius'] ) ) {
			$n = self::px( $e['pg_radius'] );

			if ( null === $n ) {
				unset( $e['pg_radius'] );
			} else {
				$e['pg_radius'] = $n;
			}
		}

		if ( isset( $e['gm_sep_style'] ) && false === strpos( (string) $e['gm_sep_style'], '|' ) && ! in_array( (string) $e['gm_sep_style'], array( 'none', 'shadow' ), true ) ) {
			$old               = (string) $e['gm_sep_style'];
			$e['gm_sep_style'] = '' === $old ? 'none' : ( 'double' === $old ? 'double|solid' : 'single|' . $old );
		}

		if ( ! isset( $e['pv_method'] ) && isset( $e['pv_on'] ) ) {
			$e['pv_method']   = '1' === (string) $e['pv_on'] ? 'page_load' : 'disabled';
			$e['pv_counting'] = '0' === (string) ( $e['pv_skip_admins'] ?? '1' ) ? 'all' : 'non_admins';
		}

		if ( ! isset( $e['pv_fuzzy'] ) && ( isset( $e['pv_fuzzy_min'] ) || isset( $e['pv_fuzzy_max'] ) ) ) {
			$e['pv_fuzzy'] = (string) ( $e['pv_fuzzy_max'] ?? '25' ) . '||' . (string) ( $e['pv_fuzzy_min'] ?? '10' ) . '|';
		}

		if ( ! isset( $e['scrollbar_on'] ) && ( '' !== (string) ( $e['scroll_thumb'] ?? '' ) || '' !== (string) ( $e['scroll_track'] ?? '' ) ) ) {
			$e['scrollbar_on'] = '1';
		}

		return $e;
	}

	/**
	 * Values that moved into Extras from other sections in patch 285: the footer Back to Top
	 * button (now Extras > ToTop) and the Duplicate link (now "Enable Cloning Pages/Posts").
	 *
	 * @param array<string,mixed> $saved Saved options.
	 * @return array<string,mixed>
	 */
	public static function extras_cross( array $saved ): array {
		$e = isset( $saved['extras'] ) && is_array( $saved['extras'] ) ? $saved['extras'] : array();
		$f = isset( $saved['footer'] ) && is_array( $saved['footer'] ) ? $saved['footer'] : array();
		$a = isset( $saved['advanced'] ) && is_array( $saved['advanced'] ) ? $saved['advanced'] : array();

		if ( ! isset( $e['totop_status'] ) && isset( $f['back_to_top'] ) ) {
			$on                  = '1' === (string) $f['back_to_top'];
			$e['totop_status']   = ! $on ? 'off' : ( '1' === (string) ( $f['top_hide_mobile'] ?? '' ) ? 'desktop' : ( '1' === (string) ( $f['top_desktop_off'] ?? '' ) ? 'mobile' : 'desktop_and_mobile' ) );
			$e['totop_position'] = 'left' === (string) ( $f['top_side'] ?? '' ) ? 'left_floating' : 'right_floating';
			$e['totop_offset']   = ( '' !== (string) ( $f['top_offset'] ?? '' ) ? (string) $f['top_offset'] : '20px' ) . '|20px';
			$r                   = '' !== (string) ( $f['top_radius'] ?? '' ) ? self::px( $f['top_radius'] ) : '22';
			$e['totop_radius']   = null === $r ? '22' : $r;
			$e['totop_bg']       = '' !== (string) ( $f['top_bg'] ?? '' ) ? (string) $f['top_bg'] : '#2b59ff';
			$e['totop_icon_color'] = '' !== (string) ( $f['top_color'] ?? '' ) ? (string) $f['top_color'] : '#ffffff';
			$e['totop_bg_hover'] = (string) ( $f['top_hover_bg'] ?? '' );
			$e['totop_text']     = (string) ( $f['top_label'] ?? '' );
			$e['totop_down_only'] = '0';
		}

		if ( ! isset( $e['clone_on'] ) && isset( $a['duplicate_post'] ) ) {
			$e['clone_on'] = '1' === (string) $a['duplicate_post'] ? '1' : '0';
		}

		if ( array() !== $e ) {
			$saved['extras'] = $e;
		}

		return $saved;
	}

	/**
	 * Advanced values saved before patch 286 (Avada Advanced).
	 *
	 * @param array<string,mixed> $a Saved advanced values.
	 * @return array<string,mixed>
	 */
	public static function advanced( array $a ): array {
		if ( ! isset( $a['snippets'] ) && ( isset( $a['snip1_on'] ) || isset( $a['snip2_on'] ) || isset( $a['snip3_on'] ) ) ) {
			$rows  = array();
			$cats  = array( 'analytics' => 'statistics', 'marketing' => 'tracking', 'functional' => 'embeds' );
			$where = array( 'head' => 'head', 'body' => 'body_open', 'footer' => 'body_close' );

			foreach ( array( 1, 2, 3 ) as $n ) {
				$code = (string) ( $a[ 'snip' . $n . '_code' ] ?? '' );

				if ( '1' !== (string) ( $a[ 'snip' . $n . '_on' ] ?? '' ) || '' === trim( $code ) ) {
					continue;
				}

				$cat    = (string) ( $a[ 'snip' . $n . '_cat' ] ?? '' );
				$at     = (string) ( $a[ 'snip' . $n . '_where' ] ?? 'footer' );
				$rows[] = array(
					'label'               => (string) ( $a[ 'snip' . $n . '_label' ] ?? '' ),
					'code'                => $code,
					'category'            => isset( $cats[ $cat ] ) ? $cats[ $cat ] : 'no_group',
					'placement'           => isset( $where[ $at ] ) ? $where[ $at ] : 'body_close',
					'lifespan'            => '',
					'snippet_description' => '',
					'block_type'          => 'hard_block',
					'prechecked'          => '0',
				);
			}

			$a['snippets'] = (string) wp_json_encode( $rows );
		}

		// Sites set up before 286 keep their look: no Font Awesome, elastic sliders, own dropdowns, browser outlines.
		if ( isset( $a['disable_xmlrpc'] ) ) {
			if ( ! isset( $a['fa_subsets'] ) ) {
				$a['fa_subsets'] = '';
			}

			if ( ! isset( $a['pt_elastic'] ) ) {
				$a['pt_elastic'] = '1';
			}

			if ( ! isset( $a['dropdown_styles'] ) ) {
				$a['dropdown_styles'] = '0';
			}

			if ( ! isset( $a['css_outlines'] ) ) {
				$a['css_outlines'] = '1';
			}
		}

		return $a;
	}

	/**
	 * Maintenance values saved before patch 287.
	 *
	 * @param array<string,mixed> $m Saved maintenance values.
	 * @return array<string,mixed>
	 */
	public static function maintenance( array $m ): array {
		if ( ! isset( $m['mode'] ) && isset( $m['enabled'] ) ) {
			$m['mode'] = '1' === (string) $m['enabled'] ? ( '200' === (string) ( $m['status'] ?? '503' ) ? 'coming_soon' : 'maintenance' ) : '';
		}

		if ( ! isset( $m['roles'] ) && isset( $m['allow_role'] ) ) {
			$r          = (string) $m['allow_role'];
			$m['roles'] = 'editors' === $r ? 'editor' : ( 'loggedin' === $r ? 'editor,author,contributor,subscriber' : '' );
		}

		return $m;
	}

	/**
	 * Custom auth page addresses saved before patch 287 become page choices.
	 *
	 * @param array<string,mixed> $a Saved auth pages values.
	 * @return array<string,mixed>
	 */
	public static function authpages( array $a ): array {
		foreach ( array( 'login_page' => 'login_id', 'register_page' => 'register_id', 'lost_page' => 'lost_id' ) as $old => $new ) {
			if ( ! isset( $a[ $new ] ) && '' !== (string) ( $a[ $old ] ?? '' ) && function_exists( 'url_to_postid' ) ) {
				$a[ $new ] = (string) url_to_postid( (string) $a[ $old ] );
			}
		}

		return $a;
	}

	/**
	 * Performance values saved before patch 287 keep their behaviour.
	 *
	 * @param array<string,mixed> $p Saved performance values.
	 * @return array<string,mixed>
	 */
	public static function performance( array $p ): array {
		if ( isset( $p['iframe_lazy'] ) || ! isset( $p['emojis'] ) ) {
			return $p;
		}

		foreach ( array( 'emojis', 'migrate' ) as $k ) {
			$p[ $k ] = '1' === (string) ( $p[ $k ] ?? '0' ) ? 'disabled' : 'enabled';
		}

		$p['svg_upload']    = '1' === (string) ( $p['svg_upload'] ?? '0' ) ? 'enabled' : 'disabled';
		$p['upload_format'] = '1' === (string) ( $p['webp_on'] ?? '0' ) ? 'webp' : 'default';
		$p['iframe_lazy']   = '1' === (string) ( $p['lazy_iframes'] ?? '0' ) ? 'wordpress' : 'none';
		$p['img_lazy']      = 'wordpress';
		$p['critical_on']   = '' !== trim( (string) ( $p['critical_css'] ?? '' ) ) ? '1' : '0';
		$p['css_method']    = 'off';
		$p['js_compiler']   = '0';
		$p['image_sizes']   = '';
		$fd                 = (string) ( $p['font_display'] ?? '' );
		$p['font_display']  = 'block' === $fd ? 'block' : ( in_array( $fd, array( 'fallback', 'optional' ), true ) ? 'swap-all' : 'swap' );

		if ( ! is_numeric( $p['revisions'] ?? '' ) || (int) $p['revisions'] <= 0 ) {
			$p['revisions'] = '-1';
		}

		if ( ! is_numeric( $p['jpeg_quality'] ?? '' ) || (int) $p['jpeg_quality'] < 1 ) {
			$p['jpeg_quality'] = '82';
		}

		if ( ! is_numeric( $p['webp_quality'] ?? '' ) ) {
			$p['webp_quality'] = '86';
		}

		if ( ! is_numeric( $p['big_image'] ?? '' ) || (int) $p['big_image'] <= 0 ) {
			$p['big_image'] = '2560';
		}

		return $p;
	}
}
