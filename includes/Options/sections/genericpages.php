<?php
/**
 * Options section: Generic Pages.
 *
 * Pages that have no Wee-Builder design (plain pages, BuddyPress, Easy Digital
 * Downloads, posts and custom post types without a template) are framed like the
 * built pages: site colours, heading font, one side padding for the content and
 * the same title style. Everything reads the site tokens (--wee-color-*,
 * --wee-font-*) and falls back to the theme's own values when a token is not set.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

$weeg_choices = static function ( string $type ): array {
	static $all = null;

	$out = array( '' => __( 'Theme default (styled by the options below)', 'wee-core' ) );

	if ( ! class_exists( '\\WeeBuilderPro\\Templates\\PostType' ) ) {
		return $out;
	}

	// One query per request: Options sanitises the saved id against this list, on the front end too.
	if ( null === $all ) {
		$all = array();
		$ids = get_posts( array( 'post_type' => \WeeBuilderPro\Templates\PostType::NAME, 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => true, 'meta_key' => \WeeBuilderPro\Templates\PostType::META_TYPE ) ); // phpcs:ignore WordPress.DB.SlowDBQuery

		foreach ( $ids as $p ) {
			$all[ (string) get_post_meta( $p->ID, \WeeBuilderPro\Templates\PostType::META_TYPE, true ) ][ (string) $p->ID ] = get_the_title( $p );
		}
	}

	return $out + ( $all[ $type ] ?? array() );
};

return array(
	'title'  => __( 'Generic Pages', 'wee-core' ),
	'icon'   => 'dashicons-admin-page',
	'order'  => 138,
	'fields' => array(
		'tpl_single'   => F::select( __( 'Template for single pages', 'wee-core' ), $weeg_choices( 'single' ), '', array( 'desc' => __( 'Used by BuddyPress, Easy Digital Downloads and other single pages when no Theme Builder rule matches. Pages built with the Builder keep their own design.', 'wee-core' ) ) ),
		'tpl_archive'  => F::select( __( 'Template for archives', 'wee-core' ), $weeg_choices( 'archive' ), '', array( 'desc' => __( 'Used by blog, category, tag, author, date and post type archives when no Theme Builder rule matches.', 'wee-core' ) ) ),
		'tpl_search'   => F::select( __( 'Template for search results', 'wee-core' ), $weeg_choices( 'search' ), '' ),
		'tpl_404'      => F::select( __( 'Template for page not found', 'wee-core' ), $weeg_choices( 'error_404' ), '' ),
		'apply'        => F::toggle( __( 'Style pages without a Builder design', 'wee-core' ), true, array( 'desc' => __( 'Plain pages, BuddyPress, Easy Digital Downloads and other pages the Builder does not design take the site colours, fonts and spacing.', 'wee-core' ) ) ),
		'colours'      => F::toggle( __( 'Use the site colours and fonts', 'wee-core' ), true, array( 'depends' => array( 'apply' => '1' ) ) ),
		'pad_desktop'  => F::dim( __( 'Side padding, desktop', 'wee-core' ), '121px', array( 'depends' => array( 'apply' => '1' ), 'desc' => __( 'Same as the text edge of built pages (80px frame + 41px).', 'wee-core' ) ) ),
		'pad_tablet'   => F::dim( __( 'Side padding, tablet', 'wee-core' ), '40px', array( 'depends' => array( 'apply' => '1' ) ) ),
		'pad_mobile'   => F::dim( __( 'Side padding, mobile', 'wee-core' ), '24px', array( 'depends' => array( 'apply' => '1' ) ) ),
		'width'        => F::dim( __( 'Content width', 'wee-core' ), '720px', array( 'depends' => array( 'apply' => '1' ), 'desc' => __( 'Use 100% for the full width inside the padding.', 'wee-core' ) ) ),
		'align'        => F::select( __( 'Content position', 'wee-core' ), array( 'left' => __( 'Left (like built pages)', 'wee-core' ), 'center' => __( 'Centred', 'wee-core' ) ), 'left', array( 'depends' => array( 'apply' => '1' ) ) ),
		'top'          => F::dim( __( 'Space above the title', 'wee-core' ), '120px', array( 'depends' => array( 'apply' => '1' ) ) ),
		'bottom'       => F::dim( __( 'Space below the content', 'wee-core' ), '96px', array( 'depends' => array( 'apply' => '1' ) ) ),
		'title_size'   => F::dim( __( 'Title size', 'wee-core' ), '56px', array( 'depends' => array( 'apply' => '1' ) ) ),
		'fields_skin'  => F::toggle( __( 'Style form fields, buttons and tables', 'wee-core' ), true, array( 'depends' => array( 'apply' => '1' ) ) ),
	),
	'hooks'  => static function ( array $v ): void {
		$map = array( 'single' => 'tpl_single', 'archive' => 'tpl_archive', 'search' => 'tpl_search', 'error_404' => 'tpl_404' );

		add_filter(
			'wee_builder_pro_fallback_template',
			static function ( $id, $kind ) use ( $v, $map ) {
				if ( (int) $id > 0 || ! isset( $map[ $kind ] ) || (int) $v[ $map[ $kind ] ] < 1 ) {
					return $id;
				}

				if ( 'single' === $kind ) {
					$flag = (string) get_post_meta( get_queried_object_id(), '_wee_enabled', true );

					if ( '' !== $flag && '0' !== $flag ) {
						return $id;
					}
				}

				return (int) $v[ $map[ $kind ] ];
			},
			10,
			2
		);
	},
	'css'    => static function ( array $v ): string {
		if ( '1' !== $v['apply'] ) {
			return '';
		}

		$S    = 'body:not(.weelloow-builder-page):not(.wp-admin)';
		$line = 'var(--wee-color-line,rgba(128,128,128,.3))';
		$css  = '';

		if ( '1' === $v['colours'] ) {
			$css .= $S . '{padding-left:0;padding-right:0;background:var(--wee-color-bg,var(--wp--preset--color--base,#fff));color:var(--wee-color-text,inherit);font-family:var(--wee-font-body,inherit)}';
			$css .= $S . ' main :is(h1,h2,h3,h4,h5,h6){font-family:var(--wee-font-heading,inherit);color:var(--wee-color-strong,inherit);letter-spacing:-.02em}';
			$css .= $S . ' main a:not(.wp-element-button):not(.button){color:var(--wee-color-strong,inherit);text-decoration:underline;text-underline-offset:3px}';
		}

		$left  = 'center' === $v['align'] ? 'auto' : '0';
		$css  .= $S . ' main.wp-block-group{box-sizing:border-box;max-width:none;margin:0;padding:' . $v['top'] . ' ' . $v['pad_desktop'] . ' ' . $v['bottom'] . '}';
		$css  .= $S . ' main.wp-block-group>*{max-width:' . $v['width'] . ';margin-left:' . $left . '!important;margin-right:auto!important}';
		$css  .= $S . ' main .wp-block-post-content>:where(:not(.alignfull)){max-width:none;margin-left:0!important;margin-right:0!important}';
		$css  .= $S . ' main .wp-block-post-title{font-size:' . $v['title_size'] . ';font-weight:620;line-height:1.02;letter-spacing:-.035em;margin:0 0 .6em}';

		if ( '1' === $v['fields_skin'] ) {
			$css .= $S . ' main :is(input:not([type=checkbox],[type=radio],[type=submit],[type=button],[type=range]),textarea,select){background:transparent;color:inherit;border:1px solid ' . $line . ';border-radius:0;padding:10px 12px}';
			$css .= $S . ' main :is(button,.button,input[type=submit],.wp-element-button,.wp-block-button__link){background:var(--wee-color-strong,currentColor);color:var(--wee-color-bg,#fff);border:0;border-radius:0;font-family:var(--wee-font-mono,inherit);font-size:12px;letter-spacing:.12em;text-transform:uppercase;padding:12px 20px;text-decoration:none}';
			$css .= $S . ' main :is(table,th,td){border-color:' . $line . '}';
		}

		$css .= '@media (max-width:1024px){' . $S . ' main.wp-block-group{padding-left:' . $v['pad_tablet'] . ';padding-right:' . $v['pad_tablet'] . '}}';
		$css .= '@media (max-width:767px){' . $S . ' main.wp-block-group{padding-left:' . $v['pad_mobile'] . ';padding-right:' . $v['pad_mobile'] . ';padding-top:calc(' . $v['top'] . ' * .8)}' . $S . ' main .wp-block-post-title{font-size:min(' . $v['title_size'] . ',36px)}}';

		return $css;
	},
);
