<?php
/**
 * Options section: Advanced (code snippets and a few switches).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Advanced', 'wee-core' ),
	'icon'   => 'dashicons-admin-tools',
	'order'  => 160,
	'fields' => array(
		'head_code'     => F::area( __( 'Code in the head', 'wee-core' ), 'raw', '', array( 'desc' => __( 'Printed before </head>. For analytics tags, verification meta tags and similar. Only users who can edit unfiltered HTML may save scripts here.', 'wee-core' ) ) ),
		'body_code'     => F::area( __( 'Code after the opening body tag', 'wee-core' ), 'raw', '', array( 'rows' => 4 ) ),
		'footer_code'   => F::area( __( 'Code before the closing body tag', 'wee-core' ), 'raw', '', array( 'rows' => 4 ) ),
		'disable_xmlrpc' => F::toggle( __( 'Turn off XML-RPC', 'wee-core' ), false ),
		'disable_feeds' => F::toggle( __( 'Turn off RSS feeds', 'wee-core' ), false ),
		'hide_admin_bar' => F::toggle( __( 'Hide the toolbar for non-administrators', 'wee-core' ), false ),
	),
	'hooks'  => static function ( array $v ): void {
		$print = static function ( string $hook, string $code, int $priority = 10 ): void {
			if ( '' !== trim( $code ) ) {
				add_action(
					$hook,
					static function () use ( $code ): void {
						echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- code the site owner chose to add.
					},
					$priority
				);
			}
		};

		$print( 'wp_head', $v['head_code'], 99 );
		$print( 'wp_body_open', $v['body_code'] );
		$print( 'wp_footer', $v['footer_code'], 99 );

		if ( '1' === $v['disable_xmlrpc'] ) {
			add_filter( 'xmlrpc_enabled', '__return_false' );
		}

		if ( '1' === $v['disable_feeds'] ) {
			foreach ( array( 'do_feed', 'do_feed_rdf', 'do_feed_rss', 'do_feed_rss2', 'do_feed_atom' ) as $feed ) {
				add_action(
					$feed,
					static function (): void {
						wp_die( esc_html__( 'No feed is available. Please visit the home page.', 'wee-core' ), '', array( 'response' => 410 ) );
					},
					1
				);
			}
		}

		if ( '1' === $v['hide_admin_bar'] ) {
			add_filter(
				'show_admin_bar',
				static function ( $show ) {
					return current_user_can( 'manage_options' ) ? $show : false;
				}
			);
		}
	},
);
