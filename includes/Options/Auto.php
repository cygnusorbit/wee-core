<?php
/**
 * Declarative field output. A field can describe its own effect instead of the
 * section writing a `css` callable:
 *
 *   sel    CSS selector the value is written to
 *   prop   CSS property that takes the value (dimension, color, font, number, select, choice, image)
 *   unit   appended to a number
 *   on/off CSS declaration(s) for a toggle that is on / off
 *   map    value => declaration(s) for a select or choice
 *   media  max-width condition, or "tablet" / "mobile"
 *   cls    body class (toggle) or class prefix (select, choice)
 *   jskey  key under window.weelloowOpts[section] for the front-end script
 *
 * Values were validated when saved, so they are safe to write.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Auto {

	private const MEDIA = array(
		'tablet' => 'max-width:1024px',
		'mobile' => 'max-width:640px',
	);

	/**
	 * @param array<string,array<string,mixed>> $fields Normalized fields.
	 * @param array<string,string>              $v      Values.
	 */
	public static function css( array $fields, array $v ): string {
		$blocks = array();

		foreach ( $fields as $id => $f ) {
			if ( '' === $f['sel'] ) {
				continue;
			}

			$val = isset( $v[ $id ] ) ? (string) $v[ $id ] : '';

			// wee-patch-1187: a family with a backup font prints "family, backup".
			if ( '' !== $val && 'font' === $f['type'] && ! empty( $f['backup'] ) && ! empty( $v[ $f['backup'] ] ) ) {
				$val .= ', ' . (string) $v[ $f['backup'] ];
			}

			$decl = self::declaration( $f, $val );

			if ( '' === $decl ) {
				continue;
			}

			$media = isset( self::MEDIA[ $f['media'] ] ) ? self::MEDIA[ $f['media'] ] : (string) $f['media'];

			$blocks[ $media ][ $f['sel'] ][] = $decl;
		}

		$css = '';

		foreach ( $blocks as $media => $selectors ) {
			$inner = '';

			foreach ( $selectors as $sel => $decls ) {
				$inner .= $sel . '{' . implode( ';', $decls ) . '}';
			}

			$css .= '' === (string) $media ? $inner : '@media(' . $media . '){' . $inner . '}';
		}

		return $css;
	}

	/**
	 * @param array<string,mixed> $f   Field.
	 * @param string              $val Value.
	 */
	private static function declaration( array $f, string $val ): string {
		switch ( $f['type'] ) {
			case 'toggle':
				$decl = '1' === $val ? (string) $f['on'] : (string) $f['off'];

				return rtrim( trim( $decl ), ';' );

			case 'choice':
			case 'select':
				if ( isset( $f['map'][ $val ] ) ) {
					return rtrim( trim( (string) $f['map'][ $val ] ), ';' );
				}

				return '' !== $f['prop'] && '' !== $val ? $f['prop'] . ':' . $val : '';

			case 'image':
				return '' !== $f['prop'] && '' !== $val ? $f['prop'] . ':url("' . $val . '")' : '';

			case 'number':
				return '' !== $f['prop'] && '' !== $val ? $f['prop'] . ':' . $val . $f['unit'] : '';

			case 'spacing':
				$decl = array();

				foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $side ) {
					if ( '' !== $side && '' !== $f['prop'] ) {
						$decl[] = $f['prop'] . '-' . array( 'top', 'right', 'bottom', 'left' )[ $i ] . ':' . $side;
					}
				}

				return implode( ';', $decl );

			case 'dimension':
			case 'color':
			case 'font':
				return '' !== $f['prop'] && '' !== $val ? $f['prop'] . ':' . $val : '';
		}

		return '';
	}

	/**
	 * @param array<string,array<string,mixed>> $fields Normalized fields.
	 * @param array<string,string>              $v      Values.
	 * @return array<int,string>
	 */
	public static function classes( array $fields, array $v ): array {
		$out = array();

		foreach ( $fields as $id => $f ) {
			$val = isset( $v[ $id ] ) ? (string) $v[ $id ] : '';

			if ( '' === $f['cls'] || '' === $val ) {
				continue;
			}

			if ( 'toggle' === $f['type'] ) {
				if ( '1' === $val ) {
					$out[] = $f['cls'];
				}
			} elseif ( in_array( $f['type'], array( 'select', 'choice' ), true ) ) {
				$out[] = $f['cls'] . '-' . $val;
			}
		}

		return $out;
	}

	/**
	 * @param array<string,array<string,mixed>> $fields Normalized fields.
	 * @param array<string,string>              $v      Values.
	 * @return array<string,mixed>
	 */
	public static function js( array $fields, array $v ): array {
		$out = array();

		foreach ( $fields as $id => $f ) {
			$val = isset( $v[ $id ] ) ? (string) $v[ $id ] : '';

			if ( '' === $f['jskey'] || '' === $val ) {
				continue;
			}

			if ( 'toggle' === $f['type'] ) {
				if ( '1' === $val ) {
					$out[ $f['jskey'] ] = true;
				}
			} elseif ( 'number' === $f['type'] ) {
				$out[ $f['jskey'] ] = (float) $val;
			} else {
				$out[ $f['jskey'] ] = $val;
			}
		}

		return $out;
	}
}
