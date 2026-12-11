<?php
/**
 * Options section extension (Avada parity layer K, patches 301-303): Builder Elements rows that
 * needed a Wee-Builder feature first (Tabs, Code block, Gallery, Countdown, Progress bar, Social
 * Icons, Before / After, Counter), wired through Parity\ElementsG.
 *
 * @package WeeCore
 */

use WeeCore\Options\Parity\ElementsG;

defined( 'ABSPATH' ) || exit;

return array(
	// avada-elements v7 (layer K)
	'hooks' => array( ElementsG::class, 'hooks' ),
	'css'   => array( ElementsG::class, 'css' ),
	// Patch 303: Avada rows that do not fit Wee-Builder's elements (no tab icons, Icon Box has no
	// read-more link, no connected pricing tables, one testimonial per element so no slider).
	'hide'  => array(
		'tabs_icon_position',
		'tabs_icon_size',
		'tabs_icon_color',
		'tabs_icon_active_color',
		'content_box_link_type',
		'content_box_link_area',
		'content_box_link_target',
		'full_boxed_pricing_box_heading_color',
		'testimonials_speed',
	),
);
