<?php
/**
 * Vista: ajustes generales.
 *
 * @package Plugin_Prefix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$opts = Plugin_Prefix_Options::all();
$key  = Plugin_Prefix_Options::OPTION_KEY;
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Plugin Name', 'plugin-slug' ); ?></h1>

	<form method="post" action="options.php">
		<?php settings_fields( Plugin_Prefix_Settings::GROUP ); ?>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="ejemplo_texto"><?php esc_html_e( 'Texto de ejemplo', 'plugin-slug' ); ?></label></th>
				<td>
					<input type="text" id="ejemplo_texto" class="regular-text"
						name="<?php echo esc_attr( $key ); ?>[ejemplo_texto]"
						value="<?php echo esc_attr( $opts['ejemplo_texto'] ); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Activar', 'plugin-slug' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="<?php echo esc_attr( $key ); ?>[ejemplo_activo]" value="1" <?php checked( $opts['ejemplo_activo'] ); ?> />
						<?php esc_html_e( 'Emitir la meta en el front', 'plugin-slug' ); ?>
					</label>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
