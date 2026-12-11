<?php
/**
 * Short constructors for the field arrays used in section files.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class F {

	/**
	 * @param mixed               $default Default value.
	 * @param array<string,mixed> $extra   desc, depends, min, max, step, format, rows.
	 * @return array<string,mixed>
	 */
	private static function make( string $type, string $label, $default, array $extra ): array {
		return array_merge(
			array(
				'type'    => $type,
				'label'   => $label,
				'default' => $default,
			),
			$extra
		);
	}

	/**
	 * One CSS rule from the properties that have a value; empty when none has.
	 *
	 * @param array<string,string> $props Property => value.
	 */
	public static function rule( string $selector, array $props ): string {
		$body = '';

		foreach ( $props as $prop => $value ) {
			if ( '' !== $value ) {
				$body .= $prop . ':' . $value . ';';
			}
		}

		return '' === $body ? '' : $selector . '{' . $body . '}';
	}

	/*
	 * Short forms that also say where the value goes (see Auto):
	 * d dimension, c colour, f font family, n number (+unit), i image,
	 * s select, m select with a declaration per choice, t toggle, tb toggle -> body class,
	 * tj toggle -> front-end script flag, nj number -> front-end script value.
	 */

	/** @param array<string,mixed> $x Extra. */
	public static function d( string $label, string $group, string $sel = '', string $prop = '', string $default = '', array $x = array() ): array {
		return self::make( 'dimension', $label, $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => $prop ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function c( string $label, string $group, string $sel = '', string $prop = 'color', string $default = '', array $x = array() ): array {
		return self::make( 'color', $label, $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => $prop ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function f( string $label, string $group, string $sel = '', string $default = '', array $x = array() ): array {
		return self::make( 'font', $label, $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => 'font-family', 'desc' => __( 'A font stack, for example "Inter", Arial, sans-serif.', 'wee-core' ) ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function n( string $label, string $group, $default = '', string $sel = '', string $prop = '', string $unit = '', array $x = array() ): array {
		return self::make( 'number', $label, (string) $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => $prop, 'unit' => $unit ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function i( string $label, string $group, string $sel = '', string $prop = 'background-image', array $x = array() ): array {
		return self::make( 'image', $label, '', array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => $prop ), $x ) );
	}

	/**
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function s( string $label, string $group, array $choices, string $default = '', string $sel = '', string $prop = '', array $x = array() ): array {
		return self::make( 'select', $label, $default, array_merge( array( 'group' => $group, 'choices' => $choices, 'sel' => $sel, 'prop' => $prop ), $x ) );
	}

	/**
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,string> $map     Value => CSS declaration.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function m( string $label, string $group, array $choices, string $default, string $sel, array $map, array $x = array() ): array {
		return self::make( 'select', $label, $default, array_merge( array( 'group' => $group, 'choices' => $choices, 'sel' => $sel, 'map' => $map ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function t( string $label, string $group, bool $default = false, string $sel = '', string $on = '', string $off = '', array $x = array() ): array {
		return self::make( 'toggle', $label, $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'on' => $on, 'off' => $off ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function tb( string $label, string $group, string $cls, bool $default = false, array $x = array() ): array {
		return self::make( 'toggle', $label, $default, array_merge( array( 'group' => $group, 'cls' => $cls ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function tj( string $label, string $group, string $key, bool $default = false, array $x = array() ): array {
		return self::make( 'toggle', $label, $default, array_merge( array( 'group' => $group, 'jskey' => $key ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function nj( string $label, string $group, string $key, $default = '', array $x = array() ): array {
		return self::make( 'number', $label, (string) $default, array_merge( array( 'group' => $group, 'jskey' => $key ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function toggle( string $label, bool $default = false, array $x = array() ): array {
		return self::make( 'toggle', $label, $default, $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function dim( string $label, string $default = '', array $x = array() ): array {
		return self::make( 'dimension', $label, $default, $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function color( string $label, string $default = '', array $x = array() ): array {
		return self::make( 'color', $label, $default, $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function text( string $label, string $default = '', array $x = array() ): array {
		return self::make( 'text', $label, $default, $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function url( string $label, string $default = '', array $x = array() ): array {
		return self::make( 'url', $label, $default, $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function image( string $label, array $x = array() ): array {
		return self::make( 'image', $label, '', $x );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function number( string $label, $default, array $x = array() ): array {
		return self::make( 'number', $label, (string) $default, $x );
	}

	/**
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function select( string $label, array $choices, string $default, array $x = array() ): array {
		return self::make( 'select', $label, $default, array_merge( $x, array( 'choices' => $choices ) ) );
	}

	/**
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function choice( string $label, array $choices, string $default, array $x = array() ): array {
		return self::make( 'choice', $label, $default, array_merge( $x, array( 'choices' => $choices ) ) );
	}

	/** Text-only block shown between fields (no value). */
	public static function note( string $html, string $group, array $x = array() ): array {
		return self::make( 'note', '', '', array_merge( array( 'group' => $group, 'html' => $html ), $x ) );
	}

	/**
	 * Picture picker: one radio per choice, each drawn with an inline SVG.
	 *
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,string> $images  Value => svg markup.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function img( string $label, string $group, array $choices, array $images, string $default, array $x = array() ): array {
		return self::make( 'imageselect', $label, $default, array_merge( array( 'group' => $group, 'choices' => $choices, 'images' => $images ), $x ) );
	}

	/** Four box values stored as "top|right|bottom|left". @param array<string,mixed> $x Extra. */
	public static function sp( string $label, string $group, string $sel = '', string $prop = 'padding', string $default = '', array $x = array() ): array {
		return self::make( 'spacing', $label, $default, array_merge( array( 'group' => $group, 'sel' => $sel, 'prop' => $prop ), $x ) );
	}

	/**
	 * Avada typography box. Parts are other fields of the same section: role => field id
	 * (family, variant, size, line_height, spacing, transform, color). Saves nothing itself.
	 *
	 * @param array<string,string> $parts Role => field id.
	 * @param array<string,mixed>  $x     Extra.
	 */
	public static function typo( string $label, string $group, array $parts, array $x = array() ): array {
		return self::make( 'typography', $label, '', array_merge( array( 'group' => $group, 'parts' => $parts ), $x ) );
	}

	/**
	 * Avada typography sets list. $sets: slug => array( name, parts ) where parts are typo roles => field ids.
	 *
	 * @param array<string,array{0:string,1:array<string,string>}> $sets Sets.
	 * @param array<string,mixed>                                    $x    Extra.
	 */
	public static function tsets( string $label, string $group, array $sets, array $x = array() ): array {
		return self::make( 'typosets', $label, '', array_merge( array( 'group' => $group, 'sets' => $sets ), $x ) );
	}

	/**
	 * Avada multi-select (stored comma-separated).
	 *
	 * @param array<string,string> $choices Value => label.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function multi( string $label, string $group, array $choices, string $default = '', array $x = array() ): array {
		return self::make( 'multi', $label, $default, array_merge( array( 'group' => $group, 'choices' => $choices ), $x ) );
	}

	/** Avada Custom Fonts repeater (stored as JSON). @param array<string,mixed> $x Extra. */
	public static function fonts( string $label, string $group, array $x = array() ): array {
		return self::make( 'fonts', $label, '[]', array_merge( array( 'group' => $group ), $x ) );
	}

	/**
	 * Avada Social Media Icons repeater (stored as JSON).
	 *
	 * @param array<string,string> $choices Network => label.
	 * @param array<string,mixed>  $x       Extra.
	 */
	public static function socials( string $label, string $group, array $choices, array $x = array() ): array {
		return self::make( 'socials', $label, '[]', array_merge( array( 'group' => $group, 'choices' => $choices ), $x ) );
	}

	/** Avada width + height pair stored as "width|height". @param array<string,mixed> $x Extra. */
	public static function dims( string $label, string $group, string $default = '', array $x = array() ): array {
		return self::make( 'dims', $label, $default, array_merge( array( 'group' => $group ), $x ) );
	}

	/**
	 * Repeater of rows (stored as JSON). $cols: key => array( type, label, choices ), type select, text, textarea, code or toggle.
	 *
	 * @param array<string,array<int,mixed>> $cols Columns.
	 * @param array<string,mixed>            $x    Extra (title_key: column shown in the row bar).
	 */
	public static function rows( string $label, string $group, array $cols, array $x = array() ): array {
		return self::make( 'rows', $label, '[]', array_merge( array( 'group' => $group, 'cols' => $cols ), $x ) );
	}

	/** @param array<string,mixed> $x Extra. */
	public static function area( string $label, string $format = 'text', string $default = '', array $x = array() ): array {
		return self::make( 'textarea', $label, $default, array_merge( $x, array( 'format' => $format ) ) );
	}
}
