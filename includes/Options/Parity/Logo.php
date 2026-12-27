<?php
/**
 * Logo parity with Avada: sticky header logo, mobile logo (each with a retina version) and logo background.
 *
 * The variants are real <img> tags shown and hidden with CSS, so they work in every browser
 * (CSS `content:url()` on images does not work in Firefox).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Logo {

	private const HDR = 'header.wp-block-template-part';

	/** Variant => array( image field, retina field ). */
	private const VARIANTS = array(
		'sticky' => array( 'sticky_logo', 'sticky_logo_retina' ),
		'mobile' => array( 'mobile_logo', 'mobile_logo_retina' ),
		'dark'   => array( 'dark_logo', 'dark_logo_retina' ), // wee-patch-1425.
	);

	/** Widest screen (px) that shows the mobile header: Responsive > Header breakpoint, else the core navigation's 600px. */
	public static function breakpoint(): int {
		$b = Store::get( 'responsive', 'break_header' );

		return is_numeric( $b ) && (int) $b > 600 ? (int) $b : 600;
	}

	public static function img( string $src, string $retina, string $kind, string $width = '' ): string {
		$html = '<img class="weelloow-logo__img weelloow-logo__img--' . esc_attr( $kind ) . '" src="' . esc_url( $src ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '"';

		if ( '' !== $retina ) {
			$html .= ' srcset="' . esc_url( $src ) . ' 1x, ' . esc_url( $retina ) . ' 2x"';
		}

		if ( '' !== $width ) {
			$html .= ' width="' . esc_attr( $width ) . '"';
		}

		return $html . ' decoding="async">';
	}

	/**
	 * The sticky and mobile logo tags (empty when neither is set).
	 *
	 * @param array<string,mixed> $v Logo values.
	 */
	public static function extras( array $v, string $width = '' ): string {
		$out = '';

		foreach ( self::VARIANTS as $kind => $ids ) {
			$src = isset( $v[ $ids[0] ] ) ? (string) $v[ $ids[0] ] : '';

			// wee-patch-1426: the same file as the default logo is not a variant.
			if ( '' === $src || ( 'dark' !== $kind && isset( $v['logo'] ) && (string) $v['logo'] === $src ) ) {
				continue;
			}

			$out .= self::img( $src, isset( $v[ $ids[1] ] ) ? (string) $v[ $ids[1] ] : '', $kind, $width );
		}

		return $out;
	}

	/**
	 * Put the Options logo where the header shows its logo: the Wee-Builder Site Logo element
	 * (Theme Builder headers), else the block theme's Site Title. Nothing is added when neither exists.
	 *
	 * @param array<string,mixed> $v    Logo values.
	 * @param string              $logo Logo link markup.
	 */
	public static function place( string $html, array $v, string $logo ): string {
		$title = isset( $v['show_title'] ) && '1' === (string) $v['show_title']
			? '<span class="wee-site-logo__title">' . esc_html( (string) get_bloginfo( 'name' ) ) . '</span>'
			: '';

		$n   = 0;
		$out = preg_replace_callback(
			'#(<div class="wee-site-logo\b[^"]*"[^>]*>)(.*?)(</div>)#s',
			static function ( array $m ) use ( $logo, $title ): string {
				return $m[1] . $logo . $title . $m[3];
			},
			$html,
			-1,
			$n
		);

		if ( null !== $out && $n > 0 ) {
			return (string) $out;
		}

		$n   = 0;
		$out = preg_replace_callback(
			'#<(p|h[1-6]|div)\b[^>]*\bwp-block-site-title\b[^>]*>.*?</\1>#s',
			static function ( array $m ) use ( $logo, $title ): string {
				return $logo . ( '' !== $title ? $m[0] : '' );
			},
			$html,
			1,
			$n
		);

		return null !== $out && $n > 0 ? (string) $out : $html;
	}

	/**
	 * Add the variants to the core Site Logo block (used when no logo is set in Options).
	 *
	 * @param array<string,mixed> $v Logo values.
	 */
	public static function decorate( string $html, array $v ): string {
		if ( false !== strpos( $html, 'weelloow-logo__img--' ) ) {
			return $html;
		}

		$out = preg_replace_callback(
			'#(<a\b[^>]*\b(?:custom-logo-link|wee-site-logo__link)\b[^>]*>)(.*?)(</a>)#s',
			static function ( array $m ) use ( $v ): string {
				$width = preg_match( '#<img\b[^>]*\bwidth="(\d+)"#', $m[2], $w ) ? $w[1] : '';
				$extra = self::extras( $v, $width );

				if ( '' === $extra || false === strpos( $m[2], '<img' ) ) {
					return $m[0];
				}

				$cls   = 'weelloow-logo__img weelloow-logo__img--default';
				$inner = preg_match( '#<img\b[^>]*\bclass="#', $m[2] )
					? (string) preg_replace( '#(<img\b[^>]*\bclass=")([^"]*)"#', '$1$2 ' . $cls . '"', $m[2], 1 )
					: (string) preg_replace( '#<img\b#', '<img class="' . $cls . '"', $m[2], 1 );

				return $m[1] . $inner . $extra . $m[3];
			},
			$html,
			1
		);

		return null === $out ? $html : (string) $out;
	}

	/** @param array<string,mixed> $v Logo values. */
	public static function boot( array $v ): void {
		if ( '' === self::extras( $v ) ) {
			return;
		}

		$fix = static function ( $html ) use ( $v ) {
			return self::decorate( (string) $html, $v );
		};

		add_filter( 'render_block_core/site-logo', $fix );
		\WeeCore\Options\Features::inject( 'header', 'transform', $fix, 36 );
	}

	/**
	 * Swap the default logo for the dark one while the site is dark: the visitor's
	 * switch, or the device setting when the site has dark colours. wee-patch-1425.
	 */
	private static function dark_css(): string {
		$swap = static function ( string $root ): string {
			return $root . ' .weelloow-logo__img--default{display:none!important}' . $root . ' .weelloow-logo__img--dark{display:block!important}';
		};

		$css = '.weelloow-logo__img--dark{display:none!important}' . $swap( ':root[data-wee-theme="dark"]' );

		if ( class_exists( '\WeeBuilder\Style\GlobalStyles' ) && \WeeBuilder\Style\GlobalStyles::has_dark() ) {
			$css .= '@media (prefers-color-scheme:dark){' . $swap( ':root:not([data-wee-theme="light"])' ) . '}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Logo values. */
	public static function css( array $v ): string {
		$css = '';
		$h   = self::HDR;

		if ( isset( $v['logo_bg_on'] ) && '1' === (string) $v['logo_bg_on'] ) {
			$bg   = isset( $v['logo_bg'] ) && '' !== (string) $v['logo_bg'] ? (string) $v['logo_bg'] : 'var(--wee-color-primary)';
			$css .= '.wp-block-site-logo,.weelloow-logo{background:' . $bg . ';padding:8px 14px}';
		}

		$main   = isset( $v['logo'] ) ? (string) $v['logo'] : '';
		$sticky = ! empty( $v['sticky_logo'] ) && (string) $v['sticky_logo'] !== $main;
		$mobile = ! empty( $v['mobile_logo'] ) && (string) $v['mobile_logo'] !== $main;

		// wee-patch-1425: the dark mode logo takes the default logo's place.
		if ( ! empty( $v['dark_logo'] ) ) {
			$css .= self::dark_css();
		}

		if ( ! $sticky && ! $mobile ) {
			return $css;
		}

		$css .= '.weelloow-logo__img--sticky,.weelloow-logo__img--mobile{display:none!important;max-width:100%;height:auto}';

		if ( $sticky ) {
			$css .= $h . '.is-stuck .weelloow-logo__img--sticky,' . $h . '.is-shrunk .weelloow-logo__img--sticky{display:block!important}';
			$css .= $h . '.is-stuck .weelloow-logo__img--default,' . $h . '.is-shrunk .weelloow-logo__img--default{display:none!important}';
			$css .= $h . '.is-stuck .weelloow-logo__img--dark,' . $h . '.is-shrunk .weelloow-logo__img--dark{display:none!important}';
		}

		if ( $mobile ) {
			$css .= '@media(max-width:' . self::breakpoint() . 'px){';
			$css .= 'body ' . $h . ' .weelloow-logo__img--default,body ' . $h . ' .weelloow-logo__img.weelloow-logo__img--dark,body ' . $h . '.is-stuck .weelloow-logo__img--sticky,body ' . $h . '.is-shrunk .weelloow-logo__img--sticky{display:none!important}';
			$css .= 'body ' . $h . ' .weelloow-logo__img--mobile{display:block!important}}';
		}

		return $css;
	}
}
