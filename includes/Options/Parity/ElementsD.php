<?php
/**
 * Avada parity: Builder Elements batch 2b (patch 294): Counter Circles, FAQ, Flip Boxes,
 * Gallery and Modal. Colours and sizes go to the Wee-Builder elements as CSS variables;
 * choices the element can also set become that element's default.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class ElementsD {

	private const VARS = array(
		'counter_filled_color'     => '--wee-cc-fill',
		'counter_unfilled_color'   => '--wee-cc-track',
		'flip_boxes_front_bg'      => '--wee-flip-front-bg',
		'flip_boxes_front_heading' => '--wee-flip-front-heading',
		'flip_boxes_front_text'    => '--wee-flip-front-text',
		'flip_boxes_back_bg'       => '--wee-flip-back-bg',
		'flip_boxes_back_heading'  => '--wee-flip-back-heading',
		'flip_boxes_back_text'     => '--wee-flip-back-text',
		'flip_boxes_border_color'  => '--wee-flip-border',
		'flip_boxes_border_radius' => '--wee-flip-radius',
		'gallery_border_color'     => '--wee-gal-border',
		'gallery_border_radius'    => '--wee-gal-radius',
		'modal_bg_color'           => '--wee-modal-bg',
		'modal_border_color'       => '--wee-modal-border',
		'faq_accordion_divider_color' => '--wee-faq-divider',
	);

	public const FT = ':where(.wee-faq) .wee-faq__title';
	public const FC = ':where(.wee-faq) .wee-faq__content';

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				if ( ! is_array( $d ) ) {
					return $d;
				}

				$in  = static function ( string $k, array $ok ) use ( $v ): ?string {
					return in_array( $v[ $k ] ?? '', $ok, true ) ? $v[ $k ] : null;
				};
				$int = static function ( string $k ) use ( $v ): ?int {
					return preg_match( '/^\s*-?\d+/', (string) ( $v[ $k ] ?? '' ) ) ? (int) $v[ $k ] : null;
				};

				switch ( $type ) {
					case 'faq':
						if ( null !== $in( 'faq_filters', array( 'yes', 'yes_without_all', 'no' ) ) ) {
							$d['filters'] = $v['faq_filters'];
						}
						if ( null !== $in( 'faq_accordion_type', array( 'toggles', 'accordions' ) ) ) {
							$d['singleOpen'] = 'accordions' === $v['faq_accordion_type'];
						}
						$d['showImage'] = '1' === ( $v['faq_featured_image'] ?? '' );
						break;
					case 'flip-box':
						if ( null !== $in( 'flip_boxes_flip_direction', array( 'left', 'right', 'up', 'down' ) ) ) {
							$d['direction'] = $v['flip_boxes_flip_direction'];
						}
						if ( null !== $in( 'flip_boxes_flip_effect', array( 'classic', '3d' ) ) ) {
							$d['effect'] = $v['flip_boxes_flip_effect'];
						}
						break;
					case 'gallery':
						foreach ( array( 'gallery_limit' => 'limit', 'gallery_columns' => 'columns', 'gallery_column_spacing' => 'spacing' ) as $opt => $key ) {
							if ( null !== $int( $opt ) ) {
								$d[ $key ] = $int( $opt );
							}
						}
						foreach ( array( 'gallery_layout' => array( 'layout', array( 'grid', 'masonry' ) ), 'gallery_picture_size' => array( 'pictureSize', array( 'fixed', 'auto' ) ), 'gallery_hover_type' => array( 'hover', array( 'none', 'zoomin', 'zoomout', 'liftup' ) ), 'gallery_lightbox_content' => array( 'lightboxText', array( 'none', 'titles', 'captions', 'title_and_caption' ) ) ) as $opt => $spec ) {
							if ( null !== $in( $opt, $spec[1] ) ) {
								$d[ $spec[0] ] = $v[ $opt ];
							}
						}
						if ( '' !== trim( (string) ( $v['gallery_load_more_button_text'] ?? '' ) ) ) {
							$d['moreText'] = trim( $v['gallery_load_more_button_text'] );
						}
						break;
				}

				return $d;
			},
			13,
			2
		);
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$g    = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$vars = '';

		foreach ( self::VARS as $opt => $var ) {
			$vars .= '' !== $g( $opt ) ? $var . ':' . $g( $opt ) . ';' : '';
		}

		$vars .= '' !== $g( 'flip_boxes_border_size' ) ? '--wee-flip-border-size:' . (int) $g( 'flip_boxes_border_size' ) . 'px;' : '';
		$vars .= '' !== $g( 'flip_boxes_flip_duration' ) ? '--wee-flip-speed:' . (float) $g( 'flip_boxes_flip_duration' ) . 's;' : '';
		$vars .= '' !== $g( 'gallery_border_size' ) ? '--wee-gal-border-size:' . (int) $g( 'gallery_border_size' ) . 'px;' : '';
		$vars .= '' !== $g( 'faq_accordion_icon_size' ) ? '--wee-faq-icon-size:' . (int) $g( 'faq_accordion_icon_size' ) . 'px;' : '';

		$css  = '' !== $vars ? ':root{' . $vars . '}' : '';
		$css .= 'yes' === $g( 'flip_boxes_equal_heights' ) ? ':where(.wee-flip-box){height:100%}:where(.wee-column) > .wee-flip-box{flex:1 1 auto}' : '';

		// FAQ items, like Toggles.
		$item = ':where(.wee-faq) .wee-faq__item';

		if ( '1' !== $g( 'faq_accordion_divider_line' ) ) {
			$css .= $item . '{border-bottom:0}';

			if ( '1' === $g( 'faq_accordion_boxed_mode' ) ) {
				$css .= $item . '{border:' . (int) $g( 'faq_accordion_border_size' ) . 'px solid ' . ( '' !== $g( 'faq_accordian_border_color' ) ? $g( 'faq_accordian_border_color' ) : 'rgba(127,127,127,.3)' ) . ';padding:0 1em;margin-bottom:.6em' . ( '' !== $g( 'faq_accordian_background_color' ) ? ';background-color:' . $g( 'faq_accordian_background_color' ) : '' ) . '}';
				$css .= '' !== $g( 'faq_accordian_hover_color' ) ? $item . ':hover{background-color:' . $g( 'faq_accordian_hover_color' ) . '}' : '';
			}
		} elseif ( '' !== $g( 'faq_accordion_divider_hover_color' ) ) {
			$css .= $item . ':hover{border-bottom-color:' . $g( 'faq_accordion_divider_hover_color' ) . '}';
		}

		$icon = ':where(.wee-faq) .wee-faq__icon';
		$css .= '' !== $g( 'faq_accordian_icon_color' ) ? $icon . '{color:' . $g( 'faq_accordian_icon_color' ) . '}' : '';

		if ( '1' === $g( 'faq_accordion_icon_boxed' ) ) {
			$css .= $icon . '{box-sizing:content-box;padding:.35em;border-radius:3px;background-color:' . ( '' !== $g( 'faq_accordian_inactive_color' ) ? $g( 'faq_accordian_inactive_color' ) : '#333' ) . ';color:' . ( '' !== $g( 'faq_accordian_icon_color' ) ? $g( 'faq_accordian_icon_color' ) : '#fff' ) . '}' . $icon . '::before,' . $icon . '::after{left:.35em;width:calc(100% - .7em)}';
			$css .= '' !== $g( 'faq_accordian_active_color' ) ? self::FT . ':hover .wee-faq__icon{background-color:' . $g( 'faq_accordian_active_color' ) . '}' : '';
			$open  = '' !== $g( 'faq_accordian_active_accent_color' ) ? $g( 'faq_accordian_active_accent_color' ) : $g( 'faq_accordian_active_color' );
			$css  .= '' !== $open ? ':where(.wee-faq) .wee-faq__item[open] > .wee-faq__title .wee-faq__icon{background-color:' . $open . '}' : '';
		}

		$css .= 'right' === $g( 'faq_accordion_icon_align' ) ? self::FT . '{flex-direction:row-reverse;justify-content:space-between}' : '';

		return $css;
	}
}
