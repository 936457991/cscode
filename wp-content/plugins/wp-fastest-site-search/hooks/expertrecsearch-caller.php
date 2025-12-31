<?php


if ( ! defined( 'WPINC' ) ) {
	die( "You can't access this file directly" );
}
do_action( 'er/debug', 'expertrecsearch-caller is imported' );

function expertrec_get_base_url() {
	$base_url = 'https://cseb.expertrec.com/api/';
	do_action( 'er/debug', 'Caller get create ecom id:' . $base_url );

	return $base_url;
}


function expertrec_update_expertrec_config( $site_id, $update_type, $body ) {
	do_action(
		'er/debug',
		'update expertrec config ' .
		$update_type
	);
	$base_url = expertrec_get_base_url();
	$url = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/ECOM/update_conf/' . rawurlencode( $update_type );

	return call_expertrec_api( $url, 'POST', null, $body );
}

function expertrec_update_expertrec_search_page( $site_id, $body ) {
	do_action( 'er/general', 'update expertrec config - search page' );
	$base_url = expertrec_get_base_url();
	$url = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/update_conf/update_path';
	do_action( 'er/general', 'making post call to ' . $url );
	return call_expertrec_api( $url, 'POST', null, $body );
}

function index_data( $url, $method, $headers, &$payload ) {
	do_action( 'er/debug', 'Caller index data' );
	$body = null;
	if ( ( 'PUT' == $method || 'POST' == $method ) && null != $payload ) {
		$body = $payload;
	}

	return call_expertrec_api( $url, $method, $headers, $body );
}

function expertrec_get_create_ecom_id( $options = null ) {
	do_action( 'er/debug', 'Caller get create ecom id' );
	if ( ! $options ) {
		$options = get_option( 'expertrec_options' );
	}
	$current_id = $options['site_id'];
	$base_url   = expertrec_get_base_url();
	$url        = $base_url . '/7e70731cfb3a6fc453847f952906c82c/wp-generate-ecom-id';
	$current_user             = wp_get_current_user();
	$payload                  = array(
		'site_url' => get_site_url(),
		'cse_id'   => $current_id,
		'name'     => $current_user->display_name,
		'email'    => $current_user->user_email,
	);
	$response                 = call_expertrec_api( $url, 'POST', null, $payload );
	$response                 = wp_remote_retrieve_body( $response );
	$json_data                = json_decode( $response, true );
	$options                  = get_option( 'expertrec_options' );
	$options['ecom_id']       = $json_data['ecom_id'];
	$options['write_api_key'] = $json_data['write_api_key'];
	update_option( 'expertrec_options', $options );

	return $json_data['ecom_id'];
}

function expertrec_start_crawl() {
	do_action( 'er/debug', 'Crawl started' );
	$base_url = expertrec_get_base_url();
	$options  = get_option( 'expertrec_options' );
	$site_id  = $options['site_id'];
	$payload  = array( 'request' => 'start_crawl' );
	$url      = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/CSE/wp_start_crawl';

	return call_expertrec_api( $url, 'POST', null, $payload );
}

function expertrec_get_expertrec_conf( $site_id, $expertrec_engine, $migrated = false ) {
	do_action( 'er/debug', 'Caller get Expertrec conf' );
	$base_url = expertrec_get_base_url();
	$url      = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/CSE/get_conf?migrated=' . rawurlencode( $migrated ) . '&expertrec_engine='
				. rawurlencode( $expertrec_engine );
	$response = call_expertrec_api( $url, 'GET' );
	if ( $response ) {
		return wp_remote_retrieve_body( $response );
	}

	return $response;
}

function crawl_status() {
	do_action( 'er/debug', 'In Crawler status' );
	$base_url = expertrec_get_base_url();
	$options  = get_option( 'expertrec_options' );
	$site_id  = $options['site_id'];
	$url      = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/CSE/wp_crawl_status';

	return call_expertrec_api( $url, 'GET' );
}

function stop_crawl() {
	do_action( 'er/debug', 'Crawler stopped' );
	$base_url = expertrec_get_base_url();
	$options  = get_option( 'expertrec_options' );
	$site_id  = $options['site_id'];
	$payload  = array( 'request' => 'stop_crawl' );
	$url      = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/CSE/wp_stop_crawl';

	return call_expertrec_api( $url, 'POST', null, $payload );
}

function expertrec_get_days_to_expire() {
	do_action( 'er/debug', 'Caller get days to expire' );
	$base_url = expertrec_get_base_url();
	$options  = get_option( 'expertrec_options' );
	$site_id  = $options['site_id'];
	$url      = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/days_to_expire';

	return call_expertrec_api( $url, 'GET' );
}

function wp_events( $event_type, $data = array() ) {
	do_action( 'er/general', 'sending wp-event' . $event_type );
	$base_url = expertrec_get_base_url();
	$options  = get_option( 'expertrec_options' );
	$site_id  = $options['site_id'];
	$url      = $base_url . '/organisation/' . rawurlencode( $site_id ) . '/wp_events/' . rawurlencode( $event_type );

	$site_info = expertrec_site_information();

	$data = array_merge( $site_info, $data );

	return call_expertrec_api( $url, 'POST', null, $data );
}


function expertrec_site_information() {
	$site_info = array();

	include_once ABSPATH . 'wp-admin/includes/plugin.php';
	if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
		$is_woocommerce = true;
	} else {
		$is_woocommerce = false;
	}

	if ( defined( 'EXPERTREC_VERSION' ) ) {
		$version = EXPERTREC_VERSION;
	} else {
		$version = '4.0.0';
	}

	$site_info['plugin_version']         = $version;
	$site_info['woocommerce']            = $is_woocommerce;
	$site_info['site_url']               = get_site_url();
	$site_info['admin_email']            = get_option( 'admin_email' );
	$site_info['communication_email']    = get_option( 'EXPERTREC_DB_OPTIONS_COMMUNICATION_EMAIL' );
	$site_info['phone_number']           = get_option( 'EXPERTREC_DB_OPTIONS_COMMUNICATION_PHONE' );
	$site_info['curr_user']              = expertrec_internal_set_current_user();
	$site_info['doc_count']              = getIndexableData()['doc_count'];
	$site_info['REMOTE_ADDR']            = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$site_info['HTTP_USER_AGENT']        = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	$site_info['wp_version']             = expertrec_get_wp_version();
	$site_info['theme_info']             = expertrec_get_theme();
	$site_info['plugin_info']            = expertrec_get_plugin();
	$site_info['php_version']            = expertrec_get_php_version();
	$site_info['actual_site_url']        = get_site_url();
	$site_info['version']                = 'v1';
	$site_info['site_language_bloginfo'] = get_bloginfo( 'language' );
	$site_info['site_language_locale']   = get_locale();
	$site_info['platform_child']         = 'wordpress';

	return $site_info;
}


function expertrec_get_php_version() {
	$php_version = phpversion();
	if (false !== $php_version) {
		return $php_version;
	} else {
		$result = 'not found';
		return $result;
	}
}
function expertrec_get_wp_version() {
	global $wp_version;
	return $wp_version;
}
function expertrec_get_theme() {
	$current_theme = wp_get_theme();

	if ($current_theme->exists()) {
		$theme_name        = $current_theme->get('Name');
		$theme_version     = $current_theme->get('Version');
		$theme_author      = $current_theme->get('Author');
		$theme_description = $current_theme->get('Description');
		$theme_url         = get_stylesheet_directory_uri();
		$author_uri        = $current_theme->get('AuthorURI');
		$text_domain       = $current_theme->get('TextDomain');
		$theme_info = array(
			'name'        => $theme_name,
			'version'     => $theme_version,
			'author'      => $theme_author,
			'description' => $theme_description,
			'url'         => $theme_url,
			'authorurl'   => $author_uri,
			'text_domain' => $text_domain,
		);

		return $theme_info;
	} else {
		return 'not found';
	}
}
function expertrec_get_plugin() {
	$plugins = get_plugins();

	$all_plugins_info = array();

	foreach ($plugins as $plugin_path => $plugin_data) {
		$plugin_info = array(
			'Name'    => $plugin_data['Name'],
			'Version' => $plugin_data['Version'],
		);

		$all_plugins_info[ $plugin_data['Name'] ] = $plugin_info;
	}

	if (empty($all_plugins_info)) {
		$result = 'not found';
	} else {
		$result = $all_plugins_info;
	}

	return $result;
}

function getIndexableData() {
	do_action( 'er/debug', 'Caller get indexable data' );
	$data = array();
	require_once plugin_dir_path( __DIR__ ) . 'includes/class-expertrecsearch-client.php';
	$client   = new ExpClient();
	$docTypes = $client->getPostTypes();
	foreach ( $docTypes as $docType ) {
		$data[ $docType ] = $client->getPostCount( $docType );
	}

	$data['pdf'] = $client->exp_count_pdfs_in_media_library();

	return array( 'doc_count' => $data );
}

function expertrec_convert_to_json( $data ) {
	do_action( 'er/debug', 'Caller convert to json' );
	if ( defined( 'JSON_INVALID_UTF8_IGNORE' ) ) {
		$encoded_data = json_encode( $data, JSON_INVALID_UTF8_IGNORE );
	} else {
		$encoded_data = json_encode( $data );
	}

	return $encoded_data;
}

function expertrec_get_expertrec_auth_headers( $currentUser, $secret_key ) {
	$headers = array(
		'Content-Type'           => 'application/json',
		'X-Expertrec-User-Email' => $currentUser,
		'Authorization'          => "Bearer Write-Access-Token:$secret_key",
	);

	return $headers;
}

function expertrec_get_cpanel_config() {

	$base_url    = expertrec_get_base_url();
	$options     = get_option( 'expertrec_options' );
	$site_id     = $options['site_id'];
	$secret_key  = isset($options['write_api_key']) ? $options['write_api_key'] : '';
	$currentUser = expertrec_internal_set_current_user();

	$headers = expertrec_get_expertrec_auth_headers( $currentUser, $secret_key );

	$url = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/ECOM/["cpanel"]["wp_settings"]/partial_conf';

	do_action( 'er/api_communication', 'get_cpanel_config - URL: ' . $url . ' | Method: GET | Payload: (none)', 'expertrec_get_cpanel_config' );

	$response = call_expertrec_api( $url, 'GET', $headers );

	$response_code = wp_remote_retrieve_response_code( $response );
	$response_body = wp_remote_retrieve_body( $response );
	do_action( 'er/api_communication', 'get_cpanel_config - Response Code: ' . $response_code . ' | Response: ' . $response_body, 'expertrec_get_cpanel_config' );

	return $response;
}

function expertrec_get_category_flag_cp() {

	$base_url    = expertrec_get_base_url();
	$options     = get_option( 'expertrec_options' );
	$site_id     = $options['site_id'];
	$secret_key  = $options['write_api_key'];
	$currentUser = expertrec_internal_set_current_user();
	$headers     = expertrec_get_expertrec_auth_headers( $currentUser, $secret_key );
	$url         = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/ECOM/["config"]["categoryConfig"]["isCategoryPagesEnabled"]/partial_conf';
	return call_expertrec_api( $url, 'GET', $headers );
}

function expertrec_update_cpanel_config( $payload ) {

	$base_url    = expertrec_get_base_url();
	$options     = get_option( 'expertrec_options' );
	$site_id     = $options['site_id'];
	$secret_key  = $options['write_api_key'];
	$currentUser = expertrec_internal_set_current_user();

	$headers = expertrec_get_expertrec_auth_headers( $currentUser, $secret_key );

	$url = $base_url . 'organisation/' . rawurlencode( $site_id ) . '/ECOM/["cpanel"]["wp_settings"]/partial_conf';

	return call_expertrec_api( $url, 'POST', $headers, $payload );
}

function expertrec_send_otp_cp($payload) {
	do_action( 'er/debug', 'payload is' . wp_json_encode($payload));
	$base_url = expertrec_get_base_url();
	$url      = $base_url . 'accounts/signup';

	do_action( 'er/api_communication', 'Account creation OTP send - URL: ' . $url . ' | Payload: ' . wp_json_encode($payload), 'expertrec_send_otp_cp' );

	$response = call_expertrec_api( $url, 'POST', null, $payload );

	$response_code = wp_remote_retrieve_response_code( $response );
	$response_body = wp_remote_retrieve_body( $response );
	do_action( 'er/api_communication', 'Account creation OTP send - Response Code: ' . $response_code . ' | Response: ' . $response_body, 'expertrec_send_otp_cp' );

	return $response;
}

function expertrec_resend_otp_cp($payload) {
	do_action( 'er/debug', 'payload is' . wp_json_encode($payload));
	$base_url = expertrec_get_base_url();
	$url      = $base_url . 'accounts/resend_otp';

	do_action( 'er/api_communication', 'Account creation OTP resend - URL: ' . $url . ' | Payload: ' . wp_json_encode($payload), 'expertrec_resend_otp_cp' );

	$response = call_expertrec_api( $url, 'POST', null, $payload );

	$response_code = wp_remote_retrieve_response_code( $response );
	$response_body = wp_remote_retrieve_body( $response );
	do_action( 'er/api_communication', 'Account creation OTP resend - Response Code: ' . $response_code . ' | Response: ' . $response_body, 'expertrec_resend_otp_cp' );

	return $response;
}

function expertrec_verify_otp_cp($payload) {
	do_action( 'er/debug', 'payload is' . wp_json_encode($payload));
	$base_url = expertrec_get_base_url();
	$url      = $base_url . 'accounts/verify';

	do_action( 'er/api_communication', 'Account creation OTP verification - URL: ' . $url . ' | Payload: ' . wp_json_encode($payload), 'expertrec_verify_otp_cp' );

	$response = call_expertrec_api( $url, 'POST', null, $payload );

	$response_code = wp_remote_retrieve_response_code( $response );
	do_action( 'er/api_communication', 'Account creation OTP verification - Response Code: ' . $response_code . ' | Response: secrets withheld', 'expertrec_verify_otp_cp' );

	return $response;
}

function call_expertrec_api( $url, $method, $headers = null, &$payload = null, $timeout = 10, $prefix = '' ) {
	if (defined('EXPERTREC_DEBUG_ENABLED') && EXPERTREC_DEBUG_ENABLED) {
		do_action('er/debug', 'call expertrec api ' . $url);

		$parsed_url = wp_parse_url($url);
		$hostname   = $parsed_url['host'];

		$server_ip = gethostbyname($hostname);
		do_action('er/debug', 'Connecting to server IP: ' . $server_ip);
	}

	if ( ! $headers ) {
		$headers = array( 'Content-type' => 'application/json' );
	}
	$version = EXPERTREC_VERSION;

	$headers = array_merge(
		$headers,
		array(
			'User-Agent'   => 'EXP Wordpress Plugin/' . $version,
			'X-Request-Id' => $prefix . uniqid(),
		)
	);
	$args    = array(
		'method'      => $method,
		'headers'     => $headers,
		'timeout'     => $timeout,
		'redirection' => 2,
		'httpversion' => '1.1',
		'blocking'    => true,
	);
	if ( null != $payload ) {
		$encoded_payload = expertrec_convert_to_json( $payload );
		do_action( 'er/debug', 'call expertrec api - payload ' . $encoded_payload );
		$args['body'] = $encoded_payload;
	}

	$response = wp_remote_get( $url, $args );
	do_action( 'er/debug', 'body ' . wp_remote_retrieve_body( $response ) );
	do_action( 'er/debug', 'code ' . wp_remote_retrieve_response_code( $response ) );

	return $response;
}
