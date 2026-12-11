<?php
/**
 * Avada parity: Builder Elements rows that needed a Wee-Builder feature first (patches 301-302).
 * The rows set the defaults of the new element settings (new elements and elements saved before
 * the setting existed); each element can still change its own value. Colours and sizes are CSS.
 *
 * - Tabs: rotation interval and indicator, small-screen mode, breakpoint, sticky carousel tabs.
 * - Code block: line numbers and their colours, Copy button text.
 * - Gallery: Load More button or infinite scrolling.
 * - Countdown: site or visitor time zone.
 * - Progress bar: value and maximum value positions, maximum value colour.
 * - Social Icons: tooltip position.
 * - Before / After: labels (placement, hover, size, accent colour), handle design and colours,
 *   orientation and movement (patch 302).
 * - Countdown: show weeks, heading, subheading and link colours / sizes, link target (patch 302).
 * - Counter: icon size, icon on top (patch 302).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class ElementsG {

	/** Avada value => Wee-Builder value. */
	private const POS = array(
		'above_bar' => 'above',
		'on_bar'    => 'on',
		'below_bar' => 'below',
	);

	/**
	 * @param array<string,string> $v Builder Elements values.
	 * @return array<string,mixed> Element setting => default, for one element type.
	 */
	public static function defaults_for( string $type, array $v ): array {
		$get = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$out = array();

		switch ( $type ) {
			case 'tabs':
				if ( is_numeric( $get( 'tabs_autoplay_speed' ) ) ) {
					$out['interval'] = max( 1000, min( 20000, (int) $get( 'tabs_autoplay_speed' ) ) );
				}
				if ( in_array( $get( 'tabs_mobile_mode' ), array( 'accordion', 'toggle', 'carousel' ), true ) ) {
					$out['mobileMode'] = $get( 'tabs_mobile_mode' );
				}
				if ( in_array( $get( 'tabs_mobile_breakpoint' ), array( 'medium', 'small' ), true ) ) {
					$out['mobileAt'] = $get( 'tabs_mobile_breakpoint' );
				}
				if ( in_array( $get( 'tabs_mobile_sticky_tabs' ), array( 'yes', 'no' ), true ) ) {
					$out['sticky'] = 'yes' === $get( 'tabs_mobile_sticky_tabs' );
				}
				break;

			case 'code-block':
				if ( in_array( $get( 'syntax_highlighter_line_numbers' ), array( 'yes', 'no' ), true ) ) {
					$out['lineNumbers'] = 'yes' === $get( 'syntax_highlighter_line_numbers' );
				}
				if ( '' !== $get( 'syntax_highlighter_copy_to_clipboard_text' ) ) {
					$out['copyText'] = $get( 'syntax_highlighter_copy_to_clipboard_text' );
				}
				break;

			case 'gallery':
				if ( in_array( $get( 'gallery_pagination_type' ), array( 'button', 'infinite' ), true ) ) {
					$out['pagination'] = $get( 'gallery_pagination_type' );
				}
				break;

			case 'countdown':
				if ( in_array( $get( 'countdown_timezone' ), array( 'site_time', 'user_time' ), true ) ) {
					$out['timezone'] = 'user_time' === $get( 'countdown_timezone' ) ? 'user' : 'site';
				}
				if ( in_array( $get( 'countdown_show_weeks' ), array( 'yes', 'no' ), true ) ) {
					$out['weeks'] = 'yes' === $get( 'countdown_show_weeks' );
				}
				if ( '_blank' === $get( 'countdown_link_target' ) ) {
					$out['link'] = array(
						'url'    => '',
						'target' => '_blank',
						'rel'    => '',
					);
				}
				break;

			case 'progress-bar':
				if ( isset( self::POS[ $get( 'progressbar_text_position' ) ] ) ) {
					$out['valuePos'] = self::POS[ $get( 'progressbar_text_position' ) ];
				}
				if ( isset( self::POS[ $get( 'progressbar_maximum_value_text_position' ) ] ) ) {
					$out['maxPos'] = self::POS[ $get( 'progressbar_maximum_value_text_position' ) ];
				}
				break;

			case 'before-after':
				foreach ( array(
					'before_after_label_placement'  => array( 'labelPlacement', array( 'image-centered', 'image-up-down', 'out-image-up-down' ) ),
					'before_after_label_hover_type' => array( 'labelHover', array( 'together', 'individual' ) ),
					'before_after_handle_type'      => array( 'handle', array( 'default', 'square', 'rectangle', 'arrows', 'diamond', 'circle' ) ),
					'before_after_orientation'      => array( 'orientation', array( 'horizontal', 'vertical' ) ),
					'before_after_handle_movement'  => array( 'movement', array( 'drag_click', 'drag', 'hover' ) ),
				) as $opt => $map ) {
					if ( in_array( $get( $opt ), $map[1], true ) ) {
						$out[ $map[0] ] = $get( $opt );
					}
				}
				break;

			case 'social-icons':
				$tip = strtolower( $get( 'social_links_tooltip_placement' ) );
				if ( in_array( $tip, array( 'none', 'top', 'right', 'bottom', 'left' ), true ) ) {
					$out['tooltip'] = $tip;
				}
				break;
		}

		return $out;
	}

	/** @param array<string,string> $v Builder Elements values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				return is_array( $d ) && is_string( $type ) ? array_merge( $d, self::defaults_for( $type, $v ) ) : $d;
			},
			20,
			2
		);
	}

	/** @param array<string,string> $v Builder Elements values. */
	public static function css( array $v ): string {
		$get  = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$css  = '';
		$tabs = ( '' !== $get( 'tabs_autoplay_indicator_color' ) ? '--wee-tabs-indicator:' . $get( 'tabs_autoplay_indicator_color' ) . ';' : '' )
			. ( is_numeric( $get( 'tabs_autoplay_indicator_size' ) ) ? '--wee-tabs-indicator-size:' . max( 1, (int) $get( 'tabs_autoplay_indicator_size' ) ) . 'px;' : '' );
		$css .= '' !== $tabs ? ':where(.wee-tabs){' . $tabs . '}' : '';
		$code = ( '' !== $get( 'syntax_highlighter_line_number_background_color' ) ? '--wee-code-ln-bg:' . $get( 'syntax_highlighter_line_number_background_color' ) . ';' : '' )
			. ( '' !== $get( 'syntax_highlighter_line_number_text_color' ) ? '--wee-code-ln-color:' . $get( 'syntax_highlighter_line_number_text_color' ) . ';' : '' );
		$css .= '' !== $code ? ':where(.wee-code){' . $code . '}' : '';
		$css .= '' !== $get( 'progressbar_maximum_value_color' ) ? ':where(.wee-progress) .wee-progress__max{color:' . $get( 'progressbar_maximum_value_color' ) . '}' : '';

		// Before / After: label size and accent (text 100%, background 20% of it), handle colours.
		$accent = $get( 'before_after_accent_color' );
		$ba     = ( is_numeric( $get( 'before_after_font_size' ) ) ? '--wee-ba-label-size:' . max( 10, (int) $get( 'before_after_font_size' ) ) . 'px;' : '' )
			. ( '' !== $accent ? '--wee-ba-accent:' . $accent . ';--wee-ba-label-bg:color-mix(in srgb,' . $accent . ' 20%,transparent);' : '' )
			. ( '' !== $get( 'before_after_handle_color' ) ? '--wee-ba-handle-color:' . $get( 'before_after_handle_color' ) . ';' : '' )
			. ( '' !== $get( 'before_after_handle_bg' ) ? '--wee-ba-handle-bg:' . $get( 'before_after_handle_bg' ) . ';' : '' );
		$css   .= '' !== $ba ? ':where(.wee-ba,.wee-ba-wrap){' . $ba . '}' : '';

		// Countdown heading, subheading and link.
		foreach ( array(
			'heading'    => array( 'countdown_heading_font_size', 'countdown_heading_text_color' ),
			'subheading' => array( 'countdown_subheading_font_size', 'countdown_subheading_text_color' ),
			'link'       => array( '', 'countdown_link_text_color' ),
		) as $part => $keys ) {
			$rule = ( '' !== $keys[0] && '' !== $get( $keys[0] ) ? 'font-size:' . $get( $keys[0] ) . ';' : '' ) . ( '' !== $get( $keys[1] ) ? 'color:' . $get( $keys[1] ) . ';' : '' );
			$css .= '' !== $rule ? ':where(.wee-countdown) .wee-countdown__' . $part . '{' . rtrim( $rule, ';' ) . '}' : '';
		}

		// Counter icon size, and on top of the value.
		$css .= ':where(.wee-counter) .wee-counter__icon{font-size:' . ( is_numeric( $get( 'counter_box_icon_size' ) ) ? max( 1, (int) $get( 'counter_box_icon_size' ) ) : 50 ) . 'px}';
		$css .= 'yes' === $get( 'counter_box_icon_top' ) ? ':where(.wee-counter) .wee-counter__icon{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center;margin:0 0 .25em}' : '';

		return $css;
	}
}
