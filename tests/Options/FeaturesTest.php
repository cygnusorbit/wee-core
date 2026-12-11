<?php
/**
 * Template-part injection and the run-time hooks of the sections.
 *
 * @package WeeCore
 */

use WeeCore\Options\Chrome;
use WeeCore\Options\Features;
use WeeCore\Options\Registry;
use WeeCore\Options\Store;

class FeaturesTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		delete_option( Store::OPTION );
		Registry::flush();
		Features::reset();
		Chrome::reset();
		remove_action( 'wp_footer', 'the_block_template_skip_link' );
	}

	/** Save values and run the sections' hooks. */
	private function boot( array $values ): void {
		Store::save_all( $values );
		Registry::flush();
		Features::reset();
		Chrome::reset();
		Features::run();
	}

	private function part( string $slug, string $html ): string {
		return (string) Features::render_block( $html, array( 'blockName' => 'core/template-part', 'attrs' => array( 'slug' => $slug ) ) );
	}

	public function test_inject_runs_transform_then_before_and_after(): void {
		Features::inject( 'header', 'after', static function () { return '[after]'; } );
		Features::inject( 'header', 'before', static function () { return '[before]'; } );
		Features::inject( 'header', 'transform', static function ( $h ) { return strtoupper( $h ); } );

		$this->assertSame( '[before]<P>HI</P>[after]', $this->part( 'header', '<p>hi</p>' ) );
		$this->assertSame( '<p>hi</p>', $this->part( 'footer', '<p>hi</p>' ) );
	}

	public function test_other_blocks_are_left_alone(): void {
		Features::inject( 'header', 'after', static function () { return 'X'; } );

		$this->assertSame( 'a', Features::render_block( 'a', array( 'blockName' => 'core/paragraph', 'attrs' => array() ) ) );
		$this->assertNotFalse( has_filter( 'render_block_core/template-part', array( Features::class, 'render_block' ) ) );
	}

	public function test_logo_replaces_the_site_title_in_the_header_only(): void {
		$this->boot( array( 'logo' => array( 'logo' => 'https://example.com/l.png', 'logo_retina' => 'https://example.com/l2.png' ) ) );

		$html = $this->part( 'header', '<header><p class="wp-block-site-title"><a href="/">Name</a></p><nav>n</nav></header>' );

		$this->assertStringContainsString( 'class="weelloow-logo"', $html );
		$this->assertStringContainsString( 'l2.png 2x', $html );
		$this->assertStringNotContainsString( 'wp-block-site-title', $html );
		$this->assertStringContainsString( '<nav>n</nav>', $html );
		$this->assertStringContainsString( 'wp-block-site-title', $this->part( 'footer', '<p class="wp-block-site-title">Name</p>' ) );
	}

	public function test_logo_can_keep_the_title(): void {
		$this->boot( array( 'logo' => array( 'logo' => 'https://example.com/l.png', 'show_title' => '1' ) ) );

		$html = $this->part( 'header', '<p class="wp-block-site-title">Name</p>' );

		$this->assertStringContainsString( 'weelloow-logo', $html );
		$this->assertStringContainsString( 'wp-block-site-title', $html );
	}

	public function test_favicon_is_used_when_no_site_icon_exists(): void {
		$this->boot( array( 'logo' => array( 'favicon' => 'https://example.com/f.png' ) ) );

		$this->assertSame( 'https://example.com/f.png', get_site_icon_url() );
	}

	public function test_footer_copyright_and_back_to_top(): void {
		$this->boot( array( 'footer' => array( 'copyright' => '1', 'copyright_text' => '(c) {year} {site}' ), 'extras' => array( 'totop_status' => 'desktop_and_mobile' ) ) );

		$html = $this->part( 'footer', '<footer>f</footer>' );

		$this->assertStringContainsString( '(c) ' . gmdate( 'Y' ), $html );
		$this->assertStringContainsString( esc_html( get_bloginfo( 'name' ) ), $html );

		ob_start();
		do_action( 'wp_footer' );
		$this->assertStringContainsString( 'weelloow-top', (string) ob_get_clean() );
	}

	public function test_sliding_bar_prints_after_the_body_opens(): void {
		$this->boot( array( 'sliding' => array( 'enabled' => '1', 'content' => '<b>Hello</b><script>x()</script>', 'open' => '1' ) ) );

		ob_start();
		do_action( 'wp_body_open' );
		$out = (string) ob_get_clean();

		$this->assertStringContainsString( 'data-weelloow-sliding', $out );
		$this->assertStringContainsString( 'is-open', $out );
		$this->assertStringContainsString( '<b>Hello</b>', $out );
		$this->assertStringNotContainsString( '<script', $out );
	}

	public function test_sliding_bar_stays_out_when_off_or_empty(): void {
		$this->boot( array( 'sliding' => array( 'enabled' => '1', 'content' => '' ) ) );

		ob_start();
		do_action( 'wp_body_open' );
		$this->assertSame( '', (string) ob_get_clean() );
	}

	public function test_title_bar_and_breadcrumbs_follow_the_page(): void {
		$parent = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Parent Page' ) );
		$child  = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Child Page', 'post_parent' => $parent ) );

		$this->boot(
			array(
				'titlebar'    => array( 'enabled' => '1' ),
				'breadcrumbs' => array( 'enabled' => '1', 'home_label' => 'Start' ),
			)
		);
		$this->go_to( get_permalink( $child ) );

		$html = $this->part( 'header', '<header>h</header>' );

		$this->assertStringContainsString( 'weelloow-titlebar', $html );
		$this->assertStringContainsString( '<h1 class="weelloow-titlebar__title">Child Page</h1>', $html );
		$this->assertStringContainsString( '>Start</a>', $html );
		$this->assertStringContainsString( '>Parent Page</a>', $html );
		$this->assertStringContainsString( 'aria-current="page">Child Page', $html );
		$this->assertStringNotContainsString( 'weelloow-crumbbar', $html, 'inside the title bar by default' );
	}

	public function test_breadcrumbs_below_the_header_and_title_bar_hidden_on_the_front_page(): void {
		$this->boot( array( 'titlebar' => array( 'enabled' => '1' ), 'breadcrumbs' => array( 'enabled' => '1', 'position' => 'below' ) ) );
		$post = self::factory()->post->create( array( 'post_title' => 'Hello' ) );
		$this->go_to( get_permalink( $post ) );

		$html = $this->part( 'header', '<header>h</header>' );
		$this->assertStringContainsString( 'weelloow-crumbbar', $html );

		update_option( 'show_on_front', 'posts' );
		$this->go_to( home_url( '/' ) );
		$this->assertSame( '<header>h</header>', $this->part( 'header', '<header>h</header>' ) );
	}

	public function test_title_bar_body_class_only_when_it_applies(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->boot( array( 'titlebar' => array( 'enabled' => '1', 'show_on' => 'pages' ) ) );

		$this->go_to( get_permalink( $page ) );
		$this->assertContains( 'weelloow-has-titlebar', \WeeCore\Options\Output::body_class( array() ) );

		$post = self::factory()->post->create();
		$this->go_to( get_permalink( $post ) );
		$this->assertNotContains( 'weelloow-has-titlebar', \WeeCore\Options\Output::body_class( array() ) );
	}
}
