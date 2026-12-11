<?php
/**
 * Options section extension (Avada parity layer C, patch 276): blog, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Posts;

defined( 'ABSPATH' ) || exit;

$weeo_lm = 'body.blog .weelloow-loadmore,' . Posts::ARCH . ' .weelloow-loadmore';
$weeo_tb = '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility and a modern, more performant setup, we recommend using the Theme Builder to create a custom Content Layout.', 'wee-core' ) . ' <a href="' . esc_url( admin_url( 'admin.php?page=wee-theme-builder' ) ) . '" target="_blank" rel="noopener">' . __( 'visit this page.', 'wee-core' ) . '</a>';

return array(
	// avada-blog v1
	'assign' => array(
		'related'       => 'single',
		'related_title' => 'single',
		'related_count' => 'single',
		'comments'      => 'single',
	),
	'fields' => array(
		'note_general'     => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The options on this tab only control the assigned blog page in "Settings > Reading", blog archives or the blog single post page, not the blog element. The only options on this tab that work with the blog element are the Date Format options and Load More Post Button Color.', 'wee-core' ), 'general' ),
		'ptb'              => F::select( __( 'Blog Page Title Bar', 'wee-core' ), Posts::title_bar_choices(), '', array( 'group' => 'general' ) ),
		'ptb_home'         => F::select( __( 'Blog Assigned Page Title Bar', 'wee-core' ), Posts::title_bar_choices(), '', array( 'group' => 'general' ) ),
		'archive_layout'   => F::select( __( 'Blog Archive Layout', 'wee-core' ), Posts::layouts(), 'large', array( 'group' => 'general' ) ),
		'lm_bg'            => F::c( __( 'Load More Posts Button Background Color', 'wee-core' ), 'general', $weeo_lm, 'background-color' ),
		'lm_color'         => F::c( __( 'Load More Posts Button Text Color', 'wee-core' ), 'general', $weeo_lm, 'color' ),
		'lm_hover_bg'      => F::c( __( 'Load More Posts Button Hover Background Color', 'wee-core' ), 'general', str_replace( 'loadmore', 'loadmore:hover', $weeo_lm ), 'background-color' ),
		'lm_hover_color'   => F::c( __( 'Load More Posts Hover Button Text Color', 'wee-core' ), 'general', str_replace( 'loadmore', 'loadmore:hover', $weeo_lm ), 'color' ),
		'equal'            => F::toggle( __( 'Equal Heights', 'wee-core' ), false, array( 'group' => 'general' ) ),
		'content_display'  => F::choice( __( 'Blog Content Display', 'wee-core' ), array( 'excerpt' => __( 'Excerpt', 'wee-core' ), 'full_content' => __( 'Full Content', 'wee-core' ), 'hide' => __( 'No Text', 'wee-core' ) ), 'excerpt', array( 'group' => 'general' ) ),
		'strip_html'       => F::toggle( __( 'Strip HTML from Excerpt', 'wee-core' ), true, array( 'group' => 'general' ) ),
		'date_box_color'   => F::c( __( 'Blog Alternate Layout Date Box Color', 'wee-core' ), 'general', '.weelloow-datebox', 'background-color' ),
		'alt_month_year'   => F::text( __( 'Blog Alternate Layout Month and Year Format', 'wee-core' ), 'm, Y', array( 'group' => 'general' ) ),
		'alt_day'          => F::text( __( 'Blog Alternate Layout Day Format', 'wee-core' ), 'j', array( 'group' => 'general' ) ),
		'timeline_date'    => F::text( __( 'Blog Timeline Layout Date Format', 'wee-core' ), 'F Y', array( 'group' => 'general' ) ),
		'note_single'      => F::note( $weeo_tb, 'single' ),
		'featured_single'  => F::toggle( __( 'Featured Image / Video on Single Blog Post', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'post_title'       => F::choice( __( 'Post Title', 'wee-core' ), array( 'below' => __( 'Below', 'wee-core' ), 'above' => __( 'Above', 'wee-core' ), 'disabled' => __( 'Disabled', 'wee-core' ) ), 'below', array( 'group' => 'single' ) ),
		'meta_position'    => F::choice( __( 'Meta Data Position', 'wee-core' ), array( 'below_article' => __( 'Below Article', 'wee-core' ), 'below_title' => __( 'Below Title', 'wee-core' ) ), 'below_article', array( 'group' => 'single' ) ),
		'share_box'        => F::toggle( __( 'Social Sharing Box', 'wee-core' ), true, array( 'group' => 'single' ) ),
		'note_meta'        => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The on/off meta options on this tab only control the assigned blog page in "Settings > Reading" or the blog archives, not the blog element. The only options on this tab that work with the blog element are the Meta Data Font Size and Date Format options.', 'wee-core' ), 'meta' ),
		'meta_read'        => F::toggle( __( 'Post Meta Read More Link', 'wee-core' ), true, array( 'group' => 'meta' ) ),
	),
	'fields_override' => array(
		'layout'       => F::select( __( 'Blog layout', 'wee-core' ), Posts::layouts(), 'large', array( 'group' => 'general' ) ),
		'page_type'    => F::choice( __( 'Pagination type', 'wee-core' ), array( 'numbers' => __( 'Pagination', 'wee-core' ), 'infinite' => __( 'Infinite Scroll', 'wee-core' ), 'loadmore' => __( 'Load More Button', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'general' ) ),
		'columns'      => F::number( __( 'Columns in post lists', 'wee-core' ), 3, array( 'min' => 1, 'max' => 6, 'step' => 1, 'group' => 'general' ) ),
		'grid_gap'     => F::n( __( 'Gap between posts', 'wee-core' ), 'general', '', '', '', '', array( 'min' => 0, 'max' => 300, 'step' => 1 ) ),
		'card_pad'     => F::sp( __( 'Post card padding', 'wee-core' ), 'general', '', 'padding', '30px|25px|20px|25px' ),
		'text_align'   => F::choice( __( 'Post text alignment in lists', 'wee-core' ), array( '' => __( 'Text Flow', 'wee-core' ), 'left' => __( 'Left', 'wee-core' ), 'center' => __( 'Center', 'wee-core' ), 'right' => __( 'Right', 'wee-core' ) ), '', array( 'group' => 'general' ) ),
		'excerpt_length' => F::number( __( 'Excerpt length (words)', 'wee-core' ), 0, array( 'min' => 0, 'max' => 500, 'step' => 1, 'group' => 'general' ) ),
	),
	'descs' => array(
		'ptb'             => __( 'Controls how the page title bar displays on single blog posts and blog archive pages.', 'wee-core' ),
		'ptb_home'        => __( 'Controls how the page title bar displays on the assigned blog page in "Settings > Reading".', 'wee-core' ),
		'blog_title'      => __( 'Controls the title text that displays in the page title bar only if your front page displays your latest post in "Settings > Reading".', 'wee-core' ),
		'blog_subtitle'   => __( 'Controls the subtitle text that displays in the page title bar only if your front page displays your latest post in "Settings > Reading".', 'wee-core' ),
		'layout'          => __( 'Controls the layout for the assigned blog page in "Settings > Reading".', 'wee-core' ),
		'archive_layout'  => __( 'Controls the layout for the blog archive pages.', 'wee-core' ),
		'page_type'       => __( 'Controls the pagination type for the assigned blog page in "Settings > Reading" or blog archive pages.', 'wee-core' ),
		'lm_bg'           => __( 'Controls the background color of the load more button for ajax post loading for blog archives.', 'wee-core' ),
		'lm_color'        => __( 'Controls the text color of the load more button for ajax post loading for blog archives.', 'wee-core' ),
		'lm_hover_bg'     => __( 'Controls the hover background color of the load more button for ajax post loading for blog archives.', 'wee-core' ),
		'lm_hover_color'  => __( 'Controls the hover text color of the load more button for ajax post loading for blog archives.', 'wee-core' ),
		'columns'         => __( 'Controls the number of columns for grid and masonry layout when using it for the assigned blog page in "Settings > Reading" or blog archive pages. IMPORTANT: Masonry layout does not work with 1 column.', 'wee-core' ),
		'grid_gap'        => __( 'Controls the column spacing for blog posts for grid and masonry layout when using it for the assigned blog page in "Settings > Reading" or blog archive pages. In pixels.', 'wee-core' ),
		'equal'           => __( 'Turn on to display grid boxes to equal heights per row.', 'wee-core' ),
		'card_pad'        => __( 'Controls the top/right/bottom/left padding of the blog text when using grid / masonry or timeline layout.  Enter values including any valid CSS unit, ex: 30px, 20px, 25px, 25px.', 'wee-core' ),
		'text_align'      => __( 'Controls the content alignment of the blog text when using grid / masonry or timeline layout.', 'wee-core' ),
		'content_display' => __( 'Controls if the blog content displays an excerpt or full content or is completely disabled for the assigned blog page in "Settings > Reading" or blog archive pages.', 'wee-core' ),
		'excerpt_length'  => __( 'Controls the number of words in the excerpts on the assigned blog page in "Settings > Reading" or on blog archive pages.', 'wee-core' ),
		'strip_html'      => __( 'Turn on to strip HTML content from the excerpt for the assigned blog page in "Settings > Reading" or blog archive pages.', 'wee-core' ),
		'show_featured'   => __( 'Turn on to display featured images and videos on the blog archive pages.', 'wee-core' ),
		'date_box_color'  => __( 'Controls the color of the date box in blog alternate and recent posts layouts.', 'wee-core' ),
		'alt_month_year'  => __( 'Controls the month and year format for blog alternate layouts. Formatting Date and Time', 'wee-core' ),
		'alt_day'         => __( 'Controls the day format for blog alternate layouts. Formatting Date and Time', 'wee-core' ),
		'timeline_date'   => __( 'Controls the timeline label format for blog timeline layouts. Formatting Date', 'wee-core' ),
		'width_100'       => __( 'Turn on to display blog posts at 100% browser width according to the window size. Turn off to follow site width.', 'wee-core' ),
		'featured_single' => __( 'Turn on to display featured images and videos on single blog posts.', 'wee-core' ),
		'post_nav'        => __( 'Turn on to display the previous/next post pagination for single blog posts.', 'wee-core' ),
		'post_title'      => __( 'Controls if the post title displays above or below the featured post image or is disabled.', 'wee-core' ),
		'meta_position'   => __( 'Choose where the meta data is positioned.', 'wee-core' ),
		'share_box'       => __( 'Turn on to display the social sharing box.', 'wee-core' ),
		'author_box'      => __( 'Turn on to display the author info box below posts.', 'wee-core' ),
		'related'         => __( 'Turn on to display related posts.', 'wee-core' ),
		'comments'        => __( 'Turn on to display comments.', 'wee-core' ),
		'show_meta'       => __( 'Turn on to display post meta on blog posts. If set to "On", you can also control individual meta items below. If set to "Off" all meta items will be disabled.', 'wee-core' ),
		'meta_author'     => __( 'Turn on to display the post meta author name.', 'wee-core' ),
		'meta_date'       => __( 'Turn on to display the post meta date.', 'wee-core' ),
		'meta_cats'       => __( 'Turn on to display the post meta categories.', 'wee-core' ),
		'meta_comments'   => __( 'Turn on to display the post meta comments.', 'wee-core' ),
		'meta_read'       => __( 'Turn on to display the post meta read more link.', 'wee-core' ),
		'meta_tags'       => __( 'Turn on to display the post meta tags.', 'wee-core' ),
		'meta_size'       => __( 'Controls the font size for meta data text. Enter value including CSS unit (px, em, rem), ex: 13px.', 'wee-core' ),
		'date_format'     => __( 'Controls the date format for date meta data.  Formatting Date and Time. Leave empty to use the default value from your WordPress Settings', 'wee-core' ),
	),
	'deps' => array(
		'meta_author'   => array( 'show_meta' => '1' ),
		'meta_date'     => array( 'show_meta' => '1' ),
		'meta_cats'     => array( 'show_meta' => '1' ),
		'meta_comments' => array( 'show_meta' => '1' ),
		'meta_read'     => array( 'show_meta' => '1' ),
		'meta_tags'     => array( 'show_meta' => '1' ),
	),
	'field_order' => array(
		'note_general', 'ptb', 'ptb_home', 'blog_title', 'blog_subtitle', 'layout', 'archive_layout', 'page_type', 'lm_bg', 'lm_color', 'lm_hover_bg', 'lm_hover_color', 'columns', 'grid_gap', 'equal', 'card_pad', 'text_align', 'content_display', 'excerpt_length', 'strip_html', 'show_featured', 'date_box_color', 'alt_month_year', 'alt_day', 'timeline_date',
		'note_single', 'width_100', 'featured_single', 'post_nav', 'post_title', 'meta_position', 'share_box', 'author_box', 'related', 'comments',
		'note_meta', 'show_meta', 'meta_author', 'meta_date', 'meta_cats', 'meta_comments', 'meta_read', 'meta_tags', 'meta_size', 'date_format',
	),
	'css' => static function ( array $v ): string {
		return Posts::blog_css( $v );
	},
	'hooks' => static function ( array $v ): void {
		Posts::boot();
	},
);
