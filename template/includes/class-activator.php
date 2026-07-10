<?php
/**
 * Activación / desactivación.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Activator {

	public static function activate(): void {
		Plugin_Prefix_Options::install_defaults();
		// Si el plugin agrega rewrite rules, registrarlas acá y luego:
		// flush_rewrite_rules();
	}

	public static function deactivate(): void {
		// flush_rewrite_rules();
	}
}
