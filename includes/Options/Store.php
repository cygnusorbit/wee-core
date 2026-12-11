<?php
/**
 * Saved option values (one WordPress option, `weelloow_options`).
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Store {

	public const OPTION = 'weelloow_options';

	/**
	 * Every value of every section: saved value when valid, the default otherwise.
	 *
	 * @return array<string,array<string,string>>
	 */
	public static function values(): array {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();

		if ( isset( $saved['header'] ) && is_array( $saved['header'] ) ) {
			$saved['header'] = \WeeCore\Options\Parity\Legacy::header( $saved['header'] );
		}

		if ( isset( $saved['menu'] ) && is_array( $saved['menu'] ) ) {
			$saved['menu'] = \WeeCore\Options\Parity\Legacy::menu( $saved['menu'] );
		}

		if ( isset( $saved['logo'] ) && is_array( $saved['logo'] ) ) {
			$saved['logo'] = \WeeCore\Options\Parity\Legacy::logo( $saved['logo'] );
		}

		$saved = \WeeCore\Options\Parity\Legacy::cross( $saved );
		$saved = \WeeCore\Options\Parity\Legacy::elastic_cross( $saved );
		$saved = \WeeCore\Options\Parity\Legacy::extras_cross( $saved );

		foreach ( array( 'titlebar', 'breadcrumbs', 'sliding', 'footer', 'background', 'typography', 'blog', 'portfolio', 'social', 'slideshows', 'lightbox', 'forms', 'contact', 'search', 'privacy', 'extras', 'advanced', 'maintenance', 'authpages', 'performance' ) as $weeo_legacy ) {
			if ( isset( $saved[ $weeo_legacy ] ) && is_array( $saved[ $weeo_legacy ] ) ) {
				$saved[ $weeo_legacy ] = call_user_func( array( '\WeeCore\Options\Parity\Legacy', $weeo_legacy ), $saved[ $weeo_legacy ] );
			}
		}

		$out   = array();

		foreach ( Registry::sections() as $sid => $section ) {
			$out[ $sid ] = array();

			foreach ( $section['fields'] as $fid => $field ) {
				$has = isset( $saved[ $sid ] ) && is_array( $saved[ $sid ] ) && array_key_exists( $fid, $saved[ $sid ] );
				$old = isset( Registry::SPLIT[ $sid ]['from'] ) ? Registry::SPLIT[ $sid ]['from'] : '';

				if ( isset( Registry::MOVE[ $fid ] ) && Registry::MOVE[ $fid ]['to'] === $sid ) {
					$old = Registry::MOVE[ $fid ]['from'];
				}

				if ( ! $has && '' !== $old && isset( $saved[ $old ] ) && is_array( $saved[ $old ] ) && array_key_exists( $fid, $saved[ $old ] ) ) {
					$out[ $sid ][ $fid ] = Fields::sanitize( $field, $saved[ $old ][ $fid ] );
					continue;
				}

				$out[ $sid ][ $fid ] = $has ? Fields::sanitize( $field, $saved[ $sid ][ $fid ] ) : (string) $field['default'];
			}
		}

		return $out;
	}

	public static function get( string $section, string $id ): string {
		$all = self::values();

		return isset( $all[ $section ][ $id ] ) ? $all[ $section ][ $id ] : '';
	}

	/**
	 * Save submitted values. A field that was not submitted keeps its current value.
	 *
	 * @param mixed $raw `array( section => array( field => value ) )`.
	 */
	public static function save_all( $raw ): void {
		$raw = is_array( $raw ) ? $raw : array();
		$all = self::values();

		foreach ( Registry::sections() as $sid => $section ) {
			if ( ! isset( $raw[ $sid ] ) || ! is_array( $raw[ $sid ] ) ) {
				continue;
			}

			foreach ( $section['fields'] as $fid => $field ) {
				if ( array_key_exists( $fid, $raw[ $sid ] ) ) {
					$all[ $sid ][ $fid ] = Fields::sanitize( $field, $raw[ $sid ][ $fid ] );
				}
			}
		}

		update_option( self::OPTION, $all, true );
	}

	public static function reset_section( string $section ): bool {
		$sections = Registry::sections();

		if ( ! isset( $sections[ $section ] ) ) {
			return false;
		}

		$all = self::values();

		foreach ( $sections[ $section ]['fields'] as $fid => $field ) {
			$all[ $section ][ $fid ] = (string) $field['default'];
		}

		update_option( self::OPTION, $all, true );

		return true;
	}

	public static function reset_all(): void {
		delete_option( self::OPTION );
	}
}
