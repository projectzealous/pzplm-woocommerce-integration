<?php
if(!defined('ABSPATH')){
    exit; //Exit if accessed directly
}
//Defines
global $wpdb;
define('WOOINTEG_TBL_LICENSE_KEYS', $wpdb->prefix . "plm_manager_keys");
define('WOOINTEG_TBL_REGISTER_DOMAIN', $wpdb->prefix . "plm_manager_domains");
require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/classes/class-integration.php');
require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/classes/class-scripts.php');
require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/includes/functions.php');