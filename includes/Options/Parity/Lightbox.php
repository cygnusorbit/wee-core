<?php
/**
 * Avada parity (patch 279): lightbox v3 options -> CSS variables and front-end settings.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class Lightbox {

	/** @param array<string,mixed> $v Values. */
	private static function on( array $v, string $k, bool $def = false ): bool {
		return isset( $v[ $k ] ) ? '1' === (string) $v[ $k ] : $def;
	}

	/** @param array<string,mixed> $v Values. */
	private static function str( array $v, string $k, string $def ): string {
		return isset( $v[ $k ] ) && '' !== (string) $v[ $k ] ? (string) $v[ $k ] : $def;
	}

	/** @param array<string,mixed> $v Values. */
	private static function num( array $v, string $k, float $def ): float {
		return isset( $v[ $k ] ) && is_numeric( $v[ $k ] ) ? (float) $v[ $k ] : $def;
	}

	/** "w|h" -> array( w, h ) with px added to bare numbers. @return array{0:string,1:string} */
	public static function dims( string $value, string $w, string $h ): array {
		$p   = array_pad( explode( '|', $value ), 2, '' );
		$out = array();

		foreach ( array( 0 => $w, 1 => $h ) as $i => $def ) {
			$s         = trim( (string) $p[ $i ] );
			$out[ $i ] = '' === $s ? $def : ( is_numeric( $s ) ? $s . 'px' : $s );
		}

		return array( $out[0], $out[1] );
	}

	/** @param array<string,mixed> $v Lightbox values. */
	public static function css( array $v ): string {
		$vid  = self::dims( isset( $v['vid_dims'] ) ? (string) $v['vid_dims'] : '', '1280px', '720px' );
		$wn   = (float) $vid[0];
		$hn   = (float) $vid[1];
		$vars = array(
			'--lb-op'      => (string) max( 0, min( 1, self::num( $v, 'opacity', 0.9 ) ) ),
			'--lb-blur'    => (int) self::num( $v, 'blur', 0 ) . 'px',
			'--lb-open'    => (int) self::num( $v, 'open_ms', 400 ) . 'ms',
			'--lb-icon'    => (int) self::num( $v, 'icon_size', 18 ) . 'px',
			'--lb-icon-n'  => (string) (int) self::num( $v, 'icon_size', 18 ),
			'--lb-gap'     => (int) self::num( $v, 'bar_gap', 6 ) . 'px',
			'--lb-bradius' => (int) self::num( $v, 'bar_radius', 50 ) . 'px',
			'--lb-arrow'   => (int) self::num( $v, 'arrow_size', 28 ) . 'px',
			'--lb-arrow-n' => (string) (int) self::num( $v, 'arrow_size', 28 ),
			'--lb-aradius' => (int) self::num( $v, 'arrow_radius', 50 ) . 'px',
			'--lb-thumb'   => (int) self::num( $v, 'thumb_size', 64 ) . 'px',
			'--lb-thumb-n' => (string) (int) self::num( $v, 'thumb_size', 64 ),
			'--lb-tradius' => (int) self::num( $v, 'thumb_radius', 6 ) . 'px',
			'--lb-vw'      => $vid[0],
			'--lb-vh'      => $vid[1],
		);

		if ( $wn > 0 && $hn > 0 ) {
			$vars['--lb-vratio'] = $wn . '/' . $hn;
		}

		$css = '.weelloow-lb.lb3{';

		foreach ( $vars as $k => $val ) {
			$css .= $k . ':' . $val . ';';
		}

		$css .= '}';

		if ( 0 === (int) self::num( $v, 'bar_gap', 6 ) ) {
			$css .= '.lb3 .weelloow-lb__bar>*,.lb3 .weelloow-lb__bar .weelloow-lb__btn{border-radius:0}.lb3 .weelloow-lb__bar>:first-child,.lb3 .weelloow-lb__bar>:first-child .weelloow-lb__btn{border-radius:var(--lb-bradius) 0 0 var(--lb-bradius)}.lb3 .weelloow-lb__bar>:last-child,.lb3 .weelloow-lb__bar>:last-child .weelloow-lb__btn{border-radius:0 var(--lb-bradius) var(--lb-bradius) 0}';
		}

		return $css;
	}

	/**
	 * Front-end settings.
	 *
	 * @param array<string,mixed> $v Lightbox values.
	 * @return array<string,mixed>
	 */
	public static function js( array $v ): array {
		if ( ! self::on( $v, 'enabled' ) ) {
			return array();
		}

		$content = '.wp-block-post-content img,.entry-content img';
		$gallery = '.wp-block-gallery img,.gallery img';
		$scope   = self::str( $v, 'scope', 'content' );
		$sel     = 'all' === $scope ? 'img' : ( self::on( $v, 'post_images', true ) ? $content . ',' . $gallery : $gallery );
		$devices = array_values( array_intersect( array( 'small', 'medium', 'large' ), explode( ',', self::str( $v, 'devices', 'small,medium,large' ) ) ) );

		return array(
			'v3'            => true,
			'selector'      => $sel,
			'featured'      => self::on( $v, 'featured' ),
			'behavior'      => self::str( $v, 'behavior', 'all' ),
			'devices'       => $devices,
			'group'         => self::on( $v, 'group', true ),
			'deeplink'      => self::on( $v, 'deeplink' ),
			'loop'          => self::on( $v, 'loop' ),
			'autoplay'      => self::on( $v, 'autoplay' ),
			'autoplayMs'    => (int) self::num( $v, 'autoplay_ms', 5000 ),
			'mousewheel'    => self::str( $v, 'mousewheel', 'navigate' ),
			'overlayClose'  => self::on( $v, 'overlay_close', true ),
			'swipeClose'    => self::on( $v, 'swipe_close' ),
			'autohide'      => self::on( $v, 'autohide' ),
			'autohideMs'    => (int) self::num( $v, 'autohide_ms', 3000 ),
			'skin'          => self::str( $v, 'skin', 'dark' ),
			'transition'    => self::str( $v, 'transition', 'fade' ),
			'direction'     => self::str( $v, 'direction', 'horizontal' ),
			'slideMs'       => (int) self::num( $v, 'slide_ms', 400 ),
			'openMs'        => (int) self::num( $v, 'open_ms', 400 ),
			'zoom'          => self::num( $v, 'zoom', 2 ),
			'progress'      => self::str( $v, 'progress_pos', 'off' ),
			'scaleControls' => self::on( $v, 'scale_controls', true ),
			'barAlign'      => self::str( $v, 'bar_align', 'right' ),
			'counter'       => self::on( $v, 'counter', true ),
			'playBtn'       => self::on( $v, 'play_btn', true ),
			'fullscreen'    => self::on( $v, 'fullscreen', true ),
			'download'      => self::on( $v, 'download' ),
			'share'         => self::on( $v, 'share', true ),
			'shareStyle'    => self::str( $v, 'share_style', 'list' ),
			'barBg'         => self::on( $v, 'bar_bg', true ),
			'arrows'        => self::on( $v, 'arrows', true ),
			'arrowPlace'    => self::str( $v, 'arrow_place', 'beside' ),
			'arrowBg'       => self::on( $v, 'arrow_bg_on', true ),
			'thumbsPos'     => self::str( $v, 'thumbs_pos', 'right' ),
			'title'         => self::on( $v, 'cap_title', true ),
			'caption'       => self::on( $v, 'caption', true ),
			'capLayout'     => self::str( $v, 'cap_layout', 'outside' ),
			'capBg'         => self::str( $v, 'cap_bg_style', 'gradient' ),
			'capPlace'      => self::str( $v, 'cap_place', 'bottom' ),
			'capAlign'      => self::str( $v, 'cap_align', 'center' ),
			'capHover'      => self::on( $v, 'cap_hover' ),
			'video'         => self::on( $v, 'video' ),
			'vidAuto'       => self::on( $v, 'vid_auto', true ),
		);
	}

	/** Load the lightbox script when the lightbox is on. @param array<string,mixed> $v Lightbox values. */
	public static function boot( array $v ): void {
		if ( ! self::on( $v, 'enabled' ) ) {
			return;
		}

		add_action(
			'wp_enqueue_scripts',
			static function (): void {
				wp_enqueue_script(
					'weelloow-lightbox',
					plugins_url( 'assets/lightbox.js', WEE_CORE_FILE ),
					array( 'weelloow-frontend' ),
					WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/lightbox.js' ),
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);
			},
			20
		);
	}
}
