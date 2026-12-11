<?php
/**
 * Builder Elements rows wired in patches 301-303 (Parity\ElementsG): element defaults, CSS, hidden rows.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Parity\ElementsG;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class ElementsGTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		\WeeBuilder\Elements\Registry::reset();
		parent::tear_down();
	}

	public function test_rows_become_element_defaults(): void {
		$v = array(
			'tabs_autoplay_speed'                       => '3500',
			'tabs_mobile_mode'                          => 'toggle',
			'tabs_mobile_breakpoint'                    => 'small',
			'tabs_mobile_sticky_tabs'                   => 'yes',
			'syntax_highlighter_line_numbers'           => 'yes',
			'syntax_highlighter_copy_to_clipboard_text' => 'Copy to Clipboard',
			'gallery_pagination_type'                   => 'infinite',
			'countdown_timezone'                        => 'user_time',
			'countdown_show_weeks'                      => 'yes',
			'countdown_link_target'                     => '_blank',
			'progressbar_text_position'                 => 'below_bar',
			'progressbar_maximum_value_text_position'   => 'above_bar',
			'social_links_tooltip_placement'            => 'Left',
			'before_after_label_placement'              => 'image-up-down',
			'before_after_label_hover_type'             => 'individual',
			'before_after_handle_type'                  => 'diamond',
			'before_after_orientation'                  => 'vertical',
			'before_after_handle_movement'              => 'hover',
		);

		$this->assertSame( array( 'interval' => 3500, 'mobileMode' => 'toggle', 'mobileAt' => 'small', 'sticky' => true ), ElementsG::defaults_for( 'tabs', $v ) );
		$this->assertSame( array( 'lineNumbers' => true, 'copyText' => 'Copy to Clipboard' ), ElementsG::defaults_for( 'code-block', $v ) );
		$this->assertSame( array( 'pagination' => 'infinite' ), ElementsG::defaults_for( 'gallery', $v ) );
		$this->assertSame( array( 'timezone' => 'user', 'weeks' => true, 'link' => array( 'url' => '', 'target' => '_blank', 'rel' => '' ) ), ElementsG::defaults_for( 'countdown', $v ) );
		$this->assertSame( array( 'valuePos' => 'below', 'maxPos' => 'above' ), ElementsG::defaults_for( 'progress-bar', $v ) );
		$this->assertSame( array( 'tooltip' => 'left' ), ElementsG::defaults_for( 'social-icons', $v ) );
		$this->assertSame( array( 'labelPlacement' => 'image-up-down', 'labelHover' => 'individual', 'handle' => 'diamond', 'orientation' => 'vertical', 'movement' => 'hover' ), ElementsG::defaults_for( 'before-after', $v ) );
		$this->assertSame( array(), ElementsG::defaults_for( 'tabs', array( 'tabs_mobile_mode' => 'bogus', 'tabs_autoplay_speed' => 'x' ) ), 'bad values are ignored' );
		$this->assertSame( array(), ElementsG::defaults_for( 'heading', $v ) );
	}

	public function test_the_saved_rows_reach_the_builder_elements(): void {
		Store::save_all( array( 'builder' => array( 'tabs_mobile_mode' => 'carousel', 'countdown_timezone' => 'site_time' ) ) );
		Registry::flush();
		Features::reset();
		Features::run();
		\WeeBuilder\Elements\Registry::reset();
		add_action( 'wee_builder_register_elements', array( \WeeBuilder\Elements\Registry::class, 'register_core' ), 5 );
		$reg = \WeeBuilder\Elements\Registry::instance();

		$this->assertSame( 'carousel', $reg->get( 'tabs' )->content_defaults()['mobileMode'] );
		$this->assertSame( 'site', $reg->get( 'countdown' )->content_defaults()['timezone'] );
	}

	public function test_css(): void {
		$css = ElementsG::css(
			array(
				'tabs_autoplay_indicator_color'                   => '#ff0000',
				'tabs_autoplay_indicator_size'                    => '5',
				'syntax_highlighter_line_number_background_color' => '#111111',
				'syntax_highlighter_line_number_text_color'       => '#eeeeee',
				'progressbar_maximum_value_color'                 => '#00ff00',
				'before_after_font_size'                          => '18',
				'before_after_accent_color'                       => '#336699',
				'before_after_handle_color'                       => '#ffffff',
				'before_after_handle_bg'                          => '#000000',
				'countdown_heading_font_size'                     => '22px',
				'countdown_heading_text_color'                    => '#123456',
				'countdown_link_text_color'                       => '#654321',
				'counter_box_icon_size'                           => '40',
				'counter_box_icon_top'                            => 'yes',
			)
		);

		$this->assertStringContainsString( ':where(.wee-tabs){--wee-tabs-indicator:#ff0000;--wee-tabs-indicator-size:5px;}', $css );
		$this->assertStringContainsString( ':where(.wee-code){--wee-code-ln-bg:#111111;--wee-code-ln-color:#eeeeee;}', $css );
		$this->assertStringContainsString( ':where(.wee-progress) .wee-progress__max{color:#00ff00}', $css );
		$this->assertStringContainsString( ':where(.wee-ba,.wee-ba-wrap){--wee-ba-label-size:18px;--wee-ba-accent:#336699;--wee-ba-label-bg:color-mix(in srgb,#336699 20%,transparent);--wee-ba-handle-color:#ffffff;--wee-ba-handle-bg:#000000;}', $css );
		$this->assertStringContainsString( ':where(.wee-countdown) .wee-countdown__heading{font-size:22px;color:#123456}', $css );
		$this->assertStringContainsString( ':where(.wee-countdown) .wee-countdown__link{color:#654321}', $css );
		$this->assertStringContainsString( ':where(.wee-counter) .wee-counter__icon{font-size:40px}', $css );
		$this->assertStringContainsString( 'justify-content:center;margin:0 0 .25em}', $css );

		$this->assertSame( ':where(.wee-counter) .wee-counter__icon{font-size:50px}', ElementsG::css( array() ), 'nothing else without values' );
	}

	public function test_rows_without_a_feature_are_hidden(): void {
		$fields = Registry::sections()['builder']['fields'];

		foreach ( array( 'tabs_icon_position', 'tabs_icon_size', 'tabs_icon_color', 'tabs_icon_active_color', 'content_box_link_type', 'content_box_link_area', 'content_box_link_target', 'full_boxed_pricing_box_heading_color', 'testimonials_speed' ) as $id ) {
			$this->assertArrayNotHasKey( $id, $fields, $id );
		}

		foreach ( array( 'tabs_autoplay_speed', 'tabs_mobile_mode', 'countdown_timezone', 'before_after_handle_type', 'counter_box_icon_size', 'syntax_highlighter_line_numbers' ) as $id ) {
			$this->assertArrayHasKey( $id, $fields, $id );
		}
	}
}
