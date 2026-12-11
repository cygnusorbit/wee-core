<?php
/**
 * Options section extension (Avada parity layer C, patch 281): Search, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Posts;
use WeeCore\Options\Parity\SearchX;

defined( 'ABSPATH' ) || exit;

$weeo_types  = function_exists( 'get_post_types' ) && did_action( 'init' ) ? SearchX::types() : array(
	'post'               => __( 'Posts', 'wee-core' ),
	'page'               => __( 'Pages', 'wee-core' ),
	'weelloow_portfolio' => __( 'Portfolio Items', 'wee-core' ),
	'product'            => __( 'WooCommerce Products', 'wee-core' ),
);
$weeo_layout = Posts::layouts();
unset( $weeo_layout['masonry'] );

return array(
	// avada-search v1
	'assign' => array(
		'woo_sku' => 'form',
	),
	'fields' => array(
		'limit_types'    => F::toggle( __( 'Limit Search Results Post Types', 'wee-core' ), false, array( 'group' => 'form' ) ),
		'types'          => F::multi( __( 'Search Results Content', 'wee-core' ), 'form', $weeo_types, 'post,page' ),
		'titles_only'    => F::toggle( __( 'Limit Search to Post Titles', 'wee-core' ), false, array( 'group' => 'form' ) ),
		'live_count'     => F::n( __( 'Live Search Number of Posts', 'wee-core' ), 'form', '100', '', '', '', array( 'min' => 10, 'max' => 500, 'step' => 10 ) ),
		'live_type'      => F::tj( __( 'Live Search Display Post Type', 'wee-core' ), 'form', 'liveType', true ),
		'form_shape'     => F::m( __( 'Search form design', 'wee-core' ), 'form', array( '' => __( 'Theme default', 'wee-core' ), 'pill' => __( 'Rounded pill', 'wee-core' ), 'line' => __( 'Underline only', 'wee-core' ), 'square' => __( 'Square', 'wee-core' ) ), '', '.wp-block-search__input', array( 'pill' => 'border-radius:999px;padding-inline:1.2em', 'line' => 'border:0;border-bottom:2px solid currentColor;border-radius:0;background:transparent', 'square' => 'border-radius:0' ) ),
		'note_page'      => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'For more flexibility, you can also edit the Search template in Appearance > Editor > Templates > Search Results. The options below style the results list of that template.', 'wee-core' ), 'page' ),
		'res_layout'     => F::select( __( 'Search Results Layout', 'wee-core' ), $weeo_layout, 'large', array( 'group' => 'page' ) ),
		'res_content'    => F::choice( __( 'Search Content Display', 'wee-core' ), array( 'excerpt' => __( 'Excerpt', 'wee-core' ), 'full_content' => __( 'Full Content', 'wee-core' ), 'no_text' => __( 'No Text', 'wee-core' ) ), 'excerpt', array( 'group' => 'page' ) ),
		'res_strip'      => F::toggle( __( 'Search Strip HTML from Excerpt', 'wee-core' ), true, array( 'group' => 'page' ) ),
		'res_featured'   => F::toggle( __( 'Featured Images for Search Results', 'wee-core' ), true, array( 'group' => 'page' ) ),
		'res_meta_items' => F::multi( __( 'Search Results Meta', 'wee-core' ), 'page', SearchX::meta_choices(), 'author,date,categories,comments,read_more' ),
		'res_field_pos'  => F::choice( __( 'Search Field Position', 'wee-core' ), array( 'top' => __( 'Above Results', 'wee-core' ), 'bottom' => __( 'Below Results', 'wee-core' ), 'hidden' => __( 'Hide', 'wee-core' ) ), 'top', array( 'group' => 'page' ) ),
	),
	'fields_override' => array(
		'form_design'       => F::choice( __( 'Search form design', 'wee-core' ), array( 'classic' => __( 'Classic', 'wee-core' ), 'clean' => __( 'Clean', 'wee-core' ) ), 'classic', array( 'group' => 'form' ) ),
		'live_min'          => F::nj( __( 'Live search minimum characters', 'wee-core' ), 'form', 'liveMin', 4, array( 'min' => 1, 'max' => 20, 'step' => 1 ) ),
		'live_height'       => F::nj( __( 'Live search results height (px)', 'wee-core' ), 'form', 'liveHeight', 250, array( 'min' => 100, 'max' => 800, 'step' => 5 ) ),
		'live_image'        => F::tj( __( 'Live search shows featured images', 'wee-core' ), 'form', 'liveImage', true ),
		'per_page'          => F::n( __( 'Results per page', 'wee-core' ), 'page', '10', '', '', '', array( 'min' => 1, 'max' => 100, 'step' => 1 ) ),
		'res_page_type'     => F::choice( __( 'Search pagination type', 'wee-core' ), array( 'numbers' => __( 'Pagination', 'wee-core' ), 'infinite' => __( 'Infinite Scroll', 'wee-core' ), 'loadmore' => __( 'Load More Button', 'wee-core' ) ), 'numbers', array( 'jskey' => 'pageType', 'group' => 'page' ) ),
		'res_columns'       => F::n( __( 'Result columns', 'wee-core' ), 'page', '3', '', '', '', array( 'min' => 1, 'max' => 6, 'step' => 1 ) ),
		'res_gap'           => F::n( __( 'Space between results', 'wee-core' ), 'page', '40', '', '', '', array( 'min' => 0, 'max' => 300, 'step' => 1 ) ),
		'res_excerpt_words' => F::n( __( 'Search excerpt length (words)', 'wee-core' ), 'page', '10', '', '', '', array( 'min' => 0, 'max' => 500, 'step' => 1 ) ),
	),
	'descs' => array(
		'limit_types'       => __( 'Turn on to limit the search results to specific post types you can choose.', 'wee-core' ),
		'types'             => __( 'Controls the type of content that displays in search results.', 'wee-core' ),
		'titles_only'       => __( 'Turn on to limit the search to post titles only.', 'wee-core' ),
		'woo_sku'           => __( 'Turn on to also search for WooCommerce product SKUs. This will only work, if products have been added to the search results content.', 'wee-core' ),
		'form_design'       => __( 'Controls the design of the search forms.', 'wee-core' ),
		'live'              => __( 'Turn on to enable live search results on menu search field and other fitting search forms.', 'wee-core' ),
		'live_min'          => __( 'Set the minimal character count to trigger the live search.', 'wee-core' ),
		'live_count'        => __( 'Controls the number of posts that should be displayed as search result suggestions.', 'wee-core' ),
		'live_height'       => __( 'Controls the height of the container in which the search results will be listed. In pixels.', 'wee-core' ),
		'live_image'        => __( 'Turn on to display the featured image of each live search result.', 'wee-core' ),
		'live_type'         => __( 'Turn on to display the post type of each live search result.', 'wee-core' ),
		'res_layout'        => __( 'Controls the layout for the search results page.', 'wee-core' ),
		'per_page'          => __( 'Controls the number of search results per page.', 'wee-core' ),
		'res_page_type'     => __( 'Controls the pagination type for the search results page.', 'wee-core' ),
		'res_columns'       => __( 'Controls the number of columns for grid layouts.', 'wee-core' ),
		'res_gap'           => __( 'Controls the column spacing for search results. In pixels.', 'wee-core' ),
		'res_content'       => __( 'Controls if the search results content displays as an excerpt or full content or is completely disabled.', 'wee-core' ),
		'res_excerpt_words' => __( 'Controls the number of words in the excerpts on search results.', 'wee-core' ),
		'res_strip'         => __( 'Turn on to strip HTML content from the excerpt for the search results page.', 'wee-core' ),
		'res_featured'      => __( 'Turn on to display featured images for search results.', 'wee-core' ),
		'res_meta_items'    => __( 'Select the post meta data you want to be displayed in the individual search results.', 'wee-core' ),
		'res_field_pos'     => __( 'Controls the position of the search bar on the search results page.', 'wee-core' ),
	),
	'deps' => array(
		'types'       => array( 'limit_types' => '1' ),
		'live_min'    => array( 'live' => '1' ),
		'live_count'  => array( 'live' => '1' ),
		'live_height' => array( 'live' => '1' ),
		'live_image'  => array( 'live' => '1' ),
		'live_type'   => array( 'live' => '1' ),
	),
	'field_order' => array(
		'limit_types', 'types', 'titles_only', 'woo_sku', 'form_design', 'live', 'live_min', 'live_count', 'live_height', 'live_image', 'live_type',
		'note_page', 'res_layout', 'per_page', 'res_page_type', 'res_columns', 'res_gap', 'res_content', 'res_excerpt_words', 'res_strip', 'res_featured', 'res_meta_items', 'res_field_pos',
	),
	'css' => static function ( array $v ): string {
		return SearchX::css( $v );
	},
	'js' => static function ( array $v ): array {
		return SearchX::js( $v );
	},
	'hooks' => static function ( array $v ): void {
		SearchX::boot( $v );
	},
);
