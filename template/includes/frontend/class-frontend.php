<?php
/**
 * Orquestador del front-end. Liviano: solo la salida esencial.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin_Prefix_Frontend {

	public function register_hooks(): void {
		add_action( 'wp_head', [ $this, 'head_output' ], 10 );
	}

	/**
	 * Ejemplo de salida en el <head> (siempre escapando).
	 */
	public function head_output(): void {
		if ( ! Plugin_Prefix_Options::get( 'ejemplo_activo', true ) ) {
			return;
		}
		$texto = (string) Plugin_Prefix_Options::get( 'ejemplo_texto', '' );
		if ( '' !== $texto ) {
			printf( "<meta name=\"plugin-prefix\" content=\"%s\" />\n", esc_attr( $texto ) );
		}
	}
}
