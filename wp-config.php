<?php
# Database Configuration
define( 'DB_NAME', 'wp_testprogram' );
define( 'DB_USER', 'testprogram' );
define( 'DB_PASSWORD', 'Vm3gF0q2uCqf3VSsC8Ze' );
define( 'DB_HOST', '127.0.0.1:3306' );
define( 'DB_HOST_SLAVE', '127.0.0.1:3306' );
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', 'utf8_unicode_ci');
$table_prefix = 'wp_';

# Security Salts, Keys, Etc
define('AUTH_KEY',         'Nj=0Ql18iQZa^A_F,a9~I(!&7V_6d3mlF,+3MAlAu)ji3UmcZp)Q#~XsiQu(5&mY');
define('SECURE_AUTH_KEY',  'jZ1Gq7h7BEo%$K^Iw,4-iy&d)!R6%26?XmMp.J-t0_MT@W*Of(M*~XhJ,F9xE#Kc');
define('LOGGED_IN_KEY',    'PfmcnG%$x)7WWHOXzkE+jw1^@ER,fkj1fwluAVvCb7@4F@eqZqOeXT(B*)Ms~5B~');
define('NONCE_KEY',        'f7KFA~KEI?~JuOzFe0sh-2bK8LCXJ-yHkpk*fM^@E4X(NvqP~4i?*3(*Rfe+K!Ux');
define('AUTH_SALT',        '6oSidqy95A&Cvsd@RAVj(0hU~mAdDD2qik3a!V6n.qXO87y+d8)GF1!9&^r5Uox5');
define('SECURE_AUTH_SALT', 'A@S67mncmB,@*LyM_iqgpB^HRs=yU3ye+mjYAxC&Q?kB,&UpDH$7QD=exH*~=bhN');
define('LOGGED_IN_SALT',   '?s2o(2qlW$TP^xL_?3ikpE=*)Rx0YxM_j*7w%Fuj-r5Yc9H,S33&3H-4uaF!R8y6');
define('NONCE_SALT',       'VAl*qVmum@JUdit=J%r81$M,*eYA05t2l=BaQ6YoLWLmZa%6j9ty0)h.nsCWcBV2');


# Localized Language Stuff

define( 'WP_CACHE', TRUE );

define( 'WP_AUTO_UPDATE_CORE', false );

define( 'PWP_NAME', 'testprogram' );

define( 'FS_METHOD', 'direct' );

define( 'FS_CHMOD_DIR', 0775 );

define( 'FS_CHMOD_FILE', 0664 );

define( 'WPE_APIKEY', '5989db4227f6d12e3fe91c605462efc3a2fb18d7' );

define( 'WPE_CLUSTER_ID', '404217' );

define( 'WPE_CLUSTER_TYPE', 'pod' );

define( 'WPE_ISP', true );

define( 'WPE_BPOD', false );

define( 'WPE_RO_FILESYSTEM', false );

define( 'WPE_LARGEFS_BUCKET', 'largefs.wpengine' );

define( 'WPE_SFTP_PORT', 2222 );

define( 'WPE_SFTP_ENDPOINT', '34.148.30.145' );

define( 'WPE_LBMASTER_IP', '' );

define( 'WPE_CDN_DISABLE_ALLOWED', true );

define( 'DISALLOW_FILE_MODS', FALSE );

define( 'DISALLOW_FILE_EDIT', FALSE );

define( 'DISABLE_WP_CRON', false );

define( 'WPE_FORCE_SSL_LOGIN', false );

define( 'FORCE_SSL_LOGIN', false );

/*SSLSTART*/ if ( isset($_SERVER['HTTP_X_WPE_SSL']) && $_SERVER['HTTP_X_WPE_SSL'] ) $_SERVER['HTTPS'] = 'on'; /*SSLEND*/

define( 'WPE_EXTERNAL_URL', false );

define( 'WP_POST_REVISIONS', FALSE );

define( 'WPE_WHITELABEL', 'wpengine' );

define( 'WP_TURN_OFF_ADMIN_BAR', false );

define( 'WPE_BETA_TESTER', false );

umask(0002);

$wpe_cdn_uris=array ( );

$wpe_no_cdn_uris=array ( );

$wpe_content_regexs=array ( );

$wpe_all_domains=array ( 0 => 'testprogram.wpengine.com', 1 => 'testprogram.wpenginepowered.com', );

$wpe_varnish_servers=array ( 0 => '127.0.0.1', );

$wpe_special_ips=array ( 0 => '34.26.235.102', 1 => 'pod-404217-utility.pod-404217.svc.cluster.local', );

$wpe_netdna_domains=array ( );

$wpe_netdna_domains_secure=array ( );

$wpe_netdna_push_domains=array ( );

$wpe_domain_mappings=array ( );

$memcached_servers=array ( 'default' =>  array ( 0 => 'unix:///tmp/memcached.sock', ), );
define('WPLANG','');

# WP Engine ID


# WP Engine Settings






# That's It. Pencils down
if ( !defined('ABSPATH') )
	define('ABSPATH', __DIR__ . '/');
require_once(ABSPATH . 'wp-settings.php');
