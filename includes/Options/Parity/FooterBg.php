<?php
/**
 * Avada parity for Footer and Background (patch 272): CSS helpers and pattern tiles.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class FooterBg {

	public const F = 'footer.wp-block-template-part';

	/** Widget-area columns: block columns or the first container of a Wee-Builder footer. */
	public const COLS = 'footer.wp-block-template-part .wp-block-column,footer.wp-block-template-part .wee-builder>.wee-container:first-child>.wee-column';

	/** Every column except the first (for the vertical divider). */
	public const COLS_NEXT = 'footer.wp-block-template-part .wp-block-column+.wp-block-column,footer.wp-block-template-part .wee-builder>.wee-container:first-child>.wee-column+.wee-column';

	public const HEADS = 'footer.wp-block-template-part h1,footer.wp-block-template-part h2,footer.wp-block-template-part h3,footer.wp-block-template-part h4,footer.wp-block-template-part h5,footer.wp-block-template-part h6';

	/** Background patterns: id => CSS. */
	public const PATTERNS = array(
		'dots'     => 'background-image:radial-gradient(var(--weelloow-pattern,rgba(0,0,0,.14)) 1.2px,transparent 1.2px);background-size:16px 16px',
		'grid'     => 'background-image:linear-gradient(var(--weelloow-pattern,rgba(0,0,0,.08)) 1px,transparent 1px),linear-gradient(90deg,var(--weelloow-pattern,rgba(0,0,0,.08)) 1px,transparent 1px);background-size:24px 24px',
		'lines'    => 'background-image:repeating-linear-gradient(0deg,var(--weelloow-pattern,rgba(0,0,0,.08)) 0 1px,transparent 1px 8px)',
		'diagonal' => 'background-image:repeating-linear-gradient(45deg,var(--weelloow-pattern,rgba(0,0,0,.08)) 0 1px,transparent 1px 10px)',
		'checker'  => 'background-image:conic-gradient(var(--weelloow-pattern,rgba(0,0,0,.07)) 25%,transparent 0 50%,var(--weelloow-pattern,rgba(0,0,0,.07)) 0 75%,transparent 0);background-size:28px 28px',
		'cross'    => 'background-image:linear-gradient(45deg,var(--weelloow-pattern,rgba(0,0,0,.08)) 1px,transparent 1px),linear-gradient(-45deg,var(--weelloow-pattern,rgba(0,0,0,.08)) 1px,transparent 1px);background-size:20px 20px',
	);

	/** Tiles shown in the pattern picker (our own drawings). */
	public const TILES = array(
        'dots' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><circle cx="6" cy="6" r="1.6" fill="#8c8f94"/><circle cx="6" cy="18" r="1.6" fill="#8c8f94"/><circle cx="6" cy="30" r="1.6" fill="#8c8f94"/><circle cx="6" cy="42" r="1.6" fill="#8c8f94"/><circle cx="6" cy="54" r="1.6" fill="#8c8f94"/><circle cx="18" cy="6" r="1.6" fill="#8c8f94"/><circle cx="18" cy="18" r="1.6" fill="#8c8f94"/><circle cx="18" cy="30" r="1.6" fill="#8c8f94"/><circle cx="18" cy="42" r="1.6" fill="#8c8f94"/><circle cx="18" cy="54" r="1.6" fill="#8c8f94"/><circle cx="30" cy="6" r="1.6" fill="#8c8f94"/><circle cx="30" cy="18" r="1.6" fill="#8c8f94"/><circle cx="30" cy="30" r="1.6" fill="#8c8f94"/><circle cx="30" cy="42" r="1.6" fill="#8c8f94"/><circle cx="30" cy="54" r="1.6" fill="#8c8f94"/><circle cx="42" cy="6" r="1.6" fill="#8c8f94"/><circle cx="42" cy="18" r="1.6" fill="#8c8f94"/><circle cx="42" cy="30" r="1.6" fill="#8c8f94"/><circle cx="42" cy="42" r="1.6" fill="#8c8f94"/><circle cx="42" cy="54" r="1.6" fill="#8c8f94"/><circle cx="54" cy="6" r="1.6" fill="#8c8f94"/><circle cx="54" cy="18" r="1.6" fill="#8c8f94"/><circle cx="54" cy="30" r="1.6" fill="#8c8f94"/><circle cx="54" cy="42" r="1.6" fill="#8c8f94"/><circle cx="54" cy="54" r="1.6" fill="#8c8f94"/></svg>',
        'grid' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><rect x="10" y="0" width="1" height="60" fill="#a7aaad"/><rect x="0" y="10" width="60" height="1" fill="#a7aaad"/><rect x="22" y="0" width="1" height="60" fill="#a7aaad"/><rect x="0" y="22" width="60" height="1" fill="#a7aaad"/><rect x="34" y="0" width="1" height="60" fill="#a7aaad"/><rect x="0" y="34" width="60" height="1" fill="#a7aaad"/><rect x="46" y="0" width="1" height="60" fill="#a7aaad"/><rect x="0" y="46" width="60" height="1" fill="#a7aaad"/><rect x="58" y="0" width="1" height="60" fill="#a7aaad"/><rect x="0" y="58" width="60" height="1" fill="#a7aaad"/></svg>',
        'lines' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><rect x="0" y="4" width="60" height="1" fill="#a7aaad"/><rect x="0" y="12" width="60" height="1" fill="#a7aaad"/><rect x="0" y="20" width="60" height="1" fill="#a7aaad"/><rect x="0" y="28" width="60" height="1" fill="#a7aaad"/><rect x="0" y="36" width="60" height="1" fill="#a7aaad"/><rect x="0" y="44" width="60" height="1" fill="#a7aaad"/><rect x="0" y="52" width="60" height="1" fill="#a7aaad"/></svg>',
        'diagonal' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><path d="M-60 60 L0 0 M-50 60 L10 0 M-40 60 L20 0 M-30 60 L30 0 M-20 60 L40 0 M-10 60 L50 0 M0 60 L60 0 M10 60 L70 0 M20 60 L80 0 M30 60 L90 0 M40 60 L100 0 M50 60 L110 0" stroke="#a7aaad" stroke-width="1"/></svg>',
        'checker' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><rect x="0" y="0" width="10" height="10" fill="#c3c4c7"/><rect x="0" y="20" width="10" height="10" fill="#c3c4c7"/><rect x="0" y="40" width="10" height="10" fill="#c3c4c7"/><rect x="10" y="10" width="10" height="10" fill="#c3c4c7"/><rect x="10" y="30" width="10" height="10" fill="#c3c4c7"/><rect x="10" y="50" width="10" height="10" fill="#c3c4c7"/><rect x="20" y="0" width="10" height="10" fill="#c3c4c7"/><rect x="20" y="20" width="10" height="10" fill="#c3c4c7"/><rect x="20" y="40" width="10" height="10" fill="#c3c4c7"/><rect x="30" y="10" width="10" height="10" fill="#c3c4c7"/><rect x="30" y="30" width="10" height="10" fill="#c3c4c7"/><rect x="30" y="50" width="10" height="10" fill="#c3c4c7"/><rect x="40" y="0" width="10" height="10" fill="#c3c4c7"/><rect x="40" y="20" width="10" height="10" fill="#c3c4c7"/><rect x="40" y="40" width="10" height="10" fill="#c3c4c7"/><rect x="50" y="10" width="10" height="10" fill="#c3c4c7"/><rect x="50" y="30" width="10" height="10" fill="#c3c4c7"/><rect x="50" y="50" width="10" height="10" fill="#c3c4c7"/></svg>',
        'cross' => '<svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="60" height="60" fill="#f6f7f7"/><path d="M-60 60 L0 0 M-60 0 L0 60 M-48 60 L12 0 M-48 0 L12 60 M-36 60 L24 0 M-36 0 L24 60 M-24 60 L36 0 M-24 0 L36 60 M-12 60 L48 0 M-12 0 L48 60 M0 60 L60 0 M0 0 L60 60 M12 60 L72 0 M12 0 L72 60 M24 60 L84 0 M24 0 L84 60 M36 60 L96 0 M36 0 L96 60 M48 60 L108 0 M48 0 L108 60" stroke="#a7aaad" stroke-width="1"/></svg>',
	);

	private const DIVIDER_STYLES = array( 'none', 'solid', 'dashed', 'dotted', 'double', 'groove', 'ridge' );

	/** @param array<string,mixed> $v Footer values. */
	public static function footer_css( array $v ): string {
		$f   = self::F;
		$css = '';
		$c   = isset( $v['columns'] ) ? (int) $v['columns'] : 0;

		if ( $c >= 1 && $c <= 6 ) {
			$css .= $f . ' .wp-block-columns,' . $f . ' .wee-builder>.wee-container:first-child{display:grid;grid-template-columns:repeat(' . $c . ',minmax(0,1fr))}';
			$css .= $f . ' .wee-builder>.wee-container:first-child>.wee-column{width:auto;max-width:none;-ms-flex-preferred-size:auto;flex-basis:auto}';
		}

		$reveal = $f . '{position:-webkit-sticky;position:sticky;bottom:0;z-index:0}.wp-site-blocks>main{position:relative;z-index:1;background:var(--wp--preset--color--base,#fff)}';
		$sticky = '.wp-site-blocks{min-height:100vh;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-ms-flex-direction:column;flex-direction:column}.wp-site-blocks>footer{margin-top:auto}';
		$fixed  = $f . '{background-attachment:fixed}';

		switch ( isset( $v['effect'] ) ? (string) $v['effect'] : 'none' ) {
			case 'footer_parallax_effect':
				$css .= $reveal;
				break;
			case 'footer_area_bg_parallax':
				$css .= $fixed;
				break;
			case 'footer_sticky':
				$css .= $sticky;
				break;
			case 'footer_sticky_with_parallax_bg_image':
				$css .= $sticky . $fixed;
				break;
		}

		if ( isset( $v['divider_on'] ) && '1' === (string) $v['divider_on'] ) {
			$size  = isset( $v['divider_size'] ) && is_numeric( $v['divider_size'] ) ? (float) $v['divider_size'] : 1;
			$style = isset( $v['divider_style'] ) && in_array( (string) $v['divider_style'], self::DIVIDER_STYLES, true ) ? (string) $v['divider_style'] : 'solid';
			$color = isset( $v['divider_color'] ) && '' !== (string) $v['divider_color'] ? (string) $v['divider_color'] : 'rgba(128,128,128,.4)';
			$css  .= self::COLS_NEXT . '{border-left:' . $size . 'px ' . $style . ' ' . $color . '}';
		}

		if ( isset( $v['bg_full'] ) && '1' === (string) $v['bg_full'] ) {
			$css .= $f . '{background-size:cover;background-position:center center}';
		}

		if ( isset( $v['copy_center'] ) && '1' === (string) $v['copy_center'] ) {
			$css .= '.weelloow-copyright{text-align:center}';
		}

		$b = isset( $v['copy_border_size'] ) && is_numeric( $v['copy_border_size'] ) ? (float) $v['copy_border_size'] : 0;

		if ( $b > 0 ) {
			$css .= '.weelloow-copyright{border-top-style:solid;border-top-width:' . $b . 'px}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Background values. */
	public static function bg_css( array $v ): string {
		$css = '';

		if ( isset( $v['full'] ) && '1' === (string) $v['full'] ) {
			$css .= 'body,body.weelloow-boxed,html body.weelloow-builder-page{background-size:cover;background-position:center center}';
		}

		if ( isset( $v['pattern_on'] ) && '1' === (string) $v['pattern_on'] ) {
			$p    = isset( $v['pattern'] ) && isset( self::PATTERNS[ (string) $v['pattern'] ] ) ? (string) $v['pattern'] : 'dots';
			$css .= 'body,body.weelloow-boxed,html body.weelloow-builder-page{' . self::PATTERNS[ $p ] . '}';
		}

		if ( isset( $v['content_full'] ) && '1' === (string) $v['content_full'] ) {
			$css .= '.wp-site-blocks>main{background-size:cover;background-position:center center}';
		}

		return $css;
	}
}
