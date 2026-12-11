<?php
/**
 * Avada parity (patch 281): contact page Google map - JS API, Embed API, or the key-less embed.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Map {

	/** @var array<string,string> Old map type codes -> Google names. */
	public const CODES = array( 'm' => 'roadmap', 'k' => 'satellite', 'h' => 'hybrid', 'p' => 'terrain' );

	/** @param array<string,mixed> $v Values. */
	private static function on( array $v, string $k, bool $def ): bool {
		return isset( $v[ $k ] ) ? '1' === (string) $v[ $k ] : $def;
	}

	/** @param array<string,mixed> $v Values. */
	private static function str( array $v, string $k, string $def = '' ): string {
		return isset( $v[ $k ] ) && '' !== trim( (string) $v[ $k ] ) ? trim( (string) $v[ $k ] ) : $def;
	}

	/** @return array<int,string> */
	private static function split( string $s ): array {
		return array_values( array_filter( array_map( 'trim', explode( '|', $s ) ), 'strlen' ) );
	}

	/**
	 * Map markup.
	 *
	 * @param array<string,mixed> $v    Contact values.
	 * @param array<string,mixed> $atts Shortcode attributes (address, zoom).
	 */
	public static function html( array $v, array $atts = array() ): string {
		$key   = self::str( $v, 'map_api' );
		$api   = self::str( $v, 'map_api_type', 'js' );
		$zoom  = isset( $atts['zoom'] ) && is_numeric( $atts['zoom'] ) ? (int) $atts['zoom'] : (int) self::str( $v, 'map_zoom', '8' );
		$zoom  = max( 0, min( 22, $zoom ) );
		$type  = self::str( $v, 'map_type', 'roadmap' );
		$type  = isset( self::CODES[ $type ] ) ? self::CODES[ $type ] : $type;
		$title = self::str( $v, 'map_title', __( 'Map', 'wee-core' ) );
		$given = isset( $atts['address'] ) ? trim( wp_strip_all_tags( (string) $atts['address'] ) ) : '';
		$lazy  = self::on( $v, 'map_lazy', true ) ? ' loading="lazy"' : '';

		if ( '' !== $key && 'js' === $api && Advanced::flag( 'gmap_scripts', true ) ) {
			$addresses = '' !== $given ? array( $given ) : self::split( self::str( $v, 'map_addresses', self::str( $v, 'map_address' ) ) );

			if ( array() === $addresses ) {
				return '';
			}

			$cfg = array(
				'addresses'    => $addresses,
				'zoom'         => $zoom,
				'type'         => in_array( $type, array( 'roadmap', 'satellite', 'hybrid', 'terrain' ), true ) ? $type : 'roadmap',
				'pin'          => self::on( $v, 'map_pin', true ),
				'pinAnimation' => self::on( $v, 'map_pin_anim', true ),
				'popup'        => self::on( $v, 'map_popup', false ),
				'scrollwheel'  => self::on( $v, 'map_scroll', true ),
				'scale'        => self::on( $v, 'map_scale', true ),
				'zoomControl'  => self::on( $v, 'map_zoomctl', true ),
				'lazy'         => self::on( $v, 'map_lazy', true ),
				'styling'      => self::str( $v, 'map_styling', 'default' ),
				'overlay'      => self::str( $v, 'map_overlay' ),
				'infobox'      => self::str( $v, 'map_infobox', 'default' ),
				'infoContent'  => 'custom' === self::str( $v, 'map_styling', 'default' ) ? self::split( self::str( $v, 'map_info_content' ) ) : array(),
				'infoBg'       => self::str( $v, 'map_info_bg' ),
				'infoColor'    => self::str( $v, 'map_info_color' ),
				'icons'        => 'custom' === self::str( $v, 'map_styling', 'default' ) ? array_map( 'esc_url_raw', self::split( self::str( $v, 'map_marker' ) ) ) : array(),
			);

			if ( 'custom' !== $cfg['styling'] ) {
				$cfg['infobox'] = 'default';
			}

			self::enqueue( $key );

			$gmap = '<div class="weelloow-gmap" role="region" aria-label="' . esc_attr( $title ) . '" data-api="' . esc_url( 'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode( $key ) . '&callback=weelloowMapsInit&loading=async' ) . '" data-map="' . esc_attr( (string) wp_json_encode( $cfg ) ) . '"></div>';

			return '<div class="weelloow-map weelloow-map--js">' . ( Privacy::gated( 'gmaps' ) ? Privacy::placeholder( 'gmaps', $gmap ) : $gmap ) . self::link( $v, $addresses[0] ) . '</div>';
		}

		$address = '' !== $given ? $given : self::str( $v, 'map_address', self::split( self::str( $v, 'map_addresses' ) )[0] ?? '' );

		if ( '' === $address ) {
			return '';
		}

		if ( '' !== $key ) {
			$mt  = 'satellite' === self::str( $v, 'map_embed_type', 'roadmap' ) ? 'satellite' : 'roadmap';
			$src = 'https://www.google.com/maps/embed/v1/place?key=' . rawurlencode( $key ) . '&q=' . rawurlencode( $address ) . '&zoom=' . min( 21, $zoom ) . '&maptype=' . $mt;
		} else {
			$codes = array_flip( self::CODES );
			$src   = 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&t=' . rawurlencode( isset( $codes[ $type ] ) ? $codes[ $type ] : 'm' ) . '&z=' . max( 1, min( 21, $zoom ) ) . '&output=embed';
		}

		return Privacy::gate( '<div class="weelloow-map"><iframe src="' . esc_url( $src ) . '" title="' . esc_attr( $title ) . '"' . $lazy . ' referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>' . self::link( $v, $address ) . '</div>' );
	}

	/** @param array<string,mixed> $v Contact values. */
	private static function link( array $v, string $address ): string {
		if ( ! self::on( $v, 'map_link', true ) ) {
			return '';
		}

		$q = preg_replace( '/^latlng=/i', '', $address );

		return '<p class="weelloow-map__link"><a href="' . esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( (string) $q ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View larger map', 'wee-core' ) . '</a></p>';
	}

	private static function enqueue( string $key ): void {
		wp_enqueue_script( 'weelloow-map', plugins_url( 'assets/map.js', WEE_CORE_FILE ), array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/map.js' ), true );
	}

	/** @param array<string,mixed> $v Contact values. */
	public static function css( array $v ): string {
		$d   = Lightbox::dims( self::str( $v, 'map_dims' ), '100%', '415px' );
		$css = '.weelloow-map{width:' . $d[0] . ';max-width:100%}.weelloow-map iframe,.weelloow-gmap{display:block;width:100%;height:' . $d[1] . '}';
		$css .= '.weelloow-gmap{border:0 solid transparent}.weelloow-gmap__info{max-width:240px;font-size:13px;line-height:1.5}.weelloow-gmap__info--custom{padding:8px 12px;border-radius:4px}';

		if ( '100%' !== $d[0] && '' !== self::str( $v, 'map_margin_top' ) ) {
			$css .= '.weelloow-map{margin-top:' . self::str( $v, 'map_margin_top' ) . '}';
		}

		return $css;
	}
}
