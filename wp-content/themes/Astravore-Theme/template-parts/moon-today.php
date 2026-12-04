<?php
/**
 * Tonight's moon phase, provided by the Astravore Moon plugin.
 */

// Show nothing when the plugin is not active.
if ( ! function_exists( 'astravore_get_moon' ) ) {
	return;
}

$moon = astravore_get_moon();

if ( ! $moon ) {
	return;
}
?>

<div class="moon-today">
	<p class="moon-today__label"><?php esc_html_e( 'Tonight\'s moon', 'astravore' ); ?></p>
	<p class="moon-today__phase"><?php echo esc_html( $moon['phase']['name'] ); ?></p>
	<p class="moon-today__details">
		<?php
		if ( ! empty( $moon['next_phases']['full_moon'] ) ) :
			$full_moon = wp_date( get_option( 'date_format' ), strtotime( $moon['next_phases']['full_moon'] ) );
			/* translators: %s: date of the next full moon */
			echo esc_html( sprintf( __( 'Next full moon: %s', 'astravore' ), $full_moon ) );
		endif;
		?>
	</p>
</div>
