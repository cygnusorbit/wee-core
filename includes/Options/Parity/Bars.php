<?php
/**
 * Avada parity for Page Title Bar, Breadcrumbs and Sliding Bar: markup and CSS helpers (patch 269).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Bars {

	/** Old separator dropdown values. */
	private const SEP_SLUGS = array(
		'slash' => '/',
		'gt'    => '>',
		'raquo' => "\u{BB}",
		'dash'  => "\u{2013}",
	);

	/** Separator text made safe for a CSS string (max 3 characters). */
	public static function sep( string $raw ): string {
		if ( isset( self::SEP_SLUGS[ $raw ] ) ) {
			return self::SEP_SLUGS[ $raw ];
		}

		$sep = (string) preg_replace( '/[^\p{L}\p{N}\-\x{2013}\x{2014}|\/>\x{BB}\x{203A}\x{2022}\x{B7}:~+*#@&%^ ]/u', '', $raw );

		return function_exists( 'mb_substr' ) ? mb_substr( $sep, 0, 3 ) : substr( $sep, 0, 3 );
	}

	/** A CSS length, or the fallback. */
	private static function len( $raw, string $fallback ): string {
		$raw = trim( (string) $raw );

		return 1 === preg_match( '/^\d+(\.\d+)?(px|em|rem|%|vw)$/', $raw ) ? $raw : $fallback;
	}

	/** @param array<string,mixed> $v Title bar values. */
	public static function titlebar_on( array $v ): bool {
		return isset( $v['enabled'] ) && in_array( (string) $v['enabled'], array( '1', 'content' ), true );
	}

	/** @param array<string,mixed> $v Title bar values. */
	public static function titlebar_css( array $v ): string {
		if ( ! self::titlebar_on( $v ) && ! Posts::tb_forced() ) {
			return '';
		}

		$row  = '-webkit-box-orient:horizontal;display:-webkit-box;display:-ms-flexbox;display:flex;-ms-flex-wrap:wrap;flex-wrap:wrap;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;gap:12px 24px';
		$css  = '.weelloow-titlebar__text{min-width:0}';
		$css .= '.weelloow-titlebar--left .weelloow-titlebar__inner,.weelloow-titlebar--right .weelloow-titlebar__inner{' . $row . '}';
		$css .= '.weelloow-titlebar--right .weelloow-titlebar__inner{-webkit-box-direction:reverse;-ms-flex-direction:row-reverse;flex-direction:row-reverse;text-align:right}';
		$css .= '.weelloow-titlebar--left .weelloow-titlebar__extra .weelloow-breadcrumbs ol{-webkit-box-pack:end;-ms-flex-pack:end;justify-content:flex-end}';
		$css .= '.weelloow-titlebar--left .weelloow-titlebar__search,.weelloow-titlebar--right .weelloow-titlebar__search{margin-top:0}';
		$css .= '.weelloow-titlebar--center .weelloow-titlebar__extra{margin-top:12px}.weelloow-titlebar--center .weelloow-titlebar__search{margin-left:auto;margin-right:auto}';
		$css .= '.weelloow-titlebar--content-only{background:none!important;border-color:transparent!important;min-height:0!important}';

		$retina = isset( $v['bg_img_retina'] ) ? (string) $v['bg_img_retina'] : '';

		if ( '' !== $retina ) {
			$css .= '@media(-webkit-min-device-pixel-ratio:2),(min-resolution:192dpi){.weelloow-titlebar{background-image:url("' . str_replace( '"', '%22', $retina ) . '")}}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Breadcrumb values. */
	public static function crumbs_css( array $v ): string {
		$css = '';

		if ( ! isset( $v['on_mobile'] ) || '1' !== (string) $v['on_mobile'] ) {
			$css .= '@media(max-width:640px){.weelloow-breadcrumbs,.weelloow-crumbbar{display:none}}';
		}

		if ( isset( $v['sep_color'] ) && '' !== (string) $v['sep_color'] ) {
			$css .= '.weelloow-breadcrumbs li+li::before{opacity:1}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Sliding bar values. */
	public static function sliding_on( array $v ): bool {
		return ( isset( $v['enabled'] ) && '1' === (string) $v['enabled'] ) || ( isset( $v['on_mobile'] ) && '1' === (string) $v['on_mobile'] );
	}

	/** @param array<string,mixed> $v Sliding bar values. */
	public static function position( array $v ): string {
		$pos = isset( $v['position'] ) ? (string) $v['position'] : 'top';

		return in_array( $pos, array( 'top', 'right', 'bottom', 'left' ), true ) ? $pos : 'top';
	}

	/** @param array<string,mixed> $v Sliding bar values. */
	public static function toggle_style( array $v ): string {
		$t = isset( $v['toggle_style'] ) ? (string) $v['toggle_style'] : 'rectangle';

		return in_array( $t, array( 'triangle', 'rectangle', 'circle', 'menu' ), true ) ? $t : 'rectangle';
	}

	/**
	 * Sliding bar markup (printed at wp_body_open).
	 *
	 * @param array<string,mixed> $v Sliding bar values.
	 */
	public static function sliding_html( array $v ): string {
		$open  = isset( $v['open'] ) && '1' === (string) $v['open'];
		$style = self::toggle_style( $v );
		$label = isset( $v['label'] ) && '' !== trim( (string) $v['label'] ) ? (string) $v['label'] : __( 'Sliding Bar', 'wee-core' );
		$cls   = 'weelloow-sliding weelloow-sliding--' . self::position( $v ) . ' weelloow-sliding--t-' . $style . ( $open ? ' is-open' : '' );
		$icon  = 'rectangle' === $style ? esc_html( $label ) : '<span class="weelloow-sliding__sr">' . esc_html( $label ) . '</span>';

		$out  = '<div class="' . esc_attr( $cls ) . '" data-weelloow-sliding><div class="weelloow-sliding__panel" id="weelloow-sliding-panel">';
		$out .= '<button type="button" class="weelloow-sliding__close" aria-label="' . esc_attr__( 'Close', 'wee-core' ) . '"><span aria-hidden="true">&times;</span></button>';
		$out .= '<div class="weelloow-sliding__inner">' . wp_kses_post( isset( $v['content'] ) ? (string) $v['content'] : '' ) . '</div></div>';
		$out .= '<button type="button" class="weelloow-sliding__toggle" aria-expanded="' . ( $open ? 'true' : 'false' ) . '" aria-controls="weelloow-sliding-panel">' . $icon . '</button></div>';

		return $out;
	}

	/** @param array<string,mixed> $v Sliding bar values. */
	public static function sliding_css( array $v ): string {
		if ( ! self::sliding_on( $v ) ) {
			return '';
		}

		$s   = '.weelloow-sliding';
		$pos = self::position( $v );
		$css = '';

		if ( ! isset( $v['enabled'] ) || '1' !== (string) $v['enabled'] ) {
			$css .= '@media(min-width:641px){' . $s . '{display:none}}';
		}

		if ( ! isset( $v['on_mobile'] ) || '1' !== (string) $v['on_mobile'] ) {
			$css .= '@media(max-width:640px){' . $s . '{display:none}}';
		}

		$css .= '.weelloow-sliding__sr{position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}';
		$css .= '.weelloow-sliding__panel{position:relative}';
		$css .= '.weelloow-sliding__close{display:none;position:absolute;top:10px;right:10px;width:32px;height:32px;padding:0;border:0;background:transparent;color:inherit;font-size:26px;line-height:32px;cursor:pointer}';

		// Toggle styles (all drawn, so the menu style can fall back to the circle).
		$flex = 'display:-webkit-inline-box;display:-ms-inline-flexbox;display:inline-flex;';
		$css .= $s . '--t-circle .weelloow-sliding__toggle{' . $flex . '-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;width:34px;height:34px;padding:0;border-radius:50%;font-size:0}';
		$css .= $s . '--top' . $s . '--t-circle .weelloow-sliding__toggle{top:calc(100% + 8px)}';
		$tri  = $flex . '-webkit-box-align:start;-ms-flex-align:start;align-items:flex-start;-webkit-box-pack:end;-ms-flex-pack:end;justify-content:flex-end;width:56px;height:56px;padding:6px 9px;border-radius:0;font-size:0;-webkit-box-sizing:border-box;box-sizing:border-box;-webkit-clip-path:polygon(0 0,100% 0,100% 100%);clip-path:polygon(0 0,100% 0,100% 100%)';
		$css .= $s . '--t-triangle .weelloow-sliding__toggle{' . $tri . '}';
		$css .= $s . '--top' . $s . '--t-triangle .weelloow-sliding__toggle{right:0}';
		$css .= $s . '--left' . $s . '--t-triangle .weelloow-sliding__toggle{-webkit-box-pack:start;-ms-flex-pack:start;justify-content:flex-start;-webkit-clip-path:polygon(0 0,100% 0,0 100%);clip-path:polygon(0 0,100% 0,0 100%)}';
		$css .= $s . '--bottom' . $s . '--t-triangle .weelloow-sliding__toggle{-webkit-box-align:end;-ms-flex-align:end;align-items:flex-end;-webkit-clip-path:polygon(100% 0,100% 100%,0 100%);clip-path:polygon(100% 0,100% 100%,0 100%)}';
		$css .= $s . '--t-circle .weelloow-sliding__toggle::before,' . $s . '--t-triangle .weelloow-sliding__toggle::before{content:"+";font-size:22px;font-weight:400;line-height:1}';
		$css .= $s . '.is-open .weelloow-sliding__toggle::before{content:"\2212"}';
		$css .= $s . '--t-menu>.weelloow-sliding__toggle{display:none}' . $s . '--t-menu .weelloow-sliding__close{display:block}';
		$css .= '.weelloow-sliding__menu-item{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;list-style:none}';
		$css .= '.weelloow-sliding__menu-toggle{display:-webkit-inline-box;display:-ms-inline-flexbox;display:inline-flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;width:36px;height:36px;padding:0;border:0;background:transparent;color:inherit;cursor:pointer}';

		if ( 'right' === $pos || 'left' === $pos ) {
			$w    = self::len( isset( $v['width'] ) ? $v['width'] : '', '300px' );
			$off  = 'right' === $pos ? '100%' : '-100%';
			$css .= $s . $s . '--' . $pos . '{position:static}';
			$css .= $s . $s . '--' . $pos . ' .weelloow-sliding__panel{position:fixed;top:0;bottom:0;' . $pos . ':0;width:' . $w . ';max-width:100%;max-height:none;overflow:auto;z-index:100000;visibility:hidden;-webkit-transform:translateX(' . $off . ');transform:translateX(' . $off . ');-webkit-transition:-webkit-transform .35s ease,visibility 0s .35s;transition:transform .35s ease,visibility 0s .35s}';
			$css .= $s . $s . '--' . $pos . '.is-open .weelloow-sliding__panel{visibility:visible;-webkit-transform:none;transform:none;-webkit-transition:-webkit-transform .35s ease;transition:transform .35s ease}';
			$css .= $s . $s . '--' . $pos . ' .weelloow-sliding__toggle{position:fixed;top:var(--wp-admin--admin-bar--height,0px);' . $pos . ':0;' . ( 'right' === $pos ? 'left:auto' : 'right:auto' ) . ';z-index:100001}';
			$css .= $s . $s . '--' . $pos . $s . '--t-rectangle .weelloow-sliding__toggle{border-radius:' . ( 'right' === $pos ? '0 0 0 6px' : '0 0 6px 0' ) . '}';
			$css .= $s . $s . '--' . $pos . '.is-open .weelloow-sliding__toggle{' . $pos . ':' . $w . '}';
			$css .= $s . '--' . $pos . ' .weelloow-sliding__close{display:block}';

			if ( ! isset( $v['col_align'] ) || 'floated' !== (string) $v['col_align'] ) {
				$css .= $s . '--' . $pos . ' .weelloow-sliding__inner{-webkit-column-count:1;column-count:1}';
			}
		} elseif ( 'bottom' === $pos ) {
			$css .= $s . $s . '--bottom{position:fixed;top:auto;left:0;right:0;bottom:0;z-index:100000;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:reverse;-ms-flex-direction:column-reverse;flex-direction:column-reverse}';
			$css .= $s . $s . '--bottom .weelloow-sliding__toggle{position:static;-ms-flex-item-align:end;align-self:flex-end;margin-right:16px}' . $s . $s . '--bottom' . $s . '--t-rectangle .weelloow-sliding__toggle{border-radius:6px 6px 0 0}';
			$css .= $s . $s . '--bottom' . $s . '--t-triangle .weelloow-sliding__toggle{margin-right:0}' . $s . $s . '--bottom' . $s . '--t-circle .weelloow-sliding__toggle{margin-bottom:8px}';
		}

		// Mobile: Avada forces the triangle toggle (top right) for the square and circle styles.
		if ( isset( $v['on_mobile'] ) && '1' === (string) $v['on_mobile'] && 'top' === $pos ) {
			$css .= '@media(max-width:640px){' . $s . '--top' . $s . '--t-circle .weelloow-sliding__toggle,' . $s . '--top' . $s . '--t-rectangle .weelloow-sliding__toggle{' . $tri . ';top:100%;right:0}' . $s . '--top' . $s . '--t-rectangle .weelloow-sliding__toggle::before{content:"+";font-size:22px;font-weight:400;line-height:1}}';
		}

		$div = isset( $v['divider'] ) ? (string) $v['divider'] : '';

		if ( '' !== $div ) {
			$css .= '.weelloow-sliding__inner{-webkit-column-rule:1px solid ' . $div . ';column-rule:1px solid ' . $div . '}.weelloow-sliding__inner hr{border-color:' . $div . '}';
		}

		if ( isset( $v['border_on'] ) && '1' === (string) $v['border_on'] ) {
			$col  = isset( $v['border'] ) && '' !== (string) $v['border'] ? (string) $v['border'] : ( '' !== $div ? $div : 'rgba(255,255,255,.15)' );
			$side = array( 'top' => 'bottom', 'bottom' => 'top', 'right' => 'left', 'left' => 'right' )[ $pos ];
			$css .= '.weelloow-sliding__panel{border-' . $side . ':1px solid ' . $col . '}';
		}

		if ( isset( $v['toggle_color'] ) && '' !== (string) $v['toggle_color'] ) {
			$css .= '.weelloow-sliding__menu-toggle,.weelloow-sliding__close{color:' . $v['toggle_color'] . '}';
		}

		return $css;
	}
}
