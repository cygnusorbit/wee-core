<?php
/**
 * Avada parity: Builder Elements options, phase 1b (patch 291).
 *
 * Outer element rules use :where() (no weight), so an element's own settings win; inner parts
 * use one class, which beats Wee-Builder's base rules for those parts.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class ElementsB {

	public const PG        = ':where(.wee-posts-grid)';
	public const PGP       = ':where(.wee-posts-grid) :is(.wee-posts-grid__page,.wee-posts-grid__prev,.wee-posts-grid__next)';
	public const PGP_HOVER = ':where(.wee-posts-grid) :is(.wee-posts-grid__page,.wee-posts-grid__prev,.wee-posts-grid__next):hover';
	public const IL        = ':where(.wee-icon-list)';
	public const IB        = ':where(.wee-icon-box)';
	public const IBI       = ':where(.wee-icon-box) .wee-icon-box__icon';
	public const CD        = ':where(.wee-countdown)';
	public const CDU       = ':where(.wee-countdown) .wee-countdown__unit';
	public const CO        = ':where(.wee-counter)';
	public const BA        = ':where(.wee-ba)';
	public const PR        = ':where(.wee-pricing)';
	public const PB        = ':where(.wee-progress)';
	public const SP        = ':where(.wee-scroll-progress)';
	public const SO        = ':where(.wee-social-icons)';
	public const SOL       = ':where(.wee-social-icons) .wee-social-icons__link';
	public const SOL_HOVER = ':where(.wee-social-icons) .wee-social-icons__link:hover';
	public const CB        = ':where(.wee-code)';
	public const TA        = ':where(.wee-tabs)';
	public const TT        = ':where(.wee-tabs) .wee-tabs__tab';
	public const TT_ON     = ':where(.wee-tabs) .wee-tabs__tab[aria-selected="true"]';
	public const TE        = ':where(.wee-testimonial)';
	public const AT        = ':where(.wee-accordion) .wee-accordion__title';
	public const AI        = ':where(.wee-accordion) .wee-accordion__icon';
	public const AC        = ':where(.wee-accordion) .wee-accordion__content';

	/** Brand colours for "Icon Color Type: Brand Colors". */
	private const BRANDS = array(
		'facebook'  => '#1877f2',
		'x'         => '#000000',
		'twitter'   => '#1da1f2',
		'instagram' => '#e4405f',
		'linkedin'  => '#0a66c2',
		'youtube'   => '#ff0000',
		'github'    => '#181717',
		'tiktok'    => '#000000',
		'pinterest' => '#e60023',
		'whatsapp'  => '#25d366',
		'telegram'  => '#26a5e4',
		'dribbble'  => '#ea4c89',
		'behance'   => '#1769ff',
		'discord'   => '#5865f2',
		'reddit'    => '#ff4500',
		'threads'   => '#000000',
		'mastodon'  => '#6364ff',
		'vimeo'     => '#1ab7ea',
		'twitch'    => '#9146ff',
		'spotify'   => '#1db954',
		'rss'       => '#f26522',
	);

	/**
	 * Testimonials in one parent take each other's places in a random order (never in the editor).
	 *
	 * @param mixed               $kids        Child nodes.
	 * @param array<string,mixed> $node        Parent node.
	 * @param bool                $editor_mode True in the editor canvas.
	 * @return mixed
	 */
	public static function shuffle_testimonials( $kids, $node = array(), $editor_mode = false ) {
		if ( $editor_mode || ! is_array( $kids ) ) {
			return $kids;
		}

		$slots = array();

		foreach ( $kids as $i => $kid ) {
			if ( is_array( $kid ) && 'testimonial' === ( $kid['type'] ?? '' ) ) {
				$slots[] = $i;
			}
		}

		if ( count( $slots ) < 2 ) {
			return $kids;
		}

		$items = array();

		foreach ( $slots as $i ) {
			$items[] = $kids[ $i ];
		}

		shuffle( $items );

		foreach ( $slots as $n => $i ) {
			$kids[ $i ] = $items[ $n ];
		}

		return $kids;
	}

	/** Highlighter themes: background, text, bar. The default (Dark 2) is the current look. */
	private const CODE_THEMES = array(
		'default'   => array( '#ffffff', '#1e293b', 'rgba(0,0,0,.05)' ),
		'elegant'   => array( '#f6f6f6', '#333333', 'rgba(0,0,0,.05)' ),
		'hopscotch' => array( '#322931', '#d5d3d5', 'rgba(255,255,255,.06)' ),
	);

	/** @param array<string,string> $v Section values. */
	public static function hooks( array $v ): void {
		// Avada Testimonials > Random Order: testimonials side by side swap places on every page view.
		if ( '1' === (string) ( $v['testimonials_random'] ?? '0' ) ) {
			add_filter( 'wee_builder_render_children', array( self::class, 'shuffle_testimonials' ), 10, 3 );
		}

		add_filter(
			'wee_builder_element_defaults',
			static function ( $d, $type ) use ( $v ) {
				if ( ! is_array( $d ) ) {
					return $d;
				}

				// An Avada row sets the default unless our own "Default ..." row for it is set.
				$set = static function ( string $key, $value, string $ours = '' ) use ( &$d, $v ): void {
					if ( '' === $ours || '' === (string) ( $v[ $ours ] ?? '' ) ) {
						$d[ $key ] = $value;
					}
				};
				$int = static function ( string $k ) use ( $v ): ?int {
					return preg_match( '/^\s*\d+/', (string) ( $v[ $k ] ?? '' ) ) ? (int) $v[ $k ] : null;
				};

				switch ( $type ) {
					case 'posts-grid':
						if ( null !== $int( 'blog_grid_columns' ) ) {
							$set( 'columns', max( 1, min( 6, $int( 'blog_grid_columns' ) ) ), 'd_posts_grid_columns' );
						}
						if ( 'hide' === ( $v['blog_excerpt'] ?? '' ) ) {
							$set( 'showExcerpt', false, 'd_posts_grid_showexcerpt' );
						}
						if ( null !== $int( 'blog_excerpt_length' ) ) {
							$set( 'excerptLength', $int( 'blog_excerpt_length' ), 'd_posts_grid_excerptlength' );
						}
						break;
					case 'icon-box':
						if ( null !== $int( 'content_box_icon_size' ) ) {
							$set( 'iconSize', $int( 'content_box_icon_size' ), 'd_icon_box_iconsize' );
						}
						break;
					case 'counter':
						if ( null !== $int( 'counter_box_speed' ) ) {
							$set( 'duration', $int( 'counter_box_speed' ), 'def_counter_duration' );
						}
						break;
					case 'before-after':
						if ( null !== $int( 'before_after_offset' ) ) {
							$set( 'start', max( 0, min( 100, $int( 'before_after_offset' ) ) ), 'd_before_after_start' );
						}
						break;
					case 'scroll-progress':
						if ( in_array( $v['scroll_progress_position'] ?? '', array( 'top', 'bottom' ), true ) ) {
							$set( 'edge', $v['scroll_progress_position'], 'd_scroll_progress_edge' );
						}
						if ( null !== $int( 'scroll_progress_height' ) ) {
							$set( 'height', max( 2, min( 16, $int( 'scroll_progress_height' ) ) ), 'd_scroll_progress_height' );
						}
						break;
					case 'code-block':
						if ( in_array( $v['syntax_highlighter_line_wrapping'] ?? '', array( 'scroll', 'break' ), true ) ) {
							$set( 'wrap', 'break' === $v['syntax_highlighter_line_wrapping'], 'd_code_block_wrap' );
						}
						if ( in_array( $v['syntax_highlighter_copy_to_clipboard'] ?? '', array( 'yes', 'no' ), true ) ) {
							$set( 'copy', 'yes' === $v['syntax_highlighter_copy_to_clipboard'], 'd_code_block_copy' );
						}
						break;
					case 'accordion':
						if ( in_array( $v['accordion_type'] ?? '', array( 'toggles', 'accordions' ), true ) ) {
							$set( 'singleOpen', 'accordions' === $v['accordion_type'], 'd_accordion_singleopen' );
						}
						break;
				}

				return $d;
			},
			12,
			2
		);
	}

	/** @param array<string,string> $v Section values. */
	public static function css( array $v ): string {
		$g   = static function ( string $k ) use ( $v ): string {
			return trim( (string) ( $v[ $k ] ?? '' ) );
		};
		$px  = static function ( string $k ) use ( $g ): int {
			return '' !== $g( $k ) ? max( 0, (int) $g( $k ) ) : 0;
		};
		$css = '';

		// Checklist.
		if ( '1' === $g( 'checklist_circle' ) ) {
			$css .= self::IL . ' .wee-w-icon{display:inline-flex;align-items:center;justify-content:center;width:1.7em;height:1.7em;flex:0 0 auto;border-radius:50%;background-color:' . ( '' !== $g( 'checklist_circle_color' ) ? $g( 'checklist_circle_color' ) : 'color-mix(in srgb,currentColor 15%,transparent)' ) . '}';
		}

		if ( 'yes' === $g( 'checklist_divider' ) ) {
			$css .= self::IL . ' .wee-icon-list__item{border-bottom:1px solid ' . ( '' !== $g( 'checklist_divider_color' ) ? $g( 'checklist_divider_color' ) : 'rgba(127,127,127,.25)' ) . '}' . self::IL . ' .wee-icon-list__item:last-child{border-bottom:0}';
		}

		// Content Boxes.
		if ( 'yes' === $g( 'content_box_icon_circle' ) ) {
			$decl = 'display:inline-flex;align-items:center;justify-content:center;padding:.6em;align-self:flex-start;border-radius:' . ( '' !== $g( 'content_box_icon_circle_radius' ) ? $g( 'content_box_icon_circle_radius' ) : '50%' ) . ';background-color:' . ( '' !== $g( 'content_box_icon_bg_color' ) ? $g( 'content_box_icon_bg_color' ) : 'rgba(127,127,127,.15)' );
			$decl .= $px( 'content_box_icon_bg_inner_border_size' ) > 0 ? ';border:' . $px( 'content_box_icon_bg_inner_border_size' ) . 'px solid ' . ( '' !== $g( 'content_box_icon_bg_inner_border_color' ) ? $g( 'content_box_icon_bg_inner_border_color' ) : 'currentColor' ) : '';
			$decl .= $px( 'content_box_icon_bg_outer_border_size' ) > 0 && '' !== $g( 'content_box_icon_bg_outer_border_color' ) ? ';box-shadow:0 0 0 ' . $px( 'content_box_icon_bg_outer_border_size' ) . 'px ' . $g( 'content_box_icon_bg_outer_border_color' ) : '';
			$css  .= self::IBI . '{' . $decl . '}';
		}

		$accent = $g( 'content_box_hover_animation_accent_color' );

		switch ( $g( 'content_box_icon_hover_type' ) ) {
			case 'fade':
				$css .= self::IBI . '{transition:background-color .3s,color .3s}' . ( '' !== $accent ? ':where(.wee-icon-box:hover) .wee-icon-box__icon{background-color:' . $accent . '}' : '' );
				break;
			case 'slide':
				$css .= self::IBI . '{transition:transform .3s,background-color .3s}:where(.wee-icon-box:hover) .wee-icon-box__icon{transform:translateY(-6px)' . ( '' !== $accent ? ';background-color:' . $accent : '' ) . '}';
				break;
			case 'pulsate':
				$css .= '@keyframes weelloow-box-pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.12)}}:where(.wee-icon-box:hover) .wee-icon-box__icon{animation:weelloow-box-pulse 1s infinite' . ( '' !== $accent ? ';background-color:' . $accent : '' ) . '}';
				break;
		}

		// Countdown.
		if ( $px( 'countdown_counter_border_size' ) > 0 ) {
			$css .= self::CDU . '{border-width:' . $px( 'countdown_counter_border_size' ) . 'px;border-style:solid}';
		}

		// Image Before & After.
		if ( 'switch' === $g( 'before_after_type' ) ) {
			$t    = '' !== $g( 'before_after_transition_time' ) ? (float) $g( 'before_after_transition_time' ) : 0.5;
			$css .= self::BA . ' .wee-ba__img--before{clip-path:none;opacity:1;transition:opacity ' . $t . 's}:where(.wee-ba:hover) .wee-ba__img--before{opacity:0}' . self::BA . ' .wee-ba__line{display:none}' . self::BA . ' .wee-ba__range{cursor:default}';
		}

		if ( $px( 'before_after_border_size' ) > 0 ) {
			$css .= self::BA . '{border-width:' . $px( 'before_after_border_size' ) . 'px;border-style:solid}';
		}

		// Pricing Table.
		if ( '' !== $g( 'pricing_divider_color' ) ) {
			$css .= self::PR . ' .wee-pricing__features li{padding-bottom:.5em;border-bottom:1px solid ' . $g( 'pricing_divider_color' ) . '}';
		}

		// Progress Bar.
		$h = '' !== $g( 'progressbar_height' ) ? $g( 'progressbar_height' ) : '10px';

		if ( 'on_bar' === $g( 'progressbar_text_position' ) ) {
			$css .= self::PB . '{position:relative}' . self::PB . ' .wee-progress__value{position:absolute;right:.75em;bottom:0;height:' . $h . ';display:flex;align-items:center;z-index:1}';
		} elseif ( 'below_bar' === $g( 'progressbar_text_position' ) ) {
			$css .= self::PB . '{display:flex;flex-direction:column-reverse}' . self::PB . ' .wee-progress__head{margin:.4em 0 0}';
		}

		if ( $px( 'progressbar_filled_border_size' ) > 0 ) {
			$css .= self::PB . ' .wee-progress__fill{box-shadow:inset 0 0 0 ' . $px( 'progressbar_filled_border_size' ) . 'px ' . ( '' !== $g( 'progressbar_filled_border_color' ) ? $g( 'progressbar_filled_border_color' ) : 'currentColor' ) . '}';
		}

		// Scroll Progress.
		if ( 'flow' === $g( 'scroll_progress_position' ) ) {
			$css .= self::SP . '{position:relative;left:auto;right:auto;top:auto;bottom:auto;z-index:auto}';
		}

		if ( $px( 'scroll_progress_border_size' ) > 0 ) {
			$css .= self::SP . '{border:' . $px( 'scroll_progress_border_size' ) . 'px solid ' . ( '' !== $g( 'scroll_progress_border_color' ) ? $g( 'scroll_progress_border_color' ) : 'currentColor' ) . '}';
		}

		$rad = self::radius( self::SP, $g( 'scroll_progress_border_radius' ) );
		$css .= '' !== $rad ? $rad . self::SP . '{overflow:hidden}' : '';

		// Social Links.
		$boxed = '1' === $g( 'social_links_boxed' );

		if ( $boxed ) {
			$css .= self::SOL . '{padding:' . ( '' !== $g( 'social_links_boxed_padding' ) ? $g( 'social_links_boxed_padding' ) : '8px' ) . ';border-radius:' . ( '' !== $g( 'social_links_boxed_radius' ) ? $g( 'social_links_boxed_radius' ) : '4px' ) . ';background-color:' . ( '' !== $g( 'social_links_box_color' ) ? $g( 'social_links_box_color' ) : 'rgba(127,127,127,.15)' ) . ';transition:background-color .2s,color .2s,border-color .2s}';
			$css .= '' !== $g( 'social_links_box_color_hover' ) ? self::SOL_HOVER . '{background-color:' . $g( 'social_links_box_color_hover' ) . '}' : '';
			$css .= self::sides( self::SOL, 'border-%s-width', $g( 'social_links_border' ), true );
		}

		if ( 'brand' === $g( 'social_links_color_type' ) ) {
			foreach ( self::BRANDS as $net => $hex ) {
				$css .= self::SO . ' .wee-social-icons__link--' . $net . ( $boxed ? '{background-color:' . $hex . ';color:#fff}' : '{color:' . $hex . '}' );
			}
		}

		// Syntax Highlighter.
		$theme = $g( 'syntax_highlighter_theme' );

		if ( isset( self::CODE_THEMES[ $theme ] ) ) {
			list( $bg, $fg, $bar ) = self::CODE_THEMES[ $theme ];
			$css .= self::CB . '{background-color:' . $bg . ';color:' . $fg . '}' . self::CB . ' .wee-code__bar{background:' . $bar . '}' . self::CB . ' .wee-code__copy{border-color:currentColor}';
		}

		if ( $px( 'syntax_highlighter_border_size' ) > 0 ) {
			$style = in_array( $g( 'syntax_highlighter_border_style' ), array( 'solid', 'dashed', 'dotted' ), true ) ? $g( 'syntax_highlighter_border_style' ) : 'solid';
			$css  .= self::CB . '{border-width:' . $px( 'syntax_highlighter_border_size' ) . 'px;border-style:' . $style . '}';
		}

		// Tabs.
		if ( '' !== $g( 'tabs_bg_color' ) ) {
			$css .= self::TT_ON . ',' . self::TT . ':hover,' . self::TA . ' .wee-tabs__panel{background-color:' . $g( 'tabs_bg_color' ) . '}';
		}

		$css .= self::radius( self::TT, $g( 'tabs_title_border_radius' ) );

		if ( '' !== $g( 'tabs_active_border_size' ) ) {
			$n    = $px( 'tabs_active_border_size' );
			$css .= self::TT_ON . '{box-shadow:inset 0 -' . $n . 'px 0 currentColor}:where(.wee-tabs--vertical) .wee-tabs__tab[aria-selected="true"]{box-shadow:inset -' . $n . 'px 0 0 currentColor}';
		}

		// Testimonials.
		$tw = self::sides( self::TE, 'border-%s-width', $g( 'testimonial_border_width' ) );

		if ( '' !== $tw ) {
			$css .= $tw . self::TE . '{border-style:' . ( in_array( $g( 'testimonial_border_style' ), array( 'solid', 'dashed', 'dotted' ), true ) ? $g( 'testimonial_border_style' ) : 'solid' ) . '}';
		}

		$css .= self::radius( self::TE, $g( 'testimonial_border_radius' ) );
		$css .= '' !== $g( 'testimonial_bg_color' ) || '' !== $tw ? self::TE . '{padding:1.5em}' : '';

		// Toggles.
		$item = ':where(.wee-accordion) .wee-accordion__item';

		if ( '1' !== $g( 'accordion_divider_line' ) ) {
			$css .= $item . '{border-bottom:0}';

			if ( '1' === $g( 'accordion_boxed_mode' ) ) {
				$css .= $item . '{border:' . $px( 'accordion_border_size' ) . 'px solid ' . ( '' !== $g( 'accordian_border_color' ) ? $g( 'accordian_border_color' ) : 'rgba(127,127,127,.3)' ) . ';padding:0 1em;margin-bottom:.6em' . ( '' !== $g( 'accordian_background_color' ) ? ';background-color:' . $g( 'accordian_background_color' ) : '' ) . '}';
				$css .= '' !== $g( 'accordian_hover_color' ) ? $item . ':hover{background-color:' . $g( 'accordian_hover_color' ) . '}' : '';
			}
		} else {
			$css .= '' !== $g( 'accordion_divider_color' ) ? $item . '{border-bottom-color:' . $g( 'accordion_divider_color' ) . '}' : '';
			$css .= '' !== $g( 'accordion_divider_hover_color' ) ? $item . ':hover{border-bottom-color:' . $g( 'accordion_divider_hover_color' ) . '}' : '';
		}

		if ( '1' === $g( 'accordion_icon_boxed' ) ) {
			$css .= self::AI . '{padding:.35em;border-radius:3px;color:#fff;background-color:' . ( '' !== $g( 'accordian_inactive_color' ) ? $g( 'accordian_inactive_color' ) : '#333' ) . '}';
			$css .= '' !== $g( 'accordian_icon_color' ) ? self::AI . '{color:' . $g( 'accordian_icon_color' ) . '}' : '';
			$css .= '' !== $g( 'accordian_active_color' ) ? ':where(.wee-accordion) .wee-accordion__title:hover .wee-accordion__icon{background-color:' . $g( 'accordian_active_color' ) . '}' : '';
			$open  = '' !== $g( 'accordian_active_accent_color' ) ? $g( 'accordian_active_accent_color' ) : $g( 'accordian_active_color' );
			$css  .= '' !== $open ? ':where(.wee-accordion) details[open] > .wee-accordion__title .wee-accordion__icon{background-color:' . $open . '}' : '';
		}

		return $css;
	}

	/** Four "top|right|bottom|left" values into one property per side. */
	private static function sides( string $sel, string $prop, string $val, bool $border = false ): string {
		$out = '';

		foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $side ) {
			$side = trim( $side );

			if ( '' !== $side ) {
				$out .= sprintf( $prop, array( 'top', 'right', 'bottom', 'left' )[ $i ] ) . ':' . $side . ';';
			}
		}

		return '' === $out ? '' : $sel . '{' . $out . ( $border ? 'border-style:solid;' : '' ) . '}';
	}

	/** Four "top-left|top-right|bottom-right|bottom-left" values. */
	private static function radius( string $sel, string $val ): string {
		$out = '';

		foreach ( array_pad( explode( '|', $val ), 4, '' ) as $i => $corner ) {
			$corner = trim( $corner );

			if ( '' !== $corner ) {
				$out .= 'border-' . array( 'top-left', 'top-right', 'bottom-right', 'bottom-left' )[ $i ] . '-radius:' . $corner . ';';
			}
		}

		return '' === $out ? '' : $sel . '{' . $out . '}';
	}
}
