<?php
/**
 * Page Options (Avada Page Options, 1:1): a box on every public post type with the same tabs, fields,
 * labels, descriptions and controls as Avada. A field left on its default uses the theme option; any
 * other value overrides it for this one page or post. Patches 900-904.
 *
 * @package WeeCore
 */

namespace WeeCore\Options;

defined( 'ABSPATH' ) || exit;

final class PageOptions {

	public const META  = 'weelloow_page_options';
	public const SETS  = 'weelloow_page_option_sets';
	private const NONCE = 'weelloow_page_options_save';

	/** @var array<string,mixed>|null */
	private static ?array $schema = null;

	public static function hooks(): void {
		add_action( 'add_meta_boxes', array( self::class, 'add_box' ) );
		add_action( 'save_post', array( self::class, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
		add_action( 'wp_ajax_weelloow_po_sets', array( self::class, 'ajax_sets' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ), 20 );
		add_action( 'wp_head', array( self::class, 'print_css' ), 101 );
		add_action( 'wp_head', array( self::class, 'print_code' ), 102 );
		add_action( 'wp_body_open', array( self::class, 'print_body_open' ), 1 );
		add_action( 'wp_footer', array( self::class, 'print_body_close' ), 99 );
		add_filter( 'pre_get_document_title', array( self::class, 'seo_title' ), 98 );
		add_action( 'wp_head', array( self::class, 'print_seo' ), 1 );
		add_filter( 'wp_robots', array( self::class, 'robots' ), 98 );
		add_filter( 'the_content', array( self::class, 'video' ), 5 );
	}

	/** Label of the theme option a field falls back to ("Default currently set to X"). */
	private static function dflt( string $key ): string {
		switch ( $key ) {
			case 'layout':
				return 'boxed' === Store::get( 'layout', 'layout' ) ? __( 'Boxed', 'wee-core' ) : __( 'Wide', 'wee-core' );
			case 'tb_align':
				$a = Store::get( 'titlebar', 'align' );
				return '' !== $a ? ucfirst( $a ) : __( 'Center', 'wee-core' );
			case 'tb_bc':
				return __( 'Breadcrumbs', 'wee-core' );
			case 'tb_headings':
			case 'post_meta':
			case 'post_share':
			case 'post_author':
			case 'post_related':
			case 'post_comments':
			case 'post_nav':
				return __( 'Show', 'wee-core' );
			case 'bg_repeat':
			case 'ct_repeat':
				return __( 'No Repeat', 'wee-core' );
			case 'footer_widgets':
			case 'footer_copy':
				return __( 'Yes', 'wee-core' );
			case 'dots':
				return __( 'On', 'wee-core' );
			case 'slider_pos':
				return __( 'Below', 'wee-core' );
			case 'trans':
				return __( 'None', 'wee-core' );
			case 'hundred_anim':
				return __( 'Fade', 'wee-core' );
			case 'tb_show':
				return '1' === Store::get( 'titlebar', 'enabled' ) ? __( 'Show Bar and Content', 'wee-core' ) : __( 'Hide', 'wee-core' );
			case 'header_full':
			case 'tb_full':
			case 'ct_full':
			case 'footer_full':
			case 'slider_rev':
			case 'bg_full':
			case 'tb_img_full':
			case 'ct_img_full':
			case 'tb_parallax':
				return __( 'No', 'wee-core' );
			default:
				return '';
		}
	}

	/** @return array<string,string> nav menu id => name */
	private static function menus(): array {
		$out = array( 'default' => __( 'Default Menu', 'wee-core' ) );

		foreach ( wp_get_nav_menus() as $m ) {
			$out[ (string) $m->term_id ] = $m->name;
		}

		return $out;
	}

	/**
	 * Tabs and fields in Avada's order. Field: array( type, label, description, options|null, default-highlight ).
	 * Types: btn (button set), select, text, dims, color, image, textarea, code, vis, menu.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function schema(): array {
		if ( null !== self::$schema ) {
			return self::$schema;
		}

		$dsn  = array( '' => __( 'Default', 'wee-core' ), 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
		$dno  = array( '' => __( 'Default', 'wee-core' ), 'no' => __( 'No', 'wee-core' ), 'yes' => __( 'Yes', 'wee-core' ) );
		$dsh  = array( '' => __( 'Default', 'wee-core' ), 'show' => __( 'Show', 'wee-core' ), 'hide' => __( 'Hide', 'wee-core' ) );
		$yn   = array( 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
		$rep  = array( 'default' => __( 'Default', 'wee-core' ), 'repeat' => __( 'Tile', 'wee-core' ), 'repeat-x' => __( 'Tile Horizontally', 'wee-core' ), 'repeat-y' => __( 'Tile Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) );
		$rep2 = array( 'repeat' => __( 'Tile', 'wee-core' ), 'repeat-x' => __( 'Tile Horizontally', 'wee-core' ), 'repeat-y' => __( 'Tile Vertically', 'wee-core' ), 'no-repeat' => __( 'No Repeat', 'wee-core' ) );

		$tpl_h = self::tpl_options( 'header' );
		$tpl_f = self::tpl_options( 'footer' );

		$schema = array(
			'post'         => array(
				'label'  => __( 'Post', 'wee-core' ),
				'icon'   => 'dashicons-admin-post',
				'types'  => array( 'post' ),
				'fields' => array(
					'post_featured'    => array( 'btn', __( 'Show First Featured Image', 'wee-core' ), __( 'Show the 1st featured image on single post pages.', 'wee-core' ), $yn, 'yes' ),
					'post_dims'        => array( 'dims', __( 'Featured Image Dimensions', 'wee-core' ), __( 'In pixels or percentage, ex: 100% or 100px. Or Use "auto" for automatic resizing if you added either width or height.', 'wee-core' ) ),
					'post_video'       => array( 'textarea', __( 'Video Embed Code', 'wee-core' ), __( 'Insert Youtube or Vimeo embed code.', 'wee-core' ) ),
					'post_nav'         => array( 'btn', __( 'Show Previous/Next Pagination', 'wee-core' ), __( 'Choose to show or hide the post navigation.', 'wee-core' ), $dsh, '' ),
					'post_rollover'    => array( 'select', __( 'Image Rollover Icons', 'wee-core' ), __( 'Choose which icons display on this post. Leave empty for default value of Link & Zoom.', 'wee-core' ), array( 'default' => __( 'Default', 'wee-core' ), 'linkzoom' => __( 'Link + Zoom', 'wee-core' ), 'link' => __( 'Link', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'no' => __( 'No Icons', 'wee-core' ) ) ),
					'post_archive_url' => array( 'text', __( 'Custom Link URL On Archives', 'wee-core' ), __( 'Link URL that will be used on archives either for the rollover link icon or on the image if rollover icons are disabled. Leave blank for post URL.', 'wee-core' ) ),
					'post_new_win'     => array( 'btn', __( 'Open Blog Links In New Window', 'wee-core' ), __( 'Choose to open the single post page link in a new window.', 'wee-core' ), $yn, 'no' ),
					'post_meta'        => array( 'btn', __( 'Show Post Meta', 'wee-core' ), __( 'Choose to show or hide the post meta.', 'wee-core' ), $dsh, '' ),
					'post_share'       => array( 'btn', __( 'Show Social Share Box', 'wee-core' ), __( 'Choose to show or hide the social share box.', 'wee-core' ), $dsh, '' ),
					'post_author'      => array( 'btn', __( 'Show Author Info Box', 'wee-core' ), __( 'Choose to show or hide the author info box.', 'wee-core' ), $dsh, '' ),
					'post_related'     => array( 'btn', __( 'Show Related Posts', 'wee-core' ), __( 'Choose to show or hide related posts on this post.', 'wee-core' ), $dsh, '' ),
					'post_comments'    => array( 'btn', __( 'Show Comments', 'wee-core' ), __( 'Choose to show or hide comments area.', 'wee-core' ), $dsh, '' ),
				),
			),
			'page'         => array(
				'label'  => __( 'Layout', 'wee-core' ),
				'icon'   => 'dashicons-layout',
				'fields' => array(
					'layout'        => array( 'btn', __( 'Layout', 'wee-core' ), __( 'Select boxed or wide layout.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'wide' => __( 'Wide', 'wee-core' ), 'boxed' => __( 'Boxed', 'wee-core' ) ), '' ),
					'trans'         => array( 'select', __( 'Page Transitions', 'wee-core' ), __( 'Choose the animation that plays when visitors navigate to this page. None also disables the transition when navigating away from this page.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'none' => __( 'None', 'wee-core' ), 'fade' => __( 'Fade', 'wee-core' ), 'slide_up' => __( 'Slide Up', 'wee-core' ), 'slide_down' => __( 'Slide Down', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'blur' => __( 'Blur', 'wee-core' ), 'reveal' => __( 'Reveal', 'wee-core' ) ) ),
					'bg_color'      => array( 'color', __( 'Background Color For Page', 'wee-core' ), __( 'Controls the background color for the page. When the color value is set to anything below 100% opacity, the color will overlay the background image if one is uploaded. Hex code, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'bg_image'      => array( 'image', __( 'Background Image For Page', 'wee-core' ), __( 'Select an image to use for a full page background. Currently no default selected. Can be set globally from the Global Options.', 'wee-core' ) ),
					'bg_full'       => array( 'btn', __( '100% Background Image', 'wee-core' ), __( 'Choose to have the background image display at 100%.', 'wee-core' ), $dno, '' ),
					'bg_repeat'     => array( 'select', __( 'Background Repeat', 'wee-core' ), __( 'Select how the background image repeats.', 'wee-core' ), $rep ),
					'hundred_anim'  => array( 'select', __( 'Container 100% Height Animation', 'wee-core' ), __( 'Select the animation of the scrolling transition on 100% height scrolling sections.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'fade' => __( 'Fade', 'wee-core' ), 'slide' => __( 'Slide Up', 'wee-core' ), 'slide-right' => __( 'Slide Right', 'wee-core' ), 'slide-left' => __( 'Slide Left', 'wee-core' ), 'scroll-right' => __( 'Scroll Right', 'wee-core' ), 'scroll-left' => __( 'Scroll Left', 'wee-core' ), 'scroll-right-free' => __( 'Scroll Right Free', 'wee-core' ), 'scroll-left-free' => __( 'Scroll Left Free', 'wee-core' ), 'stack' => __( 'Slide Over', 'wee-core' ), 'zoom' => __( 'Zoom', 'wee-core' ), 'slide-zoom-in' => __( 'Slide Zoom In', 'wee-core' ) ) ),
					'hundred_speed' => array( 'text', __( 'Container 100% Height Scroll Speed', 'wee-core' ), __( 'Controls the speed of the scrolling transition on 100% height scrolling sections. In milliseconds.', 'wee-core' ) ),
					'dots'          => array( 'btn', __( 'Container 100% Height Dots Navigation', 'wee-core' ), __( 'Enable / Disable the dots navigation for 100% height containers. Disabling dots navigation may be useful if using custom navigation.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'on' => __( 'On', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) ), '' ),
				),
			),
			'header'       => array(
				'label'  => __( 'Header', 'wee-core' ),
				'icon'   => 'dashicons-align-wide',
				'fields' => array(
					'header_show'     => array( 'btn', __( 'Display Header', 'wee-core' ), __( 'Choose to show or hide the header.', 'wee-core' ), $yn, 'yes' ),
					'header_tpl'      => array( 'select', __( 'Header Template', 'wee-core' ), __( 'Choose which Wee-Builder header template displays on this page. Default lets the template conditions decide.', 'wee-core' ), $tpl_h ),
					'header_full'     => array( 'btn', __( '100% Header Width', 'wee-core' ), __( 'Choose to set header width to 100% of the browser width. Select "No" for site width.', 'wee-core' ), $dsn, '' ),
					'header_bg'       => array( 'color', __( 'Background Color', 'wee-core' ), __( 'Controls the background color for the header. Hex code or rgba value, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'header_bg_m'     => array( 'color', __( 'Mobile Header Background Color', 'wee-core' ), __( 'Controls the background color for the header on mobile devices. Hex code or rgba value, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'header_img'      => array( 'image', __( 'Background Image', 'wee-core' ), __( 'Select an image for the header background. If left empty, the header background color will be used.', 'wee-core' ) ),
					'header_img_full' => array( 'btn', __( '100% Background Image', 'wee-core' ), __( 'Choose to have the background image display at 100%.', 'wee-core' ), array( 'no' => __( 'No', 'wee-core' ), 'yes' => __( 'Yes', 'wee-core' ) ), 'no' ),
					'header_repeat'   => array( 'select', __( 'Background Repeat', 'wee-core' ), __( 'Select how the background image repeats.', 'wee-core' ), $rep2 ),
					'menu'            => array( 'menu', __( 'Main Navigation Menu', 'wee-core' ), __( 'Select which menu displays on this page.', 'wee-core' ) ),
				),
			),
			'sliders'      => array(
				'label'  => __( 'Sliders', 'wee-core' ),
				'icon'   => 'dashicons-images-alt2',
				'fields' => array(
					'slider_type'     => array( 'select', __( 'Slider Type', 'wee-core' ), __( 'Select the type of slider that displays.', 'wee-core' ), array( 'no' => __( 'No Slider', 'wee-core' ), 'code' => __( 'Shortcode / HTML', 'wee-core' ) ) ),
					'slider_code'     => array( 'code', __( 'Slider Shortcode / HTML', 'wee-core' ), __( 'Paste the shortcode or HTML of the slider to show on this page. Used when Slider Type is Shortcode / HTML.', 'wee-core' ) ),
					'slider_pos'      => array( 'btn', __( 'Slider Position', 'wee-core' ), __( 'Select if the slider shows below or above the header. Only works for top header position.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'below' => __( 'Below', 'wee-core' ), 'above' => __( 'Above', 'wee-core' ) ), '' ),
					'slider_rev'      => array( 'btn', __( 'Disable Styles For Slider Revolution', 'wee-core' ), __( 'Choose to enable or disable theme styles for Slider Revolution.', 'wee-core' ), $dsn, '' ),
					'slider_fallback' => array( 'image', __( 'Slider Fallback Image', 'wee-core' ), __( 'This image will override the slider on mobile devices.', 'wee-core' ) ),
					'slider_vis'      => array( 'vis', __( 'Slider Visibility', 'wee-core' ), __( 'Choose to show or hide the slider on small, medium or large screens. You can choose more than one at a time. Each of the 3 sizes has a custom width setting on the Responsive tab in the Global Options.', 'wee-core' ) ),
				),
			),
			'pagetitlebar' => array(
				'label'  => __( 'Page Title Bar', 'wee-core' ),
				'icon'   => 'dashicons-editor-textcolor',
				'fields' => array(
					'tb_show'        => array( 'select', __( 'Page Title Bar', 'wee-core' ), __( 'Choose to show or hide the page title bar.', 'wee-core' ), array( 'default' => __( 'Default', 'wee-core' ), 'yes' => __( 'Show Bar and Content', 'wee-core' ), 'yes_without_bar' => __( 'Show Content Only', 'wee-core' ), 'no' => __( 'Hide', 'wee-core' ) ) ),
					'tb_bc'          => array( 'btn', __( 'Breadcrumbs/Search Bar', 'wee-core' ), __( 'Choose to display the breadcrumbs, search bar or none.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'breadcrumbs' => __( 'Breadcrumbs', 'wee-core' ), 'search' => __( 'Search Bar', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), '' ),
					'tb_headings'    => array( 'btn', __( 'Page Title Bar Headings', 'wee-core' ), __( 'Choose to show or hide the page title bar headings.', 'wee-core' ), $dsh, '' ),
					'tb_align'       => array( 'btn', __( 'Page Title Bar Text Alignment', 'wee-core' ), __( 'Choose the title and subhead text alignment. Breadcrumbs / search field will be on opposite side for left / right alignment and below the title for center alignment.', 'wee-core' ), array( '' => __( 'Default', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '' ),
					'tb_title'       => array( 'textarea', __( 'Page Title Bar Heading Custom Text', 'wee-core' ), __( 'Insert custom text for the page title bar main heading.', 'wee-core' ) ),
					'tb_title_size'  => array( 'text', __( 'Page Title Bar Heading Font Size', 'wee-core' ), __( 'In pixels. Leave empty for the default value.', 'wee-core' ) ),
					'tb_title_color' => array( 'color', __( 'Page Title Bar Heading Font Color', 'wee-core' ), __( 'Controls the text color of the page title bar main heading. Leave empty for the default value.', 'wee-core' ) ),
					'tb_line'        => array( 'text', __( 'Page Title Bar Line Height', 'wee-core' ), __( 'Valid CSS unit. Leave empty for the default value of normal.', 'wee-core' ) ),
					'tb_sub'         => array( 'textarea', __( 'Page Title Bar Subheading Custom Text', 'wee-core' ), __( 'Insert custom text for the page title bar subheading.', 'wee-core' ) ),
					'tb_sub_size'    => array( 'text', __( 'Page Title Bar Subheading Font Size', 'wee-core' ), __( 'In pixels. Leave empty for the default value.', 'wee-core' ) ),
					'tb_sub_color'   => array( 'color', __( 'Page Title Bar Subheading Font Color', 'wee-core' ), __( 'Controls the text color of the page title bar subheading. Leave empty for the default value.', 'wee-core' ) ),
					'tb_full'        => array( 'btn', __( 'Page Title Bar 100% Width', 'wee-core' ), __( 'Choose "Yes" to have the page title bar area display at 100% width according to the viewport size. Select "No" to follow site width. Only works with wide layout mode.', 'wee-core' ), $dsn, '' ),
					'tb_height'      => array( 'text', __( 'Page Title Bar Height', 'wee-core' ), __( 'Controls the height of the page title bar on desktop. Enter value including any valid CSS unit besides % which does not work for page title bar, ex: 87px. Leave empty for the default value.', 'wee-core' ) ),
					'tb_height_m'    => array( 'text', __( 'Page Title Bar Mobile Height', 'wee-core' ), __( 'Controls the height of the page title bar on mobile. Enter value including any valid CSS unit besides % which does not work for page title bar, ex: 70px. Leave empty for the default value.', 'wee-core' ) ),
					'tb_bg'          => array( 'color', __( 'Page Title Bar Background Color', 'wee-core' ), __( 'Controls the background color of the page title bar. Hex code, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'tb_border'      => array( 'color', __( 'Page Title Bar Borders Color', 'wee-core' ), __( 'Controls the border color of the page title bar. Hex code, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'tb_img'         => array( 'image', __( 'Page Title Bar Background', 'wee-core' ), __( 'Select an image to use for the page title bar background. Currently no default selected. Can be set globally from the Global Options.', 'wee-core' ) ),
					'tb_img_retina'  => array( 'image', __( 'Page Title Bar Background Retina', 'wee-core' ), __( 'Select an image to use for retina devices. Currently no default selected. Can be set globally from the Global Options.', 'wee-core' ) ),
					'tb_img_full'    => array( 'btn', __( '100% Background Image', 'wee-core' ), __( 'Choose to have the background image display at 100%.', 'wee-core' ), $dno, '' ),
					'tb_parallax'    => array( 'btn', __( 'Parallax Background Image', 'wee-core' ), __( 'Choose a parallax scrolling effect for the background image.', 'wee-core' ), $dno, '' ),
				),
			),
			'content'      => array(
				'label'  => __( 'Content', 'wee-core' ),
				'icon'   => 'dashicons-media-text',
				'fields' => array(
					'ct_full'     => array( 'btn', __( 'Use 100% Width Content', 'wee-core' ), __( 'Choose to set this page content to 100% browser width.', 'wee-core' ), $dsn, '' ),
					'ct_pad_full' => array( 'text', __( '100% Width Padding', 'wee-core' ), __( 'Controls the left and right padding for page content when using 100% site width, 100% width page template or 100% width post option. Enter value including any valid CSS unit, ex: 30px.', 'wee-core' ) ),
					'ct_pad'      => array( 'dims', __( 'Content Padding', 'wee-core' ), __( 'In pixels ex: 20px. Leave empty for the default value.', 'wee-core' ), null, 'tb' ),
					'ct_bg'       => array( 'color', __( 'Background Color for Main Content Area', 'wee-core' ), __( 'Controls the background color for the main content area. Hex code, ex: #000. Leave empty for the default value.', 'wee-core' ) ),
					'ct_img'      => array( 'image', __( 'Background Image for Main Content Area', 'wee-core' ), __( 'Select an image to use for the main content area. Currently no default selected. Can be set globally from the Global Options.', 'wee-core' ) ),
					'ct_img_full' => array( 'btn', __( '100% Background Image', 'wee-core' ), __( 'Choose to have the background image display at 100%.', 'wee-core' ), $dno, '' ),
					'ct_repeat'   => array( 'select', __( 'Background Repeat', 'wee-core' ), __( 'Select how the background image repeats.', 'wee-core' ), $rep ),
				),
			),
			'footer'       => array(
				'label'  => __( 'Footer', 'wee-core' ),
				'icon'   => 'dashicons-align-full-width',
				'fields' => array(
					'footer_tpl'     => array( 'select', __( 'Footer Template', 'wee-core' ), __( 'Choose which Wee-Builder footer template displays on this page. Default lets the template conditions decide.', 'wee-core' ), $tpl_f ),
					'footer_widgets' => array( 'btn', __( 'Display Widgets Areas', 'wee-core' ), __( 'Choose to show or hide the footer widget areas.', 'wee-core' ), $dsn, '' ),
					'footer_copy'    => array( 'btn', __( 'Display Copyright Area', 'wee-core' ), __( 'Choose to show or hide the copyright area.', 'wee-core' ), $dsn, '' ),
					'footer_full'    => array( 'btn', __( '100% Footer Width', 'wee-core' ), __( 'Choose to set footer width to 100% of the browser width. Select "No" for site width.', 'wee-core' ), $dsn, '' ),
				),
			),
			'loop_grid'    => array(
				'label'  => __( 'Loop Grid', 'wee-core' ),
				'icon'   => 'dashicons-grid-view',
				'fields' => array(
					'lg_color' => array( 'color', __( 'Card Color', 'wee-core' ), __( 'Controls the accent color of this item\'s card in a Loop Grid. Leave empty for the default value.', 'wee-core' ) ),
					'lg_hl'    => array( 'text', __( 'Highlighted Words', 'wee-core' ), __( 'Type the part of the title to show in the highlight color on this item\'s Loop Grid card, ex: W. Capitals must match; if it appears twice, the last one is used. Leave empty for the default value.', 'wee-core' ) ),
					'lg_hl_color' => array( 'color', __( 'Highlight Color', 'wee-core' ), __( 'Controls the color of the highlighted part of the title. Leave empty to use the Card Color.', 'wee-core' ) ),
					'lg_logo'  => array( 'image', __( 'Logo Image', 'wee-core' ), __( 'Select a logo to show in place of the first-letter tile on this item\'s Loop Grid card. Leave empty for the default value.', 'wee-core' ) ),
					'lg_bg'    => array( 'image', __( 'Background Image', 'wee-core' ), __( 'Select an image for the picture area of this item\'s Loop Grid card. It replaces the large letter. Leave empty for the default value.', 'wee-core' ) ),
				),
			),
			'rail'         => array( // wee-patch-1407: the settings of WeellooW > Extras > Section rail, per page.
				'label'  => __( 'Section Rail', 'wee-core' ),
				'icon'   => 'dashicons-editor-ol',
				'fields' => self::rail_fields(),
			),
			'seo'          => array(
				'label'  => __( 'SEO', 'wee-core' ),
				'icon'   => 'dashicons-search',
				'fields' => array(
					'seo_title'  => array( 'text', __( 'SEO Title', 'wee-core' ), __( 'Insert the SEO title. Inline dynamic data can be used here, incl. {separator}.', 'wee-core' ) ),
					'seo_desc'   => array( 'textarea', __( 'Meta Description', 'wee-core' ), __( 'Insert your post meta description. Inline dynamic data can be used here, incl. {separator}.', 'wee-core' ) ),
					'seo_og'     => array( 'image', __( 'Open Graph Image', 'wee-core' ), __( 'Upload an image to be used as open graph image tag.', 'wee-core' ) ),
					'seo_index'  => array( 'btn', __( 'Index Page', 'wee-core' ), __( 'Controls the robots "index" directive for this page. "Auto" defers to WordPress or any active SEO plugin. "No" explicitly adds noindex, preventing this page from appearing in search results.', 'wee-core' ), array( '' => __( 'Auto', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) ), '' ),
					'seo_follow' => array( 'btn', __( 'Follow Links', 'wee-core' ), __( 'Controls the robots "follow" directive for this page. "Auto" defers to WordPress or any active SEO plugin. "No" explicitly adds nofollow, instructing crawlers not to follow links on this page.', 'wee-core' ), array( '' => __( 'Auto', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) ), '' ),
				),
			),
			'code_fields'  => array(
				'label'  => __( 'Code Fields', 'wee-core' ),
				'icon'   => 'dashicons-editor-code',
				'fields' => array(
					'code_track'      => array( 'code', __( 'Tracking Code', 'wee-core' ), __( 'Paste your tracking code here. This will be added into the header template of your theme. Place code inside <script> tags.', 'wee-core' ) ),
					'code_head'       => array( 'code', __( 'Space Before </head>', 'wee-core' ), __( 'Only accepts JavaScript code wrapped with <script> tags and HTML markup that is valid inside the <head> tag.', 'wee-core' ) ),
					'code_body_open'  => array( 'code', __( 'Space After <body>', 'wee-core' ), __( 'Only accepts JavaScript code, wrapped with <script> tags and valid HTML markup inside the <body> tag.', 'wee-core' ) ),
					'code_body_close' => array( 'code', __( 'Space Before </body>', 'wee-core' ), __( 'Only accepts JavaScript code, wrapped with <script> tags and valid HTML markup inside the <body> tag.', 'wee-core' ) ),
				),
			),
		);

		/**
		 * Add tabs or fields.
		 *
		 * @param array<string,array<string,mixed>> $schema Tabs.
		 */
		self::$schema = (array) apply_filters( 'weelloow_page_options_schema', $schema );

		return self::$schema;
	}

	/** @return array<string,array<int,mixed>> Section Rail tab. wee-patch-1407 */
	private static function rail_fields(): array {
		$def = __( 'Default', 'wee-core' );
		$yn  = array( '' => $def, 'yes' => __( 'Yes', 'wee-core' ), 'no' => __( 'No', 'wee-core' ) );
		$yes = static function ( string $label ) use ( $yn ): array {
			return array( 'btn', $label, '', $yn, '' );
		};
		$txt = static function ( string $label, string $desc = '' ): array {
			return array( 'text', $label, $desc ? $desc : __( 'Leave empty for the default value.', 'wee-core' ) );
		};
		$col = static function ( string $label ): array {
			return array( 'color', $label, __( 'Leave empty for the default value.', 'wee-core' ) );
		};
		$font = array( '' => $def );

		if ( class_exists( '\\WeeBuilder\\Extras\\Settings' ) ) {
			$font = array( '' => $def ) + array_diff_key( \WeeBuilder\Extras\Settings::fonts(), array( '' => '' ) );
		}

		return array(
			'rail'                => array( 'btn', __( 'Section Rail', 'wee-core' ), __( 'Default follows WeellooW > Extras > Section rail.', 'wee-core' ), array( '' => $def, 'yes' => __( 'On', 'wee-core' ), 'no' => __( 'Off', 'wee-core' ) ), '' ),
			'rail_width'          => $txt( __( 'Rail Width', 'wee-core' ), __( 'In pixels, 40 to 120. Leave empty for the default value.', 'wee-core' ) ),
			'rail_percent'        => $yes( __( 'Show The Percent Counter', 'wee-core' ) ),
			'rail_title'          => $yes( __( 'Show The Current Section Title', 'wee-core' ) ),
			'rail_auto'           => $yes( __( 'Detect The Sections From The Page', 'wee-core' ) ),
			'rail_sections'       => array( 'textarea', __( 'Sections', 'wee-core' ), __( 'One per line: Label | #anchor. Leave empty for the default value.', 'wee-core' ) ),
			'rail_line_color'     => $col( __( 'Ruler Line Color', 'wee-core' ) ),
			'rail_accent_color'   => $col( __( 'Marker And Percent Color', 'wee-core' ) ),
			'rail_active_color'   => $col( __( 'Hover And Active Name Color', 'wee-core' ) ),
			'rail_font'           => array( 'select', __( 'Font', 'wee-core' ), '', $font ),
			'rail_font_size'      => $txt( __( 'Font Size', 'wee-core' ), __( 'In pixels. Leave empty for the default value.', 'wee-core' ) ),
			'rail_font_weight'    => array( 'select', __( 'Font Weight', 'wee-core' ), '', array( '' => $def, '300' => 'Light 300', '400' => 'Regular 400', '500' => 'Medium 500', '600' => 'Semibold 600', '700' => 'Bold 700', '800' => 'Extra bold 800' ) ),
			'rail_letter_spacing' => $txt( __( 'Letter Spacing', 'wee-core' ), __( 'Hundredths of an em. Leave empty for the default value.', 'wee-core' ) ),
			'rail_text_case'      => array( 'select', __( 'Text Case', 'wee-core' ), '', array( '' => $def, 'uppercase' => __( 'Uppercase', 'wee-core' ), 'none' => __( 'As typed', 'wee-core' ), 'capitalize' => __( 'Capitalize', 'wee-core' ) ) ),
			'rail_ruler'          => $yes( __( 'Show The Ruler', 'wee-core' ) ),
			'rail_side'           => array( 'btn', __( 'Ruler Position', 'wee-core' ), '', array( '' => $def, 'left' => __( 'Left', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '' ),
			'rail_ruler_zoom'     => $yes( __( 'Zoom To A Full-Page Overview On Hover', 'wee-core' ) ),
			'rail_hide_scrollbar' => $yes( __( 'Hide The Browser Scrollbar', 'wee-core' ) ),
			'rail_fly'            => $yes( __( 'Flying Text', 'wee-core' ) ),
			'rail_hero'           => $yes( __( 'Hero Wordmark Flight', 'wee-core' ) ),
			'rail_hero_anchor'    => $txt( __( 'Hero Word Anchor', 'wee-core' ), __( 'The CSS ID of the big word. Leave empty for the default value.', 'wee-core' ) ),
		);
	}

	/** @return array<int,string> */
	private static function post_types(): array {
		return array_values( array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) ) );
	}

	/** @return array<string,array<string,mixed>> Tabs that apply to a post type. */
	private static function tabs_for( string $type ): array {
		return array_filter(
			self::schema(),
			static function ( array $tab ) use ( $type ): bool {
				return ! isset( $tab['types'] ) || in_array( $type, (array) $tab['types'], true );
			}
		);
	}

	public static function add_box(): void {
		foreach ( self::post_types() as $type ) {
			add_meta_box( 'weelloow_page_options', '<img class="wee-po-logo" src="' . esc_url( plugins_url( 'assets/wee-logo-color.png', WEE_CORE_PATH . 'wee-core.php' ) ) . '" alt="" width="50" height="25" style="height:25px;width:auto"><span class="wee-po-title">' . esc_html__( 'Page Options', 'wee-core' ) . '</span>', array( self::class, 'render' ), $type, 'normal', \WeeCore\Options\Parity\PortfolioMeta::TYPE === $type ? 'high' : 'low' ); // A project's Page Options sit right under the editor, like Avada.
		}
	}

	public static function assets( string $hook ): void {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'weelloow-page-options', plugins_url( 'assets/page-options.css', WEE_CORE_PATH . 'wee-core.php' ), array( 'dashicons' ), (string) filemtime( WEE_CORE_PATH . 'assets/page-options.css' ) );
		wp_enqueue_script( 'weelloow-page-options', plugins_url( 'assets/page-options.js', WEE_CORE_PATH . 'wee-core.php' ), array(), (string) filemtime( WEE_CORE_PATH . 'assets/page-options.js' ), true );
		wp_localize_script( 'weelloow-page-options', 'weelloowPO', array( 'ajax' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'weelloow_po_sets' ) ) );
	}

	/**
	 * Published Wee-Builder Pro templates of a type, for the per-page choice. Empty choice = default.
	 *
	 * @param string $type Template type (header|footer).
	 * @return array<string,string>
	 */
	private static function tpl_options( string $type ): array {
		$out = array( '' => __( 'Default', 'wee-core' ) );

		if ( ! class_exists( '\\WeeBuilderPro\\Templates\\PostType' ) ) {
			return $out;
		}

		$ids = get_posts(
			array(
				'post_type'        => \WeeBuilderPro\Templates\PostType::NAME,
				'post_status'      => 'publish',
				'numberposts'      => 100,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'orderby'          => 'title',
				'order'            => 'ASC',
				'meta_key'         => \WeeBuilderPro\Templates\PostType::META_TYPE, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'       => $type, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);

		foreach ( $ids as $id ) {
			$out[ (string) $id ] = get_the_title( (int) $id ) . ' (#' . (int) $id . ')';
		}

		return $out;
	}

	/** @return array<string,string> Saved values for a post. */
	public static function values( int $post_id ): array {
		$raw = get_post_meta( $post_id, self::META, true );

		return is_array( $raw ) ? array_map( 'strval', $raw ) : array();
	}

	public static function render( \WP_Post $post ): void {
		$vals = self::values( $post->ID );
		$tabs = self::tabs_for( $post->post_type );
		$old  = (string) get_post_meta( $post->ID, \WeeCore\Options\Parity\PageSlider::META, true ); // pre-905 "Page Slider" box: carry it into the Sliders tab.

		if ( ! isset( $vals['slider_code'] ) && '' !== trim( $old ) ) {
			$vals['slider_code'] = $old;
			$vals['slider_type'] = 'code';
		}

		if ( '1' === (string) get_post_meta( $post->ID, '_wee_rail', true ) ) {
			$vals['rail'] = 'yes'; // Section rail meta of Wee Builder.
		}

		wp_nonce_field( self::NONCE, self::NONCE );
		echo '<div class="wee-po" data-wee-po data-post="' . (int) $post->ID . '"><ul class="wee-po__tabs" role="tablist">';
		$pf    = \WeeCore\Options\Parity\PortfolioMeta::TYPE === $post->post_type; // A project gets its own options as the first tab.
		$first = true;

		if ( $pf ) {
			echo '<li><button type="button" role="tab" class="wee-po__tab is-active" data-tab="portfolio" aria-selected="true"><span class="dashicons dashicons-portfolio"></span>' . esc_html__( 'Portfolio', 'wee-core' ) . '</button></li>';
			$first = false;
		}

		foreach ( $tabs as $id => $tab ) {
			echo '<li><button type="button" role="tab" class="wee-po__tab' . ( $first ? ' is-active' : '' ) . '" data-tab="' . esc_attr( $id ) . '" aria-selected="' . ( $first ? 'true' : 'false' ) . '"><span class="dashicons ' . esc_attr( (string) $tab['icon'] ) . '"></span>' . esc_html( $tab['label'] ) . '</button></li>';
			$first = false;
		}

		echo '<li><button type="button" role="tab" class="wee-po__tab" data-tab="io" aria-selected="false"><span class="dashicons dashicons-database-import"></span>' . esc_html__( 'Import / Export', 'wee-core' ) . '</button></li></ul><div class="wee-po__panels">';
		$first = true;

		if ( $pf ) {
			echo '<div class="wee-po__panel is-active" role="tabpanel" data-panel="portfolio">';
			\WeeCore\Options\Parity\PortfolioMeta::panel( $post );
			echo '</div>';
			$first = false;
		}

		foreach ( $tabs as $id => $tab ) {
			echo '<div class="wee-po__panel' . ( $first ? ' is-active' : '' ) . '" role="tabpanel" data-panel="' . esc_attr( $id ) . '">';
			foreach ( $tab['fields'] as $key => $f ) {
				self::field( (string) $key, $f, $vals[ $key ] ?? '' );
			}
			echo '</div>';
			$first = false;
		}

		self::io_panel();
		echo '</div></div>';
	}

	private static function io_row( string $title, string $desc, string $control_html ): void {
		echo '<div class="wee-po__row"><div class="wee-po__label"><strong>' . esc_html( $title ) . '</strong><span>' . esc_html( $desc ) . '</span></div><div class="wee-po__control">' . $control_html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- caller escapes every part.
	}

	private static function io_panel(): void {
		$sets = get_option( self::SETS, array() );
		$sets = is_array( $sets ) ? $sets : array();

		echo '<div class="wee-po__panel" role="tabpanel" data-panel="io">';
		self::io_row( __( 'Save Page Options', 'wee-core' ), __( 'Save your current Page Options as a custom set to be reused on any page or post that utilizes Page Options.', 'wee-core' ), '<input type="text" data-wee-po-setname placeholder="' . esc_attr__( 'Enter a name', 'wee-core' ) . '"> <button type="button" class="button button-primary" data-wee-po-saveset>' . esc_html__( 'Save', 'wee-core' ) . '</button>' );
		$opts = '<option value="">' . esc_html__( 'Select A Page Option Set', 'wee-core' ) . '</option>';

		foreach ( array_keys( $sets ) as $name ) {
			$opts .= '<option value="' . esc_attr( (string) $name ) . '">' . esc_html( (string) $name ) . '</option>';
		}

		self::io_row( __( 'Manage Page Options', 'wee-core' ), __( 'Select a set of saved Page Options, then choose to import or delete them.', 'wee-core' ), '<select data-wee-po-sets>' . $opts . '</select> <button type="button" class="button" data-wee-po-loadset>' . esc_html__( 'Import', 'wee-core' ) . '</button> <button type="button" class="button" data-wee-po-delset>' . esc_html__( 'Delete', 'wee-core' ) . '</button>' );
		self::io_row( __( 'Export Page Options', 'wee-core' ), __( 'Click the export button to export your current set of Page Options as a JSON file.', 'wee-core' ), '<button type="button" class="button" data-wee-po-export>' . esc_html__( 'Export', 'wee-core' ) . '</button>' );
		self::io_row( __( 'Import Page Options', 'wee-core' ), __( 'Click Import to select a set of Page Options (JSON file) to be used.', 'wee-core' ), '<input type="file" accept="application/json,.json" data-wee-po-file> <button type="button" class="button" data-wee-po-import>' . esc_html__( 'Import', 'wee-core' ) . '</button>' );
		echo '</div>';
	}

	/**
	 * @param array<int,mixed> $f Field definition.
	 */
	/**
	 * Draw rows with the same controls as the tabs (the Portfolio tab of a project uses it).
	 *
	 * @param array<string,array<int,mixed>> $fields Field definitions.
	 * @param array<string,string>           $vals   Saved values by key.
	 */
	public static function rows( array $fields, array $vals ): void {
		foreach ( $fields as $key => $f ) {
			self::field( (string) $key, $f, (string) ( $vals[ $key ] ?? '' ) );
		}
	}

	private static function field( string $key, array $f, string $val ): void {
		$pf   = 0 === strpos( $key, 'pf_' ); // Portfolio tab: saved by PortfolioMeta, as before.
		$name = $pf ? 'weelloow_pf[' . substr( $key, 3 ) . ']' : 'weelloow_po[' . $key . ']';
		$def  = $pf ? \WeeCore\Options\Parity\PortfolioMeta::default_label( substr( $key, 3 ) ) : self::dflt( $key );
		$desc = (string) ( $f[2] ?? '' );

		if ( in_array( $f[0], array( 'btn', 'select' ), true ) && '' !== $def ) {
			/* translators: %s: the theme option value. */
			$desc .= ' ' . sprintf( __( 'Default currently set to %s.', 'wee-core' ), $def );
		}

		echo '<div class="wee-po__row" data-key="' . esc_attr( $key ) . '"><div class="wee-po__label"><strong>' . esc_html( (string) $f[1] ) . '</strong>' . ( '' !== $desc ? '<span>' . esc_html( $desc ) . '</span>' : '' ) . '</div><div class="wee-po__control">';

		switch ( $f[0] ) {
			case 'btn':
				$cur = '' === $val ? (string) ( $f[4] ?? '' ) : $val;
				echo '<div class="wee-po__seg" role="radiogroup" data-def="' . esc_attr( (string) ( $f[4] ?? '' ) ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
				foreach ( (array) $f[3] as $v => $l ) {
					$on = (string) $v === $cur;
					echo '<button type="button" role="radio" data-v="' . esc_attr( (string) $v ) . '" aria-checked="' . ( $on ? 'true' : 'false' ) . '" class="' . ( $on ? 'is-on' : '' ) . ( in_array( (string) $v, array( 'no', 'hide', 'off' ), true ) ? ' is-neg' : '' ) . '">' . esc_html( (string) $l ) . '</button>';
				}
				echo '</div>';
				break;
			case 'select':
			case 'menu':
				$opts = 'menu' === $f[0] ? self::menus() : (array) $f[3];
				echo '<select name="' . esc_attr( $name ) . '">';
				foreach ( $opts as $v => $l ) {
					echo '<option value="' . esc_attr( (string) $v ) . '"' . selected( (string) $v, $val, false ) . '>' . esc_html( (string) $l ) . '</option>';
				}
				echo '</select>';
				break;
			case 'color':
				echo '<span class="wee-po__color"><input type="color" value="' . esc_attr( preg_match( '/^#[0-9a-f]{6}$/i', $val ) ? $val : '#000000' ) . '" data-wee-po-color><input type="text" class="wee-po__hex" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr__( 'Default', 'wee-core' ) . '" maxlength="40"></span><a href="#" class="wee-po__reset" data-wee-po-clear>' . esc_html__( 'Reset to default.', 'wee-core' ) . '</a> <span class="wee-po__using">' . esc_html__( 'Using default value.', 'wee-core' ) . '</span>';
				break;
			case 'image':
				echo '<span class="wee-po__image"><input type="text" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '"><button type="button" class="button" data-wee-po-media>' . esc_html__( 'Browse', 'wee-core' ) . '</button></span>';
				break;
			case 'dims':
				$p  = explode( '|', $val . '|' );
				$tb = 'tb' === ( $f[4] ?? '' );
				echo '<span class="wee-po__dims"><span class="wee-po__dim"><span class="wee-po__addon ' . ( $tb ? 'dashicons dashicons-arrow-up-alt' : 'wee-po__addon--lr' ) . '"></span><input type="text" data-wee-po-dim="0" value="' . esc_attr( $p[0] ) . '"></span><span class="wee-po__dim"><span class="wee-po__addon ' . ( $tb ? 'dashicons dashicons-arrow-down-alt' : 'wee-po__addon--ud' ) . '"></span><input type="text" data-wee-po-dim="1" value="' . esc_attr( $p[1] ) . '"></span><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '"></span>';
				break;
			case 'vis':
				$on = '' === $val ? array( 'small', 'medium', 'large' ) : explode( ',', $val );
				echo '<div class="wee-po__vis"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
				foreach ( array( 'small' => __( 'Small Screen', 'wee-core' ), 'medium' => __( 'Medium Screen', 'wee-core' ), 'large' => __( 'Large Screen', 'wee-core' ) ) as $v => $l ) {
					$chk = in_array( $v, $on, true );
					echo '<span class="wee-po__vrow"><button type="button" role="switch" class="wee-po__switch' . ( $chk ? ' is-on' : '' ) . '" aria-checked="' . ( $chk ? 'true' : 'false' ) . '" data-v="' . esc_attr( $v ) . '"><span></span></button> ' . esc_html( $l ) . '</span>';
				}
				echo '</div>';
				break;
			case 'switch':
				echo '<span class="wee-po__sw"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '"><button type="button" role="switch" class="wee-po__switch' . ( 'yes' === $val ? ' is-on' : '' ) . '" aria-checked="' . ( 'yes' === $val ? 'true' : 'false' ) . '"><span></span></button></span>';
				break;
			case 'textarea':
			case 'code':
				echo ( 'seo_desc' === $key ? '<span class="wee-po__ta" data-max="500">' : '' ) . '<textarea class="' . ( 'code' === $f[0] ? 'wee-po__code' : '' ) . '" rows="' . ( 'code' === $f[0] ? 6 : 8 ) . '" name="' . esc_attr( $name ) . '"' . ( 'code' === $f[0] && ! current_user_can( 'unfiltered_html' ) ? ' readonly' : '' ) . '>' . esc_textarea( $val ) . '</textarea>' . ( 'seo_desc' === $key ? '<em class="wee-po__count">0 / 500</em></span>' : '' );
				break;
			default:
				echo '<input type="text" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
		}

		echo '</div></div>';
	}

	/**
	 * Clean one value by field type.
	 *
	 * @param array<int,mixed> $f Field definition.
	 * @param mixed            $v Raw value (not slashed).
	 */
	public static function clean( array $f, $v, string $key = '' ): string {
		$v = is_string( $v ) ? trim( $v ) : '';

		switch ( $f[0] ) {
			case 'btn':
				return '' !== $v && isset( $f[3][ $v ] ) ? $v : '';
			case 'select':
				if ( 'slider_type' === $key && 'no' === $v ) {
					return '';
				}

				return isset( $f[3][ $v ] ) && ! in_array( $v, array( '', 'default', '0' ), true ) ? $v : '';
			case 'menu':
				return 'default' !== $v && isset( self::menus()[ $v ] ) ? $v : '';
			case 'color':
				return preg_match( '/^(#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})|rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\))$/i', $v ) ? $v : '';
			case 'image':
				return esc_url_raw( $v );
			case 'dims':
				$parts = array_slice( array_pad( explode( '|', $v ), 2, '' ), 0, 2 );
				$parts = array_map(
					static function ( string $p ): string {
						$p = trim( $p );

						return preg_match( '/^(auto|\d{1,4}(\.\d+)?(px|%|em|rem|vw|vh)?)$/', $p ) ? $p : '';
					},
					$parts
				);

				return '' === $parts[0] && '' === $parts[1] ? '' : implode( '|', $parts );
			case 'vis':
				$keep = array_values( array_intersect( array( 'small', 'medium', 'large' ), explode( ',', $v ) ) );

				return 3 === count( $keep ) ? '' : implode( ',', $keep );
			case 'switch':
				return 'yes' === $v ? 'yes' : '';
			case 'textarea':
				return sanitize_textarea_field( $v );
			case 'code':
				return current_user_can( 'unfiltered_html' ) ? $v : '';
			default:
				return sanitize_text_field( $v );
		}
	}

	/** @param mixed $post Post. */
	public static function save( int $post_id, $post ): void {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) ), self::NONCE ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array();

		foreach ( self::schema() as $tab ) {
			foreach ( $tab['fields'] as $key => $f ) {
				$fields[ (string) $key ] = $f;
			}
		}

		$src = isset( $_POST['weelloow_po'] ) && is_array( $_POST['weelloow_po'] ) ? wp_unslash( $_POST['weelloow_po'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$out = array();

		foreach ( $fields as $key => $f ) {
			$val = isset( $src[ $key ] ) && is_scalar( $src[ $key ] ) ? self::clean( $f, (string) $src[ $key ], $key ) : '';

			if ( '' !== $val ) {
				$out[ $key ] = $val;
			}
		}

		if ( 'yes' === ( $out['rail'] ?? '' ) ) {
			update_post_meta( $post_id, '_wee_rail', '1' );
		} else {
			delete_post_meta( $post_id, '_wee_rail' );
		}

		if ( array() === $out ) {
			delete_post_meta( $post_id, self::META );
		} else {
			update_post_meta( $post_id, self::META, $out );
		}
	}

	/** Saved option sets (Save / Manage Page Options). */
	public static function ajax_sets(): void {
		check_ajax_referer( 'weelloow_po_sets', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( null, 403 );
		}

		$sets = get_option( self::SETS, array() );
		$sets = is_array( $sets ) ? $sets : array();
		$do   = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';

		if ( 'save' === $do && '' !== $name ) {
			$json          = isset( $_POST['values'] ) ? json_decode( (string) wp_unslash( $_POST['values'] ), true ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$sets[ $name ] = is_array( $json ) ? array_map( 'strval', array_filter( $json, 'is_scalar' ) ) : array();
			update_option( self::SETS, $sets, false );
		} elseif ( 'delete' === $do && isset( $sets[ $name ] ) ) {
			unset( $sets[ $name ] );
			update_option( self::SETS, $sets, false );
		} elseif ( 'load' === $do ) {
			wp_send_json_success( array( 'values' => $sets[ $name ] ?? array() ) );
		}

		wp_send_json_success( array( 'names' => array_keys( $sets ) ) );
	}

	/** Options for the page being shown, or array() when there are none. @return array<string,string> */
	public static function current(): array {
		return is_singular() ? self::values( (int) get_queried_object_id() ) : array();
	}

	/** @param mixed $classes Body classes. @return mixed */
	public static function body_class( $classes ) {
		$o = self::current();

		if ( array() === $o || ! is_array( $classes ) ) {
			return $classes;
		}

		$classes[] = 'weelloow-pg-' . (int) get_queried_object_id();

		if ( isset( $o['layout'] ) ) {
			$classes   = array_diff( $classes, array( 'weelloow-wide', 'weelloow-boxed' ) );
			$classes[] = 'boxed' === $o['layout'] ? 'weelloow-boxed' : 'weelloow-wide';
		}

		return $classes;
	}

	/** CSS length: a bare number is px; otherwise a short CSS length. */
	private static function len( string $v ): string {
		$v = trim( $v );

		if ( is_numeric( $v ) ) {
			return (int) $v . 'px';
		}

		return preg_match( '/^\d{1,4}(\.\d+)?(px|em|rem|vw|vh)$/', $v ) ? $v : '';
	}

	/** Image background declarations. */
	private static function bgimg( string $url, string $full, string $repeat ): string {
		$d = 'background-image:url("' . esc_url( $url ) . '")';

		if ( 'yes' === $full ) {
			$d .= ';background-size:cover;background-position:center;background-repeat:no-repeat';
		} elseif ( '' !== $repeat && 'default' !== $repeat ) {
			$d .= ';background-repeat:' . $repeat;
		}

		return $d;
	}

	public static function print_css(): void {
		$o = self::current();

		if ( array() === $o ) {
			return;
		}

		$id  = (int) get_queried_object_id();
		$b   = 'html body.weelloow-pg-' . $id . '.weelloow-pg-' . $id; // two classes: wins over the theme's body:not() rules without !important.
		$css = '';
		$no  = static function ( string $k ) use ( $o ): bool {
			return isset( $o[ $k ] ) && 'no' === $o[ $k ];
		};
		$yes = static function ( string $k ) use ( $o ): bool {
			return isset( $o[ $k ] ) && 'yes' === $o[ $k ];
		};
		$m   = '@media(max-width:781px){';

		// Layout tab. A boxed page on a wide site needs the theme's boxed rules too (patch 903).
		if ( isset( $o['layout'] ) && 'boxed' === $o['layout'] && 'boxed' !== Store::get( 'layout', 'layout' ) ) {
			$shadows = array( 'none' => 'none', 'light' => '0 0 20px rgba(0,0,0,.12)', 'medium' => '0 0 40px rgba(0,0,0,.22)', 'heavy' => '0 0 60px rgba(0,0,0,.4)' );
			$width   = Store::get( 'layout', 'site_width' );
			$css    .= '' !== $width ? $b . '.weelloow-boxed{box-sizing:border-box;max-width:' . $width . ';margin:' . Store::get( 'layout', 'boxed_top' ) . ' auto ' . Store::get( 'layout', 'boxed_bottom' ) . ';box-shadow:' . ( $shadows[ Store::get( 'layout', 'boxed_shadow' ) ] ?? 'none' ) . '}' : '';
		}

		if ( isset( $o['bg_color'] ) ) {
			$css .= $b . ',' . $b . '.weelloow-boxed{background-color:' . $o['bg_color'] . '}';
		}

		if ( isset( $o['bg_image'] ) ) {
			$css .= $b . ',' . $b . '.weelloow-boxed{' . self::bgimg( $o['bg_image'], $o['bg_full'] ?? '', $o['bg_repeat'] ?? '' ) . '}';
		}

		// Header tab.
		if ( $no( 'header_show' ) ) {
			$css .= $b . ' .wee-theme-header,' . $b . ' .weelloow-header{display:none}';
		}

		if ( $yes( 'header_full' ) ) {
			$css .= $b . ' .wee-theme-header .wee-container,' . $b . ' .weelloow-header__inner{max-width:none}';
		} elseif ( $no( 'header_full' ) ) {
			$css .= $b . ' .wee-theme-header .wee-container,' . $b . ' .weelloow-header__inner{max-width:var(--weelloow-site-width,1200px);margin-left:auto;margin-right:auto}';
		}

		$hsel = $b . ' .wee-theme-header,' . $b . ' .wee-theme-header>*,' . $b . ' .weelloow-header';

		if ( isset( $o['header_bg'] ) ) {
			$css .= $hsel . '{background-color:' . $o['header_bg'] . '}';
		}

		if ( isset( $o['header_bg_m'] ) ) {
			$css .= $m . $hsel . '{background-color:' . $o['header_bg_m'] . '}}';
		}

		if ( isset( $o['header_img'] ) ) {
			$css .= $hsel . '{' . self::bgimg( $o['header_img'], $o['header_img_full'] ?? '', $o['header_repeat'] ?? '' ) . '}';
		}

		// Page Title Bar tab.
		$tb = $b . ' .weelloow-titlebar';

		if ( isset( $o['tb_show'] ) && 'no' === $o['tb_show'] ) {
			$css .= $tb . '{display:none}';
		}

		if ( isset( $o['tb_show'] ) && 'yes_without_bar' === $o['tb_show'] ) {
			$css .= $tb . '{background:none;border:0;min-height:0}';
		}

		if ( isset( $o['tb_bc'] ) ) {
			$css .= 'none' === $o['tb_bc'] ? $tb . ' .weelloow-titlebar__extra{display:none}' : '';
			$css .= 'search' === $o['tb_bc'] ? $tb . ' .weelloow-breadcrumbs{display:none}' : '';
			$css .= 'breadcrumbs' === $o['tb_bc'] ? $tb . ' .weelloow-titlebar__search{display:none}' : '';
		}

		if ( isset( $o['tb_headings'] ) && 'hide' === $o['tb_headings'] ) {
			$css .= $tb . ' .weelloow-titlebar__text{display:none}';
		}

		if ( isset( $o['tb_align'] ) ) {
			$css .= $tb . '{text-align:' . $o['tb_align'] . '}' . $tb . ' .weelloow-titlebar__inner{justify-content:' . ( 'left' === $o['tb_align'] ? 'flex-start' : ( 'right' === $o['tb_align'] ? 'flex-end' : 'center' ) ) . '}';
		}

		$ts   = isset( $o['tb_title_size'] ) ? self::len( $o['tb_title_size'] ) : '';
		$css .= '' !== $ts ? $tb . ' .weelloow-titlebar__title{font-size:' . $ts . '}' : '';
		$css .= isset( $o['tb_title_color'] ) ? $tb . ' .weelloow-titlebar__title{color:' . $o['tb_title_color'] . '}' : '';
		$tl   = isset( $o['tb_line'] ) ? preg_replace( '/[^0-9a-z.%]/i', '', $o['tb_line'] ) : '';
		$css .= '' !== $tl ? $tb . ' .weelloow-titlebar__title{line-height:' . $tl . '}' : '';
		$ss   = isset( $o['tb_sub_size'] ) ? self::len( $o['tb_sub_size'] ) : '';
		$css .= '' !== $ss ? $tb . ' .weelloow-titlebar__sub{font-size:' . $ss . '}' : '';
		$css .= isset( $o['tb_sub_color'] ) ? $tb . ' .weelloow-titlebar__sub{color:' . $o['tb_sub_color'] . '}' : '';

		if ( $yes( 'tb_full' ) ) {
			$css .= $tb . ' .weelloow-titlebar__inner{max-width:none}';
		} elseif ( $no( 'tb_full' ) ) {
			$css .= $tb . ' .weelloow-titlebar__inner{max-width:var(--weelloow-site-width,1200px);margin-left:auto;margin-right:auto}';
		}

		$th   = isset( $o['tb_height'] ) ? self::len( $o['tb_height'] ) : '';
		$css .= '' !== $th ? $tb . '{min-height:' . $th . '}' : '';
		$tm   = isset( $o['tb_height_m'] ) ? self::len( $o['tb_height_m'] ) : '';
		$css .= '' !== $tm ? $m . $tb . '{min-height:' . $tm . '}}' : '';
		$css .= isset( $o['tb_bg'] ) ? $tb . '{background-color:' . $o['tb_bg'] . '}' : '';
		$css .= isset( $o['tb_border'] ) ? $tb . '{border-color:' . $o['tb_border'] . '}' : '';

		if ( isset( $o['tb_img'] ) ) {
			$css .= $tb . '{' . self::bgimg( $o['tb_img'], $o['tb_img_full'] ?? '', '' ) . ( $yes( 'tb_parallax' ) ? ';background-attachment:fixed' : '' ) . '}';

			if ( isset( $o['tb_img_retina'] ) ) {
				$css .= '@media(-webkit-min-device-pixel-ratio:2),(min-resolution:192dpi){' . $tb . '{background-image:url("' . esc_url( $o['tb_img_retina'] ) . '")}}';
			}
		}

		// Content tab.
		$mn = $b . ' main.wp-block-group';

		if ( $yes( 'ct_full' ) ) {
			$pad  = isset( $o['ct_pad_full'] ) ? self::len( $o['ct_pad_full'] ) : '';
			$css .= $mn . '{max-width:none;padding-left:' . ( '' !== $pad ? $pad : '0' ) . ';padding-right:' . ( '' !== $pad ? $pad : '0' ) . '}';
		} elseif ( $no( 'ct_full' ) ) {
			$css .= $mn . '{max-width:var(--weelloow-site-width,1200px);margin-left:auto;margin-right:auto}';
		}

		if ( isset( $o['ct_pad'] ) ) {
			$p    = explode( '|', $o['ct_pad'] . '|' );
			$pt   = self::len( $p[0] );
			$pb   = self::len( $p[1] );
			$css .= '' !== $pt ? $mn . '{padding-top:' . $pt . '}' : '';
			$css .= '' !== $pb ? $mn . '{padding-bottom:' . $pb . '}' : '';
		}

		$css .= isset( $o['ct_bg'] ) ? $mn . '{background-color:' . $o['ct_bg'] . '}' : '';
		$css .= isset( $o['ct_img'] ) ? $mn . '{' . self::bgimg( $o['ct_img'], $o['ct_img_full'] ?? '', $o['ct_repeat'] ?? '' ) . '}' : '';

		// Footer tab.
		if ( $no( 'footer_widgets' ) ) {
			$css .= $b . ' .weelloow-footer__widgets,' . $b . ' .weelloow-footer-widgets{display:none}';
		}

		if ( $no( 'footer_copy' ) ) {
			$css .= $b . ' .weelloow-copyright{display:none}';
		}

		if ( $yes( 'footer_full' ) ) {
			$css .= $b . ' .wee-theme-footer .wee-container,' . $b . ' .weelloow-footer__inner{max-width:none}';
		} elseif ( $no( 'footer_full' ) ) {
			$css .= $b . ' .wee-theme-footer .wee-container,' . $b . ' .weelloow-footer__inner{max-width:var(--weelloow-site-width,1200px);margin-left:auto;margin-right:auto}';
		}

		// Post tab (single posts).
		$hide = array(
			'post_nav'      => array( '.wee-post-nav', '.post-navigation', '.wp-block-post-navigation-link' ),
			'post_meta'     => array( '.wee-post-meta', '.wp-block-post-date', '.wp-block-post-author' ),
			'post_share'    => array( '.weelloow-share', '.wee-share' ),
			'post_author'   => array( '.weelloow-author', '.wee-author-box' ),
			'post_related'  => array( '.weelloow-related' ),
			'post_comments' => array( '.wee-comments', '#comments', '.wp-block-comments' ),
		);

		foreach ( $hide as $k => $sels ) {
			if ( isset( $o[ $k ] ) && 'hide' === $o[ $k ] ) {
				$css .= implode( ',', array_map( static fn( string $s ): string => $b . ' ' . $s, $sels ) ) . '{display:none}';
			}
		}

		if ( $no( 'post_featured' ) ) {
			$css .= $b . ' .wee-featured-image,' . $b . ' .wp-block-post-featured-image{display:none}';
		}

		if ( isset( $o['post_dims'] ) ) {
			$d    = explode( '|', $o['post_dims'] . '|' );
			$css .= $b . ' .wee-featured-image img,' . $b . ' .wp-block-post-featured-image img{' . ( '' !== $d[0] ? 'width:' . $d[0] . ';' : '' ) . ( '' !== $d[1] ? 'height:' . $d[1] . ';' : '' ) . '}';
		}

		if ( '' !== $css ) {
			echo '<style id="weelloow-page-options-css">' . str_replace( '</', '<\/', $css ) . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- colors, lengths and URLs are validated on save.
		}
	}

	/** Video Embed Code (Post tab): shown above the post content on the single post. @param mixed $content Content. @return mixed */
	public static function video( $content ) {
		$o = self::current();

		if ( ! is_string( $content ) || ! isset( $o['post_video'] ) || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		return '<div class="weelloow-post-video">' . wp_kses( $o['post_video'], array( 'iframe' => array( 'src' => true, 'width' => true, 'height' => true, 'allow' => true, 'allowfullscreen' => true, 'frameborder' => true, 'title' => true, 'loading' => true ) ) ) . '</div>' . $content;
	}

	public static function print_code(): void {
		$o = self::current();

		foreach ( array( 'code_track', 'code_head' ) as $k ) {
			if ( isset( $o[ $k ] ) ) {
				echo $o[ $k ] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- only saved by users who can post unfiltered HTML.
			}
		}
	}

	public static function print_body_open(): void {
		$o = self::current();

		if ( isset( $o['code_body_open'] ) ) {
			echo $o['code_body_open'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	public static function print_body_close(): void {
		$o = self::current();

		if ( isset( $o['code_body_close'] ) ) {
			echo $o['code_body_close'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/** Inline dynamic data: {separator}, {title}, {sitename}. */
	private static function dyn( string $s ): string {
		$sep = (string) apply_filters( 'document_title_separator', '-' );

		return strtr( $s, array( '{separator}' => $sep, '{title}' => wp_strip_all_tags( get_the_title( (int) get_queried_object_id() ) ), '{sitename}' => get_bloginfo( 'name' ) ) );
	}

	/** @param mixed $title Title. @return mixed */
	public static function seo_title( $title ) {
		$o = self::current();

		return isset( $o['seo_title'] ) ? wp_specialchars_decode( self::dyn( $o['seo_title'] ) ) : $title;
	}

	public static function print_seo(): void {
		$o = self::current();

		if ( isset( $o['seo_desc'] ) ) {
			echo '<meta name="description" content="' . esc_attr( self::dyn( $o['seo_desc'] ) ) . '">' . "\n";
		}

		if ( isset( $o['seo_og'] ) ) {
			echo '<meta property="og:image" content="' . esc_url( $o['seo_og'] ) . '">' . "\n";
		}
	}

	/** @param mixed $robots Robots. @return mixed */
	public static function robots( $robots ) {
		$o = self::current();

		if ( ! is_array( $robots ) || array() === $o ) {
			return $robots;
		}

		if ( isset( $o['seo_index'] ) && 'no' === $o['seo_index'] ) {
			$robots['noindex'] = true;
			unset( $robots['index'] );
		}

		if ( isset( $o['seo_follow'] ) && 'no' === $o['seo_follow'] ) {
			$robots['nofollow'] = true;
			unset( $robots['follow'] );
		}

		return $robots;
	}
}
