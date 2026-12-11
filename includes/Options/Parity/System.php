<?php
/**
 * Avada parity, phase D: runtime helpers for code snippets, page meta, sign-in pages and media.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

defined( 'ABSPATH' ) || exit;

final class System {

	/** @var string[] Places a code snippet can go. */
	public const WHERE = array( 'head', 'body', 'footer' );

	/**
	 * Print owner-written code where it was asked for. Code that needs consent waits inside a template.
	 *
	 * @param string $code  The snippet.
	 * @param string $where head, body or footer.
	 * @param string $cat   Consent category, or empty to run always.
	 */
	public static function snippet( string $code, string $where, string $cat ): void {
		if ( '' === trim( $code ) ) {
			return;
		}

		$where = in_array( $where, self::WHERE, true ) ? $where : 'footer';

		if ( '' !== $cat && in_array( $cat, Consent::CATS, true ) ) {
			add_action(
				'wp_footer',
				static function () use ( $code, $cat ): void {
					echo '<template class="weelloow-consent-code" data-cat="' . esc_attr( $cat ) . '">' . str_ireplace( '</template', '<\/template', $code ) . '</template>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the site owner's own code.
				},
				99
			);

			return;
		}

		$action = array(
			'head'   => 'wp_head',
			'body'   => 'wp_body_open',
			'footer' => 'wp_footer',
		);

		add_action(
			$action[ $where ],
			static function () use ( $code ): void {
				echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the site owner's own code.
			},
			99
		);
	}

	/** True when a well-known SEO plugin already prints page meta. */
	public static function seo_plugin_active(): bool {
		return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
	}

	/** @return array<string,string> Open Graph and Twitter tags for the page being viewed. */
	public static function og_tags(): array {
		$tags = array(
			'og:site_name'   => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'twitter:card'   => 'summary',
		);

		if ( is_singular() ) {
			$post = get_queried_object();

			if ( $post instanceof \WP_Post ) {
				$desc = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 35, '…' );

				$tags['og:type']        = 'article';
				$tags['og:title']       = wp_strip_all_tags( get_the_title( $post ) );
				$tags['og:url']         = (string) get_permalink( $post );
				$tags['og:description'] = wp_strip_all_tags( $desc );
				$img                    = get_the_post_thumbnail_url( $post, 'large' );

				if ( $img ) {
					$tags['og:image']     = $img;
					$tags['twitter:card'] = 'summary_large_image';
				}
			}
		} else {
			$tags['og:type']        = 'website';
			$tags['og:title']       = wp_strip_all_tags( wp_get_document_title() );
			$tags['og:url']         = home_url( add_query_arg( array() ) );
			$tags['og:description'] = wp_strip_all_tags( get_bloginfo( 'description' ) );
		}

		return array_filter( $tags, 'strlen' );
	}

	public static function og_meta(): void {
		if ( self::seo_plugin_active() ) {
			return;
		}

		add_action(
			'wp_head',
			static function (): void {
				foreach ( self::og_tags() as $name => $content ) {
					$attr = 0 === strpos( $name, 'og:' ) ? 'property' : 'name';

					echo '<meta ' . $attr . '="' . esc_attr( $name ) . '" content="' . esc_attr( $content ) . '">' . "\n";
				}
			},
			5
		);
	}

	/** @return array<string,mixed> Article data for a single post. */
	public static function article_data( \WP_Post $post ): array {
		$data = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Article',
			'headline'      => wp_strip_all_tags( get_the_title( $post ) ),
			'datePublished' => get_post_time( 'c', true, $post ),
			'dateModified'  => get_post_modified_time( 'c', true, $post ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
			),
			'mainEntityOfPage' => (string) get_permalink( $post ),
		);
		$img  = get_the_post_thumbnail_url( $post, 'large' );

		if ( $img ) {
			$data['image'] = $img;
		}

		return $data;
	}

	public static function rich_snippets(): void {
		if ( self::seo_plugin_active() ) {
			return;
		}

		add_action(
			'wp_head',
			static function (): void {
				$post = is_singular( 'post' ) ? get_queried_object() : null;

				if ( $post instanceof \WP_Post ) {
					echo '<script type="application/ld+json">' . wp_json_encode( self::article_data( $post ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
				}
			},
			6
		);
	}

	/** True for the sign-in screens a custom page can replace. */
	public static function is_replaceable_login( string $action ): bool {
		return in_array( $action, array( '', 'login', 'register', 'lostpassword' ), true );
	}

	/**
	 * Send visitors to your own sign-in, sign-up and lost password pages.
	 *
	 * @param array<string,string> $pages  login, register and lost page addresses.
	 * @param string               $bypass Query name that keeps the standard screens reachable.
	 */
	public static function login_pages( array $pages, string $bypass ): void {
		$pages  = array_filter( array_map( 'esc_url_raw', $pages ) );
		$bypass = sanitize_key( $bypass );

		if ( isset( $pages['login'] ) ) {
			add_filter(
				'login_url',
				static function ( $url, $redirect ) use ( $pages ) {
					return $redirect ? add_query_arg( 'redirect_to', rawurlencode( $redirect ), $pages['login'] ) : $pages['login'];
				},
				10,
				2
			);
		}

		if ( isset( $pages['register'] ) ) {
			add_filter(
				'register_url',
				static function () use ( $pages ) {
					return $pages['register'];
				}
			);
		}

		if ( isset( $pages['lost'] ) ) {
			add_filter(
				'lostpassword_url',
				static function () use ( $pages ) {
					return $pages['lost'];
				}
			);
		}

		add_action(
			'login_init',
			static function () use ( $pages, $bypass ): void {
				$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
				$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

				if ( 'GET' !== $method || ! self::is_replaceable_login( $action ) || ( '' !== $bypass && isset( $_GET[ $bypass ] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
					return;
				}

				$key = array(
					''             => 'login',
					'login'        => 'login',
					'register'     => 'register',
					'lostpassword' => 'lost',
				);

				if ( isset( $pages[ $key[ $action ] ] ) ) {
					wp_safe_redirect( $pages[ $key[ $action ] ] );

					if ( ! defined( 'WEE_CORE_TESTING' ) ) {
						exit;
					}
				}
			}
		);
	}

	/** Allow SVG uploads for administrators, and refuse files that carry scripts. */
	public static function svg_uploads(): void {
		add_filter(
			'upload_mimes',
			static function ( $mimes ) {
				if ( current_user_can( 'manage_options' ) ) {
					$mimes['svg'] = 'image/svg+xml';
				}

				return $mimes;
			}
		);

		add_filter(
			'wp_check_filetype_and_ext',
			static function ( $data, $file, $filename ) {
				if ( current_user_can( 'manage_options' ) && 'svg' === strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) ) ) {
					$data['ext']  = 'svg';
					$data['type'] = 'image/svg+xml';
				}

				return $data;
			},
			10,
			3
		);

		add_filter(
			'wp_handle_upload_prefilter',
			static function ( $file ) {
				if ( is_array( $file ) && isset( $file['name'], $file['tmp_name'] ) && 'svg' === strtolower( pathinfo( (string) $file['name'], PATHINFO_EXTENSION ) ) ) {
					$body = (string) file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

					if ( ! self::svg_is_safe( $body ) ) {
						$file['error'] = __( 'This SVG contains scripts or external references and was not uploaded.', 'wee-core' );
					}
				}

				return $file;
			}
		);
	}

	public static function svg_is_safe( string $svg ): bool {
		if ( '' === trim( $svg ) || false === stripos( $svg, '<svg' ) ) {
			return false;
		}

		return 0 === preg_match( '#<\s*(script|foreignobject|iframe|object|embed)\b|\son[a-z]+\s*=|javascript\s*:|<!ENTITY|xlink:href\s*=\s*["\']\s*(?!\#)#i', $svg );
	}

	/** Resized copies in WebP, a quality for them and a list of sizes not to make. */
	public static function media( bool $webp, int $quality, string $drop ): void {
		if ( $webp ) {
			add_filter(
				'image_editor_output_format',
				static function ( $formats ) {
					$formats = is_array( $formats ) ? $formats : array();
					$formats['image/jpeg'] = 'image/webp';
					$formats['image/png']  = 'image/webp';

					return $formats;
				}
			);
		}

		if ( $quality >= 30 && $quality <= 100 ) {
			add_filter(
				'wp_editor_set_quality',
				static function ( $q, $mime ) use ( $quality ) {
					return 'image/webp' === $mime ? $quality : $q;
				},
				10,
				2
			);
		}

		$names = array_filter( array_map( 'sanitize_key', explode( ',', $drop ) ) );

		if ( array() !== $names ) {
			add_filter(
				'intermediate_image_sizes_advanced',
				static function ( $sizes ) use ( $names ) {
					foreach ( $names as $n ) {
						unset( $sizes[ $n ] );
					}

					return $sizes;
				}
			);
		}
	}

	/** font-display for the theme's web fonts. */
	public static function font_display( string $display ): void {
		if ( ! in_array( $display, array( 'swap', 'fallback', 'optional', 'block' ), true ) ) {
			return;
		}

		add_filter(
			'wp_theme_json_data_theme',
			static function ( $theme_json ) use ( $display ) {
				if ( ! is_object( $theme_json ) || ! method_exists( $theme_json, 'get_data' ) || ! method_exists( $theme_json, 'update_with' ) ) {
					return $theme_json;
				}

				$data = $theme_json->get_data();

				foreach ( array( 'theme', 'custom' ) as $origin ) {
					if ( empty( $data['settings']['typography']['fontFamilies'][ $origin ] ) ) {
						continue;
					}

					foreach ( $data['settings']['typography']['fontFamilies'][ $origin ] as $i => $family ) {
						foreach ( isset( $family['fontFace'] ) ? $family['fontFace'] : array() as $j => $face ) {
							$data['settings']['typography']['fontFamilies'][ $origin ][ $i ]['fontFace'][ $j ]['fontDisplay'] = $display;
						}
					}
				}

				return $theme_json->update_with( $data );
			}
		);
	}
}
