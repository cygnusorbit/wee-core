<?php
/**
 * Avada parity for Typography (patch 275): custom fonts and link-decoration exclusions.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Typo {

	/** Avada's weight list for custom fonts. */
	public const WEIGHTS = array(
		'100' => 'Ultra-Light 100',
		'200' => 'Light 200',
		'300' => 'Book 300',
		'400' => 'Normal 400',
		'500' => 'Medium 500',
		'600' => 'Semi-Bold 600',
		'700' => 'Bold 700',
		'800' => 'Extra-Bold 800',
		'900' => 'Ultra-Bold 900',
	);

	/** File key => CSS format(). */
	public const FORMATS = array(
		'woff2' => 'woff2',
		'woff'  => 'woff',
		'ttf'   => 'truetype',
		'eot'   => 'embedded-opentype',
		'svg'   => 'svg',
	);

	/** Link decoration exclusions: Avada key => selectors. */
	public const EXCLUDE = array(
		'breadcrumbs' => '.weelloow-breadcrumbs a',
		'buttons'     => '.wp-element-button,.wp-block-button__link,.wee-button',
		'headings'    => 'h1 a,h2 a,h3 a,h4 a,h5 a,h6 a',
		'menus'       => '.wp-block-navigation a,.wee-nav-menu a,.weelloow-topbar a',
		'tocs'        => '.wp-block-table-of-contents a,.wee-toc a',
		'tabstoggles' => '.wee-tabs a,.wee-accordion a,.wp-block-details a',
		'off_canvas'  => '.wee-off-canvas a,.weelloow-sliding a',
	);

	/** A font name safe inside a CSS string. */
	public static function name( string $raw ): string {
		return trim( str_replace( array( '"', "'", '\\', '<', '>', '{', '}', ';' ), '', sanitize_text_field( $raw ) ) );
	}

	/** Clean the repeater JSON. */
	public static function clean_fonts( string $raw ): string {
		$list = json_decode( $raw, true );
		$out  = array();

		foreach ( is_array( $list ) ? $list : array() as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$row = array(
				'name'   => self::name( isset( $item['name'] ) ? (string) $item['name'] : '' ),
				'weight' => isset( $item['weight'] ) && isset( self::WEIGHTS[ (string) $item['weight'] ] ) ? (string) $item['weight'] : '',
				'style'  => isset( $item['style'] ) && in_array( (string) $item['style'], array( 'normal', 'italic' ), true ) ? (string) $item['style'] : '',
			);

			foreach ( array_keys( self::FORMATS ) as $k ) {
				$row[ $k ] = isset( $item[ $k ] ) ? esc_url_raw( (string) $item[ $k ] ) : '';
			}

			$out[] = $row;
		}

		return (string) wp_json_encode( $out );
	}

	/** @font-face rules for the repeater JSON. */
	public static function font_faces( string $json ): string {
		$css = '';

		foreach ( (array) json_decode( $json, true ) as $f ) {
			if ( ! is_array( $f ) ) {
				continue;
			}

			$name = self::name( isset( $f['name'] ) ? (string) $f['name'] : '' );
			$src  = array();

			foreach ( self::FORMATS as $k => $format ) {
				if ( ! empty( $f[ $k ] ) ) {
					$src[] = 'url("' . esc_url( (string) $f[ $k ] ) . '") format("' . $format . '")';
				}
			}

			if ( '' === $name || array() === $src ) {
				continue;
			}

			$css .= '@font-face{font-family:"' . esc_html( $name ) . '";src:' . implode( ',', $src ) . ';font-display:swap';
			$css .= ! empty( $f['weight'] ) && isset( self::WEIGHTS[ (string) $f['weight'] ] ) ? ';font-weight:' . (string) $f['weight'] : '';
			$css .= ! empty( $f['style'] ) && in_array( (string) $f['style'], array( 'normal', 'italic' ), true ) ? ';font-style:' . (string) $f['style'] : '';
			$css .= '}';
		}

		return '' === $css ? '' : '<style id="weelloow-custom-font">' . $css . '</style>' . "\n";
	}

	/** @param array<string,mixed> $v Typography values. */
	public static function css( array $v ): string {
		if ( ! isset( $v['link_underline'] ) || '1' !== (string) $v['link_underline'] ) {
			return '';
		}

		$sel = array();

		foreach ( explode( ',', isset( $v['link_exclusions'] ) ? (string) $v['link_exclusions'] : '' ) as $k ) {
			if ( isset( self::EXCLUDE[ trim( $k ) ] ) ) {
				$sel[] = self::EXCLUDE[ trim( $k ) ];
			}
		}

		return array() === $sel ? '' : implode( ',', $sel ) . '{text-decoration:none!important}';
	}
}
