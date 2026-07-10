<?php
/**
 * Plugin Name:       Plugin Name
 * Description:       Descripción corta del plugin.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Autor
 * License:           GPL-2.0-or-later
 * Text Domain:       plugin-slug
 * Domain Path:       /languages
 *
 * @package Plugin_Prefix
 */

// Bloquear acceso directo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Constantes.
// ---------------------------------------------------------------------------
define( 'PLUGIN_PREFIX_VERSION', '1.0.0' );
define( 'PLUGIN_PREFIX_FILE', __FILE__ );
define( 'PLUGIN_PREFIX_DIR', plugin_dir_path( __FILE__ ) );
define( 'PLUGIN_PREFIX_URL', plugin_dir_url( __FILE__ ) );
define( 'PLUGIN_PREFIX_BASENAME', plugin_basename( __FILE__ ) );

// ---------------------------------------------------------------------------
// Autoloader (carga de clases por demanda).
// ---------------------------------------------------------------------------
require_once PLUGIN_PREFIX_DIR . 'includes/class-autoloader.php';
Plugin_Prefix_Autoloader::register();

// ---------------------------------------------------------------------------
// Activación / desactivación.
// ---------------------------------------------------------------------------
register_activation_hook( __FILE__, [ 'Plugin_Prefix_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'Plugin_Prefix_Activator', 'deactivate' ] );

// ---------------------------------------------------------------------------
// Bootstrap mínimo: decide qué cargar según el contexto.
// ---------------------------------------------------------------------------
add_action(
	'plugins_loaded',
	static function (): void {
		Plugin_Prefix_Plugin::instance()->boot();
	}
);
