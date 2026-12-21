<?php
/**
 * Generic Pages: plain pages follow the site design.
 *
 * @package WeeCore
 */

use WeeCore\Options\Output;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class GenericPagesTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		Registry::flush();
		delete_option( Store::OPTION );
	}

	public function test_styling_is_on_by_default_and_skips_built_pages(): void {
		$css = Output::css();

		$this->assertStringContainsString( 'body:not(.weelloow-builder-page):not(.wp-admin)', $css );
		$this->assertStringContainsString( 'padding:120px 121px 96px', $css );
	}

	public function test_switching_it_off_prints_nothing(): void {
		Store::save_all( array( 'genericpages' => array( 'apply' => '0' ) ) );

		$this->assertStringNotContainsString( ':not(.weelloow-builder-page)', Output::css() );
	}

	public function test_side_padding_is_a_setting(): void {
		Store::save_all( array( 'genericpages' => array( 'pad_desktop' => '80px' ) ) );

		$this->assertStringContainsString( 'padding:120px 80px 96px', Output::css() );
	}

	public function test_form_field_styling_can_be_switched_off(): void {
		$this->assertStringContainsString( 'input:not([type=checkbox]', Output::css() );

		Store::save_all( array( 'genericpages' => array( 'fields_skin' => '0' ) ) );

		$this->assertStringNotContainsString( 'input:not([type=checkbox]', Output::css() );
	}

	public function test_template_pickers_default_to_the_theme_template(): void {
		foreach ( array( 'tpl_single', 'tpl_archive', 'tpl_search', 'tpl_404' ) as $field ) {
			$this->assertSame( '', Store::get( 'genericpages', $field ), $field );
		}
	}

	public function test_a_template_id_that_is_not_in_the_list_is_dropped(): void {
		Store::save_all( array( 'genericpages' => array( 'tpl_404' => '99999999' ) ) );

		$this->assertSame( '', Store::get( 'genericpages', 'tpl_404' ) );
	}
}
