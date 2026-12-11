<?php
/**
 * Avada parity, patch 279: slideshows, elastic slider, lightbox v3.
 *
 * @package WeeCore
 */

use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Gallery;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Lightbox;
use WeeCore\Options\Registry;
use WeeCore\Options\Slider;
use WeeCore\Options\Store;

class LightboxTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();

		parent::tear_down();
	}

	/** @param array<string,array<string,string>> $values Section values. */
	private function boot( array $values ): string {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Features::run();

		return Output::css();
	}

	private function image( string $title = 'Pic', string $caption = '' ): int {
		$id = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $title, 'post_excerpt' => $caption ) );
		update_post_meta( $id, '_wp_attached_file', sanitize_title( $title ) . '.jpg' );

		return $id;
	}

	public function test_fields_follow_avada_order(): void {
		$s = Registry::sections();
		$g = static function ( string $sid, string $group ) use ( $s ): array {
			return array_keys( array_filter( $s[ $sid ]['fields'], static fn( $f ) => $group === $f['group'] ) );
		};

		$this->assertSame( array( 'post_images', 'autoplay', 'smooth_height', 'interval', 'video_dots', 'nav_box', 'arrow_size' ), array_slice( array_keys( $s['slideshows']['fields'] ), 0, 7 ) );
		$this->assertSame( array( 'el_dims', 'el_anim', 'el_autoplay', 'el_interval', 'el_speed', 'el_thumb_w' ), array_slice( array_keys( $s['elastic']['fields'] ), 0, 6 ) );
		$this->assertSame( array( 'enabled', 'featured', 'behavior', 'devices', 'post_images' ), array_slice( $g( 'lightbox', 'general' ), 0, 5 ) );
		$this->assertSame( array( 'thumbs_pos', 'thumb_size', 'thumb_radius' ), $g( 'lightbox', 'thumbs' ) );
		$this->assertSame( 'dims', $s['lightbox']['fields']['vid_dims']['type'] );
		$this->assertArrayNotHasKey( 'no_loop', $s['lightbox']['fields'] );
	}

	public function test_lightbox_script_options_and_css_variables(): void {
		$css = $this->boot( array( 'lightbox' => array( 'enabled' => '1', 'thumbs_pos' => 'left', 'loop' => '1', 'zoom' => '3', 'devices' => 'large', 'icon_size' => '24', 'vid_dims' => '1600px|900px', 'skin' => 'colors', 'overlay_color' => '#112233' ) ) );
		$js  = Features::js_options()['lightbox'];

		$this->assertTrue( $js['v3'] );
		$this->assertSame( 'left', $js['thumbsPos'] );
		$this->assertTrue( $js['loop'] );
		$this->assertSame( 3.0, $js['zoom'] );
		$this->assertSame( array( 'large' ), $js['devices'] );
		$this->assertStringContainsString( '--lb-icon:24px', $css );
		$this->assertStringContainsString( '--lb-vratio:1600/900', $css );
		$this->assertStringContainsString( '.weelloow-lb.lb-skin-colors{--lb-bg:#112233}', $css );
	}

	public function test_post_images_off_keeps_only_galleries(): void {
		$this->assertSame( '.wp-block-gallery img,.gallery img', Lightbox::js( array( 'enabled' => '1', 'post_images' => '0' ) )['selector'] );
		$this->assertSame( array(), Lightbox::js( array( 'enabled' => '0' ) ) );
	}

	public function test_old_lightbox_values_keep_their_look(): void {
		$l = Legacy::lightbox( array( 'no_loop' => '1', 'thumbs' => '1', 'thumb_pos' => 'top', 'cap_over' => 'over', 'transition' => 'none', 'icon_size' => '22px', 'vid_width' => '960px', 'arrow_bg' => '#000000' ) );

		$this->assertSame( '0', $l['loop'] );
		$this->assertSame( 'top', $l['thumbs_pos'] );
		$this->assertSame( 'overlay', $l['cap_layout'] );
		$this->assertSame( 'fade', $l['transition'] );
		$this->assertSame( '0', $l['slide_ms'] );
		$this->assertSame( '22', $l['icon_size'] );
		$this->assertSame( '960px|540px', $l['vid_dims'] );
		$this->assertSame( '1', $l['arrow_bg_on'] );
		$this->assertSame( '1', $l['zoom'] );
	}

	public function test_elastic_slider_has_thumbnails_title_and_own_timing(): void {
		$a = $this->image( 'First', 'Cap one' );
		$b = $this->image( 'Second' );
		$this->boot( array( 'elastic' => array( 'el_autoplay' => '0', 'el_interval' => '4200', 'el_anim' => 'center', 'el_thumb_w' => '90', 'el_dims' => '80%|300px' ) ) );

		$html = Slider::render( Store::values()['slideshows'], array( 'ids' => $a . ',' . $b, 'effect' => 'elastic' ) );

		$this->assertStringContainsString( 'weelloow-slider--elastic weelloow-slider--from-center', $html );
		$this->assertStringContainsString( 'data-autoplay="0"', $html );
		$this->assertStringContainsString( 'data-interval="4200"', $html );
		$this->assertStringContainsString( 'weelloow-slider__thumb', $html );
		$this->assertStringContainsString( '<strong>First</strong><span>Cap one</span>', $html );

		$css = Output::css();
		$this->assertStringContainsString( '.weelloow-slider--elastic{--el-thumb:90px}', $css );
		$this->assertStringContainsString( 'width:80%', $css );
	}

	public function test_video_slide_and_nav_box(): void {
		$v = self::factory()->attachment->create( array( 'post_mime_type' => 'video/mp4', 'post_title' => 'Clip' ) );
		$a = $this->image();
		$css = $this->boot( array( 'slideshows' => array( 'video_dots' => '0', 'nav_box' => '30px|30px' ) ) );

		$html = Slider::render( Store::values()['slideshows'], array( 'ids' => $v . ',' . $a ) );

		$this->assertStringContainsString( 'weelloow-slider--no-video-dots', $html );
		$this->assertStringContainsString( 'is-video', $html );
		$this->assertStringContainsString( '<video', $html );
		$this->assertStringContainsString( '.weelloow-slider__arrow{width:30px;height:30px', $css );
	}

	public function test_extra_featured_images(): void {
		$post = self::factory()->post->create();
		$a    = $this->image( 'A' );
		$b    = $this->image( 'B' );
		set_post_thumbnail( $post, $a );
		update_post_meta( $post, Gallery::META . '2', $b );

		$this->assertSame( array( $a, $b ), Gallery::ids( $post ) );
		$this->assertStringContainsString( 'weelloow-featured--slideshow', Gallery::html( Gallery::ids( $post ) ) );
	}
}
