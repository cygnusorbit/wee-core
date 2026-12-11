<?php
/**
 * Options section extension: privacy.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'banner' => __( 'Cookie Banner', 'wee-core' ),
		'styling' => __( 'Banner Styling', 'wee-core' ),
		'categories' => __( 'Consent Categories', 'wee-core' ),
		'data' => __( 'Data and Cookies', 'wee-core' ),
	),
	'assign' => array(
		'enabled' => 'banner',
		'message' => 'banner',
		'accept' => 'banner',
		'show_decline' => 'banner',
		'decline' => 'banner',
		'policy_url' => 'banner',
		'policy_label' => 'banner',
		'position' => 'banner',
		'days' => 'banner',
		'bg' => 'styling',
		'text' => 'styling',
		'btn_bg' => 'styling',
		'btn_text' => 'styling',
		'no_gravatar' => 'data',
		'anonymize_ip' => 'data',
	),
	'fields' => array(
		'prefs_label' => F::text( __( 'Preferences button text', 'wee-core' ), 'Preferences', array( 'group' => 'banner' ) ),
		'reopen' => F::tj( __( 'Show a small "Cookie settings" button after a choice was made', 'wee-core' ), 'banner', 'reopen', false ),
		'reopen_label' => F::text( __( 'Cookie settings button text', 'wee-core' ), 'Cookie settings', array( 'group' => 'banner' ) ),
		'delay' => F::nj( __( 'Show the banner after (ms)', 'wee-core' ), 'banner', 'delay', 0, array( 'min' => 0, 'max' => 20000 ) ),
		'scroll_accept' => F::tj( __( 'Treat scrolling as acceptance', 'wee-core' ), 'banner', 'scrollAccept', false, array( 'desc' => __( 'Not recommended in regions where consent has to be an explicit action.', 'wee-core' ) ) ),
		'floating' => F::t( __( 'Floating card instead of a full-width bar', 'wee-core' ), 'styling', false, '.weelloow-cookie', 'left:20px;right:auto;bottom:20px;max-width:420px;border-radius:12px;flex-direction:column;align-items:flex-start' ),
		'radius' => F::d( __( 'Corner radius', 'wee-core' ), 'styling', '.weelloow-cookie', 'border-radius' ),
		'font_size' => F::d( __( 'Font size', 'wee-core' ), 'styling', '.weelloow-cookie', 'font-size' ),
		'pad' => F::d( __( 'Padding', 'wee-core' ), 'styling', '.weelloow-cookie', 'padding' ),
		'no_shadow' => F::t( __( 'No shadow', 'wee-core' ), 'styling', false, '.weelloow-cookie', 'box-shadow:none' ),
		'link_color' => F::c( __( 'Link colour', 'wee-core' ), 'styling', '.weelloow-cookie a', 'color' ),
		'decline_text' => F::c( __( 'Decline button colour', 'wee-core' ), 'styling', '.weelloow-cookie__decline', 'color' ),
		'btn_radius' => F::d( __( 'Button corner radius', 'wee-core' ), 'styling', '.weelloow-cookie button', 'border-radius' ),
		'btn_font' => F::d( __( 'Button font size', 'wee-core' ), 'styling', '.weelloow-cookie button', 'font-size' ),
		'cat_an_code' => F::area( __( 'Analytics code', 'wee-core' ), 'raw', '', array( 'desc' => __( 'Scripts that should run only with analytics consent (for example a Google Analytics snippet).', 'wee-core' ), 'rows' => 6, 'group' => 'categories' ) ),
		'cat_mk_code' => F::area( __( 'Marketing code', 'wee-core' ), 'raw', '', array( 'desc' => __( 'Scripts that should run only with marketing consent (for example an ads pixel).', 'wee-core' ), 'rows' => 6, 'group' => 'categories' ) ),
		'no_comment_cookies' => F::t( __( 'Do not set the commenter cookies', 'wee-core' ), 'data', false, '', '', '', array( 'desc' => __( 'Visitors have to type their name and email again for each comment.', 'wee-core' ) ) ),
		'no_comment_ip' => F::t( __( 'Do not store commenter IP addresses at all', 'wee-core' ), 'data', false ),
		'hide_users_rest' => F::t( __( 'Hide the user list from the public REST API', 'wee-core' ), 'data', false ),
		'block_author_scan' => F::t( __( 'Stop author ID scanning (?author=1)', 'wee-core' ), 'data', false ),
		'privacy_link' => F::t( __( 'Show a privacy policy link under the footer', 'wee-core' ), 'data', false, '', '', '', array( 'desc' => __( 'Uses the page chosen under Settings > Privacy.', 'wee-core' ) ) ),
		'privacy_link_label' => F::text( __( 'Privacy link text', 'wee-core' ), 'Privacy policy', array( 'group' => 'data' ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' === $v['no_comment_cookies'] ) {
			remove_action( 'set_comment_cookies', 'wp_set_comment_cookies', 10 );
		}

		if ( '1' === $v['no_comment_ip'] ) {
			add_filter( 'pre_comment_user_ip', '__return_empty_string', 20 );
		}

		if ( '1' === $v['hide_users_rest'] ) {
			add_filter(
				'rest_endpoints',
				static function ( $endpoints ) {
					if ( is_array( $endpoints ) && ! is_user_logged_in() ) {
						unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
					}

					return $endpoints;
				}
			);
		}

		if ( '1' === $v['block_author_scan'] ) {
			add_action(
				'template_redirect',
				static function (): void {
					if ( ! is_user_logged_in() && isset( $_GET['author'] ) && is_numeric( wp_unslash( $_GET['author'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
						wp_safe_redirect( home_url( '/' ), 301 );

						if ( ! defined( 'WEE_CORE_TESTING' ) ) {
							exit;
						}
					}
				},
				1
			);
		}

		if ( '1' === $v['privacy_link'] && '' !== (string) get_privacy_policy_url() ) {
			\WeeCore\Options\Features::inject(
				'footer',
				'after',
				static function () use ( $v ): string {
					return '<p class="weelloow-privacy-link"><a href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html( $v['privacy_link_label'] ) . '</a></p>';
				},
				20
			);
		}

		// Settings panel and consent-gated code: Parity\Privacy (patch 283).
	},
	'js'     => static function ( array $v ): array {
		return array(
			'cats'        => false,
			'prefsLabel'  => $v['prefs_label'],
			'reopenLabel' => $v['reopen_label'],
		);
	},
);
