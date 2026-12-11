<?php
/**
 * Options section extension (Avada parity layer E, patch 286): Advanced, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\Advanced;

defined( 'ABSPATH' ) || exit;

$weeo_t = static function ( string $label, bool $def, string $group ): array {
	return F::toggle( $label, $def, array( 'group' => $group ) );
};

return array(
	// avada-advanced v1
	'groups' => array(
		'features'  => __( 'Features', 'wee-core' ),
		'code'      => __( 'Code Fields (Tracking, etc.)', 'wee-core' ),
		'posttypes' => __( 'Post Types', 'wee-core' ),
	),
	'fields' => array(
		'lang_updates'    => $weeo_t( __( 'Enable Language Updates', 'wee-core' ), true, 'features' ),
		'deps_on'         => $weeo_t( __( "WeellooW's Option Network Dependencies", 'wee-core' ), true, 'features' ),
		'code_encoding'   => $weeo_t( __( 'Code Block Encoding', 'wee-core' ), true, 'features' ),
		'mega_legacy'     => $weeo_t( __( 'Legacy Mega Menu', 'wee-core' ), false, 'features' ),
		'widget_areas'    => $weeo_t( __( 'Legacy Widget Areas', 'wee-core' ), false, 'features' ),
		'studio_on'       => $weeo_t( __( 'WeellooW Studio', 'wee-core' ), true, 'features' ),
		'rev_styles'      => $weeo_t( __( 'WeellooW Styles For Slider Revolution', 'wee-core' ), true, 'features' ),
		'dropdown_styles' => $weeo_t( __( 'WeellooW Dropdown Styles', 'wee-core' ), true, 'features' ),
		'mobile_hovers'   => $weeo_t( __( 'CSS Image Hover Animations on Mobiles', 'wee-core' ), true, 'features' ),
		'yt_api'          => $weeo_t( __( 'YouTube API Scripts', 'wee-core' ), true, 'features' ),
		'vimeo_api'       => $weeo_t( __( 'Vimeo API Scripts', 'wee-core' ), true, 'features' ),
		'gmap_scripts'    => $weeo_t( __( 'Google Map Scripts', 'wee-core' ), true, 'features' ),
		'fa_subsets'      => F::multi( __( 'Font Awesome', 'wee-core' ), 'features', array( 'fab' => __( 'Brands', 'wee-core' ), 'far' => __( 'Regular', 'wee-core' ), 'fas' => __( 'Solid', 'wee-core' ), 'fal' => __( 'Light', 'wee-core' ) ), 'fab' ),
		'fa_v4'           => $weeo_t( __( 'Font Awesome v4 Compatibility', 'wee-core' ), false, 'features' ),
		'fa_pro'          => $weeo_t( __( 'Font Awesome Pro', 'wee-core' ), false, 'features' ),
		'css_outlines'    => $weeo_t( __( 'CSS Outlines', 'wee-core' ), false, 'features' ),
		'meta_sep'        => F::text( __( 'Meta Tags Separator', 'wee-core' ), '-', array( 'group' => 'features' ) ),
		'rich_title'      => $weeo_t( __( 'Rich Snippets Title', 'wee-core' ), true, 'features' ),
		'rich_author'     => $weeo_t( __( 'Rich Snippets Author Info', 'wee-core' ), true, 'features' ),
		'rich_date'       => $weeo_t( __( 'Rich Snippets Last Update Date', 'wee-core' ), true, 'features' ),
		'rich_faq'        => $weeo_t( __( 'Rich Snippets FAQ', 'wee-core' ), true, 'features' ),
		'editor_styles'   => $weeo_t( __( 'Enable WP Block Editor Backend Styles', 'wee-core' ), true, 'features' ),
		'block_styles'    => F::choice( __( 'Load Frontend Block Styles', 'wee-core' ), array( 'auto' => __( 'Auto', 'wee-core' ), 'on' => __( 'On', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) ), 'on', array( 'group' => 'features' ) ),
		'snippets'        => F::rows(
			__( 'Custom Code Snippets (Tracking / Analytics)', 'wee-core' ),
			'code',
			array(
				'label'               => array( 'text', __( 'Label', 'wee-core' ) ),
				'code'                => array( 'code', __( 'Code', 'wee-core' ) ),
				'category'            => array( 'select', __( 'Consent Category', 'wee-core' ), Advanced::snippet_cats() ),
				'placement'           => array( 'select', __( 'Placement', 'wee-core' ), array( 'head' => 'Before </head>', 'body_open' => 'After <body>', 'body_close' => 'Before </body>' ), 'body_close' ),
				'lifespan'            => array( 'text', __( 'Cookie Lifespan', 'wee-core' ) ),
				'snippet_description' => array( 'textarea', __( 'Description', 'wee-core' ) ),
				'block_type'          => array( 'select', __( 'Blocking', 'wee-core' ), array( 'hard_block' => __( 'Block until consent', 'wee-core' ), 'soft_block' => __( 'Consent-aware (always loads)', 'wee-core' ) ), 'hard_block' ),
				'prechecked'          => array( 'toggle', __( 'Pre-checked In The Consent Settings', 'wee-core' ) ),
			),
			array( 'title_key' => 'label' )
		),
		'pt_slider'       => $weeo_t( __( 'WeellooW Slider', 'wee-core' ), true, 'posttypes' ),
		'pt_elastic'      => $weeo_t( __( 'Elastic Slider', 'wee-core' ), false, 'posttypes' ),
		'pt_forms'        => $weeo_t( __( 'WeellooW Forms', 'wee-core' ), true, 'posttypes' ),
		'pt_offcanvas'    => $weeo_t( __( 'WeellooW Off Canvas', 'wee-core' ), true, 'posttypes' ),
	),
	'fields_override' => array(
		'og_on'   => F::toggle( __( 'Add Open Graph and Twitter card tags', 'wee-core' ), true, array( 'group' => 'features' ) ),
		'rich_on' => F::toggle( __( 'Add article rich snippet data to posts', 'wee-core' ), true, array( 'group' => 'features' ) ),
	),
	'descs' => array(
		'lang_updates'    => __( 'If your site is using a language other than English, enabling this option will allow you to get updated language files for your locale as soon as they are available.', 'wee-core' ),
		'deps_on'         => __( "WeellooW's Option Network consists of Global Options, Page Options and Builder Options and each of them have dependent options ON by default. This means the only options you see are the only ones currently available for your selection. However, if you wish to disable this feature, simply turn this option off, and all dependencies will be disabled (requires save & refresh).", 'wee-core' ),
		'code_encoding'   => __( 'Turn on to enable encoding in the WeellooW Builder code block and syntax highlighting elements.', 'wee-core' ),
		'mega_legacy'     => __( "Turn on to enable WeellooW's legacy mega menu.", 'wee-core' ),
		'widget_areas'    => __( 'Turn on to enable the legacy widget areas of WordPress.', 'wee-core' ),
		'studio_on'       => __( 'Turn on to enable WeellooW studio.', 'wee-core' ),
		'rev_styles'      => __( 'Turn on to enable the WeellooW styles and use the default Slider Revolution styles.', 'wee-core' ),
		'dropdown_styles' => __( 'Turn on to enable the WeellooW styles for dropdown/select fields site wide. This should be done if you experience any issues with 3rd party plugin dropdowns.', 'wee-core' ),
		'mobile_hovers'   => __( 'Turn on to enable CSS image hover animations on mobiles.', 'wee-core' ),
		'yt_api'          => __( 'Turn on to enable YouTube API scripts.', 'wee-core' ),
		'vimeo_api'       => __( 'Turn on to enable Vimeo API scripts.', 'wee-core' ),
		'gmap_scripts'    => __( 'Turn on to enable google map.', 'wee-core' ),
		'fa_subsets'      => __( 'Choose which Font Awesome icon subsets you want to load. Note that Light subset can only be used if Font Awesome Pro is enabled.', 'wee-core' ),
		'fa_v4'           => __( 'Turn on to enable support for Font Awesome 4 icon code format.', 'wee-core' ),
		'fa_pro'          => __( 'Font Awesome Pro license is required and you need to whitelist your domain.', 'wee-core' ),
		'css_outlines'    => __( 'Turn on to enable browser specific CSS element outlines used to improve accessibility.', 'wee-core' ),
		'meta_sep'        => __( 'Set a separator character that can be used in the WeellooW Page Options SEO tab for post title and description meta tags.', 'wee-core' ),
		'og_on'           => __( 'Turn on to enable custom description meta tag and open graph meta tags. These are used for SEO and when sharing pages on social networks like Facebook. IMPORTANT: Some SEO plugins, like Yoast SEO or RankMath, add their own implementation of this, so either disable the option in the plugin, or disable it here, to avoid duplicate tags.', 'wee-core' ),
		'rich_on'         => __( 'Turn on to enable rich snippets data site wide. If set to "On", you can also control individual items below. If set to "Off" all items will be disabled.', 'wee-core' ),
		'rich_title'      => __( 'Turn on to enable title rich snippet data site wide.', 'wee-core' ),
		'rich_author'     => __( 'Turn on to enable author rich snippet data site wide.', 'wee-core' ),
		'rich_date'       => __( 'Turn on to enable udate date rich snippet data site wide.', 'wee-core' ),
		'rich_faq'        => __( 'Turn on to enable the FAQ rich snippet data site wide.', 'wee-core' ),
		'editor_styles'   => __( "Turn on to enable WeellooW's backend style support for the WP block editor.", 'wee-core' ),
		'block_styles'    => __( 'Select "Auto" to automatically detect if there are blocks present in your page, and load block-styles in the footer.', 'wee-core' ),
		'snippets'        => __( 'Add custom code snippets (e.g. tracking pixels, analytics scripts) and control when they load and whether they require user consent. Each snippet can be assigned a consent category so it appears as a consent checkbox in the corresponding Consent Category content. Note: for consent-gated snippets to be blocked until the visitor agrees, the Privacy Consent Tools option (Privacy & Consent tab) must be enabled. You can leave the Code field empty to list a cookie for disclosure only, without injecting any script — useful for third-party services you cannot control directly.', 'wee-core' ),
		'head_code'       => __( 'Only accepts JavaScript code wrapped with <script> tags and HTML markup that is valid inside the <head> tag. Code snippets for tracking purposes should be added to the above "Custom Code Snippets" option.', 'wee-core' ),
		'body_code'       => __( 'Only accepts JavaScript code, wrapped with <script> tags and valid HTML markup inside the <body> tag.', 'wee-core' ),
		'footer_code'     => __( 'Only accepts JavaScript code, wrapped with <script> tags and valid HTML markup inside the <body> tag.', 'wee-core' ),
		'pt_slider'       => __( 'Turn on to enable the WeellooW Slider.', 'wee-core' ),
		'pt_elastic'      => __( 'Turn on to enable the elastic slider.', 'wee-core' ),
		'pt_forms'        => __( 'Turn on to enable the WeellooW Forms.', 'wee-core' ),
		'pt_offcanvas'    => __( 'Turn on to enable the WeellooW Off Canvas.', 'wee-core' ),
		'pt_faq'          => __( 'Turn on to enable the WeellooW Faqs.', 'wee-core' ),
	),
	'field_order' => array(
		'lang_updates', 'deps_on', 'code_encoding', 'mega_legacy', 'widget_areas', 'studio_on', 'rev_styles', 'dropdown_styles', 'mobile_hovers', 'yt_api', 'vimeo_api', 'gmap_scripts', 'fa_subsets', 'fa_v4', 'fa_pro', 'css_outlines', 'meta_sep', 'og_on', 'rich_on', 'rich_title', 'rich_author', 'rich_date', 'rich_faq', 'editor_styles', 'block_styles',
		'snippets', 'head_code', 'body_code', 'footer_code',
		'pt_slider', 'pt_elastic', 'pt_forms', 'pt_offcanvas', 'pt_faq',
	),
	'css' => static function ( array $v ): string {
		return Advanced::css( $v );
	},
	'hooks' => static function ( array $v ): void {
		Advanced::boot( $v );
	},
);
