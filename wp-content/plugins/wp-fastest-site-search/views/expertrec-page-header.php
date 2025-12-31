<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="expertrec-header-container">
	<div class="expertrec-logo-div">
		<img src="<?php echo esc_url( plugin_dir_url( __FILE__ ) . '../assets/images/expertrec-icon-64.png' ); ?>" alt="expertrec-logo">
	</div>
	<div class="expertrec-head-title">
		<h1>WP Fastest Site Search</h1>
		<p class="exp-version">
			<?php
			if ( defined( 'EXPERTREC_VERSION' ) ) {
				echo( esc_html( EXPERTREC_VERSION ) );
			}
			?>
		</p>
	</div>
	<div>
	</div>
</div>
