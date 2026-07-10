<?php
/**
 * Registro y acceso a post meta (ejemplo). Borrar si el plugin no usa meta.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Meta {

	public const EXAMPLE = '_plugin_prefix_example';

	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_meta' ] );
	}

	public function register_meta(): void {
		$auth = static fn( bool $allowed, string $meta_key, int $post_id ): bool =>
			current_user_can( 'edit_post', $post_id );

		register_post_meta(
			'post',
			self::EXAMPLE,
			[
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => $auth,
			]
		);
	}

	public static function get( int $post_id, string $key ): string {
		return (string) get_post_meta( $post_id, $key, true );
	}
}
