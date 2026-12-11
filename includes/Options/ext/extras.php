<?php
/**
 * Options section extension: extras.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;

defined( 'ABSPATH' ) || exit;


return array(
	'groups' => array(
		'misc' => __( 'Miscellaneous', 'wee-core' ),
		'transitions' => __( 'Page Transitions', 'wee-core' ),
		'related' => __( 'Related Posts / Projects', 'wee-core' ),
		'rollover' => __( 'Featured Image Rollover', 'wee-core' ),
		'pagination' => __( 'Pagination', 'wee-core' ),
		'grid' => __( 'Grid / Masonry', 'wee-core' ),
		'views' => __( 'Post Views / Visits Counting', 'wee-core' ),
	),
	'assign' => array(
		'smooth' => 'misc',
		'progress' => 'misc',
		'progress_color' => 'misc',
		'selection_bg' => 'misc',
		'selection_text' => 'misc',
		'focus_color' => 'misc',
		'image_zoom' => 'misc',
		'external_blank' => 'misc',
	),
	'fields' => array(
		'scroll_margin' => F::d( __( 'Scroll offset for anchor links', 'wee-core' ), 'misc', 'html', 'scroll-padding-top', '', array( 'desc' => __( 'Keeps anchored headings clear of a sticky header.', 'wee-core' ) ) ),
		'no_right_click' => F::tj( __( 'Block right-click on images', 'wee-core' ), 'misc', 'noRightClick', false ),
		'print_clean' => F::t( __( 'Hide header, footer and menus when printing', 'wee-core' ), 'misc', false, 'header.wp-block-template-part,footer.wp-block-template-part,.wp-block-navigation', 'display:none!important', '', array( 'media' => 'print' ) ),
		'reduce_motion' => F::t( __( 'Respect "reduce motion" settings', 'wee-core' ), 'misc', true, '*,*::before,*::after', 'animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important', '', array( 'media' => 'prefers-reduced-motion:reduce' ) ),
		'image_gray' => F::t( __( 'Greyscale images (colour on hover)', 'wee-core' ), 'misc', false, '.wp-block-post-content img', 'filter:grayscale(1);transition:filter .3s' ),
		'button_press' => F::t( __( 'Buttons shrink slightly when pressed', 'wee-core' ), 'misc', false, '.wp-element-button:active,.wp-block-button__link:active', 'transform:scale(.98)' ),
		'cursor_pointer' => F::t( __( 'Pointer cursor on all buttons', 'wee-core' ), 'misc', true, 'button,[role=button],.wp-element-button', 'cursor:pointer' ),
		'text_balance' => F::t( __( 'Balance heading line breaks', 'wee-core' ), 'misc', false, 'h1,h2,h3,h4', 'text-wrap:balance' ),
		'scroll_thumb' => F::c( __( 'Scrollbar Handle Color', 'wee-core' ), 'misc' ),
		'scroll_track' => F::c( __( 'Scrollbar track colour', 'wee-core' ), 'misc' ),
		'sticky_footer' => F::t( __( 'Keep the footer at the bottom on short pages', 'wee-core' ), 'misc', false ),
		'pt_ms' => F::n( __( 'Page Transitions Speed', 'wee-core' ), 'transitions', 400, '', '', '', array( 'min' => 100, 'max' => 2000, 'step' => 50 ) ),
		'rel_layout' => F::m( __( 'Layout', 'wee-core' ), 'related', array( '' => __( 'List', 'wee-core' ), '2' => __( '2 columns', 'wee-core' ), '3' => __( '3 columns', 'wee-core' ) ), '', '.weelloow-related ul', array( '2' => 'display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;list-style:none;padding:0', '3' => 'display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;list-style:none;padding:0' ), array( 'desc' => __( 'Turn related posts on under Blog.', 'wee-core' ) ) ),
		'rel_bg' => F::c( __( 'Background', 'wee-core' ), 'related', '.weelloow-related', 'background' ),
		'rel_pad' => F::d( __( 'Padding', 'wee-core' ), 'related', '.weelloow-related', 'padding' ),
		'rel_radius' => F::d( __( 'Corner radius', 'wee-core' ), 'related', '.weelloow-related', 'border-radius' ),
		'rel_border' => F::c( __( 'Border colour', 'wee-core' ), 'related', '.weelloow-related', 'border-color' ),
		'rel_title_size' => F::d( __( 'Heading size', 'wee-core' ), 'related', '.weelloow-related h2', 'font-size' ),
		'rel_title_color' => F::c( __( 'Heading colour', 'wee-core' ), 'related', '.weelloow-related h2', 'color' ),
		'rel_link' => F::c( __( 'Link colour', 'wee-core' ), 'related', '.weelloow-related a', 'color' ),
		'rel_link_hover' => F::c( __( 'Link hover colour', 'wee-core' ), 'related', '.weelloow-related a:hover', 'color' ),
		'rel_hide_mobile' => F::t( __( 'Hide on phones', 'wee-core' ), 'related', false, '.weelloow-related', 'display:none', '', array( 'media' => 'mobile' ) ),
		'ro_on' => F::t( __( 'Image Rollover', 'wee-core' ), 'rollover', false ),
		'ro_bg' => F::c( __( 'Image Rollover Element Color', 'wee-core' ), 'rollover', '', 'background', 'rgba(0,0,0,.45)' ),
		'ro_opacity' => F::n( __( 'Overlay opacity when hovered', 'wee-core' ), 'rollover', 1, '', '', '', array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
		'ro_icon' => F::text( __( 'Image Rollover Icons', 'wee-core' ), '+', array( 'group' => 'rollover' ) ),
		'ro_icon_color' => F::c( __( 'Image Rollover Icon Color', 'wee-core' ), 'rollover', '', 'color', '#ffffff' ),
		'ro_icon_size' => F::d( __( 'Symbol size', 'wee-core' ), 'rollover', '', '', '32px' ),
		'ro_speed' => F::n( __( 'Fade speed (ms)', 'wee-core' ), 'rollover', 250, '', '', '', array( 'min' => 0, 'max' => 2000, 'step' => 50 ) ),
		'ro_zoom' => F::t( __( 'Zoom the image under the overlay', 'wee-core' ), 'rollover', false, '.wp-block-post-featured-image:hover img', 'transform:scale(1.05)' ),
		'ro_gray' => F::t( __( 'Greyscale until hovered', 'wee-core' ), 'rollover', false, '.wp-block-post-featured-image img', 'filter:grayscale(1);transition:filter .3s' ),
		'ro_radius' => F::d( __( 'Corner radius', 'wee-core' ), 'rollover', '.wp-block-post-featured-image', 'border-radius' ),
		'pg_color' => F::c( __( 'Link colour', 'wee-core' ), 'pagination', '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers', 'color' ),
		'pg_bg' => F::c( __( 'Link background', 'wee-core' ), 'pagination', '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers', 'background' ),
		'pg_border' => F::c( __( 'Link border colour', 'wee-core' ), 'pagination', '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers', 'border-color' ),
		'pg_radius' => F::d( __( 'Pagination Border Radius', 'wee-core' ), 'pagination', '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers', 'border-radius' ),
		'pg_pad' => F::d( __( 'Link padding', 'wee-core' ), 'pagination', '.wp-block-query-pagination a,.wp-block-query-pagination .page-numbers', 'padding' ),
		'pg_font' => F::d( __( 'Font size', 'wee-core' ), 'pagination', '.wp-block-query-pagination', 'font-size' ),
		'pg_gap' => F::d( __( 'Gap between links', 'wee-core' ), 'pagination', '.wp-block-query-pagination,.wp-block-query-pagination-numbers', 'gap' ),
		'pg_hover_bg' => F::c( __( 'Hover background', 'wee-core' ), 'pagination', '.wp-block-query-pagination a:hover', 'background' ),
		'pg_current_bg' => F::c( __( 'Current page background', 'wee-core' ), 'pagination', '.wp-block-query-pagination .page-numbers.current', 'background' ),
		'pg_current_color' => F::c( __( 'Current page colour', 'wee-core' ), 'pagination', '.wp-block-query-pagination .page-numbers.current', 'color' ),
		'gm_masonry' => F::t( __( 'Masonry layout for blog lists', 'wee-core' ), 'grid', false ),
		'gm_columns' => F::n( __( 'Columns', 'wee-core' ), 'grid', 3, '', '', '', array( 'min' => 1, 'max' => 6, 'step' => 1 ) ),
		'gm_tablet' => F::n( __( 'Tablet columns', 'wee-core' ), 'grid', 2, '', '', '', array( 'min' => 1, 'max' => 4, 'step' => 1 ) ),
		'gm_mobile' => F::n( __( 'Phone columns', 'wee-core' ), 'grid', 1, '', '', '', array( 'min' => 1, 'max' => 2, 'step' => 1 ) ),
		'gm_gap' => F::d( __( 'Gap', 'wee-core' ), 'grid', '', '', '24px' ),
		'gm_equal' => F::t( __( 'Make all blog cards the same height', 'wee-core' ), 'grid', false, 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li', 'height:100%' ),
		'pv_types' => F::s( __( 'Count views of', 'wee-core' ), 'views', array( 'post' => __( 'Posts', 'wee-core' ), 'page' => __( 'Pages', 'wee-core' ), 'both' => __( 'Posts and pages', 'wee-core' ) ), 'post' ),
		'pv_skip_bots' => F::t( __( 'Do not count search engines and bots', 'wee-core' ), 'views', true ),
		'pv_unique' => F::t( __( 'Count one view per visitor per day', 'wee-core' ), 'views', true ),
		'pv_show' => F::t( __( 'Show the view count on the page', 'wee-core' ), 'views', false ),
		'pv_label' => F::text( __( 'Label', 'wee-core' ), 'Views', array( 'group' => 'views' ) ),
		'pv_position' => F::s( __( 'Position', 'wee-core' ), 'views', array( 'before' => __( 'Above the content', 'wee-core' ), 'after' => __( 'Below the content', 'wee-core' ) ), 'after' ),
		'pv_color' => F::c( __( 'Colour', 'wee-core' ), 'views', '.weelloow-views', 'color' ),
		'pv_size' => F::d( __( 'Font size', 'wee-core' ), 'views', '.weelloow-views', 'font-size' ),
	),
	'css'    => static function ( array $v ): string {
		$css = '';

		if ( '1' === $v['sticky_footer'] ) {
			$css .= '.wp-site-blocks{min-height:100vh;display:flex;flex-direction:column}.wp-site-blocks>footer{margin-top:auto}';
		}

		if ( '1' === $v['image_gray'] ) {
			$css .= '.wp-block-post-content a:hover img,.wp-block-post-content img:hover{filter:none}';
		}

		if ( '1' === $v['ro_gray'] ) {
			$css .= '.wp-block-post-featured-image:hover img{filter:none}';
		}

		if ( '1' === $v['gm_masonry'] ) {
			$list = 'body.blog .wp-block-post-template,body.archive .wp-block-post-template';
			$item = 'body.blog .wp-block-post-template>li,body.archive .wp-block-post-template>li';
			$gap  = '' !== $v['gm_gap'] ? $v['gm_gap'] : '24px';
			$css .= $list . '{display:block!important;column-count:' . (int) $v['gm_columns'] . ';column-gap:' . $gap . ';padding:0;list-style:none}' . $item . '{break-inside:avoid;margin-bottom:' . $gap . '}';
			$css .= '@media(max-width:1024px){' . $list . '{column-count:' . (int) $v['gm_tablet'] . '}}@media(max-width:640px){' . $list . '{column-count:' . (int) $v['gm_mobile'] . '}}';
		}

		return $css;
	},
	'js'     => static function ( array $v ): array {
		return array();
	},
);
