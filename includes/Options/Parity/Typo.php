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

			$css .= '@font-face{font-family:"' . esc_html( $name ) . '";src:' . implode( ',', $src ) . ';font-display:' . self::display(); // wee-patch-1194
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

	/** Avada "Standard Fonts" (same order and text as its font picker and the builder's). // wee-patch-431 */
	public const STANDARD = array(
		'-apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen-Sans, Ubuntu, Cantarell, \'Helvetica Neue\', sans-serif',
		'\'Iowan Old Style\', \'Apple Garamond\', Baskerville, \'Times New Roman\', \'Droid Serif\', Times, \'Source Serif Pro\', serif',
		'Menlo, Consolas, Monaco, \'Liberation Mono\', \'Lucida Console\', monospace',
		'Arial, Helvetica, sans-serif',
		'\'Arial Black\', Gadget, sans-serif',
		'\'Bookman Old Style\', serif',
		'\'Comic Sans MS\', cursive',
		'Courier, monospace',
		'Garamond, serif',
		'Georgia, serif',
		'Impact, Charcoal, sans-serif',
		'\'Lucida Console\', Monaco, monospace',
		'\'Lucida Sans Unicode\', \'Lucida Grande\', sans-serif',
		'\'MS Sans Serif\', Geneva, sans-serif',
		'\'MS Serif\', \'New York\', sans-serif',
		'\'Palatino Linotype\', \'Book Antiqua\', Palatino, serif',
		'Tahoma, Geneva, sans-serif',
		'\'Times New Roman\', Times, serif',
		'\'Trebuchet MS\', Helvetica, sans-serif',
		'Verdana, Geneva, sans-serif',
	);

	/** Reserved token slugs an extra typography set may not take. */
	private const RESERVED_SETS = array( 'heading', 'headings', 'subheading', 'subheadings', 'lead', 'body', 'small', 'mono', 'accent' );

	/**
	 * wee-patch-1187: every typography box gets a Backup Font part (Avada has one in each box).
	 * For a box whose Font Family part is a font field, adds the saved font field `<family>_backup`
	 * (same group) and the `backup` part, and tells the family field which field is its backup so
	 * Auto::css() can print `font-family: family, backup`. Boxes that already have a backup are left alone.
	 *
	 * @param array<string,array<string,mixed>> $fields Normalized fields of one section.
	 * @return array<string,array<string,mixed>>
	 */
	public static function with_backups( array $fields ): array {
		foreach ( $fields as $id => $box ) {
			if ( 'typography' !== $box['type'] || empty( $box['parts']['family'] ) || ! empty( $box['parts']['backup'] ) ) {
				continue;
			}

			$fam = (string) $box['parts']['family'];

			if ( ! isset( $fields[ $fam ] ) || 'font' !== $fields[ $fam ]['type'] ) {
				continue;
			}

			$bid = sanitize_key( $fam . '_backup' );

			if ( ! isset( $fields[ $bid ] ) ) {
				$fields[ $bid ] = \WeeCore\Options\Fields::normalize(
					$bid,
					array(
						'type'    => 'font',
						/* translators: %s: the label of the font family field. */
						'label'   => sprintf( __( '%s backup font', 'wee-core' ), (string) $fields[ $fam ]['label'] ),
						'default' => '',
						'group'   => (string) $fields[ $fam ]['group'],
						'desc'    => __( 'Used while the font loads, or when it is missing. Empty adds none.', 'wee-core' ),
					)
				);
			}

			$fields[ $fam ]['backup']         = $bid;
			$fields[ $id ]['parts']['backup'] = $bid;
		}

		return $fields;
	}

	/**
	 * Google family names (the builder's list), as array keys. Empty without the builder.
	 *
	 * @return array<string,true>
	 */
	public static function google_map(): array {
		if ( ! class_exists( '\\WeeBuilder\\Style\\GoogleFonts' ) ) {
			return array();
		}

		$out = array();

		foreach ( array_keys( \WeeBuilder\Style\GoogleFonts::names() ) as $name ) {
			$out[ (string) $name ] = true;
		}

		return $out;
	}

	/**
	 * wee-patch-1194: font-display for the fonts this plugin and the builder declare: Performance > Font Face Rendering
	 * (Block prints block; Swap Non-Icon Fonts and Swap All print swap: no icon font is loaded by our own CSS).
	 */
	public static function display(): string {
		return 'block' === \WeeCore\Options\Store::get( 'performance', 'font_display' ) ? 'block' : 'swap';
	}

	/**
	 * wee-patch-1192: the Standard Fonts stacks: the builder's list (one source) when the builder is active, else the copy above.
	 *
	 * @return string[]
	 */
	public static function standard_stacks(): array {
		if ( class_exists( '\\WeeBuilder\\Style\\GoogleFonts' ) && method_exists( '\\WeeBuilder\\Style\\GoogleFonts', 'standard' ) ) {
			$list = \WeeBuilder\Style\GoogleFonts::standard();

			if ( array() !== $list ) {
				return $list;
			}
		}

		return self::STANDARD;
	}

	/**
	 * Data of the Options font picker.
	 *
	 * @return array{standard:string[],custom:string[],google:string[]}
	 */
	public static function picker_data(): array {
		$custom = array();

		foreach ( (array) json_decode( \WeeCore\Options\Store::get( 'typography', 'custom_fonts' ), true ) as $f ) {
			if ( is_array( $f ) && ! empty( $f['name'] ) ) {
				$custom[ (string) $f['name'] ] = true;
			}
		}

		return array(
			'standard' => self::standard_stacks(), // wee-patch-1192
			'custom'   => array_map( 'strval', array_keys( $custom ) ),
			'google'   => array_map( 'strval', array_keys( self::google_map() ) ),
		);
	}

	/**
	 * Extra typography sets (the "Add New Typography Set" rows) as builder font tokens, slug => spec.
	 * The slug comes from the set name; a row without a valid font family, or whose slug is taken, is skipped.
	 *
	 * @param string $json Rows JSON.
	 * @return array<string,array<string,string>>
	 */
	public static function extra_sets( string $json ): array {
		$out  = array();
		$map  = array( 'weight' => 'variant', 'size' => 'size', 'line_height' => 'lineHeight', 'spacing' => 'letterSpacing', 'case' => 'transform', 'backup' => 'backup' );
		$rows = json_decode( $json, true );

		foreach ( is_array( $rows ) ? array_slice( $rows, 0, 30 ) : array() as $row ) {
			if ( ! is_array( $row ) || empty( $row['name'] ) || empty( $row['family'] ) ) {
				continue;
			}

			$slug = substr( sanitize_title( (string) $row['name'] ), 0, 38 );

			if ( 1 !== preg_match( '/\A[a-z0-9](?:[a-z0-9-]{0,36}[a-z0-9])?\z/', $slug ) || in_array( $slug, self::RESERVED_SETS, true ) || isset( $out[ $slug ] ) || 1 !== preg_match( \WeeCore\Options\Fields::FONT, (string) $row['family'] ) ) {
				continue;
			}

			$spec = array( 'name' => (string) $row['name'], 'stack' => (string) $row['family'] );

			foreach ( $map as $from => $to ) {
				if ( isset( $row[ $from ] ) && '' !== (string) $row[ $from ] ) {
					$spec[ $to ] = (string) $row[ $from ];
				}
			}

			$out[ $slug ] = $spec;
		}

		return $out;
	}

	/**
	 * Google Fonts stylesheet (CSS API v1: a weight a family does not have is skipped) for the Google
	 * families chosen in any Options font field and in the extra typography sets, or ''.
	 */
	public static function google_href(): string {
		$google = self::google_map();

		if ( array() === $google ) {
			return '';
		}

		$values  = \WeeCore\Options\Store::values();
		$stacks  = array();
		$weights = array( '400' => true, '700' => true );

		foreach ( \WeeCore\Options\Registry::sections() as $sid => $section ) {
			foreach ( $section['fields'] as $fid => $field ) {
				$val = isset( $values[ $sid ][ $fid ] ) ? (string) $values[ $sid ][ $fid ] : '';

				if ( '' === $val ) {
					continue;
				}

				if ( 'font' === $field['type'] ) {
					$stacks[] = $val;
				} elseif ( 'select' === $field['type'] && 1 === preg_match( '/(?:weight|variant)$/', (string) $fid ) && isset( self::WEIGHTS[ $val ] ) ) {
					$weights[ $val ] = true;
				}
			}
		}

		foreach ( self::extra_sets( isset( $values['typography']['extra_sets'] ) ? (string) $values['typography']['extra_sets'] : '' ) as $spec ) {
			$stacks[] = $spec['stack'];

			if ( isset( $spec['backup'] ) ) {
				$stacks[] = $spec['backup'];
			}

			if ( isset( $spec['variant'] ) && isset( self::WEIGHTS[ $spec['variant'] ] ) ) {
				$weights[ $spec['variant'] ] = true;
			}
		}

		$used = array();

		foreach ( $stacks as $stack ) {
			foreach ( explode( ',', $stack ) as $part ) {
				$name = trim( $part, " \t\n\r\"'" );

				if ( isset( $google[ $name ] ) ) {
					$used[ $name ] = true;
				}
			}
		}

		if ( array() === $used ) {
			return '';
		}

		ksort( $weights );
		$w   = implode( ',', array_keys( $weights ) );
		$fam = array();

		foreach ( array_slice( array_keys( $used ), 0, 12 ) as $name ) {
			$fam[] = str_replace( ' ', '+', (string) $name ) . ':' . $w;
		}

		return 'https://fonts.googleapis.com/css?family=' . implode( '%7C', $fam ) . '&display=' . self::display(); // wee-patch-1194
	}
}
