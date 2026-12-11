<?php
/**
 * Prints the saved options on the front end: one <style> block built from the
 * `css` callable of each section, plus body classes. Values are validated when
 * saved (Fields::sanitize), so they are safe to write into CSS.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Output {

	private static bool $hooked = false;

	public static function hooks(): void {
		if ( self::$hooked ) {
			return;
		}

		self::$hooked = true;
		// After the theme's own styles so the same selectors lose to the saved options.
		add_action( 'wp_head', array( self::class, 'print_css' ), 100 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	public static function css(): string {
		$values = Store::values();
		$css    = '';

		foreach ( Registry::sections() as $id => $section ) {
			if ( ! isset( $values[ $id ] ) ) {
				continue;
			}

			if ( null !== $section['css'] ) {
				$css .= (string) call_user_func( $section['css'], $values[ $id ] );
			}

			$css .= Auto::css( $section['fields'], $values[ $id ] );
		}

		return str_replace( '</', '<\/', $css );
	}

	public static function print_css(): void {
		if ( class_exists( '\WeeCore\Options\Parity\Perf' ) ) {
			\WeeCore\Options\Parity\Perf::print_css();

			return;
		}

		$css = self::css();

		if ( '' !== $css ) {
			echo '<style id="weelloow-options-css">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value is validated on save.
		}
	}

	/**
	 * @param mixed $classes Body classes so far.
	 * @return mixed
	 */
	public static function body_class( $classes ) {
		if ( ! is_array( $classes ) ) {
			return $classes;
		}

		$values = Store::values();

		foreach ( Registry::sections() as $id => $section ) {
			if ( ! isset( $values[ $id ] ) ) {
				continue;
			}

			$extra = null !== $section['body_class'] ? call_user_func( $section['body_class'], $values[ $id ] ) : array();
			$extra = array_merge( is_array( $extra ) ? $extra : array(), Auto::classes( $section['fields'], $values[ $id ] ) );

			foreach ( $extra as $class ) {
				$classes[] = sanitize_html_class( (string) $class );
			}
		}

		return $classes;
	}
}
