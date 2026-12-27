<?php
/**
 * Option field types: clean a submitted value and draw the control.
 *
 * Every value is stored as a string ("1"/"0" for toggles) so it can go straight into CSS.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Fields {

	public const DIMENSION = '/^(0|auto|-?\d{1,4}(\.\d{1,3})?(px|em|rem|%|vw|vh|ch)?)$/';
	public const COLOR     = '/^(#[0-9a-fA-F]{3,8}|(rgb|hsl)a?\([0-9 ,.%\/]{3,40}\)|transparent)$/';
	public const SVG       = array(
		'svg'    => array( 'viewbox' => true, 'xmlns' => true, 'width' => true, 'height' => true, 'aria-hidden' => true, 'focusable' => true ),
		'rect'   => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'circle' => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true ),
		'path'   => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
	);
	public const FONT      = '/^[A-Za-z0-9 ,\'"._-]{1,200}$/';
	/** wee-patch-1190: a typography part linked to a global typography set. */
	public const SETREF    = '/^var\(--wee-(?:font|fontset)-[a-z0-9]+(?:-[a-z0-9]+)*\)$/';

	/**
	 * Fill in the keys every field must have.
	 *
	 * @param string              $id    Field id.
	 * @param array<string,mixed> $field Field as written in a section file.
	 * @return array<string,mixed>
	 */
	public static function normalize( string $id, array $field ): array {
		$field = $field + array(
			'type'    => 'text',
			'label'   => $id,
			'desc'    => '',
			'default' => '',
			'choices' => array(),
			'min'     => null,
			'max'     => null,
			'depends' => array(),
			'format'  => 'text',
			'rows'    => 6,
			'group'   => '',
			'sel'     => '',
			'prop'    => '',
			'unit'    => '',
			'on'      => '',
			'off'     => '',
			'map'     => array(),
			'media'   => '',
			'cls'     => '',
			'jskey'   => '',
			'images'  => array(),
			'html'    => '',
			'style'   => '',
			'parts'   => array(),
			'sides'   => array(),
			'grid'    => false,
			'choice_desc' => array(),
			'sets'    => array(),
		);

		$field['id']      = $id;
		$field['default'] = is_bool( $field['default'] ) ? ( $field['default'] ? '1' : '0' ) : (string) $field['default'];

		return $field;
	}

	/**
	 * Clean one submitted value. Anything not valid falls back to the default.
	 *
	 * @param array<string,mixed> $field Normalized field.
	 * @param mixed               $raw   Submitted value.
	 */
	public static function sanitize( array $field, $raw ): string {
		$default = (string) $field['default'];

		if ( ! is_scalar( $raw ) ) {
			return $default;
		}

		$raw = trim( (string) $raw );

		// wee-patch-1193: a typography set's own fields never hold a set reference (no set pointing at a set).
		if ( 0 === strpos( (string) ( $field['id'] ?? '' ), 'set_' ) && 1 === preg_match( self::SETREF, $raw ) ) {
			return $default;
		}

		// wee-patch-1190: a part may be linked to a global typography set (never a set's own field).
		if ( in_array( $field['type'], array( 'font', 'dimension', 'text', 'select' ), true ) && 0 !== strpos( (string) ( $field['id'] ?? '' ), 'set_' ) && 1 === preg_match( self::SETREF, $raw ) ) {
			return $raw;
		}

		switch ( $field['type'] ) {
			case 'toggle':
				return in_array( $raw, array( '1', 'true', 'on' ), true ) ? '1' : '0';

			case 'note':
			case 'typography':
			case 'typosets':
				return '';

			case 'multi':
				$keys = array_filter( array_map( 'trim', explode( ',', (string) $raw ) ), 'strlen' );

				return implode( ',', array_values( array_intersect( $keys, array_map( 'strval', array_keys( (array) $field['choices'] ) ) ) ) );

			case 'fonts':
				return \WeeCore\Options\Parity\Typo::clean_fonts( (string) $raw );

			case 'socials':
				return \WeeCore\Options\Social::clean_icons( (string) $raw );

			case 'rows':
				return self::clean_rows( (string) $raw, isset( $field['cols'] ) ? (array) $field['cols'] : array() );

			case 'spacing':
				$sides = explode( '|', self::spacing( $raw ) );

				return implode(
					'|',
					array_map(
						static function ( $side ) use ( $field ) {
							return self::with_unit( $field, (string) $side );
						},
						$sides
					)
				);

			case 'dims':
				$p = array_pad( explode( '|', (string) $raw ), 2, '' );
				$p = array_map(
					static function ( $s ) {
						$s = trim( (string) $s );

						return '' !== $s && 1 === preg_match( self::DIMENSION, $s ) ? self::with_unit( array(), $s ) : '';
					},
					array_slice( $p, 0, 2 )
				);

				return '' === $p[0] && '' === $p[1] ? '' : implode( '|', $p );

			case 'choice':
			case 'imageselect':
			case 'select':
				return array_key_exists( $raw, (array) $field['choices'] ) ? $raw : $default;

			case 'number':
				if ( ! is_numeric( $raw ) ) {
					return $default;
				}

				$n = (float) $raw;
				$n = null !== $field['min'] ? max( (float) $field['min'], $n ) : $n;
				$n = null !== $field['max'] ? min( (float) $field['max'], $n ) : $n;

				return (string) $n;

			case 'dimension':
				if ( '' === $raw && '' === $default ) {
					return '';
				}

				return 1 === preg_match( self::DIMENSION, $raw ) ? self::with_unit( $field, $raw ) : $default;

			case 'color':
				if ( '' === $raw && '' === $default ) {
					return '';
				}

				return 1 === preg_match( self::COLOR, $raw ) ? $raw : $default;

			case 'palette':
				return self::palette( $raw );

			case 'font':
				if ( '' === $raw && '' === $default ) {
					return '';
				}

				return 1 === preg_match( self::FONT, $raw ) ? $raw : $default;

			case 'url':
			case 'image':
				if ( '' === $raw ) {
					return '';
				}

				$url = esc_url_raw( $raw );

				return '' !== $url ? $url : $default;

			case 'textarea':
				return self::textarea( $field, $raw );

			default:
				return sanitize_text_field( $raw );
		}
	}

	/**
	 * Repeater rows: JSON list of objects with the field's columns only.
	 *
	 * @param array<string,array<int,mixed>> $cols Columns.
	 */
	public static function clean_rows( string $raw, array $cols ): string {
		$rows = json_decode( $raw, true );
		$out  = array();

		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$clean = array();

			foreach ( $cols as $key => $col ) {
				$val  = isset( $row[ $key ] ) && is_scalar( $row[ $key ] ) ? (string) $row[ $key ] : '';
				$type = isset( $col[0] ) ? (string) $col[0] : 'text';

				if ( 'select' === $type ) {
					$val = isset( $col[2] ) && is_array( $col[2] ) && isset( $col[2][ $val ] ) ? $val : '';
				} elseif ( 'toggle' === $type ) {
					$val = '1' === $val ? '1' : '0';
				} elseif ( 'textarea' === $type ) {
					$val = wp_kses_post( $val );
				} elseif ( 'code' !== $type ) {
					$val = sanitize_text_field( $val );
				}

				$clean[ (string) $key ] = $val;
			}

			$out[] = $clean;
		}

		return (string) wp_json_encode( $out );
	}

	/**
	 * Four box values (top|right|bottom|left), each empty or a CSS length.
	 */
	public static function spacing( string $raw ): string {
		$parts = explode( '|', $raw );
		$out   = array();

		for ( $i = 0; $i < 4; $i++ ) {
			$p     = isset( $parts[ $i ] ) ? trim( $parts[ $i ] ) : '';
			$out[] = '' !== $p && 1 === preg_match( self::DIMENSION, $p ) ? $p : '';
		}

		$joined = implode( '|', $out );

		return '' === str_replace( '|', '', $joined ) ? '' : $joined; // all boxes empty: saved empty
	}

	/** Slugs the built-in palette and tokens already use. */
	public const PALETTE_RESERVED = array( 'primary', 'secondary', 'accent', 'light', 'text', 'background', 'bg', 'surface', 'muted', 'line', 'heading', 'link', 'link-hover' );

	/**
	 * A palette is a list of named colours kept as JSON: [{"id":"c1a2b","label":"Brand","color":"#123456"}].
	 */
	public static function palette( string $raw ): string {
		$list = json_decode( $raw, true );
		$out  = array();
		$seen = array();

		foreach ( is_array( $list ) ? $list : array() as $item ) {
			if ( ! is_array( $item ) || ! isset( $item['id'], $item['color'] ) || ! is_scalar( $item['id'] ) || ! is_scalar( $item['color'] ) ) {
				continue;
			}

			$id    = strtolower( (string) $item['id'] );
			$color = trim( (string) $item['color'] );

			if ( 1 !== preg_match( '/^[a-z][a-z0-9-]{1,23}$/', $id ) || in_array( $id, self::PALETTE_RESERVED, true ) || isset( $seen[ $id ] ) || 1 !== preg_match( self::COLOR, $color ) ) {
				continue;
			}

			$label       = isset( $item['label'] ) && is_scalar( $item['label'] ) ? mb_substr( sanitize_text_field( (string) $item['label'] ), 0, 40 ) : '';
			$seen[ $id ] = true;
			$out[]       = array(
				'id'    => $id,
				'label' => '' !== $label ? $label : $id,
				'color' => $color,
			);

			if ( count( $out ) >= 40 ) {
				break;
			}
		}

		return (string) wp_json_encode( $out );
	}

	/**
	 * Multi-line values. `format` decides how they are cleaned: css, js, html, raw or text.
	 *
	 * @param array<string,mixed> $field Normalized field.
	 */
	private static function textarea( array $field, string $raw ): string {
		$raw = substr( str_replace( "\r\n", "\n", $raw ), 0, 50000 );

		switch ( $field['format'] ) {
			case 'css':
				return trim( (string) preg_replace( '#</?\s*[a-z!][^>]*>#i', '', $raw ) );

			case 'js':
				return str_ireplace( '</script', '<\/script', $raw );

			case 'html':
				return wp_kses_post( $raw );

			case 'raw':
				return current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );

			default:
				return sanitize_textarea_field( $raw );
		}
	}

	/**
	 * Draw the control for a field.
	 *
	 * @param string              $section Section id.
	 * @param array<string,mixed> $field   Normalized field.
	 * @param string              $value   Current value.
	 */
	public static function render( string $section, array $field, string $value ): string {
		$name = 'opt[' . $section . '][' . $field['id'] . ']';
		$dom  = 'weeo-' . $section . '-' . $field['id'];
		$dep  = '';

		if ( 'note' === $field['type'] && 'title' === $field['style'] ) {
			return '<div class="weeo-info-title"><b>' . esc_html( (string) $field['html'] ) . '</b></div>';
		}

		if ( 'note' === $field['type'] ) {
			return '<div class="weeo-note">' . wp_kses_post( (string) $field['html'] ) . '</div>';
		}

		$conds = array();

		foreach ( (array) $field['depends'] as $on => $is ) {
			$conds[] = array( 'n' => 'opt[' . $section . '][' . $on . ']', 'v' => (string) $is );
		}

		if ( 1 === count( $conds ) && 1 !== preg_match( '/^[!]|[|]/', $conds[0]['v'] ) ) {
			$dep = ' data-dep-name="' . esc_attr( $conds[0]['n'] ) . '" data-dep-value="' . esc_attr( $conds[0]['v'] ) . '"';
		} elseif ( array() !== $conds ) {
			$dep = ' data-dep="' . esc_attr( (string) wp_json_encode( $conds ) ) . '"';
		}

		$out  = '<div class="weeo-row weeo-row--' . esc_attr( $field['type'] ) . '"' . $dep . '>';
		$out .= '<div class="weeo-row__label"><label for="' . esc_attr( $dom ) . '">' . esc_html( $field['label'] ) . '</label>';
		$out .= '' !== $field['desc'] ? '<p class="description">' . esc_html( $field['desc'] ) . '</p>' : '';
		$hint = self::unit_hint( $field );
		$out .= '' !== $hint ? '<p class="description weeo-unit-hint">' . esc_html( $hint ) . '</p>' : '';
		$out .= '</div><div class="weeo-row__control">';
		$out .= self::control( $name, $dom, $field, $value );

		return $out . '</div></div>';
	}

	/**
	 * A line height is the one size that is normally written without a unit.
	 *
	 * @param array<string,mixed> $field Field.
	 */
	private static function is_line_height( array $field ): bool {
		return 'line-height' === ( $field['prop'] ?? '' )
			|| 1 === preg_match( '/line[ _-]?height|_lh$/i', ( $field['id'] ?? '' ) . ' ' . ( $field['label'] ?? '' ) );
	}

	/**
	 * CSS ignores a size without a unit, so a bare number is read as px.
	 *
	 * @param array<string,mixed> $field Field.
	 */
	private static function with_unit( array $field, string $value ): string {
		if ( 1 !== preg_match( '/^-?\d+(\.\d+)?$/', $value ) || 0.0 === (float) $value || ! empty( $field['unitless'] ) || self::is_line_height( $field ) ) { // wee-patch-1429
			return $value;
		}

		return $value . 'px';
	}

	/**
	 * What to type in a size field, shown under its description.
	 *
	 * @param array<string,mixed> $field Field.
	 */
	private static function unit_hint( array $field ): string {
		$type = (string) $field['type'];

		if ( false !== stripos( (string) $field['desc'], 'unit' ) ) {
			return '';
		}

		if ( 'number' === $type && ! empty( $field['unit'] ) ) {
			/* translators: %s: CSS unit. */
			return sprintf( __( 'Type a number only. It is in %s.', 'wee-core' ), (string) $field['unit'] );
		}

		if ( ! in_array( $type, array( 'dimension', 'spacing', 'dims' ), true ) ) {
			return '';
		}

		if ( self::is_line_height( $field ) ) {
			return __( 'A number alone, like 1.5, is a multiple of the text size. A unit such as px also works.', 'wee-core' );
		}

		return __( 'Include a unit, for example 60px or 100%. A number alone is read as px.', 'wee-core' );
	}

	/**
	 * @param string              $name  Input name.
	 * @param string              $dom   Input id.
	 * @param array<string,mixed> $field Normalized field.
	 * @param string              $value Current value.
	 */
	/**
	 * Avada radio list: one radio per line, optional bold title + description.
	 *
	 * @param array<string,mixed> $field Field.
	 */
	private static function radios( string $name, string $dom, array $field, string $value ): string {
		$out = '<ul class="weeo-radios" role="radiogroup" aria-label="' . esc_attr( $field['label'] ) . '">';

		foreach ( (array) $field['choices'] as $key => $label ) {
			$id   = $dom . '-' . sanitize_html_class( (string) $key );
			$desc = isset( $field['choice_desc'][ $key ] ) ? (string) $field['choice_desc'][ $key ] : '';
			$text = '' === $desc ? esc_html( (string) $label ) : '<span class="weeo-radios__title">' . esc_html( (string) $label ) . '</span><span class="weeo-radios__desc">' . esc_html( $desc ) . '</span>';
			$out .= '<li><label for="' . esc_attr( $id ) . '"><input type="radio" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $key ) . '"' . checked( (string) $key, $value, false ) . '><span>' . $text . '</span></label></li>';
		}

		return $out . '</ul>';
	}

	/**
	 * Avada typography box (filled by the admin script from the part fields).
	 *
	 * @param array<string,mixed> $field Field.
	 */
	/**
	 * wee-patch-1190: the global typography sets for the admin script: slug, label and resolved values.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	private static function typo_sets(): array {
		$all  = Store::values();
		$t    = isset( $all['typography'] ) && is_array( $all['typography'] ) ? $all['typography'] : array();
		$defs = array(
			'heading'    => array( 'headings', __( 'Headings', 'wee-core' ) ),
			'subheading' => array( 'subheadings', __( 'Subheadings', 'wee-core' ) ),
			'lead'       => array( 'lead', __( 'Lead', 'wee-core' ) ),
			'body'       => array( 'body', __( 'Body', 'wee-core' ) ),
			'small'      => array( 'small', __( 'Small', 'wee-core' ) ),
		);
		$out  = array();

		foreach ( $defs as $slug => $d ) {
			$p     = 'set_' . $d[0] . '_';
			$out[] = array(
				'slug'  => $slug,
				'label' => $d[1],
				'val'   => array(
					'family'      => (string) ( $t[ $p . 'family' ] ?? '' ),
					'variant'     => (string) ( $t[ $p . 'weight' ] ?? '' ),
					'size'        => (string) ( $t[ $p . 'size' ] ?? '' ),
					'line_height' => (string) ( $t[ $p . 'line_height' ] ?? '' ),
					'spacing'     => (string) ( $t[ $p . 'spacing' ] ?? '' ),
				),
			);
		}

		foreach ( \WeeCore\Options\Parity\Typo::extra_sets( (string) ( $t['extra_sets'] ?? '' ) ) as $slug => $spec ) {
			$out[] = array(
				'slug'  => (string) $slug,
				'label' => (string) $spec['name'],
				'val'   => array(
					'family'      => (string) $spec['stack'],
					'variant'     => (string) ( $spec['variant'] ?? '' ),
					'size'        => (string) ( $spec['size'] ?? '' ),
					'line_height' => (string) ( $spec['lineHeight'] ?? '' ),
					'spacing'     => (string) ( $spec['letterSpacing'] ?? '' ),
				),
			);
		}

		return $out;
	}

	private static function typo_box( string $name, array $field ): string {
		$prefix = (string) preg_replace( '/\[[^\[\]]*\]$/', '', $name );
		$names  = array();

		foreach ( (array) $field['parts'] as $role => $fid ) {
			$names[ (string) $role ] = $prefix . '[' . (string) $fid . ']';
		}

		$labels = array(
			'family'      => __( 'Font Family', 'wee-core' ),
			'backup'      => __( 'Backup Font', 'wee-core' ), // wee-patch-431
			'variant'     => __( 'Variant', 'wee-core' ),
			'size'        => __( 'Font Size', 'wee-core' ),
			'line_height' => __( 'Line Height', 'wee-core' ),
			'spacing'     => __( 'Letter Spacing', 'wee-core' ),
			'transform'   => __( 'Text Transform', 'wee-core' ),
			'color'       => __( 'Font Color', 'wee-core' ),
			'margin_top'    => __( 'Margin Top', 'wee-core' ),
			'margin_bottom' => __( 'Margin Bottom', 'wee-core' ),
		);

		$sets = isset( $field['sets'] ) && is_array( $field['sets'] ) && array() !== $field['sets'] ? '' : ' data-sets="' . esc_attr( (string) wp_json_encode( self::typo_sets() ) ) . '"'; // wee-patch-1190

		return '<div class="weeo-typo" data-parts="' . esc_attr( (string) wp_json_encode( $names ) ) . '" data-labels="' . esc_attr( (string) wp_json_encode( $labels ) ) . '"' . $sets . '><div class="weeo-typo__grid"></div><div class="weeo-typo__preview" aria-hidden="true">1 2 3 4 5 6 7 8 9 0 A B C D E F G H I J K L M N O P Q R S T U V W X Y Z a b c d e f g h i j k l m n o p q r s t u v w x y z</div></div>';
	}

	private static function control( string $name, string $dom, array $field, string $value ): string {
		switch ( $field['type'] ) {
			case 'toggle':
				$on = '1' === $value;

				return '<input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . ( $on ? '1' : '0' ) . '">'
					. '<button type="button" class="wee-switch" role="switch" aria-checked="' . ( $on ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $field['label'] ) . '" data-weeo-switch="' . esc_attr( $dom ) . '"><span class="wee-switch__thumb"></span></button>';

			case 'typography':
				return self::typo_box( $name, $field );

			case 'typosets':
				$out = '<ul class="weeo-tsets">';

				foreach ( (array) $field['sets'] as $slug => $set ) {
					$box  = self::typo_box( $name, array( 'parts' => (array) $set[1] ) );
					$out .= '<li class="weeo-tsets__item" data-slug="' . esc_attr( (string) $slug ) . '"><button type="button" class="weeo-tsets__head" aria-expanded="false"><span class="weeo-tsets__label">' . esc_html( (string) $set[0] ) . '</span><span class="weeo-tsets__pen" aria-hidden="true"><svg viewBox="0 0 24 24" width="14" height="14"><path d="M3 17.25V21h3.75L17.8 9.95l-3.75-3.75L3 17.25zm17.7-10.2a1 1 0 0 0 0-1.4l-2.35-2.35a1 1 0 0 0-1.4 0l-1.85 1.85 3.75 3.75 1.85-1.85z" fill="currentColor"/></svg></span></button><div class="weeo-tsets__body" hidden>' . $box . '</div></li>';
				}

				return $out . '</ul>';

			case 'multi':
				$sel  = array_filter( explode( ',', $value ), 'strlen' );
				$out  = '<div class="weeo-multi" data-weeo-multi><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"><ul class="weeo-multi__chips">';

				foreach ( $sel as $key ) {
					if ( isset( $field['choices'][ $key ] ) ) {
						$out .= '<li data-value="' . esc_attr( (string) $key ) . '"><button type="button" class="weeo-multi__x" aria-label="' . esc_attr__( 'Remove', 'wee-core' ) . '">&times;</button>' . esc_html( (string) $field['choices'][ $key ] ) . '</li>';
					}
				}

				$out .= '</ul><select class="weeo-multi__add" aria-label="' . esc_attr( $field['label'] ) . '"><option value="">' . esc_html__( 'Select...', 'wee-core' ) . '</option>';

				foreach ( (array) $field['choices'] as $key => $label ) {
					$out .= '<option value="' . esc_attr( (string) $key ) . '"' . ( in_array( (string) $key, $sel, true ) ? ' hidden disabled' : '' ) . '>' . esc_html( (string) $label ) . '</option>';
				}

				return $out . '</select></div>';

			case 'rows':
				$cols = array();

				foreach ( isset( $field['cols'] ) ? (array) $field['cols'] : array() as $key => $col ) {
					$cols[] = array(
						'k' => (string) $key,
						't' => isset( $col[0] ) ? (string) $col[0] : 'text',
						'l' => isset( $col[1] ) ? (string) $col[1] : (string) $key,
						'c' => isset( $col[2] ) && is_array( $col[2] ) ? $col[2] : null,
						'd' => isset( $col[3] ) ? (string) $col[3] : '',
					);
				}

				return '<div class="weeo-fonts weeo-rows" data-weeo-rows data-title="' . esc_attr( isset( $field['title_key'] ) ? (string) $field['title_key'] : '' ) . '" data-cols="' . esc_attr( (string) wp_json_encode( $cols ) ) . '" data-i18n="' . esc_attr( (string) wp_json_encode( array( 'delete' => __( 'Delete', 'wee-core' ) ) ) ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"><div class="weeo-fonts__list"></div><button type="button" class="button weeo-fonts__add">' . ( isset( $field['add_label'] ) ? esc_html( (string) $field['add_label'] ) : esc_html__( 'Add', 'wee-core' ) ) . '</button></div>';

			case 'socials':
				return '<div class="weeo-fonts weeo-socials" data-weeo-socials data-i18n="' . esc_attr( (string) wp_json_encode( array( 'network' => __( 'Social Network', 'wee-core' ), 'link' => __( 'Custom Link', 'wee-core' ), 'title' => __( 'Custom Icon Title', 'wee-core' ), 'image' => __( 'Choose the image you want to use as icon', 'wee-core' ), 'delete' => __( 'Delete', 'wee-core' ), 'upload' => __( 'Upload', 'wee-core' ), 'remove' => __( 'Remove', 'wee-core' ), 'networks' => (array) $field['choices'] ) ) ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"><div class="weeo-fonts__list"></div><button type="button" class="button weeo-fonts__add">' . esc_html__( 'Add', 'wee-core' ) . '</button></div>';

			case 'fonts':
				return '<div class="weeo-fonts" data-weeo-fonts data-i18n="' . esc_attr( (string) wp_json_encode( array( 'name' => __( 'Font Name', 'wee-core' ), 'weight' => __( 'Font Weight', 'wee-core' ), 'style' => __( 'Font Style', 'wee-core' ), 'delete' => __( 'Delete', 'wee-core' ), 'add' => __( 'Add', 'wee-core' ), 'normal' => __( 'Normal', 'wee-core' ), 'italic' => __( 'Italic', 'wee-core' ), 'upload' => __( 'Upload', 'wee-core' ), 'remove' => __( 'Remove', 'wee-core' ), 'weights' => \WeeCore\Options\Parity\Typo::WEIGHTS ) ) ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"><div class="weeo-fonts__list"></div><button type="button" class="button weeo-fonts__add">' . esc_html__( 'Add', 'wee-core' ) . '</button></div>';

			case 'choice':
				if ( 'radio' === $field['style'] ) {
					return self::radios( $name, $dom, $field, $value );
				}

				$out = '<div class="weeo-seg" role="radiogroup" aria-label="' . esc_attr( $field['label'] ) . '">';

				foreach ( (array) $field['choices'] as $key => $label ) {
					$id   = $dom . '-' . sanitize_html_class( (string) $key );
					$out .= '<input type="radio" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $key ) . '"' . checked( (string) $key, $value, false ) . '><label for="' . esc_attr( $id ) . '">' . esc_html( (string) $label ) . '</label>';
				}

				return $out . '</div>';

			case 'imageselect':
				$out = '<ul class="weeo-imgsel' . ( empty( $field['grid'] ) ? '' : ' weeo-imgsel--grid' ) . '" role="radiogroup" aria-label="' . esc_attr( $field['label'] ) . '">';

				foreach ( (array) $field['choices'] as $key => $label ) {
					$id   = $dom . '-' . sanitize_html_class( (string) $key );
					$svg  = isset( $field['images'][ $key ] ) ? (string) $field['images'][ $key ] : '';
					$out .= '<li><input type="radio" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $key ) . '"' . checked( (string) $key, $value, false ) . '><label for="' . esc_attr( $id ) . '">' . wp_kses( $svg, self::SVG ) . '<span class="screen-reader-text">' . esc_html( (string) $label ) . '</span></label></li>';
				}

				return $out . '</ul>';

			case 'dims':
				$parts = array_pad( explode( '|', $value ), 2, '' );
				$out   = '<div class="weeo-space weeo-space--2 weeo-dims" data-weeo-space="' . esc_attr( $dom ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '">';

				foreach ( array( __( 'Width', 'wee-core' ), __( 'Height', 'wee-core' ) ) as $i => $side ) {
					$out .= '<label><span>' . esc_html( $side ) . '</span><input type="text" data-weeo-side="' . (int) $i . '" value="' . esc_attr( (string) $parts[ $i ] ) . '" placeholder="auto" autocomplete="off" aria-label="' . esc_attr( $field['label'] . ' - ' . $side ) . '"></label>';
				}

				return $out . '</div>';

			case 'spacing':
				$parts = array_pad( explode( '|', $value ), 4, '' );
				$sides = array() === (array) $field['sides'] ? array( 0, 1, 2, 3 ) : array_map( 'intval', (array) $field['sides'] );
				$out   = '<div class="weeo-space weeo-space--' . count( $sides ) . '" data-weeo-space="' . esc_attr( $dom ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '">';

				foreach ( ( isset( $field['labels'] ) && is_array( $field['labels'] ) && 4 === count( $field['labels'] ) ? array_values( $field['labels'] ) : array( __( 'Top', 'wee-core' ), __( 'Right', 'wee-core' ), __( 'Bottom', 'wee-core' ), __( 'Left', 'wee-core' ) ) ) as $i => $side ) {
					if ( ! in_array( $i, $sides, true ) ) {
						continue;
					}

					$out .= '<label><span>' . esc_html( $side ) . '</span><input type="text" data-weeo-side="' . (int) $i . '" value="' . esc_attr( (string) $parts[ $i ] ) . '" placeholder="0px" autocomplete="off" aria-label="' . esc_attr( $field['label'] . ' - ' . $side ) . '"></label>';
				}

				return $out . '</div>';

			case 'select':
				$out = '<select name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '">';

				foreach ( (array) $field['choices'] as $key => $label ) {
					$out .= '<option value="' . esc_attr( (string) $key ) . '"' . selected( (string) $key, $value, false ) . '>' . esc_html( (string) $label ) . '</option>';
				}

				return $out . '</select>';

			case 'number':
				$attrs  = null !== $field['min'] ? ' min="' . esc_attr( (string) $field['min'] ) . '"' : '';
				$attrs .= null !== $field['max'] ? ' max="' . esc_attr( (string) $field['max'] ) . '"' : '';
				$attrs .= isset( $field['step'] ) ? ' step="' . esc_attr( (string) $field['step'] ) . '"' : ' step="any"';

				return '<input type="number" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"' . $attrs . '>';

			case 'palette':
				return '<input type="hidden" class="weeo-palette-data" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '"><div class="weeo-palette" data-weeo-palette="' . esc_attr( $dom ) . '"><div class="weeo-palette__list"></div><button type="button" class="button button-primary weeo-palette__add">' . esc_html__( 'Add New Color', 'wee-core' ) . '</button></div>';

			case 'color':
				return '<input type="text" class="weeo-color" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '" placeholder="#000000" autocomplete="off"><span class="weeo-swatch" style="background:' . esc_attr( '' !== $value ? $value : 'transparent' ) . '"></span>';

			case 'textarea':
				return '<textarea class="large-text code"' . ( in_array( $field['format'] ?? '', array( 'html', 'css', 'js' ), true ) ? ' data-code="' . esc_attr( $field['format'] ) . '"' : '' ) . ' name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" rows="' . (int) $field['rows'] . '" spellcheck="false">' . esc_textarea( $value ) . '</textarea>';

			case 'url':
				return '<input type="url" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '" autocomplete="off" placeholder="https://">';

			case 'image':
				return '<input type="url" class="weeo-image" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '" autocomplete="off" placeholder="https://"><button type="button" class="button" data-weeo-media="' . esc_attr( $dom ) . '">' . esc_html__( 'Upload', 'wee-core' ) . '</button>';

			case 'font': // wee-patch-431: search picker (Standard, Custom, Google), see options.js
				return '<input type="text" class="weeo-fontpick" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '" autocomplete="off" spellcheck="false" role="combobox" aria-autocomplete="list" aria-expanded="false">';

			default:
				return '<input type="text" name="' . esc_attr( $name ) . '" id="' . esc_attr( $dom ) . '" value="' . esc_attr( $value ) . '" autocomplete="off">';
		}
	}
}
