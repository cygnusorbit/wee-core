<?php
/**
 * Options section extension (Avada parity layer): blog.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;

return array(
	'groups_add' => array(
	),
	'assign' => array(
	),
	'fields' => array(
		'blog_title' => F::text( __( 'Blog page title', 'wee-core' ), '', array( 'desc' => __( 'Shown in the title bar on the posts page. Empty uses the page title.', 'wee-core' ), 'group' => 'general' ) ),
		'blog_subtitle' => F::text( __( 'Blog page subtitle', 'wee-core' ), '', array( 'group' => 'general' ) ),
		'layout' => F::choice( __( 'Blog layout', 'wee-core' ), array( '' => __( 'Theme default', 'wee-core' ), 'list' => __( 'One column list', 'wee-core' ), 'medium' => __( 'Image beside the text', 'wee-core' ) ), '', array( 'group' => 'general' ) ),
		'archive_columns' => F::n( __( 'Columns on archive pages', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 1, 'max' => 6, 'step' => 1, 'desc' => __( 'Category, tag and date archives. Empty uses the blog columns.', 'wee-core' ) ) ),
		'text_align' => F::s( __( 'Post text alignment in lists', 'wee-core' ), 'general', array( '' => __( 'Theme default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Centre', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'text-align' ),
		'page_type' => F::choice( __( 'Pagination type', 'wee-core' ), array( 'numbers' => __( 'Page numbers', 'wee-core' ), 'prevnext' => __( 'Previous and next links only', 'wee-core' ), 'loadmore' => __( 'Load more button', 'wee-core' ), 'infinite' => __( 'Infinite scroll', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'general' ) ),
		'date_format' => F::text( __( 'Date format', 'wee-core' ), '', array( 'desc' => __( 'A PHP date format such as j F Y or d/m/Y. Empty keeps the site setting.', 'wee-core' ), 'group' => 'meta' ) ),
		'width_100' => F::t( __( '100% width posts', 'wee-core' ), 'single', false, 'body.single-post .wp-block-post-content', 'max-width:none!important' ),
	),
	// css: layouts moved to Parity\Posts::blog_css() (patch 276).
	'js' => static function ( array $v ): array {
		return array( 'loadText' => __( 'Load more', 'wee-core' ) );
	},
	'hooks' => static function ( array $v ): void {
		if ( isset( $v['date_format'] ) && '' !== (string) $v['date_format'] ) {
			\WeeCore\Options\Parity\Content::date_format( (string) $v['date_format'] );
		}
	},
);
