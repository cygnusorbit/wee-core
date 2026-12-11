<?php
/**
 * Avada parity: Builder Elements batch 2a (patch 292): Alert, Animations, Audio, Dropcap, Person,
 * Popover, Section Separator, Tag Cloud and Tagline Box. Colours and sizes are passed to the
 * new Wee-Builder elements as CSS variables; choices that an element can also set itself
 * become that element's default.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class ElementsC {

	/** Option => CSS variable read by Wee-Builder's base styles. */
	private const VARS = array(
		'info_bg_color'               => '--wee-alert-general-bg',
		'info_accent_color'           => '--wee-alert-general-accent',
		'danger_bg_color'             => '--wee-alert-error-bg',
		'danger_accent_color'         => '--wee-alert-error-accent',
		'success_bg_color'            => '--wee-alert-success-bg',
		'success_accent_color'        => '--wee-alert-success-accent',
		'warning_bg_color'            => '--wee-alert-notice-bg',
		'warning_accent_color'        => '--wee-alert-notice-accent',
		'audio_max_width'             => '--wee-audio-max',
		'audio_background_color'      => '--wee-audio-bg',
		'audio_progressbar_color'     => '--wee-audio-progress',
		'audio_border_color'          => '--wee-audio-border-color',
		'dropcap_color'               => '--wee-dropcap-color',
		'dropcap_text_color'          => '--wee-dropcap-text',
		'person_border_color'         => '--wee-person-border-color',
		'person_border_radius'        => '--wee-person-radius',
		'popover_heading_bg_color'    => '--wee-popover-heading-bg',
		'popover_content_bg_color'    => '--wee-popover-content-bg',
		'popover_border_color'        => '--wee-popover-border',
		'popover_text_color'          => '--wee-popover-text',
		'section_sep_bg'              => '--wee-sep-bg',
		'section_sep_border_color'    => '--wee-sep-border',
		'tagcloud_bg'                 => '--wee-tag-bg',
		'tagcloud_bg_hover'           => '--wee-tag-bg-hover',
		'tagcloud_color'              => '--wee-tag-color',
		'tagcloud_color_hover'        => '--wee-tag-color-hover',
		'tagcloud_border_color'       => '--wee-tag-border',
		'tagcloud_border_color_hover' => '--wee-tag-border-hover',
		'tagline_bg'                  => '--wee-tagline-bg',
		'tagline_border_color'        => '--wee-tagline-border',
	);

	/** Option => CSS variable, value in whole pixels. */
	private const PX = array(
		'alert_border_size'       => '--wee-alert-border-size',
		'audio_border_size'       => '--wee-audio-border-size',
		'person_border_size'      => '--wee-person-border-size',
		'section_sep_border_size' => '--wee-sep-border-size',
	);

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				if ( ! is_array( $d ) ) {
					return $d;
				}

				if ( 'alert' === $type && in_array( $v['alert_box_dismissable'] ?? '', array( 'boxed', 'floated', 'no' ), true ) ) {
					$d['dismiss'] = $v['alert_box_dismissable'];
				} elseif ( 'person' === $type ) {
					$align = strtolower( (string) ( $v['person_alignment'] ?? '' ) );
					$pos   = strtolower( (string) ( $v['person_icon_position'] ?? '' ) );
					$d['align']        = in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : ( $d['align'] ?? 'left' );
					$d['iconPosition'] = in_array( $pos, array( 'top', 'bottom' ), true ) ? $pos : ( $d['iconPosition'] ?? 'top' );
				} elseif ( 'popover' === $type && in_array( strtolower( (string) ( $v['popover_placement'] ?? '' ) ), array( 'top', 'right', 'bottom', 'left' ), true ) ) {
					$d['placement'] = strtolower( $v['popover_placement'] );
				}

				return $d;
			},
			13,
			2
		);

		// Animations: when entrance animations start, and on which devices.
		add_action(
			'wp_footer',
			static function () use ( $v ): void {
				$cfg = array(
					'offset' => in_array( $v['animation_offset'] ?? '', array( 'top-into-view', 'top-mid-of-view', 'bottom-in-view' ), true ) ? $v['animation_offset'] : 'top-into-view',
					'status' => in_array( $v['status_css_animations'] ?? '', array( 'desktop_and_mobile', 'desktop', 'off' ), true ) ? $v['status_css_animations'] : 'desktop_and_mobile',
				);

				if ( wp_script_is( 'wee-builder-motion', 'registered' ) ) {
					wp_add_inline_script( 'wee-builder-motion', 'window.weeBuilderMotion=' . wp_json_encode( $cfg ) . ';', 'before' );
				}
			},
			1
		);
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$g    = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$vars = '';

		foreach ( self::VARS as $opt => $var ) {
			$vars .= '' !== $g( $opt ) ? $var . ':' . $g( $opt ) . ';' : '';
		}

		foreach ( self::PX as $opt => $var ) {
			$vars .= '' !== $g( $opt ) ? $var . ':' . (int) $g( $opt ) . 'px;' : '';
		}

		$vars .= in_array( $g( 'alert_box_text_align' ), array( 'left', 'center', 'right' ), true ) ? '--wee-alert-align:' . $g( 'alert_box_text_align' ) . ';' : '';
		$vars .= 'capitalize' === $g( 'alert_box_text_transform' ) ? '--wee-alert-case:uppercase;' : '';
		$vars .= 'yes' === $g( 'alert_box_shadow' ) ? '--wee-alert-shadow:0 2px 6px rgba(0,0,0,.12);' : '';
		$vars .= self::corners( '--wee-alert-radius', $g( 'alert_border_radius' ) );
		$vars .= self::corners( '--wee-audio-radius', $g( 'audio_border_radius' ) );
		$vars .= in_array( $g( 'audio_controls_color_scheme' ), array( 'light', 'dark' ), true ) ? '--wee-audio-scheme:' . ( 'light' === $g( 'audio_controls_color_scheme' ) ? 'dark' : 'light' ) . ';' : '';
		$vars .= '' !== $g( 'person_background_color' ) ? '--wee-person-bg:' . $g( 'person_background_color' ) . ';--wee-person-pad:1.25em;' : '';

		$shadow = array(
			'glow'         => '0 0 %1$dpx %2$s',
			'dropshadow'   => '2px 3px %1$dpx %2$s',
			'bottomshadow' => '0 %3$dpx %1$dpx -%4$dpx %2$s',
		);

		if ( isset( $shadow[ $g( 'person_pic_style' ) ] ) ) {
			$blur  = '' !== $g( 'person_pic_style_blur' ) ? (int) $g( 'person_pic_style_blur' ) : 3;
			$vars .= '--wee-person-shadow:' . sprintf( $shadow[ $g( 'person_pic_style' ) ], $blur, '' !== $g( 'person_style_color' ) ? $g( 'person_style_color' ) : 'rgba(0,0,0,.3)', $blur + 6, $blur + 2 ) . ';';
		}

		$tb = array_pad( explode( '|', $g( 'tagline_margin' ) ), 3, '' );
		$vars .= '' !== trim( $tb[0] ) ? '--wee-tagline-mt:' . trim( $tb[0] ) . ';' : '';
		$vars .= '' !== trim( $tb[2] ) ? '--wee-tagline-mb:' . trim( $tb[2] ) . ';' : '';

		$css  = '' !== $vars ? ':root{' . $vars . '}' : '';
		$css .= 'yes' === $g( 'alert_box_link_color_inheritance' ) ? ':where(.wee-alert__text) a{color:inherit}' : '';
		$css .= self::sides( ':where(.wee-person)', 'margin-%s', $g( 'person_margin' ) );

		return $css;
	}

	private static function corners( string $var, string $val ): string {
		$parts = array_map( 'trim', array_pad( explode( '|', $val ), 4, '' ) );

		if ( '' === implode( '', $parts ) ) {
			return '';
		}

		return $var . ':' . implode( ' ', array_map( static fn( $p ) => '' !== $p ? $p : '0', $parts ) ) . ';';
	}

	private static function sides( string $sel, string $prop, string $val ): string {
		$out = '';

		foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $side ) {
			$side = trim( $side );
			$out .= '' !== $side ? sprintf( $prop, array( 'top', 'right', 'bottom', 'left' )[ $i ] ) . ':' . $side . ';' : '';
		}

		return '' === $out ? '' : $sel . '{' . $out . '}';
	}
}
