<?php
/**
 * Every extension field is valid, grouped and survives its own sanitizer.
 *
 * @package WeeCore
 */

use WeeCore\Options\Fields;
use WeeCore\Options\Registry;

class ExtensionsTest extends WP_UnitTestCase {

	public function test_every_field_has_a_real_group(): void {
		foreach ( Registry::sections() as $slug => $section ) {
			$groups = (array) ( $section['groups'] ?? array() );

			foreach ( $section['fields'] as $id => $field ) {
				if ( array() === $groups ) {
					continue;
				}

				$this->assertArrayHasKey( $field['group'] ?? '', $groups, "$slug.$id has no valid group" );
			}
		}
	}

	public function test_defaults_survive_their_sanitizer(): void {
		foreach ( Registry::sections() as $slug => $section ) {
			foreach ( $section['fields'] as $id => $field ) {
				$default = (string) ( $field['default'] ?? '' );

				if ( 'toggle' === ( $field['type'] ?? '' ) ) {
					$default = '1' === $default ? '1' : '0';
				}

				$this->assertSame( $default, (string) Fields::sanitize( $field, $default ), "$slug.$id default changes when sanitized" );
			}
		}
	}

	private function boot( array $values ): void {
		\WeeCore\Options\Store::save_all( $values );
		Registry::flush();
		\WeeCore\Options\Features::reset();
		\WeeCore\Options\Features::run();
	}

	public function test_builder_elements_can_be_switched_off(): void {
		$this->boot( array( 'builder' => array( 'el_countdown' => '0' ) ) );

		$this->assertFalse( apply_filters( 'wee_builder_element_enabled', true, 'countdown' ) );
		$this->assertTrue( apply_filters( 'wee_builder_element_enabled', true, 'heading' ) );
		$this->assertTrue( apply_filters( 'wee_builder_element_enabled', true, 'container' ) );
	}

	public function test_builder_element_defaults_are_applied_and_empty_means_builder_default(): void {
		$this->boot( array( 'builder' => array( 'def_heading_level' => '4', 'd_button_target' => '1', 'd_counter_start' => '5', 'd_button_text' => '' ) ) );

		$h = apply_filters( 'wee_builder_element_defaults', array( 'level' => '2' ), 'heading' );
		$b = apply_filters( 'wee_builder_element_defaults', array( 'text' => 'Click', 'target' => false ), 'button' );
		$c = apply_filters( 'wee_builder_element_defaults', array( 'start' => 0 ), 'counter' );

		$this->assertSame( '4', $h['level'] );
		$this->assertTrue( $b['target'] );
		$this->assertSame( 'Click', $b['text'] );
		$this->assertSame( 5, $c['start'] );
	}

	public function test_every_registered_core_element_has_a_toggle_or_is_structural(): void {
		$fields = Registry::sections()['builder']['fields'];

		foreach ( array( 'heading', 'button', 'tabs', 'nav-menu', 'custom-cursor', 'video' ) as $type ) {
			$this->assertArrayHasKey( 'el_' . str_replace( '-', '_', $type ), $fields );
		}

		$this->assertArrayNotHasKey( 'el_container', $fields );
		$this->assertArrayNotHasKey( 'el_column', $fields );
	}

	public function test_builder_style_defaults_are_filtered_per_element_type(): void {
		$this->boot( array( 'builder' => array( 's_heading_color' => '#ff0000', 's_heading_fontsize_mobile' => '20px', 's_heading_borderwidth' => '2px' ) ) );

		$style = apply_filters( 'wee_builder_default_style', array(), 'heading' );

		$this->assertSame( '#ff0000', $style['desktop']['color'] );
		$this->assertSame( '20px', $style['mobile']['fontSize'] );
		$this->assertSame( 'solid', $style['desktop']['borderStyle'] );
		$this->assertSame( array(), apply_filters( 'wee_builder_default_style', array(), 'button' ) );
	}

	public function test_performance_has_at_least_thirty_two_options(): void {
		$this->assertGreaterThanOrEqual( 32, count( Registry::sections()['performance']['fields'] ) );
	}

	public function test_image_icon_link_richtext_and_repeater_defaults_reach_the_elements(): void {
		$this->boot(
			array(
				'builder' => array(
					'd_image_image'      => 'https://example.com/a.jpg',
					'd_icon_slug'        => 'check',
					'd_icon_box_link'    => 'https://example.com/go',
					'd_icon_box_link_new' => '1',
					'd_text_html'        => '<p>Hello <strong>there</strong></p><script>alert(1)</script>',
					'd_marquee_items'    => '[{"text":"One"},{"text":"Two"}]',
				),
			)
		);

		$reg = \WeeBuilder\Elements\Registry::instance();

		$image = $reg->get( 'image' )->content_defaults();
		$this->assertSame( 'https://example.com/a.jpg', $image['image']['url'] );

		$this->assertSame( 'check', $reg->get( 'icon' )->content_defaults()['slug'] );

		$box = $reg->get( 'icon-box' )->content_defaults();
		$this->assertSame( 'https://example.com/go', $box['link']['url'] );
		$this->assertSame( '_blank', $box['link']['target'] );

		$text = $reg->get( 'text' )->content_defaults();
		$this->assertStringContainsString( '<strong>there</strong>', $text['html'] );
		$this->assertStringNotContainsString( '<script', $text['html'] );

		$items = $reg->get( 'marquee' )->content_defaults()['items'];
		$this->assertSame( 'One', $items[0]['text'] );
		$this->assertCount( 2, $items );
	}

	public function test_a_broken_repeater_default_is_ignored(): void {
		$this->boot( array( 'builder' => array( 'd_marquee_items' => 'not json' ) ) );

		$items = \WeeBuilder\Elements\Registry::instance()->get( 'marquee' )->content_defaults()['items'];

		$this->assertSame( 'Design', $items[0]['text'] );
	}
}
