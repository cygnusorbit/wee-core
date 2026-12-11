<?php
/**
 * Avada parity (patch 287): Performance - lazy loading, font preloading, offscreen rendering,
 * jQuery / stylesheets in the footer, compression rules, video facades, object cache, revisions,
 * image formats and sizes, dynamic CSS compiling (file / database / off), combined scripts and
 * the "Reset Caches" button.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Output;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Perf {

	public const SIZES = array( 200, 400, 600, 800, 1200 );

	/** @return array<string,mixed> */
	public static function v(): array {
		$all = Store::values();

		return isset( $all['performance'] ) ? $all['performance'] : array();
	}

	private static function s( array $v, string $k, string $def ): string {
		return isset( $v[ $k ] ) && '' !== (string) $v[ $k ] ? (string) $v[ $k ] : $def;
	}

	private static function on( array $v, string $k, bool $def = false ): bool {
		return isset( $v[ $k ] ) ? '1' === (string) $v[ $k ] : $def;
	}

	/** @return array<string,string> */
	public static function variants(): array {
		$out = array();

		foreach ( array( 100 => 'Ultra-Light', 200 => 'Light', 300 => 'Book', 400 => 'Normal', 500 => 'Medium', 600 => 'Semi-Bold', 700 => 'Bold', 800 => 'Extra-Bold', 900 => 'Ultra-Bold' ) as $w => $name ) {
			$out[ (string) $w ]          = $name . ' ' . $w;
			$out[ $w . '-italic' ]       = $name . ' ' . $w . ' Italic';
		}

		return $out;
	}

	/** @return array<string,string> */
	public static function subsets(): array {
		$out = array();

		foreach ( array( 'arabic', 'bengali', 'chinese-hongkong', 'chinese-simplified', 'chinese-traditional', 'cyrillic', 'cyrillic-ext', 'devanagari', 'greek', 'greek-ext', 'gujarati', 'hebrew', 'japanese', 'khmer', 'korean', 'latin', 'latin-ext', 'tamil', 'thai', 'vietnamese' ) as $s ) {
			$out[ $s ] = ucwords( str_replace( '-', ' ', $s ) );
		}

		return $out;
	}

	/** @return array<string,string> */
	public static function size_choices(): array {
		$out = array();

		foreach ( self::SIZES as $w ) {
			$out[ 'weelloow-' . $w ] = $w . 'px ' . __( 'Width', 'wee-core' );
		}

		return $out;
	}

	/* ============================================================ fonts */

	/** Google Fonts stylesheet text (local copy, or fetched once a week). */
	private static function google_css( string $url ): string {
		$href = Privacy::font_href( $url );

		if ( $href !== $url ) {
			$up   = wp_upload_dir();
			$file = str_replace( trailingslashit( $up['baseurl'] ), trailingslashit( $up['basedir'] ), $href );

			return is_readable( $file ) ? str_replace( 'url(', 'url(' . trailingslashit( dirname( $href ) ), (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}

		$key = 'weelloow_gfcss_' . md5( $url );
		$css = get_transient( $key );

		if ( false === $css ) {
			$res = wp_remote_get( $url, array( 'timeout' => 8, 'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36' ) );
			$css = is_wp_error( $res ) ? '' : (string) wp_remote_retrieve_body( $res );
			set_transient( $key, $css, WEEK_IN_SECONDS );
		}

		return (string) $css;
	}

	/** Font files to preload. @return array<int,string> */
	public static function preload_urls( array $v ): array {
		$mode = self::s( $v, 'preload_mode', 'icon_fonts' );
		$out  = array();

		if ( in_array( $mode, array( 'all', 'google_fonts' ), true ) ) {
			$all  = Store::values();
			$url  = (string) ( $all['typography']['google_url'] ?? '' );
			$vars = array_filter( explode( ',', self::s( $v, 'preload_variants', '' ) ) );
			$subs = array_filter( explode( ',', self::s( $v, 'preload_subsets', '' ) ) );

			if ( 0 === strpos( $url, 'https://fonts.googleapis.com/' ) ) {
				preg_match_all( '#/\*\s*([a-z\-]+)\s*\*/\s*@font-face\s*\{([^}]*)\}#', self::google_css( $url ), $m, PREG_SET_ORDER );

				foreach ( $m as $face ) {
					$weight = preg_match( '/font-weight:\s*(\d+)/', $face[2], $w ) ? $w[1] : '400';
					$italic = false !== strpos( $face[2], 'font-style: italic' ) || false !== strpos( $face[2], 'font-style:italic' );
					$var    = $weight . ( $italic ? '-italic' : '' );

					if ( ( array() === $vars || in_array( $var, $vars, true ) ) && ( array() === $subs || in_array( $face[1], $subs, true ) ) && preg_match( '#url\(([^)]+\.woff2)\)#', $face[2], $u ) ) {
						$out[] = trim( $u[1], '\'"' );
					}
				}
			}
		}

		if ( in_array( $mode, array( 'all', 'icon_fonts' ), true ) ) {
			$a  = Advanced::v();
			$fa = array_filter( explode( ',', (string) ( $a['fa_subsets'] ?? '' ) ) );

			if ( array() !== $fa && '1' !== (string) ( $a['fa_pro'] ?? '0' ) ) {
				foreach ( array( 'fab' => 'fa-brands-400', 'far' => 'fa-regular-400', 'fas' => 'fa-solid-900' ) as $k => $file ) {
					if ( in_array( $k, $fa, true ) ) {
						$out[] = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/webfonts/' . $file . '.woff2';
					}
				}
			}
		}

		return array_values( array_unique( $out ) );
	}

	/* ============================================================ dynamic CSS */

	private static function dir( string $kind ): array {
		$up = wp_upload_dir();

		return array( trailingslashit( $up['basedir'] ) . 'weelloow-' . $kind, trailingslashit( $up['baseurl'] ) . 'weelloow-' . $kind );
	}

	/** Third-party stylesheet handles that can be combined. @return array<string,array<int,string>> */
	public const THIRD = array(
		'tec'            => array( 'tribe-events-views-v2-skeleton', 'tribe-events-views-v2-full', 'tribe-common-skeleton-style', 'tribe-common-full-style' ),
		'slider_rev'     => array( 'rs-plugin-settings', 'sr7css' ),
		'convert_plus'   => array( 'convert-plus-style', 'cp-frontend-style' ),
		'contact_form_7' => array( 'contact-form-7' ),
		'bbpress'        => array( 'bbp-default' ),
	);

	/** Print the options CSS by the chosen compiling method. */
	public static function print_css(): void {
		$v      = self::v();
		$method = self::s( $v, 'css_method', 'off' );
		$css    = '';

		if ( 'db' === $method ) {
			$hash = md5( (string) wp_json_encode( Store::values() ) . WEE_CORE_VERSION );
			$c    = get_option( 'weelloow_css_cache', array() );
			$css  = is_array( $c ) && isset( $c['hash'], $c['css'] ) && $hash === $c['hash'] ? (string) $c['css'] : '';

			if ( '' === $css ) {
				$css = Output::css();
				update_option( 'weelloow_css_cache', array( 'hash' => $hash, 'css' => $css ), false );
			}
		} elseif ( 'file' !== $method ) {
			$css = Output::css();
		}

		if ( '' !== $css ) {
			echo '<style id="weelloow-options-css">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- validated on save.
		}
	}

	/** File mode: compile to uploads/weelloow-styles and enqueue (plus chosen third-party CSS). */
	public static function enqueue_css(): void {
		$v = self::v();

		if ( 'file' !== self::s( $v, 'css_method', 'off' ) || is_admin() ) {
			return;
		}

		global $wp_styles;
		$extra = '';
		$drop  = array();

		foreach ( array_filter( explode( ',', self::s( $v, 'css_combine', '' ) ) ) as $set ) {
			foreach ( isset( self::THIRD[ $set ] ) ? self::THIRD[ $set ] : array() as $handle ) {
				$src  = isset( $wp_styles->registered[ $handle ] ) ? (string) $wp_styles->registered[ $handle ]->src : '';
				$path = '' !== $src ? str_replace( content_url(), WP_CONTENT_DIR, preg_replace( '/\?.*$/', '', $src ) ) : '';

				if ( '' !== $path && is_readable( $path ) && wp_style_is( $handle, 'enqueued' ) ) {
					$base   = trailingslashit( dirname( preg_replace( '/\?.*$/', '', $src ) ) );
					$extra .= (string) preg_replace( '#url\((["\']?)(?!data:|https?:|/)([^)"\']+)\1\)#', 'url($1' . $base . '$2$1)', (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					$drop[] = $handle;
				}
			}
		}

		$css  = $extra . Output::css();
		$hash = md5( $css );
		list( $dir, $url ) = self::dir( 'styles' );
		$async = self::on( $v, 'mq_async' );
		$main  = $css;
		$mq    = '';

		if ( $async ) {
			$main = (string) preg_replace_callback(
				'#@media[^{]+\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}#',
				static function ( array $m ) use ( &$mq ): string {
					$mq .= $m[0];

					return '';
				},
				$css
			);
		}

		if ( ! is_readable( $dir . '/' . $hash . '.css' ) && wp_mkdir_p( $dir ) ) {
			file_put_contents( $dir . '/' . $hash . '.css', $main ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents( $dir . '/' . $hash . '-mq.css', $mq ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}

		if ( ! is_readable( $dir . '/' . $hash . '.css' ) ) {
			add_action(
				'wp_head',
				static function (): void {
					echo '<style id="weelloow-options-css">' . Output::css() . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- validated on save.
				},
				100
			);

			return;
		}

		foreach ( $drop as $handle ) {
			wp_dequeue_style( $handle );
		}

		wp_enqueue_style( 'weelloow-options', $url . '/' . $hash . '.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the hash is in the file name.

		if ( $async && '' !== $mq ) {
			wp_enqueue_style( 'weelloow-options-mq', $url . '/' . $hash . '-mq.css', array( 'weelloow-options' ), null, 'print' ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- hashed.
			add_filter(
				'style_loader_tag',
				static function ( $tag, $handle ) {
					return 'weelloow-options-mq' === $handle ? str_replace( "media='print'", "media='print' onload=\"this.media='all'\"", (string) $tag ) : $tag;
				},
				10,
				2
			);
		}
	}

	/** Combine the WeellooW front-end scripts into one file. */
	public static function combine_js(): void {
		global $wp_scripts;

		if ( is_admin() || ! $wp_scripts instanceof \WP_Scripts ) {
			return;
		}

		$handles = array_values( array_filter( array( 'weelloow-frontend', 'weelloow-privacy', 'weelloow-lightbox' ), 'wp_script_is' ) );

		if ( count( $handles ) < 2 || 'weelloow-frontend' !== $handles[0] ) {
			return;
		}

		$code = '';
		$sig  = '';

		foreach ( $handles as $h ) {
			$path = str_replace( content_url(), WP_CONTENT_DIR, preg_replace( '/\?.*$/', '', (string) $wp_scripts->registered[ $h ]->src ) );

			if ( ! is_readable( $path ) ) {
				return;
			}

			$sig  .= $h . filemtime( $path );
			$code .= ';' . file_get_contents( $path ) . "\n"; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}

		list( $dir, $url ) = self::dir( 'scripts' );
		$file = md5( $sig ) . '.js';

		if ( ! is_readable( $dir . '/' . $file ) && ( ! wp_mkdir_p( $dir ) || false === file_put_contents( $dir . '/' . $file, $code ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			return;
		}

		$wp_scripts->registered['weelloow-frontend']->src = $url . '/' . $file;
		$wp_scripts->registered['weelloow-frontend']->ver = null;

		foreach ( array_slice( $handles, 1 ) as $h ) {
			wp_dequeue_script( $h );
		}
	}

	/** Reset Caches: compiled CSS / JS, local font copies, query caches, cache server. */
	public static function reset(): void {
		foreach ( array( 'styles', 'scripts', 'fonts' ) as $kind ) {
			list( $dir ) = self::dir( $kind );

			// No GLOB_BRACE: it is missing on musl/Alpine PHP builds (fatal error there).
			foreach ( array_merge( glob( $dir . '/*' ) ?: array(), glob( $dir . '/*/*' ) ?: array() ) as $f ) {
				if ( is_file( $f ) ) {
					wp_delete_file( $f );
				}
			}
		}

		delete_option( 'weelloow_css_cache' );
		delete_option( 'weelloow_local_fonts' );
		if ( function_exists( 'wp_cache_flush_group' ) ) {
			wp_cache_flush_group( 'weelloow' );
		}

		$ip = trim( (string) ( self::v()['cache_ip'] ?? '' ) );

		if ( '' !== $ip && false !== filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			wp_remote_request( 'http://' . $ip . '/', array( 'method' => 'PURGE', 'timeout' => 5, 'blocking' => false, 'headers' => array( 'Host' => (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'X-Purge-Method' => 'regex' ) ) );
		}
	}

	public static function ajax_reset(): void {
		check_ajax_referer( 'weelloow_reset_cache' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		self::reset();
		wp_send_json_success();
	}

	/* ============================================================ .htaccess */

	/** @return array<int,string> */
	public static function htaccess_rules(): array {
		return array(
			'<IfModule mod_brotli.c>',
			'AddOutputFilterByType BROTLI_COMPRESS text/html text/plain text/css text/xml application/javascript application/json image/svg+xml',
			'</IfModule>',
			'<IfModule mod_deflate.c>',
			'AddOutputFilterByType DEFLATE text/html text/plain text/css text/xml application/javascript application/json image/svg+xml',
			'</IfModule>',
			'<IfModule mod_expires.c>',
			'ExpiresActive On',
			'ExpiresByType image/jpeg "access plus 1 year"',
			'ExpiresByType image/png "access plus 1 year"',
			'ExpiresByType image/webp "access plus 1 year"',
			'ExpiresByType image/avif "access plus 1 year"',
			'ExpiresByType image/svg+xml "access plus 1 year"',
			'ExpiresByType font/woff2 "access plus 1 year"',
			'ExpiresByType text/css "access plus 1 month"',
			'ExpiresByType application/javascript "access plus 1 month"',
			'</IfModule>',
		);
	}

	public static function sync_htaccess( bool $on ): void {
		if ( ! function_exists( 'insert_with_markers' ) ) {
			require_once ABSPATH . 'wp-admin/includes/misc.php';
		}

		if ( ! function_exists( 'get_home_path' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$file = get_home_path() . '.htaccess';

		if ( ( file_exists( $file ) && is_writable( $file ) ) || ( ! file_exists( $file ) && is_writable( dirname( $file ) ) && $on ) ) {
			insert_with_markers( $file, 'WeellooW Compression', $on ? self::htaccess_rules() : array() );
		}
	}

	/* ============================================================ CSS + boot */

	/** @param array<string,mixed> $v Performance values. */
	public static function css( array $v ): string {
		if ( ! self::on( $v, 'offscreen' ) ) {
			return '';
		}

		$n = max( 0, (int) ( $v['above_fold'] ?? 1 ) ) + 1;

		return 'main>*:nth-child(n+' . $n . '),.wp-block-post-content>*:nth-child(n+' . ( $n + 1 ) . '){content-visibility:auto;contain-intrinsic-size:auto 600px}';
	}

	/** @param array<string,mixed> $v Performance values. */
	public static function boot( array $v ): void {
		// Image lazy loading.
		$img = self::s( $v, 'img_lazy', 'none' );

		if ( 'none' === $img ) {
			add_filter(
				'wp_lazy_loading_enabled',
				static function ( $on, $tag ) {
					return 'img' === $tag ? false : $on;
				},
				10,
				2
			);
		} elseif ( 'avada' === $img ) {
			add_filter(
				'wp_content_img_tag',
				static function ( $tag ) {
					if ( ! is_string( $tag ) || false !== strpos( $tag, 'fetchpriority="high"' ) || false !== strpos( $tag, 'data-src=' ) ) {
						return $tag;
					}

					$lazy = (string) preg_replace( array( '/\ssrc=/', '/\ssrcset=/', '/\ssizes=/', '/\sloading="lazy"/' ), array( ' data-src=', ' data-srcset=', ' data-sizes=', '' ), $tag, 1 );
					$lazy = (string) preg_replace( '/<img\s/', '<img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="weelloow-lazy" ', $lazy, 1 );

					return str_replace( 'class="weelloow-lazy" class="', 'class="weelloow-lazy ', $lazy ) . '<noscript>' . $tag . '</noscript>';
				}
			);
		}

		// Iframe lazy loading.
		$ifr = self::s( $v, 'iframe_lazy', 'none' );

		if ( 'none' === $ifr ) {
			add_filter(
				'wp_lazy_loading_enabled',
				static function ( $on, $tag ) {
					return 'iframe' === $tag ? false : $on;
				},
				11,
				2
			);
		} elseif ( 'avada' === $ifr ) {
			add_filter(
				'the_content',
				static function ( $content ) {
					return is_string( $content ) ? (string) preg_replace( '/<iframe(?![^>]*\sdata-src=)([^>]*?)\ssrc=/i', '<iframe class="weelloow-lazy"$1 data-src=', $content ) : $content;
				},
				98
			);
		}

		// Video facades.
		if ( 'on' === self::s( $v, 'video_facade', 'off' ) ) {
			add_filter(
				'the_content',
				static function ( $content ) {
					if ( ! is_string( $content ) || is_admin() || is_feed() ) {
						return $content;
					}

					return (string) preg_replace_callback(
						'#<iframe\b[^>]*\b(?:data-)?src=(["\'])(https?://(?:www\.)?(?:youtube(?:-nocookie)?\.com/embed/([\w-]{6,})|player\.vimeo\.com/video/(\d+))[^"\']*)\1[^>]*>\s*</iframe>#i',
						static function ( array $m ): string {
							$thumb = '' !== $m[3] ? 'https://i.ytimg.com/vi/' . $m[3] . '/hqdefault.jpg' : '';
							$src   = $m[2] . ( false === strpos( $m[2], '?' ) ? '?' : '&' ) . 'autoplay=1';

							return '<div class="weelloow-facade" data-src="' . esc_url( $src ) . '">' . ( '' !== $thumb ? '<img src="' . esc_url( $thumb ) . '" alt="" loading="lazy">' : '' ) . '<button type="button" class="weelloow-facade__play" aria-label="' . esc_attr__( 'Play video', 'wee-core' ) . '"></button></div>';
						},
						$content
					);
				},
				24
			);
		}

		// Preload key fonts.
		add_action(
			'wp_head',
			static function () use ( $v ): void {
				foreach ( self::preload_urls( $v ) as $u ) {
					echo '<link rel="preload" href="' . esc_url( $u ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
				}
			},
			2
		);

		// jQuery and stylesheets in the footer.
		if ( self::on( $v, 'jquery_footer' ) ) {
			add_action(
				'wp_default_scripts',
				static function ( $scripts ): void {
					if ( ! is_admin() && $scripts instanceof \WP_Scripts ) {
						foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $h ) {
							$scripts->add_data( $h, 'group', 1 );
						}
					}
				}
			);
		}

		if ( self::on( $v, 'styles_footer' ) ) {
			add_filter(
				'style_loader_tag',
				static function ( $tag, $handle ) {
					if ( is_admin() || ! is_string( $tag ) || false !== strpos( $tag, "media='print'" ) || 'weelloow-options' === $handle ) {
						return $tag;
					}

					return str_replace( "rel='stylesheet'", "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", $tag ) . '<noscript>' . $tag . '</noscript>';
				},
				20,
				2
			);
		}

		// Object cache.
		if ( self::on( $v, 'clear_cache' ) ) {
			foreach ( array( 'save_post', 'deleted_post' ) as $hook ) {
				add_action(
					$hook,
					static function (): void {
						wp_cache_flush();
					}
				);
			}
		}

		// Revisions (-1 = WordPress default).
		$rev = isset( $v['revisions'] ) && is_numeric( $v['revisions'] ) ? (int) $v['revisions'] : -1;

		if ( $rev >= 0 ) {
			add_filter(
				'wp_revisions_to_keep',
				static function () use ( $rev ): int {
					return $rev;
				}
			);
		}

		// Images: big image threshold, upload format, image sizes.
		$big = isset( $v['big_image'] ) && is_numeric( $v['big_image'] ) ? (int) $v['big_image'] : 2560;
		add_filter(
			'big_image_size_threshold',
			static function () use ( $big ) {
				return $big > 0 ? $big : false;
			},
			20
		);

		$format = self::s( $v, 'upload_format', 'default' );

		if ( 'default' !== $format ) {
			add_filter(
				'image_editor_output_format',
				static function ( $formats ) use ( $format ) {
					$mime = 'avif' === $format && wp_image_editor_supports( array( 'mime_type' => 'image/avif' ) ) ? 'image/avif' : 'image/webp';
					$formats = is_array( $formats ) ? $formats : array();
					$formats['image/jpeg'] = $mime;
					$formats['image/png']  = $mime;

					return $formats;
				}
			);
		}

		$sizes = array_filter( explode( ',', self::s( $v, 'image_sizes', '' ) ) );
		add_action(
			'after_setup_theme',
			static function () use ( $sizes ): void {
				foreach ( self::SIZES as $w ) {
					if ( in_array( 'weelloow-' . $w, $sizes, true ) ) {
						add_image_size( 'weelloow-' . $w, $w, 0 );
					}
				}
			},
			20
		);

		// SVG uploads.
		if ( 'enabled' === self::s( $v, 'svg_upload', 'disabled' ) ) {
			System::svg_uploads();
		}

		// Dynamic CSS / JS.
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_css' ), 99 );

		if ( self::on( $v, 'js_compiler', true ) ) {
			add_action( 'wp_print_scripts', array( self::class, 'combine_js' ), 1 );
			add_action( 'wp_print_footer_scripts', array( self::class, 'combine_js' ), 1 );
		}

		add_action( 'wp_ajax_weelloow_reset_caches', array( self::class, 'ajax_reset' ) );

		if ( is_admin() ) {
			add_action(
				'admin_init',
				static function () use ( $v ): void {
					$want = self::on( $v, 'gzip' );
					$has  = (bool) get_option( 'weelloow_gzip_rules', false );

					if ( $want !== $has && current_user_can( 'manage_options' ) ) {
						self::sync_htaccess( $want );
						update_option( 'weelloow_gzip_rules', $want, false );
					}
				}
			);
		}
	}
}
