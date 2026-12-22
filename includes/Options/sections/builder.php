<?php
/**
 * Options section: Builder (what Wee-Builder may edit, and who may use its templates).
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

return array(
	'title'  => __( 'Builder Elements', 'wee-core' ),
	'icon'   => 'dashicons-layout',
	'order'  => 185,
	'fields' => array(
		'editor'        => F::select(
			__( 'Default editor', 'wee-core' ),
			array(
				'block'   => __( 'WordPress block editor', 'wee-core' ),
				'classic' => __( 'Classic editor', 'wee-core' ),
			),
			'classic',
			array( 'desc' => __( 'Choose the editor WordPress opens for posts and pages. Classic turns the block editor off everywhere, so Page Options and the Wee-Builder button sit in the classic screen. Ignored while the Classic Editor plugin is active.', 'wee-core' ) )
		),
		'posts'         => F::toggle( __( 'Build posts with Wee-Builder', 'wee-core' ), true ),
		'pages'         => F::toggle( __( 'Build pages with Wee-Builder', 'wee-core' ), true ),
		'portfolio'     => F::toggle( __( 'Build portfolio items with Wee-Builder', 'wee-core' ), true ),
		'templates_cap' => F::select(
			__( 'Who may manage builder templates', 'wee-core' ),
			array(
				'edit_pages'         => __( 'Editors and administrators', 'wee-core' ),
				'edit_theme_options' => __( 'Administrators', 'wee-core' ),
				'manage_options'     => __( 'Administrators (settings access)', 'wee-core' ),
			),
			'edit_pages'
		),
		'device_hiding' => F::toggle( __( 'Hide elements per device on the site', 'wee-core' ), true, array( 'desc' => __( 'Applies the "hide on desktop, tablet or mobile" setting using the breakpoints from Responsive.', 'wee-core' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		if ( 'classic' === $v['editor'] && ! class_exists( 'Classic_Editor' ) ) {
			add_filter( 'use_block_editor_for_post', '__return_false', 100 );
			add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
		}

		add_filter(
			'wee_builder_supports_post',
			static function ( $supports, $post ) use ( $v ) {
				$map  = array(
					'post'               => 'posts',
					'page'               => 'pages',
					'weelloow_portfolio' => 'portfolio',
				);
				$type = is_object( $post ) && isset( $post->post_type ) ? (string) $post->post_type : '';

				return isset( $map[ $type ] ) && '1' !== $v[ $map[ $type ] ] ? false : $supports;
			},
			20,
			2
		);

		add_filter(
			'wee_builder_templates_cap',
			static function () use ( $v ): string {
				return $v['templates_cap'];
			}
		);
	},
	'css'    => static function ( array $v ): string {
		if ( '1' !== $v['device_hiding'] ) {
			return '';
		}

		$tablet = (int) Store::get( 'responsive', 'tablet_breakpoint' );
		$mobile = (int) Store::get( 'responsive', 'mobile_breakpoint' );

		return '@media(min-width:' . ( $tablet + 1 ) . 'px){.wee-hidden-desktop{display:none!important}}@media(min-width:' . ( $mobile + 1 ) . 'px) and (max-width:' . $tablet . 'px){.wee-hidden-tablet{display:none!important}}@media(max-width:' . $mobile . 'px){.wee-hidden-mobile{display:none!important}}';
	},
);
