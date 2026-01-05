<?php
/*
Plugin Name: PZ Product License Manager PRO
Version:4.0.0
Plugin URI: https://proj-z.com/
Author: Project Zealous
Author URI: <a href="https://proj-z.com/">Project Zealous</a>
Text Domain: pzplm-woocommerce-integration
Domain Path: /languages
Description: Wordpress License Manager solution for marketing your product license with woocommerce integration. Available shortcode [pzplm-woo-subscription]
*/

if(!defined('ABSPATH')){
    exit; //Exit if accessed directly
}

define('PZPLM_WOOCOMMERCE_INTEGRATION_VERSION', "4.0.0");
define('PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN', 'pzplm-woocommerce-integration');
define('PZPLM_WOOCOMMERCE_INTEGRATION_URL', plugins_url('',__FILE__));
define('PZPLM_WOOCOMMERCE_INTEGRATION_PATH', plugin_dir_path(__FILE__));
define('PZPLM_WOOCOMMERCE_INTEGRATION_FILE', __FILE__);
define('PZPLM_WOOCOMMERCE_INTEGRATION_HOME_URL', home_url());
define('PZPLM_WOOCOMMERCE_INTEGRATION_BASENAME', plugin_basename( __FILE__ ) );

function PZPLM_woocommerce_load_textdomain() {
	load_plugin_textdomain( PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN, false, '/pzplm-woocommerce-integration/languages' );
}
add_action( 'plugins_loaded', 'PZPLM_woocommerce_load_textdomain' );


require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/admin.php');