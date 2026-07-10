<?php
/**
 * Registro de ajustes vía Settings API. Todas las opciones en una option (array)
 * con un sanitize_callback global (whitelist por clave).
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Settings {

	public const GROUP = 'plugin_prefix_settings_group';

	public function register_hooks(): void {
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	public function register_settings(): void {
		register_setting(
			self::GROUP,
			Plugin_Prefix_Options::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this, 'sanitize' ],
				'default'           => Plugin_Prefix_Options::defaults(),
			]
		);
	}

	/**
	 * Sanea el array completo. Un checkbox no marcado no llega en $_POST → se
	 * resetea explícitamente. Preserva claves no enviadas por esta vista.
	 *
	 * @param mixed $input
	 * @return array<string,mixed>
	 */
	public function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : [];
		$clean = Plugin_Prefix_Options::all();

		$clean['ejemplo_texto']  = sanitize_text_field( (string) ( $input['ejemplo_texto'] ?? '' ) );
		$clean['ejemplo_activo'] = ! empty( $input['ejemplo_activo'] );

		return $clean;
	}
}
