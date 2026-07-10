<?php
/**
 * Menú de administración y carga condicional de assets por pantalla.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Admin_Menu {

	public const SLUG = 'plugin-slug';

	/** @var string[] Hook suffixes de las páginas del plugin. */
	private array $page_hooks = [];

	public function register_hooks(): void {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
	}

	public function register_menu(): void {
		$this->page_hooks['main'] = add_menu_page(
			__( 'Plugin Name', 'plugin-slug' ),
			__( 'Plugin Name', 'plugin-slug' ),
			'manage_options',
			self::SLUG,
			[ $this, 'render' ],
			'dashicons-admin-generic',
			60
		);
	}

	/**
	 * Encola assets SOLO en las páginas del plugin.
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, $this->page_hooks, true ) ) {
			return;
		}
		wp_enqueue_style( 'plugin-prefix-admin', PLUGIN_PREFIX_URL . 'admin/css/admin.css', [], PLUGIN_PREFIX_VERSION );
	}

	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$path = PLUGIN_PREFIX_DIR . 'admin/views/settings-general.php';
		if ( is_readable( $path ) ) {
			require $path;
		}
	}
}
