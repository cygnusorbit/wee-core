<?php
/**
 * Options section extension: performance.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'assets' => __( 'Assets and Head', 'wee-core' ),
		'loading' => __( 'Loading', 'wee-core' ),
		'images' => __( 'Images and Media', 'wee-core' ),
	),
	'assign' => array(
		'emojis' => 'assets',
		'embeds' => 'assets',
		'migrate' => 'assets',
		'dashicons' => 'assets',
		'heartbeat' => 'assets',
		'versions' => 'assets',
		'generator' => 'assets',
		'revisions' => 'assets',
		'preconnect' => 'assets',
	),
	'fields' => array(
		'clean_head' => F::t( __( 'Remove extra links from the page head', 'wee-core' ), 'assets', false, '', '', '', array( 'desc' => __( 'RSD, Windows Live Writer, shortlink and REST discovery links.', 'wee-core' ) ) ),
		'classic_css' => F::t( __( 'Remove the classic theme styles file', 'wee-core' ), 'assets', false ),
		'self_pings' => F::t( __( 'Stop self-pingbacks', 'wee-core' ), 'assets', false ),
		'heartbeat_s' => F::n( __( 'Heartbeat interval in seconds (0 = WordPress default)', 'wee-core' ), 'assets', 0, '', '', '', array( 'min' => 0, 'max' => 300, 'step' => 5 ) ),
		'critical_css' => F::area( __( 'Critical CSS (inlined in the head)', 'wee-core' ), 'css', '', array( 'rows' => 6, 'desc' => __( 'Small CSS needed to draw the top of the page.', 'wee-core' ), 'group' => 'assets' ) ),
		'defer_js' => F::t( __( 'Defer front-end scripts', 'wee-core' ), 'loading', false, '', '', '', array( 'desc' => __( 'Adds the defer attribute to theme and plugin scripts, except jQuery.', 'wee-core' ) ) ),
		'dns_prefetch' => F::text( __( 'DNS prefetch hosts (comma separated)', 'wee-core' ), '', array( 'group' => 'loading' ) ),
		'preload_fonts' => F::text( __( 'Preload font files (comma separated URLs, .woff2)', 'wee-core' ), '', array( 'group' => 'loading' ) ),
		'prefetch_links' => F::tj( __( 'Prefetch pages when a link is hovered', 'wee-core' ), 'loading', 'prefetch', false ),
		'decode_async' => F::t( __( 'Decode images asynchronously', 'wee-core' ), 'images', false ),
		'jpeg_quality' => F::n( __( 'JPEG quality (0 = WordPress default)', 'wee-core' ), 'images', 0, '', '', '', array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
		'big_image' => F::n( __( 'Largest upload dimension in pixels (0 = WordPress default)', 'wee-core' ), 'images', 0, '', '', '', array( 'min' => 0, 'max' => 8000, 'step' => 10 ) ),
		'lcp_images' => F::n( __( 'Images at the top that are never lazy-loaded (0 = WordPress default)', 'wee-core' ), 'images', 0, '', '', '', array( 'min' => 0, 'max' => 10, 'step' => 1 ) ),
		'preload_image' => F::url( __( 'Preload this image (for example the top banner)', 'wee-core' ), '', array( 'group' => 'images' ) ),
		'remove_block_css' => F::t( __( 'Remove block library styles from the front end', 'wee-core' ), 'assets', false, '', '', '', array( 'desc' => __( 'Turn on only if your pages use the builder and no block styles.', 'wee-core' ) ) ),
		'strip_ver' => F::t( __( 'Remove version numbers from script and style addresses', 'wee-core' ), 'assets', false ),
		'no_comment_reply' => F::t( __( 'Remove the comment reply script', 'wee-core' ), 'assets', false ),
		'feed_links_off' => F::t( __( 'Remove feed links from the page head', 'wee-core' ), 'assets', false ),
		'xpingback_off' => F::t( __( 'Remove the X-Pingback header', 'wee-core' ), 'assets', false ),
		'heartbeat_front' => F::t( __( 'Turn off the heartbeat on the public site only', 'wee-core' ), 'assets', false ),
		'revisions_keep' => F::n( __( 'Revisions to keep per post (0 = WordPress default)', 'wee-core' ), 'assets', 0, '', '', '', array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
		'speculation' => F::t( __( 'Prefetch likely next pages (browser speculation rules)', 'wee-core' ), 'loading', false, '', '', '', array( 'desc' => __( 'Used by Chrome and Edge; other browsers ignore it.', 'wee-core' ) ) ),
		'defer_exclude' => F::text( __( 'Do not defer these script handles (comma separated)', 'wee-core' ), '', array( 'group' => 'loading' ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' === $v['clean_head'] ) {
			remove_action( 'wp_head', 'rsd_link' );
			remove_action( 'wp_head', 'wlwmanifest_link' );
			remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
			remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
			remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		}

		if ( '1' === $v['classic_css'] ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_dequeue_style( 'classic-theme-styles' );
				},
				100
			);
		}

		if ( '1' === $v['self_pings'] ) {
			add_action(
				'pre_ping',
				static function ( &$links ): void {
					$home = home_url();

					foreach ( (array) $links as $i => $link ) {
						if ( 0 === strpos( (string) $link, $home ) ) {
							unset( $links[ $i ] );
						}
					}
				}
			);
		}

		if ( (int) $v['heartbeat_s'] > 0 ) {
			add_filter(
				'heartbeat_settings',
				static function ( $settings ) use ( $v ) {
					$settings = is_array( $settings ) ? $settings : array();
					$settings['interval'] = max( 15, min( 120, (int) $v['heartbeat_s'] ) );

					return $settings;
				}
			);
		}

		if ( '1' === ( $v['critical_on'] ?? '0' ) && '' !== trim( $v['critical_css'] ) ) {
			add_action(
				'wp_head',
				static function () use ( $v ): void {
					echo '<style id="weelloow-critical-css">' . str_replace( '</', '<\/', $v['critical_css'] ) . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tags are stripped when saved.
				},
				3
			);
		}

		if ( '1' === $v['defer_js'] ) {
			add_filter(
				'script_loader_tag',
				static function ( $tag, $handle ) use ( $v ) {
					if ( is_admin() || ! is_string( $tag ) || in_array( $handle, array_merge( array( 'jquery', 'jquery-core', 'jquery-migrate' ), array_filter( array_map( 'trim', explode( ',', $v['defer_exclude'] ) ) ) ), true ) || false !== strpos( $tag, ' defer' ) || false !== strpos( $tag, ' async' ) || false === strpos( $tag, ' src=' ) ) {
						return $tag;
					}

					return str_replace( ' src=', ' defer src=', $tag );
				},
				10,
				2
			);
		}

		if ( '1' === $v['remove_block_css'] ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_dequeue_style( 'wp-block-library' );
					wp_dequeue_style( 'wp-block-library-theme' );
					wp_dequeue_style( 'global-styles' );
				},
				100
			);
		}

		if ( '1' === $v['strip_ver'] ) {
			$strip = static function ( $src ) {
				return is_string( $src ) && false !== strpos( $src, '?ver=' ) ? remove_query_arg( 'ver', $src ) : $src;
			};

			add_filter( 'style_loader_src', $strip, 15 );
			add_filter( 'script_loader_src', $strip, 15 );
		}

		if ( '1' === $v['no_comment_reply'] ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_dequeue_script( 'comment-reply' );
				},
				100
			);
		}

		if ( '1' === $v['feed_links_off'] ) {
			remove_action( 'wp_head', 'feed_links', 2 );
			remove_action( 'wp_head', 'feed_links_extra', 3 );
		}

		if ( '1' === $v['xpingback_off'] ) {
			add_filter(
				'wp_headers',
				static function ( $headers ) {
					if ( is_array( $headers ) ) {
						unset( $headers['X-Pingback'] );
					}

					return $headers;
				}
			);
		}

		if ( '1' === $v['heartbeat_front'] ) {
			add_action(
				'init',
				static function (): void {
					if ( ! is_admin() ) {
						wp_deregister_script( 'heartbeat' );
					}
				},
				1
			);
		}

		if ( (int) $v['revisions_keep'] > 0 ) {
			add_filter(
				'wp_revisions_to_keep',
				static function () use ( $v ): int {
					return (int) $v['revisions_keep'];
				}
			);
		}

		if ( (int) $v['lcp_images'] > 0 ) {
			add_filter(
				'wp_omit_loading_attr_threshold',
				static function () use ( $v ): int {
					return (int) $v['lcp_images'];
				}
			);
		}

		if ( '' !== $v['preload_image'] ) {
			add_action(
				'wp_head',
				static function () use ( $v ): void {
					echo '<link rel="preload" as="image" href="' . esc_url( $v['preload_image'] ) . '" fetchpriority="high">' . "\n";
				},
				2
			);
		}

		if ( '1' === $v['speculation'] ) {
			add_action(
				'wp_head',
				static function (): void {
					echo '<script type="speculationrules">' . wp_json_encode(
						array(
							'prefetch' => array(
								array(
									'where'     => array(
										'and' => array(
											array( 'href_matches' => '/*' ),
											array( 'not' => array( 'href_matches' => array( '/wp-admin/*', '/wp-login.php', '/cart/*', '/checkout/*', '/my-account/*' ) ) ),
										),
									),
									'eagerness' => 'moderate',
								),
							),
						)
					) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON built here.
				},
				3
			);
		}

		$hosts = array();

		foreach ( explode( ',', $v['dns_prefetch'] ) as $host ) {
			$host = strtolower( trim( $host ) );

			if ( 1 === preg_match( '/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?\.[a-z]{2,}$/', $host ) ) {
				$hosts[] = $host;
			}
		}

		$fonts = array();

		foreach ( explode( ',', $v['preload_fonts'] ) as $url ) {
			$url = esc_url_raw( trim( $url ) );

			if ( '' !== $url && 1 === preg_match( '/\.woff2?(\?.*)?$/i', $url ) ) {
				$fonts[] = $url;
			}
		}

		if ( array() !== $hosts || array() !== $fonts ) {
			add_action(
				'wp_head',
				static function () use ( $hosts, $fonts ): void {
					foreach ( $hosts as $host ) {
						echo '<link rel="dns-prefetch" href="//' . esc_attr( $host ) . '">' . "\n";
					}

					foreach ( $fonts as $url ) {
						echo '<link rel="preload" as="font" type="font/' . ( false !== stripos( $url, '.woff2' ) ? 'woff2' : 'woff' ) . '" href="' . esc_url( $url ) . '" crossorigin>' . "\n";
					}
				},
				2
			);
		}

		if ( '1' === $v['decode_async'] ) {
			add_filter(
				'wp_get_attachment_image_attributes',
				static function ( $attr ) {
					if ( is_array( $attr ) && ! isset( $attr['decoding'] ) ) {
						$attr['decoding'] = 'async';
					}

					return $attr;
				}
			);
		}

		if ( (int) $v['jpeg_quality'] > 0 ) {
			add_filter(
				'jpeg_quality',
				static function () use ( $v ): int {
					return max( 10, min( 100, (int) $v['jpeg_quality'] ) );
				}
			);
		}

		if ( 'wordpress' === ( $v['iframe_lazy'] ?? '' ) ) {
			add_filter( 'wp_lazy_loading_enabled', '__return_true' );
			add_filter(
				'the_content',
				static function ( $content ) {
					return is_string( $content ) ? (string) preg_replace( '/<iframe(?![^>]*\sloading=)/i', '<iframe loading="lazy"', $content ) : $content;
				},
				99
			);
		}
	},
);
