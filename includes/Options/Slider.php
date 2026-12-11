<?php
/**
 * The [weelloow_slider ids="1,2,3"] shortcode: a slideshow of media-library images and videos.
 * Elastic effect (patch 279): Avada Elastic Slider options, thumbnails, title and caption.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class Slider {

	/**
	 * @param array<string,string> $v    Slideshow section values.
	 * @param array<string,mixed>  $atts Shortcode attributes (ids, effect).
	 */
	public static function render( array $v, array $atts ): string {
		$ids = array();

		foreach ( explode( ',', isset( $atts['ids'] ) ? (string) $atts['ids'] : '' ) as $id ) {
			$id = (int) trim( $id );

			if ( $id > 0 && 'attachment' === get_post_type( $id ) ) {
				$ids[] = $id;
			}
		}

		if ( array() === $ids ) {
			return '';
		}

		$effect  = isset( $atts['effect'] ) && in_array( (string) $atts['effect'], array( 'slide', 'fade', 'elastic' ), true ) ? (string) $atts['effect'] : ( isset( $v['effect'] ) ? (string) $v['effect'] : 'slide' );
		$elastic = 'elastic' === $effect;
		$all     = $elastic ? Store::values() : array();
		$e       = $elastic && isset( $all['elastic'] ) ? $all['elastic'] : array();
		$auto    = $elastic ? ( isset( $e['el_autoplay'] ) ? (string) $e['el_autoplay'] : '1' ) : ( isset( $v['autoplay'] ) ? (string) $v['autoplay'] : '1' );
		$ms      = $elastic ? ( isset( $e['el_interval'] ) ? (string) $e['el_interval'] : '3000' ) : ( isset( $v['interval'] ) ? (string) $v['interval'] : '5000' );
		$anim    = $elastic && isset( $e['el_anim'] ) && 'center' === (string) $e['el_anim'] ? ' weelloow-slider--from-center' : '';
		$vdots   = isset( $v['video_dots'] ) && '1' !== (string) $v['video_dots'] ? ' weelloow-slider--no-video-dots' : '';
		$pause   = isset( $v['pause_hover'] ) ? (string) $v['pause_hover'] : '1';
		$caps    = ! isset( $v['captions'] ) || '1' === (string) $v['captions'];

		$out  = '<div class="weelloow-slider weelloow-slider--' . esc_attr( $effect ) . $anim . $vdots . '" data-autoplay="' . esc_attr( $auto ) . '" data-interval="' . esc_attr( $ms ) . '" data-pause="' . esc_attr( $pause ) . '" role="region" aria-roledescription="carousel" aria-label="' . esc_attr__( 'Slideshow', 'wee-core' ) . '"><div class="weelloow-slider__track">';
		$dots = '';

		foreach ( $ids as $n => $id ) {
			$mime    = (string) get_post_mime_type( $id );
			$video   = 0 === strpos( $mime, 'video/' );
			$caption = $caps ? (string) wp_get_attachment_caption( $id ) : '';
			$title   = $elastic ? (string) get_the_title( $id ) : '';
			$media   = $video ? '<video src="' . esc_url( (string) wp_get_attachment_url( $id ) ) . '" controls playsinline preload="metadata"></video>' : wp_get_attachment_image( $id, 'large' );
			$capbox  = '';

			if ( $elastic && ( '' !== $title || '' !== $caption ) ) {
				$capbox = '<figcaption class="weelloow-slider__caption">' . ( '' !== $title ? '<strong>' . esc_html( $title ) . '</strong>' : '' ) . ( '' !== $caption ? '<span>' . esc_html( $caption ) . '</span>' : '' ) . '</figcaption>';
			} elseif ( '' !== $caption ) {
				$capbox = '<figcaption class="weelloow-slider__caption">' . esc_html( $caption ) . '</figcaption>';
			}

			$out .= '<figure class="weelloow-slider__slide' . ( 0 === $n ? ' is-active' : '' ) . ( $video ? ' is-video' : '' ) . '">' . $media . $capbox . '</figure>';
			$lab  = esc_attr( sprintf( /* translators: %d: slide number. */ __( 'Go to slide %d', 'wee-core' ), $n + 1 ) );

			if ( $elastic ) {
				$dots .= '<button type="button" class="weelloow-slider__dot weelloow-slider__thumb' . ( 0 === $n ? ' is-active' : '' ) . '" aria-label="' . $lab . '">' . ( $video ? '<span aria-hidden="true">&#9654;</span>' : wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ) ) . '</button>';
			} else {
				$dots .= '<button type="button" class="weelloow-slider__dot' . ( 0 === $n ? ' is-active' : '' ) . '" aria-label="' . $lab . '"></button>';
			}
		}

		$out .= '</div>';

		if ( ( ! isset( $v['arrows'] ) || '1' === (string) $v['arrows'] ) && count( $ids ) > 1 ) {
			$out .= '<button type="button" class="weelloow-slider__arrow weelloow-slider__arrow--prev" aria-label="' . esc_attr__( 'Previous slide', 'wee-core' ) . '">&#8249;</button><button type="button" class="weelloow-slider__arrow weelloow-slider__arrow--next" aria-label="' . esc_attr__( 'Next slide', 'wee-core' ) . '">&#8250;</button>';
		}

		if ( ( $elastic || ! isset( $v['dots'] ) || '1' === (string) $v['dots'] ) && count( $ids ) > 1 ) {
			$out .= '<div class="weelloow-slider__dots' . ( $elastic ? ' weelloow-slider__thumbs' : '' ) . '">' . $dots . '</div>';
		}

		return $out . '</div>';
	}

	/**
	 * Slideshow CSS (nav box, arrow size, elastic dimensions, smooth height).
	 *
	 * @param array<string,mixed> $v Slideshow values.
	 */
	public static function css( array $v ): string {
		$css = '';
		$nav = isset( $v['nav_box'] ) ? (string) $v['nav_box'] : '';

		if ( '' !== trim( str_replace( '|', '', $nav ) ) ) {
			$d    = \WeeCore\Options\Parity\Lightbox::dims( $nav, '40px', '40px' );
			$css .= '.weelloow-slider__arrow{width:' . $d[0] . ';height:' . $d[1] . ';margin-top:calc(' . $d[1] . ' / -2);padding:0;display:-webkit-inline-box;display:-ms-inline-flexbox;display:inline-flex;-webkit-box-align:center;-ms-flex-align:center;align-items:center;-webkit-box-pack:center;-ms-flex-pack:center;justify-content:center}';
		}

		$css .= '.weelloow-slider--no-video-dots:has(.weelloow-slider__slide.is-active.is-video) .weelloow-slider__dots{display:none}';

		return $css;
	}

	/**
	 * Elastic slider CSS.
	 *
	 * @param array<string,mixed> $e Elastic values.
	 */
	public static function elastic_css( array $e ): string {
		$d    = \WeeCore\Options\Parity\Lightbox::dims( isset( $e['el_dims'] ) ? (string) $e['el_dims'] : '', '100%', '400px' );
		$tw   = isset( $e['el_thumb_w'] ) && is_numeric( $e['el_thumb_w'] ) ? (int) $e['el_thumb_w'] : 150;
		$css  = '.weelloow-slider--elastic{width:' . $d[0] . ';max-width:100%;margin-left:auto;margin-right:auto}.weelloow-slider--elastic .weelloow-slider__slide img,.weelloow-slider--elastic .weelloow-slider__slide video{height:' . $d[1] . ';width:100%;-o-object-fit:cover;object-fit:cover}';
		$css .= '.weelloow-slider--elastic{--el-thumb:' . $tw . 'px}';

		if ( isset( $e['el_speed'] ) && is_numeric( $e['el_speed'] ) ) {
			$css .= '.weelloow-slider--elastic{--el-speed:' . (int) $e['el_speed'] . 'ms}';
		}

		return $css;
	}
}
