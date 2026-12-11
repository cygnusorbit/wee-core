<?php
/**
 * Options section: Performance (turn off what the site does not use).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Performance', 'wee-core' ),
	'icon'   => 'dashicons-performance',
	'order'  => 175,
	'fields' => array(
		'emojis'       => F::toggle( __( 'Remove the emoji script and styles', 'wee-core' ), false ),
		'embeds'       => F::toggle( __( 'Remove the oEmbed script', 'wee-core' ), false ),
		'migrate'      => F::toggle( __( 'Remove jQuery Migrate', 'wee-core' ), false ),
		'dashicons'    => F::toggle( __( 'Do not load Dashicons for visitors', 'wee-core' ), false ),
		'heartbeat'    => F::toggle( __( 'Turn off the Heartbeat script on the site', 'wee-core' ), false ),
		'versions'     => F::toggle( __( 'Remove version numbers from script and style URLs', 'wee-core' ), false ),
		'generator'    => F::toggle( __( 'Remove the WordPress version from the page source', 'wee-core' ), false ),
		'revisions'    => F::number( __( 'Revisions to keep per post', 'wee-core' ), 0, array( 'min' => 0, 'max' => 100, 'step' => 1, 'desc' => __( '0 keeps the WordPress default (all of them).', 'wee-core' ) ) ),
		'preconnect'   => F::text( __( 'Connect early to these domains', 'wee-core' ), '', array( 'desc' => __( 'Comma separated, for example fonts.gstatic.com, cdn.example.com.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( 'disabled' === $v['emojis'] ) {
			remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
			remove_action( 'wp_print_styles', 'print_emoji_styles' );
			remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
			remove_action( 'admin_print_styles', 'print_emoji_styles' );
			remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
			remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
			remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
			add_filter( 'emoji_svg_url', '__return_false' );
		}

		if ( '1' === $v['embeds'] ) {
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
			remove_action( 'wp_head', 'wp_oembed_add_host_js' );
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_dequeue_script( 'wp-embed' );
				},
				100
			);
		}

		if ( 'disabled' === $v['migrate'] ) {
			add_action(
				'wp_default_scripts',
				static function ( $scripts ): void {
					if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
						$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
					}
				}
			);
		}

		if ( '1' === $v['dashicons'] ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					if ( ! is_user_logged_in() ) {
						wp_dequeue_style( 'dashicons' );
					}
				},
				100
			);
		}

		if ( '1' === $v['heartbeat'] ) {
			add_action(
				'wp_enqueue_scripts',
				static function (): void {
					wp_deregister_script( 'heartbeat' );
				},
				100
			);
		}

		if ( '1' === $v['versions'] ) {
			$strip = static function ( $src ) {
				return is_string( $src ) && false !== strpos( $src, 'ver=' ) && ! is_admin() ? remove_query_arg( 'ver', $src ) : $src;
			};

			add_filter( 'script_loader_src', $strip, 15 );
			add_filter( 'style_loader_src', $strip, 15 );
		}

		if ( '1' === $v['generator'] ) {
			remove_action( 'wp_head', 'wp_generator' );
			add_filter( 'the_generator', '__return_empty_string' );
		}


		$hosts = array();

		foreach ( explode( ',', $v['preconnect'] ) as $host ) {
			$host = strtolower( trim( $host ) );

			if ( 1 === preg_match( '/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?\.[a-z]{2,}$/', $host ) ) {
				$hosts[] = $host;
			}
		}

		if ( array() !== $hosts ) {
			add_action(
				'wp_head',
				static function () use ( $hosts ): void {
					foreach ( $hosts as $host ) {
						echo '<link rel="preconnect" href="https://' . esc_attr( $host ) . '" crossorigin>' . "\n";
					}
				},
				1
			);
		}
	},
);
