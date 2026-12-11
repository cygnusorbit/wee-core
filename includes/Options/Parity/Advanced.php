<?php
/**
 * Avada parity (patch 286): Advanced - theme features, code snippets with consent categories,
 * and which content types / builder features are on.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Advanced {

	/** @return array<string,mixed> */
	public static function v(): array {
		$all = Store::values();

		return isset( $all['advanced'] ) ? $all['advanced'] : array();
	}

	/** One Advanced switch. */
	public static function flag( string $key, bool $def = true ): bool {
		$v = self::v();

		return isset( $v[ $key ] ) ? '1' === (string) $v[ $key ] : $def;
	}

	/** @return array<string,string> */
	public static function snippet_cats(): array {
		return array(
			'no_group'   => __( 'Do Not Add To A Group', 'wee-core' ),
			'necessary'  => __( 'Necessary Cookies', 'wee-core' ),
			'embeds'     => __( 'Functional Cookies (Third Party Embeds)', 'wee-core' ),
			'statistics' => __( 'Statistics Cookies (Analytics)', 'wee-core' ),
			'tracking'   => __( 'Marketing Cookies (Advertising & Targeting)', 'wee-core' ),
		);
	}

	/**
	 * Code snippets, each with its consent key.
	 *
	 * @return array<int,array<string,string>>
	 */
	public static function snippets( ?array $v = null ): array {
		$v    = null === $v ? self::v() : $v;
		$rows = json_decode( (string) ( $v['snippets'] ?? '' ), true );
		$out  = array();

		foreach ( is_array( $rows ) ? $rows : array() as $i => $r ) {
			if ( ! is_array( $r ) ) {
				continue;
			}

			$label = trim( (string) ( $r['label'] ?? '' ) );
			$cat   = (string) ( $r['category'] ?? '' );
			$out[] = array(
				'key'         => 'snip_' . substr( md5( ( '' !== $label ? $label : 'snippet-' . $i ) . '|' . $cat ), 0, 8 ),
				'label'       => '' !== $label ? $label : sprintf( /* translators: %d: number */ __( 'Code snippet %d', 'wee-core' ), $i + 1 ),
				'code'        => (string) ( $r['code'] ?? '' ),
				'category'    => '' !== $cat ? $cat : 'no_group',
				'placement'   => in_array( (string) ( $r['placement'] ?? '' ), array( 'head', 'body_open', 'body_close' ), true ) ? (string) $r['placement'] : 'body_close',
				'lifespan'    => (string) ( $r['lifespan'] ?? '' ),
				'description' => (string) ( $r['snippet_description'] ?? '' ),
				'block'       => 'soft_block' === (string) ( $r['block_type'] ?? '' ) ? 'soft_block' : 'hard_block',
				'prechecked'  => '1' === (string) ( $r['prechecked'] ?? '' ) ? '1' : '0',
			);
		}

		return $out;
	}

	/** True when this snippet waits for consent. @param array<string,string> $s Snippet. */
	public static function gated( array $s ): bool {
		$all = Store::values();
		$p   = isset( $all['privacy'] ) ? $all['privacy'] : array();

		return in_array( $s['category'], array( 'embeds', 'statistics', 'tracking' ), true ) && 'hard_block' === $s['block'] && '1' === (string) ( $p['embed_gate'] ?? '' );
	}

	/** Output the snippets. */
	private static function run_snippets( array $v ): void {
		$where = array(
			'head'       => 'wp_head',
			'body_open'  => 'wp_body_open',
			'body_close' => 'wp_footer',
		);

		foreach ( self::snippets( $v ) as $s ) {
			if ( '' === trim( $s['code'] ) ) {
				continue;
			}

			if ( self::gated( $s ) ) {
				add_action(
					'wp_footer',
					static function () use ( $s ): void {
						echo '<template class="weelloow-consent-code" data-cat="' . esc_attr( $s['key'] ) . '">' . str_ireplace( '</template', '<\/template', $s['code'] ) . '</template>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the site owner's own code.
					},
					6
				);

				continue;
			}

			add_action(
				$where[ $s['placement'] ],
				static function () use ( $s ): void {
					echo $s['code'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the site owner's own code.
				},
				99
			);
		}
	}

	/** Structured data with the chosen parts. */
	private static function rich( array $v ): void {
		if ( System::seo_plugin_active() ) {
			return;
		}

		add_action(
			'wp_head',
			static function () use ( $v ): void {
				$post = is_singular() ? get_queried_object() : null;
				$on   = static function ( string $k ) use ( $v ): bool {
					return '1' === (string) ( $v[ $k ] ?? '1' );
				};

				if ( $post instanceof \WP_Post && 'weelloow_faq' !== $post->post_type ) {
					$data = System::article_data( $post );

					if ( ! $on( 'rich_title' ) ) {
						unset( $data['headline'] );
					}

					if ( ! $on( 'rich_author' ) ) {
						unset( $data['author'] );
					}

					if ( ! $on( 'rich_date' ) ) {
						unset( $data['dateModified'] );
					}

					echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
				}

				if ( $on( 'rich_faq' ) && ( is_singular( 'weelloow_faq' ) || is_post_type_archive( 'weelloow_faq' ) ) ) {
					$items = is_singular() ? array( get_queried_object() ) : (array) $GLOBALS['wp_query']->posts;
					$main  = array();

					foreach ( $items as $faq ) {
						if ( $faq instanceof \WP_Post ) {
							$main[] = array(
								'@type'          => 'Question',
								'name'           => wp_strip_all_tags( get_the_title( $faq ) ),
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => wp_strip_all_tags( (string) apply_filters( 'the_content', $faq->post_content ) ),
								),
							);
						}
					}

					if ( array() !== $main ) {
						echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $main ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
					}
				}
			},
			6
		);
	}

	/** @param array<string,mixed> $v Advanced values. */
	public static function css( array $v ): string {
		$css = '';

		if ( '1' === (string) ( $v['dropdown_styles'] ?? '1' ) ) {
			$css .= '.wp-site-blocks select:not([multiple]){-webkit-appearance:none;-moz-appearance:none;appearance:none;padding-right:2.2em;background-image:url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27%3E%3Cpath fill=%27%23777%27 d=%27M7 10l5 5 5-5z%27/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .5em center;background-size:1.2em}';
		}

		if ( '1' !== (string) ( $v['mobile_hovers'] ?? '1' ) ) {
			$css .= '@media(hover:none){.weelloow-ro__layer,.wp-block-post-featured-image img,.weelloow-rel__over,.wp-block-post-content img{-webkit-transition:none!important;transition:none!important;-webkit-transform:none!important;transform:none!important;-webkit-animation:none!important;animation:none!important}}';
		}

		if ( '1' !== (string) ( $v['css_outlines'] ?? '0' ) ) {
			$css .= ':focus:not(:focus-visible){outline:none}';
		}

		return $css;
	}

	/** @param array<string,mixed> $v Advanced values. */
	public static function boot( array $v ): void {
		$on = static function ( string $k, bool $def ) use ( $v ): bool {
			return isset( $v[ $k ] ) ? '1' === (string) $v[ $k ] : $def;
		};

		if ( ! $on( 'lang_updates', true ) ) {
			add_filter( 'auto_update_translation', '__return_false' );
			add_filter( 'async_update_translation', '__return_false' );
		}

		foreach ( array( 'code_encoding' => true, 'mega_legacy' => false, 'studio_on' => true, 'rev_styles' => true, 'pt_offcanvas' => true ) as $k => $def ) {
			$val = $on( $k, $def );
			add_filter(
				'weelloow_feature_' . $k,
				static function () use ( $val ): bool {
					return $val;
				}
			);
		}

		if ( $on( 'widget_areas', false ) ) {
			add_action(
				'widgets_init',
				static function (): void {
					foreach ( array( 1, 2 ) as $n ) {
						register_sidebar(
							array(
								/* translators: %d: number */
								'name'          => sprintf( __( 'Widget Area %d', 'wee-core' ), $n ),
								'id'            => 'weelloow-widgets-' . $n,
								'before_widget' => '<section id="%1$s" class="widget %2$s">',
								'after_widget'  => '</section>',
								'before_title'  => '<h2 class="widget-title">',
								'after_title'   => '</h2>',
							)
						);
					}
				}
			);
			add_filter( 'use_widgets_block_editor', '__return_false' );
		}

		$params = array();

		if ( $on( 'yt_api', true ) ) {
			$params['youtube'] = 'enablejsapi=1';
		}

		if ( $on( 'vimeo_api', true ) ) {
			$params['vimeo'] = 'api=1';
		}

		if ( array() !== $params ) {
			add_filter(
				'embed_oembed_html',
				static function ( $html ) use ( $params ) {
					if ( ! is_string( $html ) ) {
						return $html;
					}

					return (string) preg_replace_callback(
						'#src="(https?://(?:www\.)?(youtube(?:-nocookie)?\.com|player\.vimeo\.com)/[^"]+)"#',
						static function ( array $m ) use ( $params ): string {
							$p = false !== strpos( $m[2], 'vimeo' ) ? ( $params['vimeo'] ?? '' ) : ( $params['youtube'] ?? '' );

							return '' === $p || false !== strpos( $m[1], $p ) ? $m[0] : 'src="' . $m[1] . ( false === strpos( $m[1], '?' ) ? '?' : '&amp;' ) . $p . '"';
						},
						$html
					);
				}
			);
		}

		$fa = array_values( array_intersect( array( 'fab', 'far', 'fas', 'fal' ), explode( ',', (string) ( $v['fa_subsets'] ?? '' ) ) ) );

		if ( array() !== $fa ) {
			add_action(
				'wp_enqueue_scripts',
				static function () use ( $fa, $on ): void {
					if ( $on( 'fa_pro', false ) ) {
						wp_enqueue_style( 'weelloow-fa-pro', 'https://pro.fontawesome.com/releases/v5.15.4/css/all.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versioned URL.

						if ( $on( 'fa_v4', false ) ) {
							wp_enqueue_style( 'weelloow-fa-v4', 'https://pro.fontawesome.com/releases/v5.15.4/css/v4-shims.css', array( 'weelloow-fa-pro' ), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versioned URL.
						}
					} else {
						$base = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/';
						wp_enqueue_style( 'weelloow-fa', $base . 'fontawesome.min.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versioned URL.

						foreach ( array( 'fab' => 'brands', 'far' => 'regular', 'fas' => 'solid' ) as $k => $file ) {
							if ( in_array( $k, $fa, true ) ) {
								wp_enqueue_style( 'weelloow-fa-' . $file, $base . $file . '.min.css', array( 'weelloow-fa' ), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versioned URL.
							}
						}

						if ( $on( 'fa_v4', false ) ) {
							wp_enqueue_style( 'weelloow-fa-v4', $base . 'v4-shims.min.css', array( 'weelloow-fa' ), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versioned URL.
						}
					}
				}
			);
		}

		$sep = trim( (string) ( $v['meta_sep'] ?? '' ) );

		if ( '' !== $sep ) {
			add_filter(
				'document_title_separator',
				static function () use ( $sep ): string {
					return esc_html( $sep );
				}
			);
		}

		if ( $on( 'rich_on', false ) ) {
			self::rich( $v );
		}

		if ( ! $on( 'editor_styles', true ) ) {
			add_action(
				'after_setup_theme',
				static function (): void {
					remove_editor_styles();
				},
				99
			);
		}

		$blocks = (string) ( $v['block_styles'] ?? 'on' );

		if ( 'auto' === $blocks ) {
			add_filter( 'should_load_separate_core_block_assets', '__return_true' );
		} elseif ( 'off' === $blocks ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_dequeue_style( 'wp-block-library' );
					wp_dequeue_style( 'wp-block-library-theme' );
				},
				100
			);
		}

		self::run_snippets( $v );
	}
}
