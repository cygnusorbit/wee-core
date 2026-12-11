<?php
/**
 * Options section extension (Avada parity layer E, patch 287): Performance, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\FormsX;
use WeeCore\Options\Parity\Perf;

defined( 'ABSPATH' ) || exit;

$weeo_t   = static function ( string $label, bool $def ): array {
	return F::toggle( $label, $def, array( 'group' => 'loading' ) );
};
$weeo_lzy = array( 'avada' => __( 'WeellooW', 'wee-core' ), 'wordpress' => __( 'WordPress', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) );
$weeo_ed  = array( 'enabled' => __( 'Enable', 'wee-core' ), 'disabled' => __( 'Disable', 'wee-core' ) );

return array(
	// avada-performance v1
	'fields' => array(
		'iframe_lazy'      => F::choice( __( 'Iframe Lazy Loading', 'wee-core' ), $weeo_lzy, 'none', array( 'group' => 'loading' ) ),
		'preload_mode'     => F::choice( __( 'Preload Key Fonts', 'wee-core' ), array( 'all' => __( 'All', 'wee-core' ), 'google_fonts' => __( 'Google Fonts', 'wee-core' ), 'icon_fonts' => __( 'Icon Fonts', 'wee-core' ), 'none' => __( 'None', 'wee-core' ) ), 'icon_fonts', array( 'group' => 'loading' ) ),
		'preload_variants' => F::multi( __( 'Preload Google Font Variants', 'wee-core' ), 'loading', Perf::variants(), '400' ),
		'preload_subsets'  => F::multi( __( 'Preload Google Font Subsets', 'wee-core' ), 'loading', Perf::subsets(), 'latin' ),
		'above_fold'       => F::n( __( 'Above The Fold Container Count', 'wee-core' ), 'loading', '1', '', '', '', array( 'min' => 0, 'max' => 5, 'step' => 1 ) ),
		'jquery_footer'    => $weeo_t( __( 'Load jQuery In Footer', 'wee-core' ), false ),
		'styles_footer'    => $weeo_t( __( 'Load Stylesheets In Footer', 'wee-core' ), false ),
		'gzip'             => $weeo_t( __( 'Enable Compression & Browser Caching', 'wee-core' ), false ),
		'video_facade'     => F::choice( __( 'Enable Video Facade', 'wee-core' ), array( 'on' => __( 'On', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) ), 'off', array( 'group' => 'loading' ) ),
		'clear_cache'      => $weeo_t( __( 'Clear Object Cache', 'wee-core' ), false ),
		'persist_cache'    => $weeo_t( __( 'Persist Query Cache', 'wee-core' ), false ),
		'info_images'      => F::note( __( 'Images', 'wee-core' ), 'images', array( 'style' => 'title' ) ),
		'upload_format'    => F::choice( __( 'Upload Image Format', 'wee-core' ), array( 'default' => __( 'Default', 'wee-core' ), 'webp' => 'WebP', 'avif' => 'AVIF' ), 'default', array( 'group' => 'images' ) ),
		'keep_original'    => F::choice( __( 'Keep Original Upload Images', 'wee-core' ), array( 'enable' => __( 'Enable', 'wee-core' ), 'disable' => __( 'Disable', 'wee-core' ) ), 'disable', array( 'group' => 'images' ) ),
		'display_format'   => F::choice( __( 'Display Image Format', 'wee-core' ), array( 'modern' => __( 'Modern', 'wee-core' ), 'original' => __( 'Original', 'wee-core' ) ), 'modern', array( 'group' => 'images' ) ),
		'image_sizes'      => F::multi( __( 'WeellooW Image Sizes', 'wee-core' ), 'images', Perf::size_choices(), 'weelloow-200,weelloow-400,weelloow-600,weelloow-800,weelloow-1200' ),
		'img_lazy'         => F::choice( __( 'Image Lazy Loading', 'wee-core' ), $weeo_lzy, 'none', array( 'group' => 'images' ) ),
		'info_dynamic'     => F::note( __( 'Dynamic CSS & JS', 'wee-core' ), 'assets', array( 'style' => 'title' ) ),
		'css_method'       => F::choice( __( 'CSS Compiling Method', 'wee-core' ), array( 'file' => __( 'File', 'wee-core' ), 'db' => __( 'Database', 'wee-core' ), 'off' => __( 'Disabled', 'wee-core' ) ), 'file', array( 'group' => 'assets' ) ),
		'css_combine'      => F::multi( __( 'Combine Third Party CSS Files', 'wee-core' ), 'assets', array( 'tec' => 'The Events Calendar', 'slider_rev' => 'Slider Revolution', 'convert_plus' => 'Convert Plus', 'contact_form_7' => 'Contact Form 7', 'bbpress' => 'bbPress' ), '' ),
		'mq_async'         => F::toggle( __( 'Load Media-Queries Files Asynchronously', 'wee-core' ), false, array( 'group' => 'assets' ) ),
		'critical_on'      => F::toggle( __( 'Enable Critical CSS', 'wee-core' ), false, array( 'group' => 'assets' ) ),
		'cache_ip'         => F::text( __( 'Cache Server IP', 'wee-core' ), '', array( 'group' => 'assets' ) ),
		'js_compiler'      => F::toggle( __( 'Enable JS Compiler', 'wee-core' ), true, array( 'group' => 'assets' ) ),
		'reset_caches'     => F::note( FormsX::reset_note( 'caches', __( 'Reset WeellooW Caches', 'wee-core' ), __( 'Resets all Dynamic CSS & Dynamic JS, cleans-up the database and deletes the uploads/weelloow-styles and uploads/weelloow-scripts folders.', 'wee-core' ), __( 'Reset WeellooW Caches', 'wee-core' ) ), 'assets' ),
		'info_pwa'         => F::note( __( 'Progressive Web App', 'wee-core' ), 'assets', array( 'style' => 'title' ) ),
		'note_pwa'         => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'To use a Progressive Web App, install and activate the PWA plugin. WeellooW does not add its own app manifest or service worker.', 'wee-core' ), 'assets' ),
	),
	'fields_override' => array(
		'font_display'  => F::choice( __( 'Web font display', 'wee-core' ), array( 'block' => __( 'Block', 'wee-core' ), 'swap' => __( 'Swap Non-Icon Fonts', 'wee-core' ), 'swap-all' => __( 'Swap All', 'wee-core' ) ), 'block', array( 'group' => 'loading' ) ),
		'offscreen'     => F::toggle( __( 'Skip drawing content that is off screen', 'wee-core' ), false, array( 'group' => 'loading' ) ),
		'emojis'        => F::choice( __( 'Remove the emoji script and styles', 'wee-core' ), $weeo_ed, 'enabled', array( 'group' => 'assets' ) ),
		'migrate'       => F::choice( __( 'Remove jQuery Migrate', 'wee-core' ), $weeo_ed, 'enabled', array( 'group' => 'assets' ) ),
		'revisions'     => F::n( __( 'Revisions to keep per post', 'wee-core' ), 'assets', '-1', '', '', '', array( 'min' => -1, 'max' => 100, 'step' => 1 ) ),
		'svg_upload'    => F::choice( __( 'Let administrators upload SVG images', 'wee-core' ), $weeo_ed, 'disabled', array( 'group' => 'images' ) ),
		'jpeg_quality'  => F::n( __( 'JPEG quality (0 = WordPress default)', 'wee-core' ), 'images', '82', '', '', '', array( 'min' => 1, 'max' => 100, 'step' => 1 ) ),
		'webp_quality'  => F::n( __( 'WebP quality', 'wee-core' ), 'images', '86', '', '', '', array( 'min' => 1, 'max' => 100, 'step' => 1 ) ),
		'big_image'     => F::n( __( 'Largest upload dimension in pixels (0 = WordPress default)', 'wee-core' ), 'images', '2560', '', '', '', array( 'min' => 0, 'max' => 5000, 'step' => 1 ) ),
	),
	'descs' => array(
		'iframe_lazy'      => __( "Choose your preferred lazy loading method for your website's iframe to improve performance.", 'wee-core' ),
		'font_display'     => __( 'Choose "Swap All" for faster rendering with possible flash of unstyled text (FOUT) or "Block" for clean rendering but longer wait time until first paint. "Swap Non-Icon Fonts" will use a mix of the first 2 methods ("swap" for text fonts and "block" for icon-fonts).', 'wee-core' ),
		'preload_mode'     => __( 'Make a selection to prioritize fetching resources that will be requested later in page load. This improves page load time as the browser caches preloaded resources so they are available immediately when needed.', 'wee-core' ),
		'preload_variants' => __( 'Select the variants of Google fonts that should get preloaded. Leave empty to preload all variants.', 'wee-core' ),
		'preload_subsets'  => __( 'Select the subsets of Google fonts that should get preloaded. Leave empty to preload all subsets.', 'wee-core' ),
		'offscreen'        => __( 'When enabled, Containers that are below the fold are only rendered when the visitor scrolls near them. This reduces the amount of work the browser does during the initial load, which can make pages load faster and scroll more smoothly — especially on content-heavy pages. Headers, footers, and the first (few) above-the-fold Containers are automatically exempted so hero content is unaffected.', 'wee-core' ),
		'above_fold'       => __( 'Number of Containers at the top of the page body that are treated as above-the-fold and therefore kept out of the offscreen-rendering optimization. Increase this if your pages typically start with more than one hero-style Container. Lower it to 0 for page types that start straight into content with no hero. In pixels.', 'wee-core' ),
		'emojis'           => __( "If you don't use emojis you can improve performance by removing WordPress' emojis script.", 'wee-core' ),
		'migrate'          => __( 'If you are not using any deprecated jQuery code, you can disable this script to improve performance.', 'wee-core' ),
		'jquery_footer'    => __( "Set to 'on' to defer loading of jQuery to the footer of the page. This will only take effect if no other jQuery dependent scripts are added to the head. Turning this on can cause JS scripts to break, use with caution.", 'wee-core' ),
		'styles_footer'    => __( "Set to 'on' to defer loading of the stylesheets to the footer of the page. This improves page load time by making the styles non-render-blocking. Depending on the connection speed, a flash of unstyled content (FOUC) might occur.", 'wee-core' ),
		'gzip'             => __( "Set to 'on' to add compression and browser caching rules to the .htaccess file. Brotli is used when the server offers it, with Gzip as the fallback. IMPORTANT: This option works only on Apache and LiteSpeed web servers, and needs mod_deflate (or mod_brotli) and mod_expires enabled.", 'wee-core' ),
		'video_facade'     => __( 'Use video facade in order to load video player only when video is played. IMPORTANT: This option is only applied to YouTube and Vimeo elements.', 'wee-core' ),
		'clear_cache'      => __( "Set to 'on' to clear WP's object cache on post edit, post deletion, and WeellooW Form Entries page view. This is useful, if your setup or hoster uses persistent object caching, to make sure that queries update when you add or remove posts.", 'wee-core' ),
		'persist_cache'    => __( "Set to 'on' to store WeellooW's internal query results in the persistent object cache, instead of only for the duration of each page request. This only has an effect, if your setup or hoster uses persistent object caching.", 'wee-core' ),
		'revisions'        => __( 'Controls how many revisions WordPress keeps for each post or page. Set to "-1" to use the WordPress default (unlimited), "0" to disable revisions completely, or any higher number to keep only that many of the most recent revisions. Limiting revisions keeps the database smaller and prevents the post editor from running out of memory on content-heavy pages that have built up a large revision history. In pixels.', 'wee-core' ),
		'svg_upload'       => __( 'Enable upload of SVG files and improve performance through their smaller image and logo file size. SVG files can carry scripts, so only administrators can upload them.', 'wee-core' ),
		'upload_format'    => __( 'Select a modern format to use when uploading new images to the media library. If you choose AVIF but your server is not able to convert to this format, it will automatically fall back to webP. You can also convert all your existing images on the System Status page.', 'wee-core' ),
		'keep_original'    => __( 'If enabled, not only the image with its original upload format will be kept, but also the created thumbnails. This will increase the filesystem storage use of your images.', 'wee-core' ),
		'display_format'   => __( 'If set to "original", WeellooW will try to load the images in their original upload format. If set to "modern", it will try to load the images in the upload image format you set above.', 'wee-core' ),
		'jpeg_quality'     => __( 'Controls the quality of the generated image sizes for every uploaded image. Ranges between 0 and 100 percent. Higher values lead to better image quality but also higher file sizes. NOTE: After changing this value, please install and run the Regenerate Thumbnails plugin once.', 'wee-core' ),
		'webp_quality'     => __( 'Controls the quality of the generated image sizes for every uploaded webP image. Ranges between 0 and 100 percent. Higher values lead to better image quality but also higher file sizes. NOTE: After changing this value, please install and run the Regenerate Thumbnails plugin once.', 'wee-core' ),
		'image_sizes'      => __( 'Choose which WeellooW image sizes should be created for every image uploaded to the Media Library. When you remove image sizes here, please check your site to make sure all layouts display correctly. After changing this value, please install and run the Regenerate Thumbnails plugin once.', 'wee-core' ),
		'big_image'        => __( 'Sets the threshold for image height and width, above which WordPress will scale down newly uploaded images to this values as max-width or max-height. Set to "0" to disable the threshold completely. In pixels.', 'wee-core' ),
		'img_lazy'         => __( "Choose your preferred lazy loading method for your website's images to improve performance. IMPORTANT: The WordPress native method can cause issues with dynamically loaded elements like image carousels.", 'wee-core' ),
		'css_method'       => __( 'Select "File" mode to compile the dynamic CSS to files (a separate file will be created inside of the uploads/weelloow-styles folder), "Database" mode to cache the CSS in your database, or select "Disabled" to disable.', 'wee-core' ),
		'css_combine'      => __( "Third party CSS files of the selected plugins will be combined into WeellooW's main stylesheet. IMPORTANT: Enabling this option is not recommended when you are are using third party file combining services, like cache plugins. When this option is changed, WeellooW Caches have to be reset for changes to apply.", 'wee-core' ),
		'mq_async'         => __( 'When enabled, the CSS media-queries will be enqueued separately and then loaded asynchronously, improving performance on mobile and desktop.', 'wee-core' ),
		'critical_on'      => __( "Set to 'on' to enable the generation of critical CSS. Once enabled, the critical CSS below is inlined at the top of every page.", 'wee-core' ),
		'cache_ip'         => __( 'For unique cases where you are using CloudFlare and a cache server, ex: varnish cache. Enter your cache server IP to clear the Global Options dynamic CSS cache. Consult with your server admin for help.', 'wee-core' ),
		'js_compiler'      => __( 'By default all the JavaScript files are combined. Disabling the JS compiler will load non-combined JavaScript files. This will have an impact on the performance of your site.', 'wee-core' ),
	),
	'deps' => array(
		'preload_variants' => array( 'preload_mode' => 'all|google_fonts' ),
		'preload_subsets'  => array( 'preload_mode' => 'all|google_fonts' ),
		'above_fold'       => array( 'offscreen' => '1' ),
	),
	'field_order' => array(
		'iframe_lazy', 'font_display', 'preload_mode', 'preload_variants', 'preload_subsets', 'offscreen', 'above_fold', 'emojis', 'migrate', 'jquery_footer', 'styles_footer', 'gzip', 'video_facade', 'clear_cache', 'persist_cache', 'revisions',
		'info_images', 'svg_upload', 'upload_format', 'keep_original', 'display_format', 'jpeg_quality', 'webp_quality', 'image_sizes', 'big_image', 'img_lazy',
		'info_dynamic', 'css_method', 'css_combine', 'mq_async', 'critical_on', 'cache_ip', 'js_compiler', 'reset_caches', 'info_pwa', 'note_pwa',
	),
	'css' => static function ( array $v ): string {
		return Perf::css( $v );
	},
	'hooks' => static function ( array $v ): void {
		Perf::boot( $v );
	},
);
