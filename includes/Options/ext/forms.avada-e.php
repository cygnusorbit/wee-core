<?php
/**
 * Options section extension (Avada parity layer E, patch 281): Forms, field for field.
 *
 * @package WeeCore
 */

use WeeCore\Options\F;
use WeeCore\Options\Parity\FormsX;

defined( 'ABSPATH' ) || exit;

$weeo_langs = array( 'auto' => 'Auto (User browser language)', 'ar-eg' => 'Arabic (Egypt)', 'bg-bg' => 'Bulgarian (Bulgaria)', 'zh-cn' => 'Chinese (Simplified, China)', 'zh-tw' => 'Chinese (Traditional, Taiwan)', 'hr-hr' => 'Croatian (Croatia)', 'cs-cz' => 'Czech (Czech Republic)', 'da-dk' => 'Danish (Denmark)', 'nl-nl' => 'Dutch (Netherlands)', 'en-us' => 'English (United States)', 'fa-ir' => 'Farsi (Iran)', 'fi-fi' => 'Finnish (Finland)', 'fr-fr' => 'French (France)', 'de-de' => 'German (Germany)', 'el-gr' => 'Greek (Greece)', 'he-il' => 'Hebrew (Israel)', 'hi-in' => 'Hindi (India)', 'hu-hu' => 'Hungarian (Hungary)', 'id-id' => 'Indonesian (Indonesia)', 'it-it' => 'Italian (Italy)', 'ja-jp' => 'Japanese (Japan)', 'tlh' => 'Klingon (Qo’noS)', 'ko-kr' => 'Korean (Korea)', 'lt-lt' => 'Lithuanian (Lithuania)', 'ms-my' => 'Malay (Malaysia)', 'nb-no' => 'Norwegian Bokmål (Norway)', 'pl-pl' => 'Polish (Poland)', 'pt-br' => 'Portuguese (Brazil)', 'ro-ro' => 'Romanian (Romania)', 'ru-ru' => 'Russian (Russia)', 'sr-ba' => 'Serbian (Bosnia and Herzegovina)', 'sk-sk' => 'Slovak (Slovakia)', 'sl-si' => 'Slovenian (Slovenia)', 'es-es' => 'Spanish (Spain)', 'sv-se' => 'Swedish (Sweden)', 'tl-ph' => 'Tagalog (Philippines)', 'th-th' => 'Thai (Thailand)', 'tr-tr' => 'Turkish (Turkey)', 'uk-ua' => 'Ukrainian (Ukraine)', 'vi-vn' => 'Vietnamese (Vietnam)' );
$weeo_api   = array( 'auth' => __( 'OAuth', 'wee-core' ), 'key' => __( 'API Key', 'wee-core' ), 'off' => __( 'Off', 'wee-core' ) );
$weeo_views = function_exists( 'get_option' ) ? FormsX::views() : 0;

return array(
	// avada-forms v1
	'assign' => array(
		'captcha_comments' => 'turnstile',
		'input_font'       => 'styling',
	),
	'fields' => array(
		'note_styling'   => F::note( '<strong>IMPORTANT NOTE:</strong> ' . __( 'The options on this tab apply to all forms throughout the site, including the WeellooW contact form, the Mailchimp form, search forms and the 3rd party plugins that use standard form fields.', 'wee-core' ), 'styling' ),
		'form_views'     => F::choice( __( 'Form Views Counter', 'wee-core' ), array( 'page_load' => __( 'Page Load', 'wee-core' ), 'ajax' => __( 'Ajax', 'wee-core' ), 'disabled' => __( 'Disabled', 'wee-core' ) ), 'ajax', array( 'group' => 'styling' ) ),
		'views_counting' => F::select( __( 'Form Views Counting', 'wee-core' ), array( 'all' => __( 'All', 'wee-core' ), 'logged_out' => __( 'Logged Out', 'wee-core' ), 'non_admins' => __( 'Non-Admins', 'wee-core' ) ), 'all', array( 'group' => 'styling' ) ),
		'date_l10n'      => F::toggle( __( 'Enable Date/Time Picker Localization', 'wee-core' ), false, array( 'group' => 'styling' ) ),
		'rc_badge'       => F::choice( __( 'reCAPTCHA Badge Position', 'wee-core' ), array( 'inline' => __( 'Inline', 'wee-core' ), 'bottomleft' => __( 'Bottom Left', 'wee-core' ), 'bottomright' => __( 'Bottom Right', 'wee-core' ), 'hide' => __( 'Hide', 'wee-core' ) ), 'inline', array( 'group' => 'recaptcha' ) ),
		'rc_login'       => F::toggle( __( 'reCAPTCHA For User Elements', 'wee-core' ), false, array( 'group' => 'recaptcha' ) ),
		'rc_comments'    => F::toggle( __( 'reCAPTCHA For Comments', 'wee-core' ), false, array( 'group' => 'recaptcha' ) ),
		'hs_api'         => F::choice( __( 'HubSpot API', 'wee-core' ), $weeo_api, 'off', array( 'group' => 'hubspot' ) ),
		'hs_key'         => F::text( __( 'HubSpot API Key', 'wee-core' ), '', array( 'group' => 'hubspot' ) ),
		'hs_oauth'       => F::note( '<strong>' . __( 'OAuth is not available here.', 'wee-core' ) . '</strong> ' . __( 'Connecting by OAuth needs a registered HubSpot app. Choose "API Key" and paste a private app access token (scopes: crm.objects.contacts.read and write) to send contact form entries to HubSpot as contacts.', 'wee-core' ) . ' <a href="https://developers.hubspot.com/docs/api/private-apps" target="_blank" rel="noopener">' . __( 'HubSpot private apps documentation.', 'wee-core' ) . '</a>', 'hubspot' ),
		'hs_reset'       => F::note( FormsX::reset_note( 'hubspot', __( 'Reset HubSpot Properties', 'wee-core' ), __( 'Resets all HubSpot properties data.', 'wee-core' ), __( 'Reset HubSpot Cache', 'wee-core' ) ), 'hubspot' ),
		'mailchimp_api'  => F::choice( __( 'Mailchimp API', 'wee-core' ), $weeo_api, 'off', array( 'group' => 'mailchimp' ) ),
		'mc_key'         => F::text( __( 'Mailchimp API Key', 'wee-core' ), '', array( 'group' => 'mailchimp' ) ),
		'mc_oauth'       => F::note( '<strong>' . __( 'OAuth is not available here.', 'wee-core' ) . '</strong> ' . __( 'Connecting by OAuth needs a registered Mailchimp app. Choose "API Key", paste your key and the audience ID below, and the [weelloow_mailchimp] form subscribes visitors through the API (double opt-in).', 'wee-core' ) . ' <a href="https://mailchimp.com/help/about-api-keys/" target="_blank" rel="noopener">' . __( 'Mailchimp API key documentation.', 'wee-core' ) . '</a>', 'mailchimp' ),
		'mc_reset'       => F::note( FormsX::reset_note( 'mailchimp', __( 'Reset Mailchimp Lists and Fields', 'wee-core' ), __( 'Resets all Mailchimp lists and fields data.', 'wee-core' ), __( 'Reset Mailchimp Cache', 'wee-core' ) ), 'mailchimp' ),
		'mc_list'        => F::text( __( 'Mailchimp audience ID', 'wee-core' ), '', array( 'group' => 'mailchimp', 'desc' => __( 'Audience > Settings > Audience name and defaults > Audience ID. Used with the API Key method.', 'wee-core' ) ) ),
	),
	'fields_override' => array(
		'border_width'  => F::sp( __( 'Field border width', 'wee-core' ), 'styling', '', 'border-width', '' ),
		'radius'        => F::n( __( 'Field corner radius', 'wee-core' ), 'styling', '', '', '', '', array( 'min' => 0, 'max' => 50, 'step' => 1 ) ),
		'ts_appearance' => F::choice( __( 'Turnstile appearance', 'wee-core' ), array( 'always' => __( 'Always', 'wee-core' ), 'interaction-only' => __( 'Interaction Only', 'wee-core' ) ), 'always', array( 'group' => 'turnstile' ) ),
		'ts_theme'      => F::choice( __( 'Theme', 'wee-core' ), array( 'auto' => __( 'Auto', 'wee-core' ), 'light' => __( 'Light', 'wee-core' ), 'dark' => __( 'Dark', 'wee-core' ) ), 'auto', array( 'group' => 'turnstile' ) ),
		'ts_size'       => F::choice( __( 'Size', 'wee-core' ), array( 'normal' => __( 'Normal (300px)', 'wee-core' ), 'flexible' => __( 'Flexible (100%)', 'wee-core' ), 'compact' => __( 'Compact (150px)', 'wee-core' ) ), 'normal', array( 'group' => 'turnstile' ) ),
		'ts_lang'       => F::select( __( 'Turnstile language code', 'wee-core' ), $weeo_langs, 'auto', array( 'group' => 'turnstile' ) ),
		'rc_version'    => F::choice( __( 'Version', 'wee-core' ), array( 'v2' => __( 'V2', 'wee-core' ), 'v3' => __( 'V3', 'wee-core' ) ), 'v2', array( 'group' => 'recaptcha' ) ),
		'rc_theme'      => F::choice( __( 'Theme (v2)', 'wee-core' ), array( 'light' => __( 'Light', 'wee-core' ), 'dark' => __( 'Dark', 'wee-core' ) ), 'light', array( 'group' => 'recaptcha' ) ),
		'rc_score'      => F::n( __( 'Lowest accepted score (v3)', 'wee-core' ), 'recaptcha', '0.5', '', '', '', array( 'min' => 0, 'max' => 1, 'step' => 0.1 ) ),
	),
	'descs' => array(
		'height'           => __( 'Controls the height of all search, form input and select fields. Enter value including CSS unit (px, em, rem), ex: 50px.', 'wee-core' ),
		'input_font'       => __( 'Controls the size of the form text. Enter value including any valid CSS unit, ex: 16px.', 'wee-core' ),
		'input_bg'         => __( 'Controls the background color of form fields.', 'wee-core' ),
		'input_text'       => __( 'Controls the color of the form text.', 'wee-core' ),
		'border_width'     => __( 'Controls the border size of the form fields. Enter values including any valid CSS unit, ex: 1px, 1px, 1px, 1px.', 'wee-core' ),
		'border_color'     => __( 'Controls the border color of the form fields.', 'wee-core' ),
		'focus'            => __( 'Controls the border color of the form fields when they have focus.', 'wee-core' ),
		'radius'           => __( 'Controls the border radius of the form fields. Also works, if border size is set to 0. In pixels.', 'wee-core' ),
		/* translators: %d: number of views */
		'form_views'       => sprintf( __( 'Set the method to update the form views, or disable them entirely. "Page Load" option will update using PHP when a page is retrieved. "Ajax" will send an additional request after the page loads. Contact form views so far: %d.', 'wee-core' ), $weeo_views ),
		'views_counting'   => __( 'Select which types of users will increase the form views on visit.', 'wee-core' ),
		'date_l10n'        => __( 'If your site is using a language other than English, enabling this option will load the localization file, fitting your WordPress language setting, via a CDN.', 'wee-core' ),
		'ts_site'          => __( 'Follow the steps in Cloudflare Turnstile docs to create/access your site key.', 'wee-core' ),
		'ts_secret'        => __( 'Follow the steps in Cloudflare Turnstile docs to create/access your secret key.', 'wee-core' ),
		'ts_appearance'    => __( 'Choose the Turnstile appearance mode. "Always" will display the widget on page load in any case, while "Interaction Only" will make it visible only when visitor interaction is required.', 'wee-core' ),
		'ts_theme'         => __( 'Choose the Turnstile color scheme.', 'wee-core' ),
		'ts_size'          => __( 'Choose the Turnstile widget size.', 'wee-core' ),
		'ts_lang'          => __( 'Choose the Turnstile widget language.', 'wee-core' ),
		'captcha_comments' => __( 'Turn on to add Turnstile to comment forms.', 'wee-core' ),
		'rc_version'       => __( 'Set the reCAPTCHA version you want to use and make sure your keys below match the set version.', 'wee-core' ),
		'rc_site'          => __( 'Follow the steps in our docs to get the site key.', 'wee-core' ),
		'rc_secret'        => __( 'Follow the steps in our docs to get the secret key.', 'wee-core' ),
		'rc_theme'         => __( 'Controls the reCAPTCHA color scheme.', 'wee-core' ),
		'rc_score'         => __( 'Set a threshold score that must be met by the reCAPTCHA response. The higher the score the harder it becomes for bots, but also false positives increase. In pixels.', 'wee-core' ),
		'rc_badge'         => __( "Set where and if the reCAPTCHA badge should be displayed. NOTE: Google's Terms and Privacy information needs to be displayed on the contact form.", 'wee-core' ),
		'rc_login'         => __( 'Turn on to add reCAPTCHA to the user login, user lost password and user registration forms.', 'wee-core' ),
		'rc_comments'      => __( 'Turn on to add reCAPTCHA to comment forms.', 'wee-core' ),
		'hs_api'           => __( 'Select a method to connect to your HubSpot account.', 'wee-core' ),
		'hs_key'           => __( 'Follow the steps in HubSpot docs to access your API key.', 'wee-core' ),
		'mailchimp_api'    => __( 'Select a method to connect to your Mailchimp account.', 'wee-core' ),
		'mc_key'           => __( 'Follow the steps in Mailchimp docs to access your API key.', 'wee-core' ),
	),
	'deps' => array(
		'hs_key'  => array( 'hs_api' => 'key' ),
		'mc_key'  => array( 'mailchimp_api' => 'key' ),
		'mc_list' => array( 'mailchimp_api' => 'key' ),
	),
	'field_order' => array(
		'note_styling', 'height', 'input_font', 'input_bg', 'input_text', 'border_width', 'border_color', 'focus', 'radius', 'form_views', 'views_counting', 'date_l10n',
		'ts_site', 'ts_secret', 'ts_appearance', 'ts_theme', 'ts_size', 'ts_lang', 'captcha_comments',
		'rc_version', 'rc_site', 'rc_secret', 'rc_theme', 'rc_score', 'rc_badge', 'rc_login', 'rc_comments',
		'hs_api', 'hs_key', 'hs_oauth', 'hs_reset',
		'mailchimp_api', 'mc_key', 'mc_oauth', 'mc_reset', 'mc_list',
	),
	'css' => static function ( array $v ): string {
		return FormsX::css( $v );
	},
	'js' => static function ( array $v ): array {
		return FormsX::js( $v );
	},
	'hooks' => static function ( array $v ): void {
		FormsX::boot( $v );
	},
);
