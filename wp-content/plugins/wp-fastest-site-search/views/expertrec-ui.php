<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
if (getenv('EXPERTREC_LOCAL_FE') === 'true') {
	wp_enqueue_script('bundle-script', 'http://localhost:3000/static/js/bundle.js', array(), EXPERTREC_VERSION, true);
} else {
	$jsfilename = 'assets/js/main.js';
	wp_enqueue_script('expertrec_react_app', plugins_url($jsfilename, EXPERTREC_PLUGIN_ROOT_FILE), array(), filemtime(EXPERTREC_PLUGIN_DIR_PATH . $jsfilename), true);
	$cssfilename = 'assets/css/main.css';
	wp_enqueue_style('expertrec_react_app', plugins_url($cssfilename, EXPERTREC_PLUGIN_ROOT_FILE), array(), filemtime(EXPERTREC_PLUGIN_DIR_PATH . $cssfilename), 'all');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
<div id="root"></div>
<?php wp_nonce_field( 'expertrec_search_nonce', 'expertrec_search_nonce' ); ?>
<div>
	<?php require 'expertrec-page-footer.php'; ?>
</div>
</body>
</html>
