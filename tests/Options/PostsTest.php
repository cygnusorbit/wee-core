<?php
/**
 * Avada parity, patch 276: blog, portfolio and social media.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Output;
use WeeCore\Options\Parity\Legacy;
use WeeCore\Options\Parity\Posts;
use WeeCore\Options\Registry;
use WeeCore\Options\Social;
use WeeCore\Options\Store;

class PostsTest extends WP_UnitTestCase {

	public function tear_down(): void {
		Store::reset_all();
		Registry::flush();
		Features::reset();
		Chrome::reset();
		remove_all_filters( 'excerpt_more' );
		remove_all_filters( 'excerpt_length' );
		remove_all_filters( 'comments_open' );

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

	private function thumb( int $post ): void {
		$att = self::factory()->attachment->create( array( 'post_mime_type' => 'image/jpeg', 'post_title' => 'Pic' ) );
		update_post_meta( $att, '_wp_attached_file', 'pic.jpg' );
		set_post_thumbnail( $post, $att );
	}

	public function test_fields_follow_avada_order(): void {
		$s = Registry::sections();
		$g = static function ( string $sid, string $group ) use ( $s ): array {
			return array_keys( array_filter( $s[ $sid ]['fields'], static fn( $f ) => $group === $f['group'] ) );
		};

		$this->assertSame( array( 'note_general', 'ptb', 'ptb_home', 'blog_title', 'blog_subtitle', 'layout', 'archive_layout', 'page_type' ), array_slice( $g( 'blog', 'general' ), 0, 8 ) );
		$this->assertSame( array( 'note_single', 'width_100', 'featured_single', 'post_nav', 'post_title', 'meta_position', 'share_box', 'author_box', 'related', 'comments' ), array_slice( $g( 'blog', 'single' ), 0, 10 ) );
		$this->assertSame( array( 'layout', 'image_size', 'columns', 'grid_gap', 'equal', 'text_position', 'per_page', 'text_layout' ), array_slice( $g( 'portfolio', 'general' ), 0, 8 ) );
		$this->assertSame( 'socials', $s['social']['fields']['icons']['type'] );
		$this->assertSame( 'multi', $s['social']['fields']['share_networks']['type'] );
		$this->assertArrayNotHasKey( 'facebook', $s['social']['fields'] );
	}

	public function test_blog_layouts_print_their_css(): void {
		$css = $this->boot( array( 'blog' => array( 'layout' => 'masonry', 'columns' => '3', 'grid_gap' => '30', 'archive_layout' => 'timeline' ) ) );

		$this->assertStringContainsString( 'body.blog .wp-block-post-template{display:block!important;-webkit-column-count:3', $css );
		$this->assertStringContainsString( 'column-gap:30px', $css );
		$this->assertStringContainsString( 'border-left:1px solid', $css );
		$this->assertStringContainsString( ':not(.post-type-archive-weelloow_portfolio)', $css );
	}

	public function test_legacy_blog_values(): void {
		$b = Legacy::blog( array( 'columns' => '3', 'layout' => '', 'page_type' => 'prevnext', 'grid_gap' => '2rem', 'single_hide_title' => '1', 'read_more' => '' ) );

		$this->assertSame( 'grid', $b['layout'] );
		$this->assertSame( 'numbers', $b['page_type'] );
		$this->assertSame( '32', $b['grid_gap'] );
		$this->assertSame( 'disabled', $b['post_title'] );
		$this->assertSame( '0', $b['meta_read'] );
	}

	public function test_list_items_get_image_meta_and_date_box(): void {
		$cat = self::factory()->category->create( array( 'name' => 'News' ) );
		$id  = self::factory()->post->create( array( 'post_title' => 'Hello', 'post_category' => array( $cat ) ) );
		$this->thumb( $id );
		$this->boot( array( 'blog' => array( 'layout' => 'large_alternate' ) ) );
		$this->go_to( home_url( '/' ) );

		$html = Posts::list_title( '<h2 class="wp-block-post-title">Hello</h2>', $id, Store::values()['blog'], array() );

		$this->assertStringContainsString( 'weelloow-featured', $html );
		$this->assertStringContainsString( 'weelloow-datebox', $html );
		$this->assertStringContainsString( 'weelloow-meta', $html );
		$this->assertStringContainsString( '>News</a>', $html );
		$this->assertLessThan( strpos( $html, 'Hello</h2>' ), strpos( $html, 'weelloow-featured' ) );
	}

	public function test_single_title_positions(): void {
		$id = self::factory()->post->create( array( 'post_title' => 'Solo' ) );
		$this->thumb( $id );
		$this->go_to( get_permalink( $id ) );
		$b = array( 'featured_single' => '1', 'post_title' => 'above', 'meta_position' => 'below_title', 'show_meta' => '1' );

		$html = Posts::single_title( '<h1>Solo</h1>', $id, $b );
		$this->assertLessThan( strpos( $html, 'weelloow-featured' ), strpos( $html, '<h1>' ) );
		$this->assertStringContainsString( 'weelloow-meta', $html );

		$b['post_title'] = 'disabled';
		$this->assertStringNotContainsString( '<h1>', Posts::single_title( '<h1>Solo</h1>', $id, $b ) );
	}

	public function test_excerpt_keeps_html_when_asked(): void {
		$this->assertSame( '<p>One <strong>two three</strong> [x]</p>', Posts::html_excerpt( '<p>One <strong>two three</strong> four</p><p>five</p>', 3, ' [x]' ) );
	}

	public function test_blog_title_bar_override(): void {
		$id = self::factory()->post->create();
		$this->boot( array( 'blog' => array( 'ptb' => 'hide' ) ) );
		$this->go_to( get_permalink( $id ) );
		$this->assertFalse( Chrome::titlebar_applies( Store::values()['titlebar'] ) );

		$this->boot( array( 'blog' => array( 'ptb' => 'bar_and_content' ) ) );
		$this->assertTrue( Chrome::titlebar_applies( Store::values()['titlebar'] ) );
		$this->assertTrue( Posts::tb_forced() );
	}

	public function test_comments_closed_for_posts_only(): void {
		$post = self::factory()->post->create();
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->boot( array( 'blog' => array( 'comments' => '0' ) ) );

		$this->assertFalse( apply_filters( 'comments_open', true, $post ) );
		$this->assertTrue( apply_filters( 'comments_open', true, $page ) );
	}

	public function test_social_repeater_styles_and_brand_colours(): void {
		$icons = wp_json_encode( array( array( 'icon' => 'facebook', 'url' => 'https://facebook.test/x', 'title' => '', 'image' => '' ), array( 'icon' => 'bogus', 'url' => 'https://x.test' ) ) );
		$this->boot( array( 'social' => array( 'icons' => $icons, 'hdr_boxed' => '1', 'hdr_color_type' => 'brand', 'hdr_tip' => 'left' ) ) );

		$html = Social::html( Store::values()['social'] );

		$this->assertStringContainsString( 'is-boxed', $html );
		$this->assertStringContainsString( 'is-brand', $html );
		$this->assertStringContainsString( 'weelloow-social--tip-left', $html );
		$this->assertStringContainsString( '--ws-brand:#3b5998', $html );
		$this->assertStringNotContainsString( 'x.test', $html );
	}

	public function test_old_social_values_migrate(): void {
		$s = Legacy::social( array( 'facebook' => 'https://fb.test/a', 'custom2_label' => 'Sub', 'custom2_url' => 'https://s.test', 'style' => 'plain', 'bg' => '#ff0000', 'share_x' => '0', 'share_reddit' => '1' ) );
		$i = json_decode( $s['icons'], true );

		$this->assertSame( 'facebook', $i[0]['icon'] );
		$this->assertSame( 'custom', $i[1]['icon'] );
		$this->assertSame( 'Sub', $i[1]['title'] );
		$this->assertSame( '0', $s['hdr_boxed'] );
		$this->assertSame( '#ff0000', $s['hdr_color'] );
		$this->assertSame( 'facebook,reddit,linkedin,email', $s['share_networks'] );
	}

	public function test_share_box_networks_and_copy_link(): void {
		$html = Social::share_html( array( 'share_networks' => 'twitter,copy_link', 'share_title' => 'Go' ), 'http://e.test/p', 'Hi' );

		$this->assertStringContainsString( 'x.com/intent/post', $html );
		$this->assertStringContainsString( 'data-weelloow-copy="http://e.test/p"', $html );
		$this->assertStringContainsString( '>Go</h2>', $html );
		$this->assertStringNotContainsString( 'facebook', $html );
	}

	public function test_project_box(): void {
		$id   = self::factory()->post->create();
		$html = Posts::project( '<div>Body</div>', $id, array( 'details' => '1', 'desc_title' => '1', 'show_share' => '0', 'show_related' => '0', 'show_author' => '1' ), array() );

		$this->assertStringContainsString( 'Project Description', $html );
		$this->assertStringContainsString( 'Project Details', $html );
		$this->assertStringContainsString( 'By:', $html );
		$this->assertStringNotContainsString( 'weelloow-share', $html );
	}
}
