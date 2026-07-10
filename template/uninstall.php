<?php
/**
 * Desinstalación: limpia opciones, transients y meta creados por el plugin.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

delete_option( 'plugin_prefix_options' );

// Meta creado por el plugin (ajustar las claves).
foreach ( [ '_plugin_prefix_example' ] as $meta_key ) {
	$wpdb->delete( $wpdb->postmeta, [ 'meta_key' => $meta_key ] ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

// Transients residuales del plugin (si usás alguno con este prefijo).
$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	"DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_plugin\_prefix\_%' OR option_name LIKE '\_transient\_timeout\_plugin\_prefix\_%'"
);
