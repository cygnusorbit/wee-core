<?php
/**
 * Options section extension (Avada parity layer C, patch 276): portfolio, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Posts;

defined( 'ABSPATH' ) || exit;

$weeo_lm = Posts::scope( Posts::PF, ' .weelloow-loadmore' );
$weeo_tb = '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Content Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>';

return array(
	// avada-portfolio v1
	'assign' => array(
		'new_window' => 'single',
	),
	'fields' => array(
		'image_size'      => F::choice( __( 'Portfolio Archive Featured Image Size', 'wee-core' ), array( 'cropped' => __( 'Fixed', 'wee-core' ), 'full' => __( 'Auto', 'wee-core' ) ), 'full', array( 'group' => 'general' ) ),
		'text_position'   => F::choice( __( 'Portfolio Archive Content Position', 'wee-core' ), array( 'below' => __( 'Below image', 'wee-core' ), 'floated' => __( 'Next to Image', 'wee-core' ) ), 'below', array( 'group' => 'general' ) ),
		'content_display' => F::choice( __( 'Portfolio Archive Text Display', 'wee-core' ), array( 'no_text' => __( 'No Text', 'wee-core' ), 'excerpt' => __( 'Excerpt', 'wee-core' ), 'full_content' => __( 'Full Content', 'wee-core' ) ), 'excerpt', array( 'group' => 'general' ) ),
		'excerpt_length'  => F::number( __( 'Portfolio Archive Excerpt Length', 'wee-core' ), 0, array( 'min' => 0, 'max' => 500, 'step' => 1, 'group' => 'general' ) ),
		'strip_html'      => F::toggle( __( 'Strip HTML from Excerpt', 'wee-core' ), true, array( 'group' => 'general' ) ),
		'title_display'   => F::select( __( 'Portfolio Archive Title Display', 'wee-core' ), array( 'all' => __( 'Title and Categories', 'wee-core' ), 'title' => __( 'Only Title', 'wee-core' ), 'cats' => __( 'Only Categories', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), 'all', array( 'group' => 'general' ) ),
		'meta_size'       => F::d( __( 'Meta Data Font Size', 'wee-core' ), 'general', '.weelloow-pf-terms,.weelloow-project__details', 'font-size' ),
		'note_single'     => F::note( $weeo_tb, 'single' ),
		'image_width'     => F::choice( __( 'Featured Image Column Size', 'wee-core' ), array( 'full' => __( 'Full Width', 'wee-core' ), 'half' => __( 'Half Width', 'wee-core' ) ), 'full', array( 'group' => 'single' ) ),
		'featured_single' => F::toggle( __( 'Featured Image / Video on Single Post Page', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'first_image'     => F::toggle( __( 'First Featured Image', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'desc_title'      => F::toggle( __( 'Project Description Title', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'details'         => F::toggle( __( 'Project Details', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'comments'        => F::toggle( __( 'Comments', 'wee-core' ), false, array( 'group' => 'single' ) ),
	),
	'fields_override' => array(
		'layout'         => F::choice( __( 'Archive layout', 'wee-core' ), array( 'grid' => __( 'Grid', 'wee-core' ), 'masonry' => __( 'Masonry', 'wee-core' ) ), 'grid', array( 'group' => 'general' ) ),
		'columns'        => F::number( __( 'Columns in the archive', 'wee-core' ), 3, array( 'min' => 1, 'max' => 6, 'step' => 1, 'group' => 'general' ) ),
		'grid_gap'       => F::n( __( 'Gap between projects', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 0, 'max' => 300, 'step' => 1 ) ),
		'per_page'       => F::number( __( 'Items per page', 'wee-core' ), 12, array( 'min' => -1, 'max' => 50, 'step' => 1, 'group' => 'general' ) ),
		'text_layout'    => F::choice( __( 'Text layout', 'wee-core' ), array( 'no_text' => __( 'No Text', 'wee-core' ), 'boxed' => __( 'Boxed', 'wee-core' ), 'unboxed' => __( 'Unboxed', 'wee-core' ) ), 'unboxed', array( 'group' => 'general' ) ),
		'text_align'     => F::choice( __( 'Text alignment', 'wee-core' ), array( 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), 'left', array( 'group' => 'general' ) ),
		'card_pad'       => F::sp( __( 'Project card padding', 'wee-core' ), 'general', '', 'padding', '25px|25px|25px|25px' ),
		'page_type'      => F::choice( __( 'Pagination type', 'wee-core' ), array( 'numbers' => __( 'Pagination', 'wee-core' ), 'infinite' => __( 'Infinite Scroll', 'wee-core' ), 'loadmore' => __( 'Load More Button', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'general' ) ),
		'lm_bg'          => F::c( __( 'Load more button background', 'wee-core' ), 'general', $weeo_lm, 'background' ),
		'lm_color'       => F::c( __( 'Load more button text', 'wee-core' ), 'general', $weeo_lm, 'color' ),
		'lm_hover_bg'    => F::c( __( 'Load more button hover background', 'wee-core' ), 'general', str_replace( 'loadmore', 'loadmore:hover', $weeo_lm ), 'background' ),
		'lm_hover_color' => F::c( __( 'Load more button hover text', 'wee-core' ), 'general', str_replace( 'loadmore', 'loadmore:hover', $weeo_lm ), 'color' ),
		'new_window'     => F::toggle( __( 'Open project links in a new window', 'wee-core' ), false, array( 'group' => 'single' ) ),
	),
	'descs' => array(
		'layout'          => __( 'Controls the layout for the portfolio archive pages.', 'wee-core' ),
		'image_size'      => __( 'Controls if the featured image size is fixed (cropped) or auto (full image ratio) for portfolio archive pages. IMPORTANT: Fixed works best with a standard 940px site width. Auto works best with larger site widths.', 'wee-core' ),
		'columns'         => __( 'Set the number of columns per row for portfolio archive pages. With Carousel layout this specifies the maximum amount of columns. IMPORTANT: Masonry layout does not work with 1 column.', 'wee-core' ),
		'grid_gap'        => __( 'Controls the column spacing for portfolio items for archive pages. In pixels.', 'wee-core' ),
		'equal'           => __( 'Turn on to display grid boxes with equal heights per row.', 'wee-core' ),
		'text_position'   => __( 'Select if title, terms and excerpts should be displayed below or next to the featured images.', 'wee-core' ),
		'per_page'        => __( 'Controls the number of posts that display per page for portfolio archive pages. Set to -1 to display all. Set to 0 to use the number of posts from Settings > Reading.', 'wee-core' ),
		'text_layout'     => __( 'Controls if the portfolio text content is displayed boxed or unboxed or is completely disabled for portfolio archive pages.', 'wee-core' ),
		'content_display' => __( 'Choose how to display the post excerpt for portfolio archive pages.', 'wee-core' ),
		'excerpt_length'  => __( 'Controls the number of words in the excerpts on portfolio archive pages.', 'wee-core' ),
		'strip_html'      => __( 'Turn on to strip HTML content from the excerpt for portfolio archive pages.', 'wee-core' ),
		'title_display'   => __( 'Controls what displays with the portfolio post title for portfolio archive pages.', 'wee-core' ),
		'text_align'      => __( 'Controls the alignment of the portfolio title, categories and excerpt text when using the Portfolio Text layouts in portfolio archive pages.', 'wee-core' ),
		'card_pad'        => __( 'Controls the padding for the portfolio text layout when using boxed mode in portfolio archive pages. Enter values including any valid CSS unit, ex: 25px, 25px, 25px, 25px.  This is a dependent option that always stays visible because other options can utilize it.', 'wee-core' ),
		'page_type'       => __( 'Controls the pagination type for portfolio archive pages.', 'wee-core' ),
		'lm_bg'           => __( 'Controls the background color of the load more button for ajax post loading for portfolio archives.', 'wee-core' ),
		'lm_color'        => __( 'Controls the text color of the load more button for ajax post loading for portfolio archives.', 'wee-core' ),
		'lm_hover_bg'     => __( 'Controls the hover background color of the load more button for ajax post loading for portfolio archives.', 'wee-core' ),
		'lm_hover_color'  => __( 'Controls the hover text color of the load more button for ajax post loading for portfolio archives.', 'wee-core' ),
		'slug'            => __( 'The slug name cannot be the same name as a page name or the layout will break. This option changes the permalink when you use the permalink type as %postname%. Make sure to regenerate permalinks.', 'wee-core' ),
		'with_front'      => __( 'Turn on to include the front base defined by the permalink structure set in Settings > Permalinks. Make sure to regenerate permalinks.', 'wee-core' ),
		'meta_size'       => __( 'Controls the font size for meta data text. Enter value including any valid CSS unit, ex: 13px.', 'wee-core' ),
		'single_nav'      => __( 'Turn on to display the previous/next post pagination for single portfolio posts.', 'wee-core' ),
		'width_100'       => __( 'Turn on to display portfolio posts at 100% browser width according to the window size. Turn off to follow site width.', 'wee-core' ),
		'image_width'     => __( 'Controls if the featured image is half or full width on single portfolio posts.', 'wee-core' ),
		'featured_single' => __( 'Turn on to display featured images and videos on single portfolio posts.', 'wee-core' ),
		'first_image'     => __( 'Turn on to display the 1st featured image on single portfolio posts.', 'wee-core' ),
		'desc_title'      => __( 'Turn on to show the project description title on single portfolio posts.', 'wee-core' ),
		'details'         => __( 'Turn on to show the project details title and content on single portfolio posts.', 'wee-core' ),
		'new_window'      => __( 'Turn on to open the single post page, project url and copyright url links in a new window.', 'wee-core' ),
		'show_author'     => __( 'Turn on to display the author name on single portfolio posts.', 'wee-core' ),
		'show_share'      => __( 'Turn on to display the social sharing box on single portfolio posts.', 'wee-core' ),
		'show_related'    => __( 'Turn on to display related projects on single portfolio posts.', 'wee-core' ),
		'comments'        => __( 'Turn on to display comments on single portfolio posts.', 'wee-core' ),
		'enabled'         => __( 'Registers the Portfolio post type. The portfolio options above apply once it is on.', 'wee-core' ),
	),
	'deps' => array(
		'slug'       => array(),
		'category'   => array(),
		'per_page'   => array(),
		'columns'    => array(),
		'with_front' => array(),
	),
	'field_order' => array(
		'layout', 'image_size', 'columns', 'grid_gap', 'equal', 'text_position', 'per_page', 'text_layout', 'content_display', 'excerpt_length', 'strip_html', 'title_display', 'text_align', 'card_pad', 'page_type', 'lm_bg', 'lm_color', 'lm_hover_bg', 'lm_hover_color', 'slug', 'with_front', 'meta_size',
		'note_single', 'single_nav', 'width_100', 'image_width', 'featured_single', 'first_image', 'desc_title', 'details', 'new_window', 'show_author', 'show_share', 'show_related', 'comments',
	),
	'css' => static function ( array $v ): string {
		return Posts::portfolio_css( $v );
	},
	'hooks' => static function ( array $v ): void {
		Posts::boot();
	},
);
