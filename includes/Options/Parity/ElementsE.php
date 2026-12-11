<?php
/**
 * Avada parity: Builder Elements batch 2c (patch 296): Carousel, Chart, OpenStreetMap and
 * User Login. Colours go to the Wee-Builder elements as CSS variables; choices become the
 * element's default; map keys reach the map script as window.weeBuilderMapKeys.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class ElementsE {

	private const VARS = array(
		'carousel_nav_color'               => '--wee-car-nav',
		'carousel_hover_color'             => '--wee-car-nav-hover',
		'chart_bg_color'                   => '--wee-chart-bg',
		'chart_axis_text_color'            => '--wee-chart-axis',
		'chart_gridline_color'             => '--wee-chart-grid',
		'user_login_form_background_color' => '--wee-login-bg',
	);

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				if ( ! is_array( $d ) ) {
					return $d;
				}

				$yes = static function ( string $k ) use ( $v ): ?bool {
					return in_array( $v[ $k ] ?? '', array( 'yes', 'no' ), true ) ? 'yes' === $v[ $k ] : null;
				};

				switch ( $type ) {
					case 'carousel':
						if ( preg_match( '/^\d+$/', (string) ( $v['carousel_speed'] ?? '' ) ) ) {
							$d['speed'] = max( 500, min( 20000, (int) $v['carousel_speed'] ) );
						}
						break;
					case 'chart':
						if ( in_array( $v['chart_legend_position'] ?? '', array( 'top', 'right', 'bottom', 'left', 'off' ), true ) ) {
							$d['legend'] = $v['chart_legend_position'];
						}
						if ( null !== $yes( 'chart_show_tooltips' ) ) {
							$d['tooltips'] = $yes( 'chart_show_tooltips' );
						}
						break;
					case 'openstreetmap':
						if ( '' !== (string) ( $v['openstreetmap_map_style'] ?? '' ) ) {
							$d['mapStyle'] = $v['openstreetmap_map_style'];
						}
						break;
					case 'user-login':
						if ( in_array( $v['user_login_text_align'] ?? '', array( 'textflow', 'center' ), true ) ) {
							$d['align'] = $v['user_login_text_align'];
						}
						if ( in_array( $v['user_login_form_field_layout'] ?? '', array( 'stacked', 'floated' ), true ) ) {
							$d['layout'] = $v['user_login_form_field_layout'];
						}
						foreach ( array( 'user_login_form_show_labels' => 'showLabels', 'user_login_form_show_placeholders' => 'showPlaceholders', 'user_login_form_show_remember_me' => 'showRemember' ) as $opt => $key ) {
							if ( null !== $yes( $opt ) ) {
								$d[ $key ] = $yes( $opt );
							}
						}
						break;
				}

				return $d;
			},
			13,
			2
		);

		// Map keys for the OpenStreetMap script (visible in the page, as with Avada).
		add_action(
			'wp_footer',
			static function () use ( $v ): void {
				if ( ! wp_script_is( 'wee-builder-osm', 'enqueued' ) ) {
					return;
				}

				$keys = array(
					'retina' => '1' === ( $v['openstreetmap_retina_tiles'] ?? '' ) ? 1 : 0,
					'mapbox' => (string) ( $v['openstreetmap_mapbox_access_token'] ?? '' ),
					'carto'  => (string) ( $v['openstreetmap_carto_api_key'] ?? '' ),
					'stadia' => (string) ( $v['openstreetmap_stadia_api_key'] ?? '' ),
				);

				wp_add_inline_script( 'wee-builder-osm', 'window.weeBuilderMapKeys=' . wp_json_encode( $keys ) . ';', 'before' );
			},
			1
		);
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$vars = '';

		foreach ( self::VARS as $opt => $var ) {
			$val   = trim( (string) ( $v[ $opt ] ?? '' ) );
			$vars .= '' !== $val ? $var . ':' . $val . ';' : '';
		}

		return '' !== $vars ? ':root{' . $vars . '}' : '';
	}
}
