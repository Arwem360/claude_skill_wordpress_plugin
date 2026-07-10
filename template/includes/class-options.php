<?php
/**
 * Opciones centralizadas en una sola option (array), con defaults y cache.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Options {

	public const OPTION_KEY = 'plugin_prefix_options';

	/** @var array<string,mixed>|null */
	private static ?array $cache = null;

	/**
	 * @return array<string,mixed>
	 */
	public static function defaults(): array {
		return [
			'ejemplo_texto'   => '',
			'ejemplo_activo'  => true,
		];
	}

	public static function install_defaults(): void {
		if ( null === get_option( self::OPTION_KEY, null ) ) {
			add_option( self::OPTION_KEY, self::defaults() );
		}
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function all(): array {
		if ( null === self::$cache ) {
			$stored      = get_option( self::OPTION_KEY, [] );
			$stored      = is_array( $stored ) ? $stored : [];
			self::$cache = array_merge( self::defaults(), $stored );
		}
		return self::$cache;
	}

	/**
	 * @param string $key
	 * @param mixed  $default
	 * @return mixed
	 */
	public static function get( string $key, $default = null ) {
		return self::all()[ $key ] ?? $default;
	}

	/**
	 * @param array<string,mixed> $values Ya saneados por el caller.
	 */
	public static function update( array $values ): void {
		update_option( self::OPTION_KEY, $values );
		self::$cache = null;
	}
}
