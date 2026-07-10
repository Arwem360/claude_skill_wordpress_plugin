<?php
/**
 * Orquestador principal: bootstrap mínimo y enrutado por contexto.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Plugin {

	private static ?Plugin_Prefix_Plugin $instance = null;

	public static function instance(): Plugin_Prefix_Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	/**
	 * Arranque: registra solo lo imprescindible y difiere el resto por contexto.
	 */
	public function boot(): void {
		add_action(
			'init',
			static function (): void {
				load_plugin_textdomain( 'plugin-slug', false, dirname( PLUGIN_PREFIX_BASENAME ) . '/languages' );
			}
		);

		// Imprescindible en todo contexto (ej. registro de meta / rutas REST livianas).
		( new Plugin_Prefix_Meta() )->register_hooks();

		if ( is_admin() ) {
			$this->boot_admin();
		} else {
			$this->boot_frontend();
		}
	}

	private function boot_admin(): void {
		( new Plugin_Prefix_Admin_Menu() )->register_hooks();
		( new Plugin_Prefix_Settings() )->register_hooks();
		// ( new Plugin_Prefix_Metabox() )->register_hooks(); // si hay editor.
	}

	private function boot_frontend(): void {
		( new Plugin_Prefix_Frontend() )->register_hooks();
	}
}
