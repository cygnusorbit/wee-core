<?php
/**
 * Avada parity (patch 283): Privacy & Consent.
 *
 * Consent bar with a settings panel (columns or tabs), consent categories, consent types per
 * third-party vendor, placeholders for blocked embeds, Google Consent Mode v2 defaults,
 * consent-gated code, and local copies of the Google Fonts stylesheet.
 *
 * Consent is stored in the "weelloow_consent" cookie as "v2:key,key". Keys are vendor types
 * (youtube, gmaps, google_ad_storage, hubspot, ...) and the code categories statistics,
 * tracking and embeds. Older values ("accepted", "declined", "custom:analytics,...") are read
 * by assets/privacy.js too.
 *
 * @package WeeCore
 */

namespace WeeCore\Options\Parity;

use WeeCore\Options\Store;

defined( 'ABSPATH' ) || exit;

final class Privacy {

	public const COOKIE = 'weelloow_consent';

	/** Host => consent type. A host with a slash also matches the path start. */
	public const HOSTS = array(
		'youtube.com'         => 'youtube',
		'youtube-nocookie.com' => 'youtube',
		'youtu.be'            => 'youtube',
		'vimeo.com'           => 'vimeo',
		'soundcloud.com'      => 'soundcloud',
		'facebook.com'        => 'facebook',
		'flickr.com'          => 'flickr',
		'twitter.com'         => 'twitter',
		'x.com'               => 'twitter',
		'google.com/maps'     => 'gmaps',
		'maps.google.'        => 'gmaps',
		'openstreetmap.org'   => 'openstreetmap',
		'instagram.com'       => 'instagram',
	);

	/** Code categories (old snippet categories in brackets). */
	public const CODE_CATS = array(
		'statistics' => 'analytics',
		'tracking'   => 'marketing',
		'embeds'     => 'functional',
	);

	/** @return array<string,string> */
	public static function types(): array {
		return array(
			'youtube'                  => 'YouTube',
			'vimeo'                    => 'Vimeo',
			'soundcloud'               => 'SoundCloud',
			'facebook'                 => 'Facebook',
			'flickr'                   => 'Flickr',
			'twitter'                  => 'X',
			'gmaps'                    => 'Google Maps',
			'openstreetmap'            => 'OpenStreetMap',
			'instagram'                => 'Instagram',
			'hubspot'                  => 'HubSpot',
			'google_analytics_storage' => __( 'Google Analytics Storage', 'wee-core' ),
			'google_ad_storage'        => __( 'Google Ad Storage', 'wee-core' ),
			'google_ad_user_data'      => __( 'Google Ad User Data', 'wee-core' ),
			'google_ad_personalization' => __( 'Google Ad Personalization', 'wee-core' ),
		);
	}

	/** @return array<string,string> */
	public static function cat_types(): array {
		return array(
			'necessary'  => __( 'Necessary Cookies', 'wee-core' ),
			'embeds'     => __( 'Functional Cookies (Third Party Embeds)', 'wee-core' ),
			'statistics' => __( 'Statistics Cookies (Analytics)', 'wee-core' ),
			'tracking'   => __( 'Marketing Cookies (Advertising & Targeting)', 'wee-core' ),
			'custom'     => __( 'Custom Content', 'wee-core' ),
		);
	}

	/** Google Consent Mode keys => the field prefix holding label and description. */
	public const GOOGLE = array(
		'google_analytics_storage'  => array( 'ga', 'analytics_storage' ),
		'google_ad_storage'         => array( 'gad', 'ad_storage' ),
		'google_ad_user_data'       => array( 'gud', 'ad_user_data' ),
		'google_ad_personalization' => array( 'gap', 'ad_personalization' ),
	);

	/** @return array<string,mixed> */
	private static function v(): array {
		$all = Store::values();

		return isset( $all['privacy'] ) ? $all['privacy'] : array();
	}

	private static function on( array $v, string $k ): bool {
		return isset( $v[ $k ] ) && '1' === (string) $v[ $k ];
	}

	/** @return array<int,string> */
	private static function list( array $v, string $k ): array {
		return array_values( array_filter( array_map( 'trim', explode( ',', (string) ( $v[ $k ] ?? '' ) ) ), 'strlen' ) );
	}

	/** True when consent tools are on and this type waits for consent. */
	public static function gated( string $type, ?array $v = null ): bool {
		$v = null === $v ? self::v() : $v;

		return self::on( $v, 'embed_gate' ) && in_array( $type, self::list( $v, 'embed_types' ), true );
	}

	/** Consent type of an embed URL, or ''. */
	public static function type_of( string $src ): string {
		$lower = strtolower( html_entity_decode( $src ) );
		$lower = 0 === strpos( $lower, '//' ) ? 'https:' . $lower : $lower;
		$host  = (string) wp_parse_url( $lower, PHP_URL_HOST );
		$path  = ltrim( (string) wp_parse_url( $lower, PHP_URL_PATH ), '/' );

		if ( '' === $host ) {
			return '';
		}

		foreach ( self::HOSTS as $h => $type ) {
			$pp = '';

			if ( false !== strpos( $h, '/' ) ) {
				list( $h, $pp ) = explode( '/', $h, 2 );
			}

			$match = '.' === substr( $h, -1 ) ? 0 === strpos( $host, $h ) || false !== strpos( $host, '.' . $h ) : ( $host === $h || substr( $host, -strlen( '.' . $h ) ) === '.' . $h );

			if ( $match && ( '' === $pp || 0 === strpos( $path, $pp ) ) ) {
				return $type;
			}
		}

		return '';
	}

	/** Placeholder markup that keeps $inner inert until the type is allowed. */
	public static function placeholder( string $type, string $inner, ?array $v = null ): string {
		$v      = null === $v ? self::v() : $v;
		$names  = self::types();
		$vendor = isset( $names[ $type ] ) ? $names[ $type ] : $type;
		$text   = (string) ( $v['embed_text'] ?? '' );
		$text   = '' === trim( $text ) ? sprintf( /* translators: %s: vendor */ __( 'For privacy reasons %s needs your permission to be loaded.', 'wee-core' ), $vendor ) : str_replace( '{vendor}', $vendor, $text );
		$btn    = (string) ( $v['embed_btn'] ?? '' );
		$btn    = '' === trim( $btn ) ? __( 'I Accept', 'wee-core' ) : $btn;
		$url    = function_exists( 'get_privacy_policy_url' ) ? (string) get_privacy_policy_url() : '';
		$more   = '' !== $url ? ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Privacy Policy', 'wee-core' ) . '</a>' : '';

		return '<div class="weelloow-embed-gate" data-type="' . esc_attr( $type ) . '" data-cat="' . esc_attr( $type ) . '"><p>' . esc_html( $text ) . $more . '</p><button type="button" class="weelloow-embed-gate__btn">' . esc_html( $btn ) . '</button><template>' . str_ireplace( '</template', '<\/template', $inner ) . '</template></div>';
	}

	/** Wrap gated iframes of $html in placeholders. */
	public static function gate( string $html, ?array $v = null ): string {
		$v = null === $v ? self::v() : $v;

		if ( '' === $html || false === stripos( $html, '<iframe' ) || ! self::on( $v, 'embed_gate' ) ) {
			return $html;
		}

		$parts = preg_split( '#(<div class="weelloow-embed-gate".*?</template></div>)#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			return $html;
		}

		foreach ( $parts as $i => $part ) {
			if ( 1 === $i % 2 ) {
				continue;
			}

			$parts[ $i ] = (string) preg_replace_callback(
				'#<iframe\b[^>]*\bsrc=(["\'])(.*?)\1[^>]*>.*?</iframe>#is',
				static function ( array $m ) use ( $v ): string {
					$type = self::type_of( $m[2] );

					return '' !== $type && self::gated( $type, $v ) ? self::placeholder( $type, $m[0], $v ) : $m[0];
				},
				$part
			);
		}

		return implode( '', $parts );
	}

	/* ------------------------------------------------------------ bar */

	/** @return array<int,array{type:string,title:string,description:string}> */
	public static function cats( array $v ): array {
		$rows = json_decode( (string) ( $v['consent_cats'] ?? '' ), true );
		$out  = array();
		$all  = self::cat_types();

		foreach ( is_array( $rows ) ? $rows : array() as $r ) {
			$type = is_array( $r ) && isset( $r['type'] ) ? (string) $r['type'] : '';

			if ( isset( $all[ $type ] ) ) {
				$out[] = array(
					'type'        => $type,
					'title'       => '' !== (string) ( $r['title'] ?? '' ) ? (string) $r['title'] : $all[ $type ],
					'description' => (string) ( $r['description'] ?? '' ),
				);
			}
		}

		if ( array() === $out ) {
			foreach ( array( 'embeds', 'statistics', 'tracking' ) as $type ) {
				$out[] = array( 'type' => $type, 'title' => $all[ $type ], 'description' => '' );
			}
		}

		return $out;
	}

	/** Categories that have consent-gated code on this site. @return array<int,string> */
	public static function code_cats( array $v ): array {
		$out = array();

		foreach ( array( 'statistics' => 'cat_an_code', 'tracking' => 'cat_mk_code', 'embeds' => 'cat_fn_code' ) as $cat => $k ) {
			if ( '' !== trim( (string) ( $v[ $k ] ?? '' ) ) ) {
				$out[] = $cat;
			}
		}

		return array_values( array_unique( $out ) );
	}

	/**
	 * Consent items of one category.
	 *
	 * @return array<int,array{key:string,label:string,desc:string,life:string,locked:bool}>
	 */
	public static function items( string $type, array $v ): array {
		$names = self::types();
		$sel   = self::list( $v, 'embed_types' );
		$items = array();
		$add   = static function ( string $key, string $label, string $desc, string $life = '', bool $locked = false ) use ( &$items ): void {
			$items[] = array( 'key' => $key, 'label' => $label, 'desc' => $desc, 'life' => $life, 'locked' => $locked );
		};

		foreach ( Advanced::snippets() as $snip ) {
			if ( $snip['category'] === $type ) {
				$add( $snip['key'], $snip['label'], $snip['description'], $snip['lifespan'], 'necessary' === $type );
			}
		}

		if ( 'necessary' === $type ) {
			$days = max( 1, (int) ( $v['days'] ?? 30 ) );
			/* translators: %d: days */
			$add( self::COOKIE, self::COOKIE, __( 'Stores your consent choices for this site.', 'wee-core' ), sprintf( _n( '%d day', '%d days', $days, 'wee-core' ), $days ), true );

			if ( self::on( $v, 'wp_cookies' ) ) {
				$add( 'wordpress_logged_in_*', 'wordpress_logged_in_*', __( 'Keeps logged in users signed in.', 'wee-core' ), __( 'Session / 14 days', 'wee-core' ), true );
				$add( 'wordpress_test_cookie', 'wordpress_test_cookie', __( 'Checks whether the browser accepts cookies.', 'wee-core' ), __( 'Session', 'wee-core' ), true );
				$add( 'wp-settings-*', 'wp-settings-*', __( 'Stores admin screen settings of logged in users.', 'wee-core' ), __( '1 year', 'wee-core' ), true );
			}

			if ( class_exists( 'WooCommerce' ) ) {
				$add( 'woocommerce_cart_hash', 'woocommerce_cart_hash', __( 'Remembers the contents of the cart.', 'wee-core' ), __( 'Session', 'wee-core' ), true );
				$add( 'wp_woocommerce_session_*', 'wp_woocommerce_session_*', __( 'Keeps the shopping session of a visitor.', 'wee-core' ), __( '2 days', 'wee-core' ), true );
			}

			return $items;
		}

		if ( 'embeds' === $type ) {
			foreach ( array( 'youtube', 'vimeo', 'soundcloud', 'facebook', 'flickr', 'twitter', 'gmaps', 'openstreetmap', 'instagram' ) as $t ) {
				if ( in_array( $t, $sel, true ) ) {
					$add( $t, $names[ $t ], (string) ( $v['embed_desc'] ?? '' ) );
				}
			}
		}

		if ( 'statistics' === $type && in_array( 'google_analytics_storage', $sel, true ) ) {
			$add( 'google_analytics_storage', (string) $v['ga_label'], (string) $v['ga_desc'] );
		}

		if ( 'tracking' === $type ) {
			foreach ( array( 'google_ad_storage' => 'gad', 'google_ad_user_data' => 'gud', 'google_ad_personalization' => 'gap' ) as $t => $p ) {
				if ( in_array( $t, $sel, true ) ) {
					$add( $t, (string) $v[ $p . '_label' ], (string) $v[ $p . '_desc' ] );
				}
			}

			if ( in_array( 'hubspot', $sel, true ) ) {
				$add( 'hubspot', (string) $v['hs_label'], (string) $v['hs_desc'] );
			}
		}

		if ( in_array( $type, self::code_cats( $v ), true ) ) {
			$cats = self::cat_types();
			$add( $type, $cats[ $type ], __( 'Scripts this site adds for this purpose.', 'wee-core' ) );
		}

		return $items;
	}

	/** @param array<int,array<string,mixed>> $items Items. */
	private static function items_html( array $items, array $v ): string {
		$toggle = 'toggle' === (string) ( $v['item_style'] ?? 'toggle' );
		$out    = '<ul class="weelloow-cc__items">';

		foreach ( $items as $it ) {
			$desc = self::on( $v, 'show_desc' ) && '' !== $it['desc'];
			$out .= '<li class="weelloow-cc__item' . ( $it['locked'] ? ' is-necessary' : '' ) . '">'
				. '<label class="weelloow-cc__label"><input type="checkbox" class="weelloow-cc__check' . ( $toggle ? ' is-toggle' : '' ) . '"' . ( $it['locked'] ? ' checked disabled' : ' data-consent-key="' . esc_attr( $it['key'] ) . '"' ) . '>'
				. ( $toggle ? '<span class="weelloow-cc__switch" aria-hidden="true"></span>' : '' )
				. '<span class="weelloow-cc__name">' . esc_html( $it['label'] ) . '</span></label>'
				. ( self::on( $v, 'show_lifespan' ) && '' !== $it['life'] ? '<span class="weelloow-cc__life">' . esc_html( $it['life'] ) . '</span>' : '' )
				. ( $desc && self::on( $v, 'desc_toggle' ) ? '<button type="button" class="weelloow-cc__more" aria-expanded="false" aria-label="' . esc_attr__( 'Show description', 'wee-core' ) . '">&#9662;</button>' : '' )
				. ( $desc ? '<p class="weelloow-cc__desc"' . ( self::on( $v, 'desc_toggle' ) ? ' hidden' : '' ) . '>' . wp_kses_post( $it['desc'] ) . '</p>' : '' )
				. '</li>';
		}

		return $out . '</ul>';
	}

	/** The consent bar. */
	public static function bar( array $v ): string {
		$more    = self::on( $v, 'more' );
		$style   = (string) ( $v['more_style'] ?? 'link' );
		$label   = '' !== (string) ( $v['prefs_label'] ?? '' ) ? (string) $v['prefs_label'] : __( 'Settings', 'wee-core' );
		$mode    = (string) ( $v['btn_action'] ?? 'dismiss' );
		$link    = '' !== (string) ( $v['policy_url'] ?? '' ) ? ' <a href="' . esc_url( (string) $v['policy_url'] ) . '">' . esc_html( (string) $v['policy_label'] ) . '</a>' : '';
		$setlink = '<a href="#" class="weelloow-cookie__settings-link" role="button" aria-expanded="false">' . esc_html( $label ) . '</a>';
		$layout  = (string) ( $v['main_layout'] ?? 'centered' );
		$out     = '<div class="weelloow-cookie weelloow-cookie--v2 weelloow-cookie--' . esc_attr( (string) ( $v['position'] ?? 'bottom' ) ) . ' weelloow-cookie--' . esc_attr( $layout ) . '" role="region" aria-label="' . esc_attr__( 'Cookie notice', 'wee-core' ) . '" data-mode="' . esc_attr( $mode ) . '" hidden>';
		$out    .= '<div class="weelloow-cookie__main"><p class="weelloow-cookie__text">' . wp_kses_post( (string) $v['message'] ) . $link . ( $more && 'link' === $style ? ' ' . $setlink : '' ) . '</p><div class="weelloow-cookie__actions">';

		if ( $more && 'link_buttons' === $style ) {
			$out .= $setlink;
		}

		if ( $more && 'button' === $style ) {
			$out .= '<button type="button" class="weelloow-cookie__prefs" aria-expanded="false">' . esc_html( $label ) . '</button>';
		}

		$out .= '<button type="button" class="weelloow-cookie__accept" data-weelloow-consent="accepted" data-text="' . esc_attr( (string) $v['accept'] ) . '" data-update="' . esc_attr( (string) ( $v['update_text'] ?? '' ) ) . '"' . ( 'contextual' === $mode ? ' hidden' : '' ) . '>' . esc_html( (string) $v['accept'] ) . '</button>';

		if ( self::on( $v, 'accept_all' ) ) {
			$out .= '<button type="button" class="weelloow-cookie__all">' . esc_html( (string) $v['accept_all_text'] ) . '</button>';
		}

		if ( self::on( $v, 'show_decline' ) ) {
			$out .= '<button type="button" class="weelloow-cookie__decline" data-weelloow-consent="declined">' . esc_html( (string) $v['decline'] ) . '</button>';
		}

		$out .= '</div></div>';

		if ( $more ) {
			$tabs = 'tabs' === (string) ( $v['content_layout'] ?? 'columns' );
			$out .= '<div class="weelloow-cookie__settings weelloow-cc weelloow-cc--' . ( $tabs ? 'tabs' : 'columns' ) . '" hidden>';
			$nav  = '';
			$body = '';

			foreach ( self::cats( $v ) as $i => $cat ) {
				$items = 'custom' === $cat['type'] ? array() : self::items( $cat['type'], $v );
				$id    = 'weelloow-cc-' . $i;
				$mast  = self::on( $v, 'group_toggle' ) && 'necessary' !== $cat['type'] && count( $items ) > 0 ? '<input type="checkbox" class="weelloow-cc__group" aria-label="' . esc_attr( $cat['title'] ) . '"> ' : '';
				$nav  .= '<button type="button" role="tab" class="weelloow-cc__tab" id="' . esc_attr( $id ) . '-tab" aria-controls="' . esc_attr( $id ) . '" aria-selected="' . ( 0 === $i ? 'true' : 'false' ) . '">' . esc_html( $cat['title'] ) . '</button>';
				$body .= '<section class="weelloow-cc__cat weelloow-cc__cat--' . esc_attr( $cat['type'] ) . '" id="' . esc_attr( $id ) . '"' . ( $tabs ? ' role="tabpanel" aria-labelledby="' . esc_attr( $id ) . '-tab"' . ( 0 === $i ? '' : ' hidden' ) : '' ) . '>'
					. '<h3 class="weelloow-cc__title">' . ( '' !== $mast ? '<label>' . $mast . esc_html( $cat['title'] ) . '</label>' : esc_html( $cat['title'] ) ) . '</h3>'
					. ( '' !== $cat['description'] ? '<div class="weelloow-cc__intro">' . wp_kses_post( $cat['description'] ) . '</div>' : '' )
					. ( array() !== $items ? self::items_html( $items, $v ) : '' )
					. '</section>';
			}

			$out .= ( $tabs ? '<div class="weelloow-cc__nav" role="tablist">' . $nav . '</div>' : '' ) . '<div class="weelloow-cc__body">' . $body . '</div></div>';
		}

		return $out . '</div>';
	}

	/** Consent-gated code of the privacy section (old Consent Categories code fields). */
	private static function code( array $v ): string {
		$out = '';

		foreach ( array( 'analytics' => 'cat_an_code', 'marketing' => 'cat_mk_code', 'functional' => 'cat_fn_code' ) as $cat => $k ) {
			$code = (string) ( $v[ $k ] ?? '' );

			if ( '' !== trim( $code ) ) {
				$out .= '<template class="weelloow-consent-code" data-cat="' . esc_attr( $cat ) . '">' . str_ireplace( '</template', '<\/template', $code ) . '</template>';
			}
		}

		return $out;
	}

	/** Google Consent Mode v2 defaults, before any Google tag. */
	public static function consent_mode( array $v ): string {
		$sel = array_values( array_intersect( array_keys( self::GOOGLE ), self::list( $v, 'embed_types' ) ) );

		if ( ! self::on( $v, 'embed_gate' ) || array() === $sel ) {
			return '';
		}

		$map = array();

		foreach ( $sel as $k ) {
			$map[ $k ] = self::GOOGLE[ $k ][1];
		}

		return '<script id="weelloow-consent-mode">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}(function(){var m=document.cookie.match(/(?:^|; )' . self::COOKIE . '=([^;]*)/),c=m?decodeURIComponent(m[1]):"",l=c==="accepted"?null:(c.indexOf("v2:")===0?c.slice(3).split(","):[]),d={wait_for_update:500},k=' . wp_json_encode( $map ) . ';for(var t in k){d[k[t]]=(l===null||l.indexOf(t)>=0)?"granted":"denied";}gtag("consent","default",d);})();</script>' . "\n";
	}

	/** Consent keys of the consent-gated code snippets (only the pre-checked ones with $pre). @return array<int,string> */
	public static function snippet_keys( bool $pre ): array {
		$out = array();

		foreach ( Advanced::snippets() as $s ) {
			if ( in_array( $s['category'], array( 'embeds', 'statistics', 'tracking' ), true ) && ( ! $pre || '1' === $s['prechecked'] ) ) {
				$out[] = $s['key'];
			}
		}

		return $out;
	}

	/** @param array<string,mixed> $v Privacy values. @return array<string,mixed> */
	public static function js( array $v ): array {
		$google = array();

		foreach ( self::GOOGLE as $k => $g ) {
			$google[ $k ] = $g[1];
		}

		return array(
			'v2'       => true,
			'cookie'   => self::COOKIE,
			'days'     => max( 1, (int) ( $v['days'] ?? 30 ) ),
			'tools'    => self::on( $v, 'embed_gate' ),
			'types'    => self::list( $v, 'embed_types' ),
			'defaults' => array_merge( self::list( $v, 'embed_defaults' ), self::snippet_keys( true ) ),
			'snips'    => self::snippet_keys( false ),
			'google'   => $google,
			'bar'      => self::on( $v, 'enabled' ),
		);
	}

	/** @param array<string,mixed> $v Privacy values. */
	public static function css( array $v ): string {
		$c   = '.weelloow-cookie--v2';
		$css = '';
		$px  = static function ( $n ): string {
			return is_numeric( $n ) ? $n . 'px' : (string) $n;
		};
		$rule = static function ( string $sel, string $prop, $val ) use ( &$css ): void {
			$val = trim( (string) $val );

			if ( '' !== $val ) {
				$css .= $sel . '{' . $prop . ':' . $val . '}';
			}
		};

		$rule( $c . ' a:hover', 'color', $v['link_hover'] ?? '' );
		$rule( $c . ' .weelloow-cookie__settings', 'max-width', $v['content_width'] ?? '' );
		$rule( $c . ' .weelloow-cc--tabs .weelloow-cc__body', 'height', $v['tabs_height'] ?? '' );
		$rule( $c . ' .weelloow-cc--columns .weelloow-cc__body', 'gap', $v['col_gap'] ?? '' );
		$rule( $c . ' .weelloow-cc--tabs .weelloow-cc__tab[aria-selected=true]', 'background', $v['tabs_active_bg'] ?? '' );
		$rule( $c . ' .weelloow-cc__switch', '--cc-thumb', $v['thumb_color'] ?? '' );
		$rule( $c . ' .weelloow-cc__life', 'color', $v['lifespan_color'] ?? '' );
		$rule( $c . ' .weelloow-cc__desc', 'font-size', $v['desc_font_size'] ?? '' );
		$rule( $c . ' .weelloow-cc__item.is-necessary', 'opacity', $v['nec_opacity'] ?? '' );
		$rule( $c . ' .weelloow-cookie__main', 'max-width', $v['width'] ?? '' );
		$rule( $c, '--cc-main', $v['width'] ?? '' );

		if ( '' !== (string) ( $v['btn_font'] ?? '' ) ) {
			$css .= $c . ' .weelloow-cookie__actions button{padding:.6em 1.2em}';
		}

		$bw = (string) ( $v['tabs_border_size'] ?? '' );

		if ( '' !== $bw ) {
			$css .= $c . ' .weelloow-cc--tabs .weelloow-cc__tab,' . $c . ' .weelloow-cc--tabs .weelloow-cc__body{border-width:' . $px( $bw ) . '}';
		}

		$rule( $c . ' .weelloow-cc--tabs .weelloow-cc__tab,' . $c . ' .weelloow-cc--tabs .weelloow-cc__body', 'border-color', $v['tabs_border_color'] ?? '' );

		$tp = trim( str_replace( '|', ' ', (string) ( $v['tabs_pad'] ?? '' ) ) );

		if ( '' !== $tp ) {
			$css .= $c . ' .weelloow-cc--tabs .weelloow-cc__body{padding:' . $tp . '}';
		}

		$bp = trim( str_replace( '|', ' ', (string) ( $v['pad'] ?? '' ) ) );

		if ( '' !== $bp ) {
			$css .= $c . '{padding:' . $bp . '}';
		}

		return $css;
	}

	/** Front-end output. @param array<string,mixed> $v Privacy values. */
	public static function boot( array $v ): void {
		add_action(
			'wp_head',
			static function () use ( $v ): void {
				echo self::consent_mode( $v ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from fixed keys.
			},
			1
		);

		if ( self::on( $v, 'embed_gate' ) ) {
			add_filter(
				'the_content',
				static function ( $content ) use ( $v ) {
					if ( ! is_string( $content ) || is_admin() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
						return $content;
					}

					return self::gate( $content, $v );
				},
				25
			);
		}

		add_action(
			'wp_footer',
			static function () use ( $v ): void {
				$out = self::on( $v, 'enabled' ) ? self::bar( $v ) : '';

				echo $out . self::code( $v ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in bar(); code() holds the site owner's own scripts.
			},
			5
		);

		add_action(
			'wp_enqueue_scripts',
			static function (): void {
				wp_enqueue_script( 'weelloow-privacy', plugins_url( 'assets/privacy.js', WEE_CORE_FILE ), array(), WEE_CORE_VERSION . '.' . (int) filemtime( WEE_CORE_PATH . 'assets/privacy.js' ), true );
			}
		);
	}

	/* ------------------------------------------------------------ local fonts */

	/** Google Fonts stylesheet URL to print: the local copy when "Local" is chosen and it could be made. */
	public static function font_href( string $url ): string {
		$v = self::v();

		if ( 'local' !== (string) ( $v['fonts_mode'] ?? 'cdn' ) || 0 !== strpos( $url, 'https://fonts.googleapis.com/' ) ) {
			return $url;
		}

		$key   = md5( $url );
		$saved = get_option( 'weelloow_local_fonts', array() );
		$saved = is_array( $saved ) ? $saved : array();
		$up    = wp_upload_dir();
		$dir   = trailingslashit( $up['basedir'] ) . 'weelloow-fonts/' . $key;
		$href  = trailingslashit( $up['baseurl'] ) . 'weelloow-fonts/' . $key . '/fonts.css';

		if ( isset( $saved[ $key ] ) && is_readable( $dir . '/fonts.css' ) ) {
			return $href;
		}

		if ( get_transient( 'weelloow_local_fonts_try_' . $key ) ) {
			return $url;
		}

		set_transient( 'weelloow_local_fonts_try_' . $key, 1, HOUR_IN_SECONDS );

		return self::build_local( $url, $dir ) ? self::remember( $saved, $key, $href ) : $url;
	}

	/** @param array<string,string> $saved Saved map. */
	private static function remember( array $saved, string $key, string $href ): string {
		$saved[ $key ] = $href;
		update_option( 'weelloow_local_fonts', $saved, false );

		return $href;
	}

	private static function build_local( string $url, string $dir ): bool {
		$res = wp_remote_get( $url, array( 'timeout' => 15, 'user-agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36' ) );
		$css = is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ? '' : (string) wp_remote_retrieve_body( $res );

		if ( '' === $css || ! wp_mkdir_p( $dir ) ) {
			return false;
		}

		$ok  = true;
		$css = (string) preg_replace_callback(
			'#url\((https://fonts\.gstatic\.com/[^)\s]+)\)#',
			static function ( array $m ) use ( $dir, &$ok ): string {
				$name = md5( $m[1] ) . '.' . ( pathinfo( (string) wp_parse_url( $m[1], PHP_URL_PATH ), PATHINFO_EXTENSION ) ?: 'woff2' );
				$file = $dir . '/' . $name;

				if ( ! is_readable( $file ) ) {
					$r = wp_remote_get( $m[1], array( 'timeout' => 15 ) );

					if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) || false === file_put_contents( $file, (string) wp_remote_retrieve_body( $r ) ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
						$ok = false;

						return $m[0];
					}
				}

				return 'url(' . $name . ')';
			},
			$css
		);

		return $ok && false !== file_put_contents( $dir . '/fonts.css', $css ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}
}
