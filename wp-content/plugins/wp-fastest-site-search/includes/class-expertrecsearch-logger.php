<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}


class ExpLogger {


	private static $log                    = null;
	private $version                       = null;
	private $upload_dir_info               = null;
	private $log_file_dir_container        = null;
	private $log_files_dir                 = null;
	private $indexing_log_file             = null;
	private $general_log_file              = null;
	private $log_file_dir_inside_plugin    = null;
	private $expertrec_indexing_file_log   = null;
	private $expertrec_general_file_log    = null;
	private $site_id                       = null;
	private $site_url                      = null;
	private $backend_loging                = null;
	private $subsequent_log_file           = null;
	private $expertrec_subsequent_file_log = null;
	private $api_log_file                  = null;
	private $expertrec_api_file_log        = null;
	private $wp_filesystem                 = null;
	private function __construct() {
		do_action( 'er/debug', 'In logger construct' );
		if ( defined( 'EXPERTREC_VERSION' ) ) {
			$this->version = EXPERTREC_VERSION;
		} else {
			$this->version = '4.0.0';
		}

		global $wp_filesystem;
		if ( ! $wp_filesystem ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			WP_Filesystem();
		}
		$this->wp_filesystem = $wp_filesystem;

		$this->set_error_log_location();
		$this->indexing_log_file   = $this->log_files_dir . 'expertrec_indexing.gz';
		$this->general_log_file    = $this->log_files_dir . 'expertrec_gen.gz';
		$this->subsequent_log_file = $this->log_files_dir . 'expertrec_subsequent_update.gz';
		$this->api_log_file        = $this->log_files_dir . 'expertrec_api_communication.gz';

		if ( $this->wp_filesystem->is_writable( $this->log_files_dir ) ) {
			$this->expertrec_indexing_file_log   = $this->indexing_log_file;
			$this->expertrec_general_file_log    = $this->general_log_file;
			$this->expertrec_subsequent_file_log = $this->subsequent_log_file;
			$this->expertrec_api_file_log        = $this->api_log_file;
			$this->backend_loging                = false;
		} else {
			$this->backend_loging = true;
		}
		if ( is_null( $this->site_id ) || is_null( $this->site_url ) ) {
			$expertrec_options = get_option( 'expertrec_options' );
			if ( isset( $expertrec_options ) && is_array( $expertrec_options ) ) {
				$this->site_id = get_option( 'expertrec_options' )['site_id'];
			}
			$this->site_url = get_site_url();
		}
		if ( 'on' === get_option( 'EXPERTREC_DB_OPTIONS_LOGGING_ENABLED', 'off' ) ) {
			add_action( 'er/indexing', array( $this, 'er_log_indexing' ), 10, 1 );
			add_action( 'er/general', array( $this, 'er_log_general' ), 10, 1 );
			add_action( 'er/subsequent_update', array( $this, 'er_log_subsequent_update' ), 10, 1 );
			if ( 'on' === get_option( 'expertrec_debug', 'off' ) ) {
				add_action( 'er/debug', $this->er_log_indexing_class( 'debug' ), 10, 1 );
			}

			if ( 'on' === get_option('EXPERTREC_DB_OPTIONS_INIT', 'off')) {
				add_action( 'er/init', $this->er_log_indexing_class( 'init' ), 10, 1 );
			}
		}

		if ( 'on' === get_option( 'EXPERTREC_DB_OPTIONS_API_LOGGING_ENABLED', 'off' ) ) {
			add_action( 'er/api_communication', array( $this, 'er_log_api_communication' ), 10, 1 );
		}
	}

	private function set_error_log_location() {
		do_action( 'er/debug', 'Setting error log location' );
		$this->upload_dir_info        = wp_upload_dir();
		$this->log_file_dir_container = $this->upload_dir_info['basedir'] . '/expertrec_search/';
		$this->log_files_dir          = $this->log_file_dir_container . 'logs/';
		$this->_createAndSetErrorLogPermissions();
	}

	private function _createAndSetErrorLogPermissions() {
		do_action( 'er/debug', 'In create and set error log permission' );
		if ( ! file_exists( $this->log_files_dir ) ) {
			wp_mkdir_p( $this->log_files_dir );
		}
	}

	public static function loging() {
		if ( null == self::$log ) {
			self::$log = new ExpLogger();
		}
		return self::$log;
	}

	public function er_log_indexing_class( $class ) {
		return function ( $message ) use ( $class ) {
			$this->er_log_indexing($message, $class);
		};
	}
	public function er_log_indexing( $message, $class = '' ) {
		$function_calls = '';
		if ( 'on' === get_option( 'expertrec_debug', 'off' ) ) {
			$function_calls = $this->getFunction_calls();
		}

		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		self::$log->indexing( $request_uri . ' [' . $class . '] | ' . $function_calls, $message );
	}

	public function er_log_general( $message ) {
		$function_calls = '';
		if ( 'on' === get_option( 'expertrec_debug', 'off' ) ) {
			$function_calls = $this->getFunction_calls();
		}

		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		self::$log->general( $request_uri . ' | ' . $function_calls, $message );
	}

	public function er_log_subsequent_update( $message, $class = '' ) {
		$function_calls = '';
		if ( 'on' === get_option( 'expertrec_debug', 'off' ) ) {
			$function_calls = $this->getFunction_calls();
		}

		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		self::$log->subsequent_log( $request_uri . ' [' . $class . '] | ' . $function_calls, $message );
	}

	public function er_log_api_communication( $message, $context = '' ) {
		$function_calls = '';
		if ( 'on' === get_option( 'expertrec_debug', 'off' ) ) {
			$function_calls = $this->getFunction_calls();
		}

		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

		$timestamp = gmdate( 'Y-m-d H:i:s' );
		$log_entry = "[$timestamp] API_COMM | $request_uri | $context | $function_calls | $message";

		$this->write_api_log( $log_entry );
	}

	private function write_api_log( $log_entry ) {
		if ( $this->expertrec_api_file_log && $this->wp_filesystem->is_writable( $this->log_files_dir ) ) {
			$this->rotate_log_if_needed( $this->expertrec_api_file_log );

			$ret = $this->wp_filesystem->put_contents( $this->expertrec_api_file_log, $log_entry . "\n", FILE_APPEND );
		}
	}

	public function __destruct() {
		do_action( 'er/init', 'In logger destruct' );
	}

	public function indexing( $fun_name, $log_msg ) {
		$this->logit( $fun_name, $log_msg, $this->expertrec_indexing_file_log, 'Indexing' );
	}

	public function logit( $fun_name, $log_msg, $file_writer, $log_type ) {
		$timestamp = $this->get_timestamp();
		$log_msg   = $timestamp . ' | ' . $fun_name . ' | ' . $log_msg;
		if ( $file_writer ) {
			$this->rotate_log_if_needed( $file_writer );

			$ret = $this->wp_filesystem->put_contents( $file_writer, $log_msg . "\n", FILE_APPEND );
		}
	}

	private function get_timestamp() {
		$date = new DateTime( 'now', new DateTimeZone( 'Asia/Kolkata' ) );
		$date = $date->format( 'M d, Y - H:i:s' );
		return $date;
	}

	public function getFunction_calls() /*: string */ {
		$trace          = debug_backtrace(); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace
		$function_calls = '';
		for ( $i = 5; $i < min( 9, count( $trace ) ); $i++ ) {
			$caller         = $trace[ $i ];
			$function       = ( isset( $caller['class'] ) ? $caller['class'] : '' ) . ( isset( $caller['type'] ) ? $caller['type'] : '' ) . ( isset( $caller['function'] ) ? $caller['function'] : '' ) . ( isset( $caller['file'] ) ? $caller['file'] : '' ) . ':' . ( isset( $caller['line'] ) ? $caller['line'] : '' );
			$function_calls = $function . '>' . $function_calls;
		}

		return $function_calls;
	}

	private function logit_cp_backend( $log_msg, $log_type ) {
		do_action( 'er/debug', 'In logit cp backend' );
		if ( ! $this->backend_loging ) {
			do_action( 'er/debug', 'Backend logging not needed' );
			return;
		}
		$body = $this->site_id . ' : ' . $this->site_url . ' : ' . $log_type . ' : ' . $log_msg;
		$url = 'https://wordpress.expertrec.com/log';
		try {
			$timeout = 1;
			$resp    = call_expertrec_api( $url, 'POST', null, $body, $timeout );
		} catch ( Exception $e ) {
			1 == 1;
		}
	}

	public function general( $fun_name, $log_msg ) {
		$this->logit( $fun_name, $log_msg, $this->expertrec_general_file_log, 'General' );
	}
	public function subsequent_log( $fun_name, $log_msg ) {
		$this->logit( $fun_name, $log_msg, $this->expertrec_subsequent_file_log, 'Subsequent' );
	}
	private function rotate_log_if_needed( $log_file ) {
		if ( ! $this->wp_filesystem->exists( $log_file ) || ! $this->wp_filesystem->is_writable( $log_file ) ) {
			return;
		}

		$file_size = $this->wp_filesystem->size( $log_file );
		if ( $file_size > 1024 * 1024 ) { // 1MB

			if ( $this->wp_filesystem->exists( $log_file . '.1' ) ) {
				$this->wp_filesystem->delete( $log_file . '.1' );
			}

			$this->wp_filesystem->move( $log_file, $log_file . '.1' );
		}
	}

	public function truncate_log_file( $file_name ) {
		do_action( 'er/debug', 'Truncating log files' );
		if ( 'expertrec_indexing' == $file_name ) {
			$file = $this->expertrec_indexing_file_log;
		} elseif ('expertrec_newlog' == $file_name) {
			$file = $this->expertrec_subsequent_file_log;
		} elseif ('expertrec_api_communication' == $file_name) {
			$file = $this->expertrec_api_file_log;
		} else {
			$file = $this->expertrec_general_file_log;
		}
		if ( $file ) {
			if ( $this->wp_filesystem->exists( $file . '.1' ) ) {
				$this->wp_filesystem->delete( $file . '.1' );
			}

			if ( $this->wp_filesystem->exists( $file ) ) {
				$this->wp_filesystem->move( $file, $file . '.1' );
			}

			$this->wp_filesystem->put_contents( $file, '' );
		}
	}
}
