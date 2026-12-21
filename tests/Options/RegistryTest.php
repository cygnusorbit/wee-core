<?php
/**
 * The option sections are well formed.
 *
 * @package WeeCore
 */

use WeeCore\Options\Fields;
use WeeCore\Options\Registry;

class RegistryTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Registry::flush();
	}

	public function test_built_in_sections_load_in_order(): void {
		$this->assertSame(
			array(
				'layout', 'responsive', 'colors',
				'header', 'menu', 'logo', 'titlebar', 'breadcrumbs', 'sliding', 'footer', 'background', 'typography',
				'blog', 'portfolio', 'social', 'slideshows', 'elastic', 'lightbox', 'forms', 'contact', 'search', 'genericpages', 'privacy', 'extras',
				'advanced', 'maintenance', 'authpages', 'performance', 'customcss', 'builder', 'importexport',
			),
			array_keys( Registry::sections() )
		);
	}

	public function test_every_field_is_complete_and_its_default_is_valid(): void {
		foreach ( Registry::sections() as $sid => $section ) {
			$this->assertTrue( ! empty( $section['fields'] ) || null !== $section['render'], $sid );

			foreach ( $section['fields'] as $fid => $field ) {
				$this->assertContains( $field['type'], array( 'toggle', 'choice', 'select', 'number', 'dimension', 'color', 'font', 'text', 'textarea', 'url', 'image', 'palette', 'note', 'imageselect', 'spacing', 'typography', 'typosets', 'multi', 'fonts', 'socials', 'dims', 'rows' ), "$sid.$fid type" );
				$this->assertSame( $field['default'], Fields::sanitize( $field, $field['default'] ), "$sid.$fid default must survive its own sanitizer" );

				foreach ( array_keys( (array) $field['depends'] ) as $on ) {
					$this->assertArrayHasKey( $on, $section['fields'], "$sid.$fid depends on a field of its own section" );
				}
			}
		}
	}

	public function test_add_ons_can_add_a_section(): void {
		add_filter(
			'weelloow_options_sections',
			static function ( $sections ) {
				$sections['extra'] = array( 'title' => 'Extra', 'order' => 5, 'fields' => array( 'on' => array( 'type' => 'toggle', 'label' => 'On' ) ) );
				return $sections;
			}
		);
		Registry::flush();

		$this->assertSame( 'extra', array_key_first( Registry::sections() ) );
	}
}
