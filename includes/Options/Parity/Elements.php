<?php
/**
 * Avada parity: Builder Elements options (patch 290). Global defaults for Wee-Builder elements.
 *
 * Every rule uses zero-specificity :where() selectors, so an element's own settings
 * (per-node .wee-n-* rules) always win, as in Avada where the element setting beats the global one.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Elements {

	public const BUTTON       = ':where(.wee-button)';
	public const BUTTON_HOVER = ':where(.wee-button:hover,.wee-button:focus-visible)';
	public const CONTAINER    = ':where(.wee-container)';
	public const ICON         = ':where(.wee-icon)';
	public const ICON_HOVER   = ':where(.wee-icon:hover)';
	public const IMAGE        = ':where(img.wee-image)';
	public const TEXT         = ':where(.wee-text)';
	public const HEADING      = ':where(.wee-heading)';
	public const DIVIDER      = ':where(.wee-divider)';
	public const VIDEO        = ':where(.wee-video)';

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $defaults, $type ) use ( $v ) {
				if ( ! is_array( $defaults ) ) {
					return $defaults;
				}

				// Column Spacing: the containers' column gap (Wee-Builder gaps are whole pixels).
				if ( 'container' === $type && '' === (string) ( $v['d_container_columngap'] ?? '' ) && preg_match( '/^\s*(\d{1,3})\s*(px)?\s*$/', (string) ( $v['col_spacing'] ?? '' ), $m ) ) {
					$defaults['columnGap'] = min( 120, (int) $m[1] );
				}

				if ( 'video' === $type && 'no' === ( $v['video_controls'] ?? 'yes' ) ) {
					$defaults['controls'] = false;
				}

				return $defaults;
			},
			11,
			2
		);

		add_filter(
			'wee_builder_column_fallbacks',
			static function ( $fb ) use ( $v ) {
				$fb           = is_array( $fb ) ? $fb : array();
				$fb['tablet'] = '1_1' === ( $v['col_width_medium'] ?? '' ) ? '1_1' : '';
				$fb['mobile'] = 'inherit_from_large' === ( $v['col_width_small'] ?? '' ) ? '' : '1_1';

				return $fb;
			}
		);

		add_filter(
			'wee_builder_video_preload',
			static function ( $preload ) use ( $v ) {
				$want = (string) ( $v['video_preload'] ?? '' );

				return in_array( $want, array( 'auto', 'metadata', 'none' ), true ) ? $want : $preload;
			}
		);
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$g   = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$css = '';

		// Button.
		$css .= self::gradient( self::BUTTON, $g( 'button_gradient_top_color' ), $g( 'button_gradient_bottom_color' ), $v );
		$css .= self::gradient( self::BUTTON_HOVER, $g( 'button_gradient_top_color_hover' ), $g( 'button_gradient_bottom_color_hover' ), $v );
		$css .= self::sides( self::BUTTON, 'border-%s-width', $g( 'button_border_width' ), true );
		$css .= self::radius( self::BUTTON, $g( 'button_border_radius' ) );

		if ( '3d' === $g( 'button_type' ) ) {
			$bevel = '' !== $g( 'button_bevel_color' ) ? $g( 'button_bevel_color' ) : 'rgba(0,0,0,.25)';
			$hover = '' !== $g( 'button_bevel_color_hover' ) ? $g( 'button_bevel_color_hover' ) : $bevel;
			$css  .= self::BUTTON . '{position:relative;box-shadow:0 3px 0 0 ' . $bevel . '}' . self::BUTTON_HOVER . '{box-shadow:0 3px 0 0 ' . $hover . '}:where(.wee-button:active){top:2px;box-shadow:0 1px 0 0 ' . $hover . '}';
		}

		// Container.
		$tpl  = (string) Store::get( 'layout', 'page_template' );
		$css .= self::sides( self::CONTAINER, 'padding-%s', $g( 'site' === $tpl ? 'container_padding_default' : 'container_padding_100' ) );
		$css .= self::gradient( self::CONTAINER, $g( 'full_width_gradient_start_color' ), $g( 'full_width_gradient_end_color' ), array() );
		$css .= self::sides( self::CONTAINER, 'border-%s-width', $g( 'full_width_border_sizes' ), true );

		// Icon.
		$size = $g( 'icon_size' );
		if ( '' !== $size ) {
			$css .= self::ICON . '{font-size:' . (int) $size . 'px}' . self::ICON . ' svg{width:1em;height:1em}';
		}

		if ( 'yes' === $g( 'icon_circle' ) ) {
			$css .= self::ICON . '{display:inline-flex;align-items:center;justify-content:center;padding:.5em;border-radius:50%;background-color:' . ( '' !== $g( 'icon_circle_color' ) ? $g( 'icon_circle_color' ) : 'transparent' ) . '}';
			$css .= '' !== $g( 'icon_circle_color_hover' ) ? self::ICON_HOVER . '{background-color:' . $g( 'icon_circle_color_hover' ) . '}' : '';
		}

		if ( '' !== $g( 'icon_border_size' ) && (int) $g( 'icon_border_size' ) > 0 ) {
			$css .= self::ICON . '{border:' . (int) $g( 'icon_border_size' ) . 'px solid ' . ( '' !== $g( 'icon_border_color' ) ? $g( 'icon_border_color' ) : 'currentColor' ) . '}';
			$css .= '' !== $g( 'icon_border_color_hover' ) ? self::ICON_HOVER . '{border-color:' . $g( 'icon_border_color_hover' ) . '}' : '';
		}

		$css .= self::radius( self::ICON, $g( 'icon_border_radius' ) );

		switch ( $g( 'icon_hover_type' ) ) {
			case 'slide':
				$css .= self::ICON . '{transition:transform .3s,color .3s,background-color .3s,border-color .3s}' . self::ICON_HOVER . '{transform:translateY(-4px)}';
				break;
			case 'pulsate':
				$css .= '@keyframes weelloow-pulsate{0%{transform:scale(1)}50%{transform:scale(1.12)}100%{transform:scale(1)}}' . self::ICON_HOVER . '{animation:weelloow-pulsate 1s infinite}';
				break;
			case 'fade':
				$css .= self::ICON . '{transition:color .3s,background-color .3s,border-color .3s}';
				break;
		}

		// Image.
		$color = '' !== $g( 'imgframe_style_color' ) ? $g( 'imgframe_style_color' ) : 'rgba(0,0,0,.3)';
		$blur  = (int) ( '' !== $g( 'imageframe_blur' ) ? $g( 'imageframe_blur' ) : 3 );
		$map   = array(
			'glow'         => '0 0 ' . $blur . 'px ' . $color,
			'dropshadow'   => '2px 3px ' . $blur . 'px ' . $color,
			'bottomshadow' => '0 ' . ( $blur + 6 ) . 'px ' . $blur . 'px -' . ( $blur + 2 ) . 'px ' . $color,
		);
		$css  .= isset( $map[ $g( 'imageframe_style_type' ) ] ) ? self::IMAGE . '{box-shadow:' . $map[ $g( 'imageframe_style_type' ) ] . '}' : '';

		if ( '' !== $g( 'imageframe_border_size' ) && (int) $g( 'imageframe_border_size' ) > 0 ) {
			$css .= self::IMAGE . '{border-width:' . (int) $g( 'imageframe_border_size' ) . 'px;border-style:solid}';
		}

		// Separator (Divider).
		$css .= self::divider( $g( 'separator_style_type' ), $g( 'sep_color' ), $g( 'separator_border_size' ) );

		// Separator icon (a Divider with an icon): size, colour, and the circle around it (Avada: Separator Circle).
		$icon  = ':where(.wee-divider__icon)';
		$isize = '' !== $g( 'separator_icon_size' ) ? max( 1, (int) $g( 'separator_icon_size' ) ) : 16;
		$css  .= $icon . '{font-size:' . $isize . 'px' . ( '' !== $g( 'separator_icon_color' ) ? ';color:' . $g( 'separator_icon_color' ) : '' ) . '}';

		if ( '0' !== $g( 'separator_circle' ) ) {
			$css .= $icon . '{padding:.75em;border-radius:50%;border:1px solid ' . ( '' !== $g( 'sep_color' ) ? $g( 'sep_color' ) : 'rgba(127,127,127,.3)' ) . ( '' !== $g( 'separator_circle_bg_color' ) ? ';background-color:' . $g( 'separator_circle_bg_color' ) : '' ) . '}';
		}

		// Title (Heading).
		$css .= self::title( $g( 'title_style_type' ), $g( 'title_border_color' ) );
		$mob  = self::sides( self::HEADING, 'margin-%s', $g( 'title_margin_mobile' ) );
		$css .= '' !== $mob ? '@media(max-width:' . (int) Store::get( 'responsive', 'mobile_breakpoint' ) . 'px){' . $mob . '}' : '';

		return $css;
	}

	/**
	 * Avada gradient: start and end colour, positions, linear angle or radial direction.
	 *
	 * @param array<string,string> $v Values (button keys), empty for a plain 180deg gradient.
	 */
	private static function gradient( string $sel, string $start, string $end, array $v ): string {
		if ( '' === $start && '' === $end ) {
			return '';
		}

		if ( '' === $start || '' === $end || $start === $end ) {
			return $sel . '{background-color:' . ( '' !== $start ? $start : $end ) . ';background-image:none}';
		}

		$p1 = isset( $v['button_gradient_start'] ) && '' !== $v['button_gradient_start'] ? (int) $v['button_gradient_start'] : 0;
		$p2 = isset( $v['button_gradient_end'] ) && '' !== $v['button_gradient_end'] ? (int) $v['button_gradient_end'] : 100;
		$st = $start . ' ' . $p1 . '%,' . $end . ' ' . $p2 . '%';

		if ( 'radial' === ( $v['button_gradient_type'] ?? '' ) ) {
			$dir = preg_match( '/^(left|right|center) (top|center|bottom)$/', (string) ( $v['button_radial_direction'] ?? '' ) ) ? $v['button_radial_direction'] : 'center center';

			return $sel . '{background-color:' . $start . ';background-image:radial-gradient(circle at ' . $dir . ',' . $st . ')}';
		}

		$angle = isset( $v['button_gradient_angle'] ) && '' !== $v['button_gradient_angle'] ? (int) $v['button_gradient_angle'] : 180;

		return $sel . '{background-color:' . $start . ';background-image:linear-gradient(' . $angle . 'deg,' . $st . ')}';
	}

	/** Four "top|right|bottom|left" values into one property per side. */
	private static function sides( string $sel, string $prop, string $val, bool $border = false ): string {
		$out = '';

		foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $side ) {
			$side = trim( $side );

			if ( '' !== $side ) {
				$out .= sprintf( $prop, array( 'top', 'right', 'bottom', 'left' )[ $i ] ) . ':' . $side . ';';
			}
		}

		return '' === $out ? '' : $sel . '{' . $out . ( $border ? 'border-style:solid;' : '' ) . '}';
	}

	/** Four "top-left|top-right|bottom-right|bottom-left" values. */
	private static function radius( string $sel, string $val ): string {
		$out = '';

		foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $corner ) {
			$corner = trim( $corner );

			if ( '' !== $corner ) {
				$out .= 'border-' . array( 'top-left', 'top-right', 'bottom-right', 'bottom-left' )[ $i ] . '-radius:' . $corner . ';';
			}
		}

		return '' === $out ? '' : $sel . '{' . $out . '}';
	}

	private static function divider( string $style, string $color, string $size ): string {
		$w   = '' !== $size ? (int) $size . 'px' : '1px';
		$c   = '' !== $color ? $color : 'currentColor';
		$css = '' !== $color ? self::DIVIDER . '{color:' . $color . ';opacity:1}' : '';

		if ( '' === $style ) {
			return $css . ( '' !== $size ? self::DIVIDER . '{border-top-width:' . $w . '}' : '' );
		}

		list( $kind, $line ) = array_pad( explode( '|', $style ), 2, 'solid' );

		switch ( $kind ) {
			case 'none':
				return $css . self::DIVIDER . '{border:0;height:0}';
			case 'single':
				return $css . self::DIVIDER . '{border:0;border-top:' . $w . ' ' . $line . ' ' . $c . ';height:0;opacity:1}';
			case 'double':
				return $css . self::DIVIDER . '{border:0;border-top:' . $w . ' ' . $line . ' ' . $c . ';border-bottom:' . $w . ' ' . $line . ' ' . $c . ';height:3px;opacity:1}';
			case 'shadow':
				return $css . self::DIVIDER . '{border:0;height:6px;opacity:1;background:radial-gradient(ellipse at 50% 0,' . ( '' !== $color ? $color : 'rgba(0,0,0,.25)' ) . ',transparent 70%)}';
			case 'wavy':
				$svg = rawurlencode( '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="8"><path d="M0 4q5-5 10 0t10 0" fill="none" stroke="black" stroke-width="' . max( 1, (int) $w ) . '"/></svg>' );

				return $css . self::DIVIDER . '{border:0;height:8px;opacity:1;background-color:' . $c . ';-webkit-mask:url("data:image/svg+xml,' . $svg . '") repeat-x center;mask:url("data:image/svg+xml,' . $svg . '") repeat-x center}';
		}

		return $css;
	}

	private static function title( string $style, string $color ): string {
		if ( '' === $style || 'none' === $style ) {
			return '';
		}

		list( $kind, $line ) = array_pad( explode( ' ', $style ), 2, 'solid' );
		$c = '' !== $color ? $color : 'currentColor';

		if ( 'underline' === $kind ) {
			return self::HEADING . '{padding-bottom:.35em;border-bottom:1px ' . $line . ' ' . $c . '}';
		}

		$rule = 'double' === $kind ? 'height:5px;border-top:1px ' . $line . ' ' . $c . ';border-bottom:1px ' . $line . ' ' . $c : 'border-top:1px ' . $line . ' ' . $c;

		return self::HEADING . '{display:flex;align-items:center;gap:.6em}:where(.wee-heading)::after{content:"";flex:1 1 auto;min-width:2em;' . $rule . '}';
	}
}
