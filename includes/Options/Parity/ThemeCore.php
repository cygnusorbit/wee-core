<?php
/**
 * Run-time helpers for the theme-core options (header slots, menu search, logo link, viewport).
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Features;
use WeeCore\Options\Social;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class ThemeCore {

	private static int $uid = 0;

	/** Header layouts: stored value => label. `split` and `center` keep the names older settings used. */
	public static function layout_choices(): array {
		return array(
			'split'  => __( 'Header 1', 'wee-core' ),
			'v2'     => __( 'Header 2', 'wee-core' ),
			'center' => __( 'Header 3', 'wee-core' ),
			'v4'     => __( 'Header 4', 'wee-core' ),
			'v5'     => __( 'Header 5', 'wee-core' ),
			'v6'     => __( 'Header 6', 'wee-core' ),
			'v7'     => __( 'Header 7', 'wee-core' ),
		);
	}

	/** Layouts that show the top content bar. */
	public const BAR_LAYOUTS = array( 'v2', 'center', 'v4', 'v5' );

	/** Schematic thumbnails for the layout picker (drawn here, not copied from any theme). */
	public static function layout_images(): array {
		$logo = static function ( int $x, int $y ): string {
			return '<rect x="' . $x . '" y="' . $y . '" width="58" height="10" rx="2" fill="#1d2327"/>';
		};
		$menu = static function ( int $x, int $y, int $n = 5 ): string {
			$o = '';

			for ( $i = 0; $i < $n; $i++ ) {
				$o .= '<rect x="' . ( $x + $i * 38 ) . '" y="' . $y . '" width="28" height="6" rx="2" fill="#8c8f94"/>';
			}

			return $o;
		};
		$bar  = static function (): string {
			return '<rect width="368" height="14" fill="#e8eaed"/><rect x="12" y="4" width="46" height="6" rx="2" fill="#a7aaad"/><rect x="310" y="4" width="46" height="6" rx="2" fill="#a7aaad"/>';
		};
		$wrap = static function ( string $inner ): string {
			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 368 64" aria-hidden="true" focusable="false"><rect width="368" height="64" fill="#fff"/>' . $inner . '</svg>';
		};

		return array(
			'split'  => $wrap( $logo( 12, 27 ) . $menu( 166, 29 ) ),
			'v2'     => $wrap( $bar() . $logo( 12, 32 ) . $menu( 166, 34 ) ),
			'center' => $wrap( $bar() . $logo( 155, 22 ) . $menu( 89, 46 ) ),
			'v4'     => $wrap( $bar() . $logo( 12, 22 ) . '<rect x="250" y="24" width="106" height="6" rx="2" fill="#a7aaad"/>' . $menu( 12, 46 ) ),
			'v5'     => $wrap( $bar() . $logo( 155, 22 ) . '<rect x="0" y="40" width="368" height="24" fill="#e8eaed"/>' . $menu( 89, 49 ) ),
			'v6'     => $wrap( $logo( 12, 27 ) . $menu( 244, 29, 3 ) ),
			'v7'     => $wrap( $menu( 12, 29 ) . $logo( 298, 27 ) ),
		);
	}

	/**
	 * Put phone, email, tagline, banner or social icons into the header.
	 *
	 * @param array<string,string> $v Header values.
	 */
	public static function header_slots( array $v ): void {
		if ( ! in_array( isset( $v['layout'] ) ? (string) $v['layout'] : '', self::BAR_LAYOUTS, true ) ) {
			return;
		}

		Features::inject(
			'header',
			'transform',
			static function ( string $html ) use ( $v ): string {
				$slots = self::slots_html( $v );

				if ( '' === $slots ) {
					return $html;
				}

				$pos = strripos( $html, '</header>' );

				return false === $pos ? $html . $slots : substr( $html, 0, $pos ) . $slots . substr( $html, $pos );
			},
			30
		);
	}

	/** @param array<string,string> $v Header values. */
	public static function slots_html( array $v ): string {
		$bar   = '';
		$below = '';
		$wide  = in_array( isset( $v['layout'] ) ? (string) $v['layout'] : '', array( 'v4', 'v5' ), true );

		foreach ( array( 'slot_left' => 'left', 'slot_right' => 'right', 'slot_below' => 'below' ) as $key => $pos ) {
			if ( 'below' === $pos && ! $wide ) {
				continue;
			}

			$html = self::slot( isset( $v[ $key ] ) ? (string) $v[ $key ] : '', $v );

			if ( '' === $html ) {
				continue;
			}

			$cell = '<div class="weelloow-hdr-slot weelloow-hdr-slot--' . $pos . '">' . $html . '</div>';

			if ( 'below' === $pos ) {
				$below .= $cell;
			} else {
				$bar .= $cell;
			}
		}

		return ( '' === $bar ? '' : '<div class="weelloow-hdr-slots weelloow-hdr-slots--bar">' . $bar . '</div>' )
			. ( '' === $below ? '' : '<div class="weelloow-hdr-slots weelloow-hdr-slots--below">' . $below . '</div>' );
	}

	/** @param array<string,string> $v Header values. */
	private static function slot( string $kind, array $v ): string {
		switch ( $kind ) {
			case 'navigation':
				$menu = wp_nav_menu(
					array(
						'theme_location' => 'weelloow-top',
						'container'      => false,
						'menu_class'     => 'weelloow-hdr-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
						'echo'           => false,
					)
				);

				return is_string( $menu ) ? $menu : '';

			case 'search':
				return self::form();

			case 'tagline_and_search':
				return ( ! empty( $v['tagline'] ) ? '<span class="weelloow-hdr-tagline">' . esc_html( $v['tagline'] ) . '</span>' : '' ) . self::form();

			case 'contact_info':
			case 'contact':
				$h = '';

				if ( ! empty( $v['phone'] ) ) {
					$h .= '<a class="weelloow-hdr-phone" href="tel:' . esc_attr( (string) preg_replace( '/[^0-9+]/', '', $v['phone'] ) ) . '">' . esc_html( $v['phone'] ) . '</a>';
				}

				if ( ! empty( $v['email'] ) && is_email( $v['email'] ) ) {
					$h .= '<a class="weelloow-hdr-email" href="mailto:' . esc_attr( antispambot( $v['email'] ) ) . '">' . esc_html( antispambot( $v['email'] ) ) . '</a>';
				}

				return $h;

			case 'tagline':
				return ! empty( $v['tagline'] ) ? '<span class="weelloow-hdr-tagline">' . esc_html( $v['tagline'] ) . '</span>' : '';

			case 'banner':
				return ! empty( $v['banner'] ) ? '<div class="weelloow-hdr-banner">' . wp_kses_post( $v['banner'] ) . '</div>' : '';

			case 'social_links':
			case 'social':
				$all = Store::values();

				return isset( $all['social'] ) ? Social::html( $all['social'] ) : '';
		}

		return '';
	}

	/**
	 * Search icon or field in the main menu and above the mobile menu.
	 *
	 * @param array<string,string> $v Menu values.
	 */
	public static function nav_search( array $v ): void {
		$main = isset( $v['nav_search'] ) && '1' === $v['nav_search'];
		$mob  = isset( $v['mob_search'] ) && '1' === $v['mob_search'];

		if ( ! $main && ! $mob ) {
			return;
		}

		$inline = isset( $v['nav_search_layout'] ) && in_array( (string) $v['nav_search_layout'], array( 'inline', 'overlay' ), true );

		Features::inject(
			'header',
			'transform',
			static function ( string $html ) use ( $main, $mob, $inline ): string {
				if ( $main ) {
					$pos = strripos( $html, '</nav>' );

					if ( false !== $pos ) {
						$html = substr( $html, 0, $pos + 6 ) . self::search_form( $inline ) . substr( $html, $pos + 6 );
					}
				}

				if ( $mob ) {
					$pos = stripos( $html, '<nav' );

					if ( false !== $pos ) {
						$html = substr( $html, 0, $pos ) . '<div class="weelloow-mobile-search">' . self::form() . '</div>' . substr( $html, $pos );
					}
				}

				return $html;
			},
			40
		);
	}

	/** Restart the search form id counter. */
	public static function reset(): void {
		self::$uid = 0;
	}

	private static function form(): string {
		++self::$uid;
		$id = 'weelloow-s-' . self::$uid;

		return '<form role="search" method="get" class="weelloow-search-form" action="' . esc_url( home_url( '/' ) ) . '"><label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Search', 'wee-core' ) . '</label><input type="search" id="' . esc_attr( $id ) . '" name="s" placeholder="' . esc_attr__( 'Search', 'wee-core' ) . '"><button type="submit">' . esc_html__( 'Search', 'wee-core' ) . '</button></form>';
	}

	private static function search_form( bool $inline ): string {
		if ( $inline ) {
			return '<div class="weelloow-nav-search weelloow-nav-search--inline">' . self::form() . '</div>';
		}

		return '<details class="weelloow-nav-search weelloow-nav-search--drop"><summary aria-label="' . esc_attr__( 'Search', 'wee-core' ) . '"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" d="M10 3a7 7 0 1 0 0 14 7 7 0 0 0 0-14zm11 18-6-6"/></svg></summary>' . self::form() . '</details>';
	}

	/** Point the logo somewhere other than the home page. */
	public static function logo_link( string $url ): void {
		$fix = static function ( string $html ) use ( $url ): string {
			return self::set_logo_link( $html, $url );
		};

		Features::inject( 'header', 'transform', $fix, 35 );
		add_filter( 'render_block_core/site-logo', $fix );
	}

	public static function set_logo_link( string $html, string $url ): string {
		$url = esc_url( $url );

		if ( '' === $url ) {
			return $html;
		}

		$swap = static function ( array $m ) use ( $url ): string {
			return $m[1] . $url . $m[2];
		};

		$out = (string) preg_replace_callback( '#(<a\b[^>]*class="[^"]*weelloow-logo[^"]*"[^>]*\bhref=")[^"]*(")#i', $swap, $html, 1, $n );

		if ( 0 === $n ) {
			$out = (string) preg_replace_callback( '#(<a\b[^>]*\bhref=")[^"]*("[^>]*class="[^"]*custom-logo-link[^"]*")#i', $swap, $html, 1 );
		}

		return $out;
	}

	/** Stop pinch-zoom on phones. */
	public static function no_zoom(): void {
		add_action(
			'template_redirect',
			static function (): void {
				ob_start(
					static function ( $html ) {
						return is_string( $html ) ? (string) preg_replace( '/(<meta\s+name=["\']viewport["\']\s+content=["\'])([^"\']*)/i', '$1$2, maximum-scale=1, user-scalable=no', $html, 1 ) : $html;
					}
				);
			},
			0
		);
	}

	/** Adobe Fonts (Typekit) project stylesheet. */
	public static function adobe_fonts( string $id ): void {
		$id = (string) preg_replace( '/[^a-z0-9]/i', '', $id );

		if ( '' === $id ) {
			return;
		}

		add_action(
			'wp_enqueue_scripts',
			static function () use ( $id ): void {
				wp_enqueue_style( 'weelloow-adobe-fonts', 'https://use.typekit.net/' . $id . '.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			}
		);
	}
}
