<?php
/**
 * Autoloader por mapa explícito clase => archivo. Carga por demanda: cada clase
 * se incluye recién cuando se instancia.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Autoloader {

	/**
	 * @var array<string,string> Clase => ruta relativa a la raíz del plugin.
	 */
	private static array $map = [
		'Plugin_Prefix_Plugin'     => 'includes/class-plugin.php',
		'Plugin_Prefix_Activator'  => 'includes/class-activator.php',
		'Plugin_Prefix_Options'    => 'includes/class-options.php',
		'Plugin_Prefix_Meta'       => 'includes/class-meta.php',
		'Plugin_Prefix_Frontend'   => 'includes/frontend/class-frontend.php',
		'Plugin_Prefix_Admin_Menu' => 'admin/class-admin-menu.php',
		'Plugin_Prefix_Settings'   => 'admin/class-settings.php',
		// Agregá cada clase nueva acá.
	];

	public static function register(): void {
		spl_autoload_register( [ self::class, 'load' ] );
	}

	public static function load( string $class ): void {
		if ( ! isset( self::$map[ $class ] ) ) {
			return;
		}
		$path = PLUGIN_PREFIX_DIR . self::$map[ $class ];
		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
}
