<?php
/**
 * Options section extension: advanced.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'features' => __( 'Features', 'wee-core' ),
		'code' => __( 'Code Fields', 'wee-core' ),
		'posttypes' => __( 'Post Types', 'wee-core' ),
	),
	'assign' => array(
		'disable_xmlrpc' => 'features',
		'disable_feeds' => 'features',
		'hide_admin_bar' => 'features',
		'head_code' => 'code',
		'body_code' => 'code',
		'footer_code' => 'code',
	),
	'fields' => array(
		'no_comments_site' => F::t( __( 'Close comments and pingbacks on the whole site', 'wee-core' ), 'features', false ),
		'no_attachment_pages' => F::t( __( 'Redirect media attachment pages to the file', 'wee-core' ), 'features', false ),
		'no_search' => F::t( __( 'Turn off the site search', 'wee-core' ), 'features', false ),
		'no_app_passwords' => F::t( __( 'Turn off application passwords', 'wee-core' ), 'features', false ),
		'no_file_edit' => F::t( __( 'Remove the theme and plugin file editors', 'wee-core' ), 'features', false ),
		'generic_login_errors' => F::t( __( 'Show the same message for every login mistake', 'wee-core' ), 'features', false ),
		'no_update_emails' => F::t( __( 'Stop automatic update emails', 'wee-core' ), 'features', false ),
		'admin_footer_clear' => F::t( __( 'Remove the admin footer text', 'wee-core' ), 'features', false ),
		'login_code' => F::area( __( 'Login page code (HTML or CSS in a style tag)', 'wee-core' ), 'raw', '', array( 'rows' => 5, 'group' => 'code' ) ),
		'admin_css' => F::area( __( 'Admin area CSS', 'wee-core' ), 'css', '', array( 'rows' => 5, 'group' => 'code' ) ),
		'pt_faq' => F::t( __( 'FAQ items', 'wee-core' ), 'posttypes', false, '', '', '', array( 'desc' => __( 'Adds an FAQ content type with its own archive.', 'wee-core' ) ) ),
		'pt_testimonials' => F::t( __( 'Testimonials', 'wee-core' ), 'posttypes', false ),
		'pt_team' => F::t( __( 'Team members', 'wee-core' ), 'posttypes', false ),
		'pt_services' => F::t( __( 'Services', 'wee-core' ), 'posttypes', false ),
		'pt_archives' => F::t( __( 'Give these content types a public archive page', 'wee-core' ), 'posttypes', true ),
		'pt_editor' => F::t( __( 'Use the block editor for them', 'wee-core' ), 'posttypes', true ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( '1' === $v['no_comments_site'] ) {
			add_filter( 'comments_open', '__return_false', 99 );
			add_filter( 'pings_open', '__return_false', 99 );
		}

		if ( '1' === $v['no_attachment_pages'] ) {
			add_action(
				'template_redirect',
				static function (): void {
					if ( is_attachment() ) {
						$url = wp_get_attachment_url( get_queried_object_id() );

						if ( $url ) {
							wp_safe_redirect( $url, 301 );

							if ( ! defined( 'WEE_CORE_TESTING' ) ) {
								exit;
							}
						}
					}
				}
			);
		}

		if ( '1' === $v['no_search'] ) {
			add_action(
				'template_redirect',
				static function (): void {
					if ( is_search() && ! is_admin() ) {
						wp_safe_redirect( home_url( '/' ), 302 );

						if ( ! defined( 'WEE_CORE_TESTING' ) ) {
							exit;
						}
					}
				},
				1
			);
		}

		if ( '1' === $v['no_app_passwords'] ) {
			add_filter( 'wp_is_application_passwords_available', '__return_false' );
		}

		if ( '1' === $v['no_file_edit'] ) {
			add_filter(
				'map_meta_cap',
				static function ( $caps, $cap ) {
					return in_array( $cap, array( 'edit_themes', 'edit_plugins', 'edit_files' ), true ) ? array( 'do_not_allow' ) : $caps;
				},
				10,
				2
			);
		}

		if ( '1' === $v['generic_login_errors'] ) {
			add_filter(
				'login_errors',
				static function () {
					return esc_html__( 'The details you entered are not right. Please try again.', 'wee-core' );
				}
			);
		}

		if ( '1' === $v['no_update_emails'] ) {
			add_filter( 'auto_core_update_send_email', '__return_false' );
			add_filter( 'auto_plugin_update_send_email', '__return_false' );
			add_filter( 'auto_theme_update_send_email', '__return_false' );
		}

		if ( '1' === $v['admin_footer_clear'] ) {
			add_filter( 'admin_footer_text', '__return_empty_string' );
			add_filter( 'update_footer', '__return_empty_string', 99 );
		}

		if ( '' !== trim( $v['login_code'] ) ) {
			add_action(
				'login_head',
				static function () use ( $v ): void {
					echo $v['login_code'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the site owner's own code, filtered when saved.
				}
			);
		}

		if ( '' !== trim( $v['admin_css'] ) ) {
			add_action(
				'admin_head',
				static function () use ( $v ): void {
					echo '<style id="weelloow-admin-css">' . str_replace( '</', '<\/', $v['admin_css'] ) . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tags are stripped when saved.
				}
			);
		}

		$types = array(
			'weelloow_faq'          => array( 'pt_faq', __( 'FAQs', 'wee-core' ), __( 'FAQ', 'wee-core' ), 'faq', 'dashicons-editor-help' ),
			'weelloow_testimonial'  => array( 'pt_testimonials', __( 'Testimonials', 'wee-core' ), __( 'Testimonial', 'wee-core' ), 'testimonials', 'dashicons-format-quote' ),
			'weelloow_team'         => array( 'pt_team', __( 'Team', 'wee-core' ), __( 'Team member', 'wee-core' ), 'team', 'dashicons-groups' ),
			'weelloow_service'      => array( 'pt_services', __( 'Services', 'wee-core' ), __( 'Service', 'wee-core' ), 'services', 'dashicons-hammer' ),
		);

		add_action(
			'init',
			static function () use ( $v, $types ): void {
				foreach ( $types as $slug => $t ) {
					if ( '1' !== $v[ $t[0] ] ) {
						continue;
					}

					register_post_type(
						$slug,
						array(
							'labels'       => array(
								'name'          => $t[1],
								'singular_name' => $t[2],
							),
							'public'       => true,
							'has_archive'  => '1' === $v['pt_archives'],
							'show_in_rest' => '1' === $v['pt_editor'],
							'menu_icon'    => $t[4],
							'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
							'rewrite'      => array( 'slug' => $t[3] ),
						)
					);
				}
			}
		);
	},
);
