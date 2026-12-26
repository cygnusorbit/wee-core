<?php
/**
 * Avada parity (patch 279): "Posts Slideshow Images" - extra featured images for posts, pages
 * and projects. The featured image stays image 1; images 2..N are picked in a meta box and the
 * single post / project shows them as a slideshow.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Slider;
use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Gallery {

	public const META = '_weelloow_featured_';

	/** @var array<int,string> */
	public const TYPES = array( 'post', 'page', 'weelloow_portfolio' );

	public static function count(): int {
		$n = (int) Store::get( 'slideshows', 'post_images' );

		return max( 1, min( 30, $n > 0 ? $n : 5 ) );
	}

	/**
	 * Featured image first, then the extra images that still exist.
	 *
	 * @return array<int,int>
	 */
	public static function ids( int $post_id ): array {
		$out   = array();
		$thumb = (int) get_post_thumbnail_id( $post_id );

		if ( $thumb > 0 ) {
			$out[] = $thumb;
		}

		for ( $i = 2; $i <= self::count(); $i++ ) {
			$id = (int) get_post_meta( $post_id, self::META . $i, true );

			if ( $id > 0 && 'attachment' === get_post_type( $id ) && ! in_array( $id, $out, true ) ) {
				$out[] = $id;
			}
		}

		return $out;
	}

	/**
	 * Featured image or slideshow for a single post / project.
	 *
	 * @param array<int,int> $ids Attachment ids.
	 */
	public static function html( array $ids ): string {
		if ( array() === $ids ) {
			return '';
		}

		if ( 1 === count( $ids ) ) {
			return '<figure class="wp-block-post-featured-image weelloow-featured">' . wp_get_attachment_image( $ids[0], 'full' ) . '</figure>';
		}

		return '<figure class="wp-block-post-featured-image weelloow-featured weelloow-featured--slideshow">' . self::slider( $ids ) . '</figure>';
	}

	/** @param array<int,int> $ids Attachment ids. */
	private static function slider( array $ids ): string {
		$all = Store::values();
		$v   = isset( $all['slideshows'] ) ? $all['slideshows'] : array();

		return Slider::render( array_merge( $v, array( 'effect' => 'elastic' === ( $v['effect'] ?? '' ) ? 'slide' : ( $v['effect'] ?? 'slide' ) ) ), array( 'ids' => implode( ',', $ids ) ) );
	}

	/**
	 * Slideshow for the builder's Featured Image element (patch 1351).
	 *
	 * @param mixed $html    Current html.
	 * @param mixed $post_id Post id.
	 * @return mixed
	 */
	public static function builder_slides( $html, $post_id = 0 ) {
		$ids = in_array( get_post_type( (int) $post_id ), self::TYPES, true ) ? self::ids( (int) $post_id ) : array();

		return count( $ids ) > 1 ? self::slider( $ids ) : $html;
	}

	public static function boot(): void {
		add_action( 'add_meta_boxes', array( self::class, 'box' ) );
		add_action( 'save_post', array( self::class, 'save' ), 10, 2 );
		add_filter( 'wee_builder_pro_featured_slideshow', array( self::class, 'builder_slides' ), 10, 2 );
	}

	public static function box(): void {
		foreach ( self::TYPES as $type ) {
			if ( ! post_type_exists( $type ) ) {
				continue;
			}

			// One small box per extra image, like Avada and WordPress' own Featured image box.
			for ( $i = 2; $i <= self::count(); $i++ ) {
				/* translators: %d: image number */
				add_meta_box( 'weelloow-featured-image-' . $i, sprintf( __( 'Featured image %d', 'wee-core' ), $i ), array( self::class, 'render' ), $type, 'side', 'low', array( 'n' => $i ) );
			}

			// The note only links to Global Options, which needs the WeellooW theme.
			if ( 'weelloow' === get_template() ) {
				add_meta_box( 'weelloow-featured-images-info', __( 'Featured images Info', 'wee-core' ), array( self::class, 'info' ), $type, 'side', 'low' );
			}
		}
	}

	/** Same note as Avada's "Featured images Info" box: it links to the option that sets the number of image boxes. */
	public static function info(): void {
		$link = '<a href="' . esc_url( admin_url( 'admin.php?page=weelloow-options#slideshows' ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Global Options', 'wee-core' ) . '</a>';

		/* translators: %s: link to the Global Options. */
		echo wp_kses( sprintf( __( 'To control the amount of featured image boxes, visit %s.', 'wee-core' ), $link ), array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ) ) );
	}

	/**
	 * @param \WP_Post             $post Post.
	 * @param array<string,mixed>  $box  Meta box args.
	 */
	public static function render( $post, $box = array() ): void {
		$i   = (int) ( $box['args']['n'] ?? 2 );
		$id  = (int) get_post_meta( $post->ID, self::META . $i, true );
		$src = $id > 0 ? (string) wp_get_attachment_image_url( $id, 'medium' ) : '';

		wp_enqueue_media();
		wp_nonce_field( 'weelloow_featured', 'weelloow_featured_nonce_' . $i, false );
		echo '<div class="weelloow-fimg" data-n="' . (int) $i . '"><input type="hidden" name="weelloow_featured[' . (int) $i . ']" value="' . ( $id > 0 ? (int) $id : '' ) . '">'
			. '<p class="hide-if-no-js"><a href="#" class="weelloow-fimg__set">' . ( '' === $src ? '' : '<img src="' . esc_url( $src ) . '" alt="" style="max-width:100%;height:auto;display:block">' ) . '<span class="weelloow-fimg__txt"' . ( '' === $src ? '' : ' hidden' ) . '>' . esc_html( sprintf( /* translators: %d: image number */ __( 'Set featured image %d', 'wee-core' ), $i ) ) . '</span></a></p>'
			. '<p class="hide-if-no-js howto"' . ( '' === $src ? ' hidden' : '' ) . '>' . esc_html__( 'Click the image to edit or update', 'wee-core' ) . '</p>'
			. '<p class="hide-if-no-js"><a href="#" class="weelloow-fimg__rm"' . ( '' === $src ? ' hidden' : '' ) . '>' . esc_html( sprintf( /* translators: %d: image number */ __( 'Remove featured image %d', 'wee-core' ), $i ) ) . '</a></p></div>';
		?>
		<script>
		(function () {
			var row = document.querySelector('#weelloow-featured-image-<?php echo (int) $i; ?> .weelloow-fimg');
			if (!row) { return; }
			var input = row.querySelector('input'), set = row.querySelector('.weelloow-fimg__set'), txt = row.querySelector('.weelloow-fimg__txt'), rm = row.querySelector('.weelloow-fimg__rm'), howto = row.querySelector('.howto');
			set.addEventListener('click', function (e) {
				e.preventDefault();
				if (!window.wp || !wp.media) { return; }
				var frame = wp.media({ multiple: false, library: { type: ['image', 'video'] } });
				frame.on('select', function () {
					var a = frame.state().get('selection').first().toJSON();
					input.value = a.id;
					var url = a.sizes && a.sizes.medium ? a.sizes.medium.url : (a.icon || a.url);
					set.innerHTML = '<img src="' + url + '" alt="" style="max-width:100%;height:auto;display:block">';
					rm.hidden = false; howto.hidden = false;
				});
				frame.open();
			});
			rm.addEventListener('click', function (e) {
				e.preventDefault();
				input.value = '';
				set.innerHTML = '<span class="weelloow-fimg__txt">' + <?php echo wp_json_encode( sprintf( __( 'Set featured image %d', 'wee-core' ), $i ) ); ?> + '</span>';
				rm.hidden = true; howto.hidden = true;
			});
		})();
		</script>
		<?php
	}

	/**
	 * @param int      $post_id Post id.
	 * @param \WP_Post $post    Post.
	 */
	public static function save( $post_id, $post ): void {
		$ok = false;

		for ( $n = 2; $n <= self::count(); $n++ ) {
			if ( isset( $_POST[ 'weelloow_featured_nonce_' . $n ] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ 'weelloow_featured_nonce_' . $n ] ) ), 'weelloow_featured' ) ) {
				$ok = true;
				break;
			}
		}

		if ( ! $ok ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', (int) $post_id ) || ! in_array( $post->post_type, self::TYPES, true ) ) {
			return;
		}

		$raw = isset( $_POST['weelloow_featured'] ) && is_array( $_POST['weelloow_featured'] ) ? array_map( 'absint', wp_unslash( $_POST['weelloow_featured'] ) ) : array();

		for ( $i = 2; $i <= self::count(); $i++ ) {
			$id = isset( $raw[ $i ] ) ? (int) $raw[ $i ] : 0;

			if ( $id > 0 && 'attachment' === get_post_type( $id ) ) {
				update_post_meta( (int) $post_id, self::META . $i, $id );
			} else {
				delete_post_meta( (int) $post_id, self::META . $i );
			}
		}
	}
}
