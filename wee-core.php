<?php
/**
 * Plugin Name:       Wee-Core
 * Description:       Shared additions and core extras for the WeellooW family.
 * Version:           1.0.15
 * Requires at least: 7.0
 * Requires PHP:      8.1
 * Author:            1HotDesigns
 * Author URI:        https://1hotdesigns.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wee-core
 *
 * @package WeeCore
 */

defined( 'ABSPATH' ) || exit;

define( 'WEE_CORE_VERSION', '1.0.15' );
define( 'WEE_CORE_FILE', __FILE__ );
define( 'WEE_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once WEE_CORE_PATH . 'includes/Options/Fields.php';
require_once WEE_CORE_PATH . 'includes/Options/F.php';
require_once WEE_CORE_PATH . 'includes/Options/Auto.php';
require_once WEE_CORE_PATH . 'includes/Options/Registry.php';
require_once WEE_CORE_PATH . 'includes/Options/Store.php';
require_once WEE_CORE_PATH . 'includes/Options/Output.php';
require_once WEE_CORE_PATH . 'includes/Options/Page.php';
require_once WEE_CORE_PATH . 'includes/Options/Transfer.php';
require_once WEE_CORE_PATH . 'includes/Options/Features.php';
require_once WEE_CORE_PATH . 'includes/Options/Chrome.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ThemeCore.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Legacy.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/PageSlider.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Logo.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Bars.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/FooterBg.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Typo.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Content.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Posts.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Lightbox.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Gallery.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/PortfolioMeta.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Map.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/FormsX.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/SearchX.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Privacy.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Extras.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Advanced.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Perf.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Auth.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Elements.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsB.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsC.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsD.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsE.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsF.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/ElementsG.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Components.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/Consent.php';
require_once WEE_CORE_PATH . 'includes/Options/Parity/System.php';
require_once WEE_CORE_PATH . 'includes/Options/Social.php';
require_once WEE_CORE_PATH . 'includes/Options/Slider.php';
require_once WEE_CORE_PATH . 'includes/Options/Captcha.php';
require_once WEE_CORE_PATH . 'includes/Options/Contact.php';
require_once WEE_CORE_PATH . 'includes/Options/Maintenance.php';
require_once WEE_CORE_PATH . 'includes/Options/Abilities.php';
require_once WEE_CORE_PATH . 'includes/Options/PageOptions.php';
require_once WEE_CORE_PATH . 'includes/Options/BuilderOptions.php'; // wee-patch-1181

\WeeCore\Options\Output::hooks();
\WeeCore\Options\Page::hooks();
\WeeCore\Options\Transfer::boot();
\WeeCore\Options\Features::hooks();
\WeeCore\Options\Contact::hooks();
\WeeCore\Options\Abilities::hooks();
\WeeCore\Options\PageOptions::hooks();
\WeeCore\Options\BuilderOptions::hooks(); // wee-patch-1181
