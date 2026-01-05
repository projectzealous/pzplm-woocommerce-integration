<?php
if(!defined('ABSPATH')){
    exit; //Exit if accessed directly
}
class PZPLM_Woocommerce_Integration{
	public $server_key 	= '59d48ff72adcd8.77105798';
	public $license 	= 'pzplm-woocommerce-integration/pzplm-woocommerce-integration.php';
	function __construct(){	

		//Register CRON Job during plugin activation to the main server
		//register_activation_hook( PZPLM_WOOCOMMERCE_INTEGRATION_FILE, array( $this, 'initiate_activation_server_hook_callback' ) );
		register_deactivation_hook( PZPLM_WOOCOMMERCE_INTEGRATION_FILE, array( $this, 'initiate_deactivation_server_hook_callback' ) );
		
		if ( ! wp_next_scheduled( 'PZPLM_pro_server_cron_event' ) ) {
		    wp_schedule_event( time(), 'hourly', 'PZPLM_pro_server_cron_event' );
		}
		add_action( 'PZPLM_pro_server_cron_event', array( $this, 'PZPLM_license_helper_cron_server_event_callback' ) );

		// Plugin Menus
		add_action( 'admin_menu', array( $this, 'dashboard_menu_callback' ) );
		add_action( 'admin_init', array( $this, 'register_setting' ) );

		//**   Register CRON Job during plugin activation
		register_activation_hook( PZPLM_WOOCOMMERCE_INTEGRATION_FILE, array( $this, 'initiate_activation_hook_callback' ) );
		register_deactivation_hook( PZPLM_WOOCOMMERCE_INTEGRATION_FILE, array( $this, 'initiate_deactivation_hook_callback' ) );

		//** Removed registered Domain from License
		add_action( 'wp_ajax_remove_registered_domain', array( $this, 'remove_admin_registered_domain_callback' ) );

		//** Add CROn event
		add_action( 'PZPLM_woo_integ_cron_event', array( $this, 'PZPLM_woocoomerce_integration_cron_event_callback' ) );
		
		//** License request catcher
		//** Accept remote site request
		if( isset( $_REQUEST['verification_requests'] ) ){
			$this->verification_requests_callback();
		}
		//** Product License Manager filter
		add_filter( 'PLM_API_Listener_retrieve_license', array( $this, 'PZPLM_retrieve_license_callback' ), 2, 10  );
		add_filter( 'PLM_API_Listener_invalid_message', array( $this, 'PZPLM_invalid_message_callback' ), 2, 10  );

		//** Woocommerce Cart Integration		
		//** Shortcodes
		add_shortcode( 'pzplm-woo-subscription', array( $this, 'license_subscription_callback' ) );
		add_action( 'wp_ajax_remove_domain', array( $this, 'remove_registered_domain_callback' ) );
		add_filter( 'body_class', array( $this, 'custom_class' ) );

		//** License AJAX 
		add_action( 'wp_ajax_activate_license', array( $this, 'activate_license_callback' ) );
		add_action( 'wp_ajax_deactivate_license', array( $this, 'deactivate_license_callback' ) );

		// PZPLM Complete Order Hooks
		add_filter( 'PZPLM_after_complete_order_domain_number', array( $this, 'PZPLM_domain_number_callback' ), 10, 2 );
		add_filter( 'PZPLM_after_complete_order_expiry_date', array( $this, 'PZPLM_expiry_date_callback' ), 10, 2 );
	}

	function dashboard_menu_callback(){
		add_submenu_page(
	    	'plmmanager', 
	    	__( "Woocommerce Integration", PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
	    	__( "Woocommerce Integration", PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
	    	'manage_options',
	    	'PZPLM-woocommerce-integration', 
	    	array( $this, 'general_settings_menu' )
	    );
	    add_submenu_page(
	    	'plmmanager', 
	    	__( "Activate License", PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
	    	__( "Activate License", PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
	    	'manage_options',
	    	'pzplm-license-activate', 
	    	array( $this, 'license_page' )
	    );
	}
	function register_setting() {
		register_setting( 'PZPLM_woointeg_group', 'cron_recurrence' );
		register_setting( 'PZPLM_woointeg_group', 'subscription_redirection' ); 
		register_setting( 'PZPLM_woointeg_group', 'product_renewal' ); 
		register_setting( 'PZPLM_woointeg_group', 'day_before_notification' );
	} 
	function general_settings_menu(){
		global $wpdb;
		$license_args = array(
			'post_type' => 'product',
			'tax_query' => array( 
				array(
			        'taxonomy' => 'product_type',
			        'field' => 'slug',
			        'terms' => 'license_renewal',
			     )
			)	
		);
		$cron_recurrence 			= get_option('cron_recurrence');
		$subscription_redirection 	= get_option('subscription_redirection');
		$product_renewal 			= get_option('product_renewal');
		$day_before_notification 	= get_option('day_before_notification');
		require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH .'admin/templates/settings.tpl.php');
	}
	function license_page(){
		$wplh_plugins 	= array();
		$active_plugins = get_option('active_plugins');	
		$all_plugin 	= get_plugins();
		$counter 		= 0;
		?>
		<div class="postbox">
			<div class="inside">
				<h1><?php _e( 'PZ License Helper', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></h1>
				<p class="description"><?php _e('Please enter the license key for this product to activate it. You were given a license key when you purchased this item.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?><p>
				<div id="wplh-notification"></div>
				<table style="width:100%;" id="PZPLM-woointeg-list-table" class="widefat fixed striped dashboard_wpcargo_license_helper_page">
			        <thead>
			            <tr>
			                <th scope="col" id="wplh_plugin_name" class="manage-column column-wplh_plugin_name column-primary"><?php _e('Plugins', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			                <th scope="col" id="wplh_plugin_version" class="manage-column column-wplh_plugin_version"><?php _e('Version', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			                <th scope="col" id="wplh_plugin_status" class="manage-column column-wplh_plugin_status"><?php _e('License Key', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			                <th scope="col" id="wplh_plugin_button" class="manage-column column-wplh_plugin_button"><p id="process-output"><?php _e('Action', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></p></th>
			            </tr>
			        </thead>
			        <tbody id="the-list">
						<?php
						foreach( $all_plugin as $plugin => $plugin_details ) {	
							if( in_array( $plugin, $active_plugins  ) &&  $plugin != 'pz-product-license-manager/pz-product-license-manager.php' ){
								$plugin_author = trim( strtolower( sanitize_text_field( $plugin_details['Author'] ) ) );
								if(  $plugin_author == trim( strtolower( 'Project Zealous' ) ) ){
									$plugin_activate_license = 'pzplm_activate_license['.$plugin.']';
									$plugin_deactivate_license = 'pzplm_deactivate_license['.$plugin.']';
									?>
									<tr id="wplh-<?php echo $counter; ?>" data-basename="<?php echo $plugin; ?>">
										<td class="wplh_plugin_name column-wplh_plugin_name has-row-actions column-primary" data-colname="Product">
											<?php echo trim( $plugin_details['Name'] ); ?>
										</td>
										<td class="wplh_plugin_version column-wplh_plugin_version" data-colname="Version">
											<?php echo $plugin_details['Version']; ?>
										</td>
										<td class="wplh_plugin_license column-wplh_plugin_status" data-colname="License Key">
											<?php if( !get_option( $plugin ) ){ ?>
											<input type="text" size="37" aria-required="true" placeholder="<?php echo $plugin_details['Name']; ?> license key here">
											<?php }else{ ?>
											<?php echo get_option( $plugin ); ?>
											<?php } ?>
										</td>
										<td class="wplh_plugin_status column-wplh_plugin_button" data-colname="License button submit">
											<?php if( !get_option( $plugin ) ){ ?>
											<input type="submit" class="activate button button-primary" value = "<?php _e( 'Activate', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?>"/>
											<?php }else{ ?>
											<input type="submit" class="deactivate button button-secondary" value = "<?php _e( 'Deactivate', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?>" />
											<?php } ?>
										</td>
									</tr>
									<?php
									$counter++;
								}
							}
						}
						?>
			        </tbody>
			        <tfoot>
			        <tr>
			            <th scope="col" class="manage-column column-wplh_plugin_name column-primary"><?php _e('Product', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			            <th scope="col" class="manage-column column-wplh_plugin_version"><?php _e('Version', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			            <th scope="col" class="manage-column column-wplh_plugin_status"><?php _e('License Key', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></th>
			            <th scope="col" class="manage-column column-wplh_plugin_button"><p id="output"><?php _e('Action', PZPLM_WOOCOMMERCE_INTEGRATION_PATH ); ?></p></th>
			        </tr>
			        </tfoot>
			    </table>
			</div>
		</div>
		<?php
	}

	function PZPLM_retrieve_license_callback( $str, $key, $product ){
		global $wpdb;
        $result = $wpdb->prepare("SELECT * FROM `".$wpdb->prefix."plm_manager_keys` WHERE `license_key` = %s AND `product_name` LIKE %s", $key, $product );
        return $result;
	}
	function PZPLM_invalid_message_callback( $str, $key, $product  ){
		return 'Invalid license key '.$key.' for product '.$product;
	}
	function initiate_activation_hook_callback() {
  		$args 	 		 = array( false );
  		$cron_recurrence = get_option('cron_recurrence');
  		if( empty( $cron_recurrence ) ){
  			$cron_recurrence = 'daily';
  		}
		if ( ! wp_next_scheduled( 'PZPLM_woo_integ_cron_event' ) ) {
		    wp_schedule_event( time(), $cron_recurrence, 'PZPLM_woo_integ_cron_event', $args );
		}
		if ( !in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
			$send_error_message = __( 'This plugin requires <strong>Woocommerce</strong> plugin to be active!', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN );
			die($send_error_message);
		}
		if ( !in_array( 'pz-product-license-manager/pz-product-license-manager.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
			$send_error_message = __( 'This plugin requires <a href="#" target="_blank">Product License Manager</a> plugin to be active!', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN );
			die($send_error_message);
		}
	}
	function initiate_deactivation_hook_callback(){
		wp_clear_scheduled_hook('PZPLM_woo_integ_cron_event');
	}
	function remove_admin_registered_domain_callback(){
		global $wpdb;
		$result 		= NULL;
		$regDomainID 	= $_POST['regDomainID'];
		$result  	= $wpdb->delete( WOOINTEG_TBL_REGISTER_DOMAIN, array( 'id' => $regDomainID ) );
		echo $result;
		die();
	}
	function PZPLM_woocoomerce_integration_cron_event_callback(){
		global $wpdb, $PZPLM_log_debugger;

		$header_label 	= "From: ".get_bloginfo( 'name' )." < ".get_option( 'admin_email' )." >";
		$headers 	= array( 'cc : '.get_option( 'admin_email' ) );
		$headers[] 	= "Content-Type: text/html; charset=UTF-8";
		$headers[] 	= $header_label;
		$site_info 	= get_bloginfo( 'name' );

		$pre_notification_day = ( get_option('day_before_notification') ) ? get_option('day_before_notification') : 5 ;
		//** Update license into "Expired"
		$results = $wpdb->get_results( 'UPDATE `'.WOOINTEG_TBL_LICENSE_KEYS.'` SET `license_status` = "expired" WHERE `date_expiry` <= DATE(now()) AND `date_expiry` != 0 AND `license_status` != "expired"', OBJECT );
		//** get all expired licenses
		$license_key = $wpdb->get_results( 'SELECT `license_key`, `first_name`, `last_name`, `email`, `product_name`  FROM `'.WOOINTEG_TBL_LICENSE_KEYS.'` WHERE `license_status` LIKE "expired" AND ( `date_expiry` between DATE_SUB(NOW(), INTERVAL 5 DAY) AND NOW() ) AND `date_expiry` != 0', OBJECT );
		if( !empty( $license_key ) ){
			foreach( $license_key as $data ){
				$key_info = $wpdb->get_results( 'SELECT `license_key`, `registered_domain`, `item_reference` FROM `'.WOOINTEG_TBL_REGISTER_DOMAIN.'` WHERE `license_key` LIKE "'.$data->license_key.'"', OBJECT );
				if( $key_info ){
					foreach ($key_info as $value ) {
						$sql_prep = $wpdb->prepare("DELETE FROM `".WOOINTEG_TBL_REGISTER_DOMAIN."` WHERE license_key=%s AND registered_domain=%s", $value->license_key, $value->registered_domain);
			            $delete = $wpdb->query($sql_prep);
			            if ($delete === false) {
			               $PZPLM_log_debugger->log_debug("Error - failed to delete the registered domain from the database.");
			            } else if ($delete == 0) {
			                $PZPLM_log_debugger->log_debug( 'The license key on this domain is already deleted.' );
			            } else {
			               $PZPLM_log_debugger->log_debug( 'The license key has been deleted for this license' );
			            }
					}
					//** Send Email notification
					$license_key = $data->license_key;
					$firstname 	= $data->first_name;
					$lastname 	= $data->last_name;
					$fullname 	= ucfirst( $firstname ).' '.ucfirst( $lastname );
					$email 		= $data->email;
					$product 	= $data->product_name;
					$subject 	= 'License Notification';
					$recipients = $email;
					$message = "";
					require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/templates/email-notification.tpl.php' );
					wp_mail( $recipients, $subject, $message, $headers );
				}
			}
		}	

		//** PRE Email notification 
		$pre_email_license = $wpdb->get_results( "SELECT `license_key`, `first_name`, `last_name`, `email`, `product_name`, `date_expiry` FROM `".WOOINTEG_TBL_LICENSE_KEYS."` WHERE `date_expiry` = DATE_FORMAT( DATE_ADD(NOW(), INTERVAL ".$pre_notification_day." DAY), '%Y-%m-%d' ) AND `license_key` NOT LIKE 'expired'", OBJECT );

		if( !empty( $pre_email_license ) ){
			foreach ($pre_email_license as $info ) {
				$license_key = $info->license_key;
				$firstname 	= $info->first_name;
				$lastname 	= $info->last_name;
				$fullname 	= ucfirst( $firstname ).' '.ucfirst( $lastname );
				$email 		= $info->email;
				$product 	= $info->product_name;
				$date_expiry 	= strftime( '%B %d, %Y', strtotime( $info->date_expiry ));
				$subject 	= 'License Notification';
				$recipients = $email;
				$message = "";
				require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'admin/templates/pre-email-notification.tpl.php' );
				wp_mail( $recipients, $subject, $message, $headers );
			}
		}
	}
	function verification_requests_callback(){
		global $wpdb;
		$verification_license = $_REQUEST['verification_requests'];
		$license_response = $wpdb->get_results( "SELECT `license_status` FROM `".WOOINTEG_TBL_LICENSE_KEYS."` WHERE `license_key` = '".$verification_license."' LIMIT 1", OBJECT );
		
		if( !empty( $license_response ) ){
			$response = array( 
				'result' => 'success', 
				'message'  => $license_response[0]->license_status
			);
		}else{
			$response = array( 
				'result' => 'error', 
				'message'  => 0
			);
		}
		echo json_encode( $response );
		exit(0);
	}

	/*
	*  Woocommerce Shortcode methods
	*/
	function license_subscription_callback(){
		ob_start();
		if( !is_user_logged_in() ){
			wp_login_form();
			return false;
		}
		if( !get_option( $this->license ) ){
			?><p><?php _e('No License activated. Please activate license key', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN); ?> <a href="<?php echo admin_url('admin.php?page=pzplm-license-activate'); ?>"><?php _e('here', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN); ?></a></p><?php
	    	return false;
	    }
		$current_user = wp_get_current_user();
		$user_license = $this->get_user_license( $current_user->user_email );
		$options = get_option('plm_options');
		?><div class="woocommerce"><?php		
			do_action( 'woocommerce_account_navigation' );
			?><div class="woocommerce-MyAccount-content" ><?php
			require_once( PZPLM_WOOCOMMERCE_INTEGRATION_PATH.'templates/license-subscription.tpl.php');
			?></div><?php
		?></div><?php
		$output = ob_get_clean();
		return $output;
	}
	function get_user_license( $userEmail ){
		global $wpdb;
		$results = $wpdb->get_results( "SELECT `id`, `license_key`, `max_allowed_domains`, `license_status`, `product_name`, `date_created`, `date_renewed`, `date_expiry` FROM ".WOOINTEG_TBL_LICENSE_KEYS." WHERE `email` LIKE '".$userEmail."'", OBJECT );
		return $results;
	}
	function get_license_registered_domain( $licenseID ){
		global $wpdb;
		$results = $wpdb->get_results( "SELECT `id`, `registered_domain` FROM ".WOOINTEG_TBL_REGISTER_DOMAIN." WHERE `license_key_id` = ".$licenseID, OBJECT );
		return $results;
	}
	function check_license_ownership( $domainID, $userEmail ){
		global $wpdb;
		$result = $wpdb->get_var( "SELECT tbl1.id FROM ".WOOINTEG_TBL_REGISTER_DOMAIN." as tbl1 JOIN ".WOOINTEG_TBL_LICENSE_KEYS." as tbl2 ON tbl1.license_key_id = tbl2.id WHERE tbl1.id = ".$domainID." AND tbl2.email LIKE '".$userEmail."'" );
		return $result;
	}
	function remove_registered_domain_callback(){
		global $wpdb;
		$result 		= NULL;
		$current_user 	= wp_get_current_user();
		$userEmail 		= $current_user->user_email;
		$domainID 		= $_POST['domainID'];
		$is_ownership 	= $this->check_license_ownership( $domainID, $userEmail );
		if( $is_ownership ){
			$result  	= $wpdb->delete( WOOINTEG_TBL_REGISTER_DOMAIN, array( 'id' => $is_ownership ) );
		}
		echo $result;
		die();
	}
	function custom_class( $classes ) {

        $subscription_pageID = get_option('subscription_redirection');
        if( is_page( $subscription_pageID ) ){
        	$classes[] = 'woocommerce-account woocommerce-page';
		}
	    return $classes;
	}
	//** Main Server request **********************************************************************************************************************/
	function activate_license_callback(){
		$pluginName  = trim( $_POST['pluginName'] );
		$baseName 	 = $_POST['baseName'];
		$license_key = $_POST['license'];
		$domain   	 = $_SERVER['SERVER_NAME'];
		$api_params = array(
            'aysxgqt_action' 		=> 'PZPLM_activate',
            'secret_key' 		=> $this->server_key,
            'license_key' 		=> $license_key,
			'product' 			=> trim( strip_tags( str_replace(" ","*", $pluginName ) ) ),
            'registered_domain' => $domain,
            'item_reference' 	=> urlencode( get_home_url() )
        );     
        $response   = wp_remote_get( add_query_arg( $api_params, 'https://www.proj-z.com/' ), array(
            'timeout' => 20,
            'sslverify' => false
        ));

        if ( is_wp_error( $response ) ){
        	$license_data = array(
        		'result' => 'error',
        		'message' => _e( "Unexpected Error! The query returned with an error.", PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN )
        	);
		}else{
			$license_data = json_decode( wp_remote_retrieve_body( $response ) );
			if ($license_data->result == 'success'){
            	update_option($baseName, $license_key);
			}else{
	            update_option($baseName, '');
			}
		} 
	
		echo json_encode( $license_data );
		die();
	}
	function deactivate_license_callback(){
		$license_key = trim( $_POST['license']);
		$baseName 	 = trim( $_POST['baseName']);
		$domain   	 = $_SERVER['SERVER_NAME'];
		$api_params = array(
            'aysxgqt_action' 		=> 'PZPLM_deactivate',
            'secret_key' 		=> $this->server_key,
            'license_key' 		=> $license_key,
            'registered_domain' => $domain, 
            'item_reference' 	=> urlencode( get_home_url() )
        );      
        $response   = wp_remote_get( add_query_arg( $api_params, 'https://www.proj-z.com/' ), array(
            'timeout' => 20,
            'sslverify' => false
        ));
         
        if ( is_wp_error( $response ) ){
        	$license_data = array(
        		'result' => 'error',
        		'message' => _e( "Unexpected Error! The query returned with an error.", WORDPRESS_LICENSE_HELPER_DOMAIN )
        	);
		}else{
			$license_data = json_decode( wp_remote_retrieve_body( $response ) );
			delete_option($baseName);
		} 	     
		echo json_encode( $license_data );
		die();
	}
	/**
	*   Auto deactivate license when expired
	*/
	function initiate_activation_server_hook_callback() {
  		$args = array( false );
		if ( ! wp_next_scheduled( 'PZPLM_pro_server_cron_event' ) ) {
		    wp_schedule_event( time(), 'hourly', 'PZPLM_pro_server_cron_event', $args );
		}
	}
	function initiate_deactivation_server_hook_callback(){
		wp_clear_scheduled_hook('PZPLM_pro_server_cron_event');
	}
	function PZPLM_license_helper_cron_server_event_callback(){

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$all_plugin 	= get_plugins();

		if( !empty( $all_plugin ) ){
			foreach( $all_plugin as $key => $value ){
				$plugin_author = trim( strtolower( sanitize_text_field( $value['Author'] ) ) );
				if(  $plugin_author != trim( strtolower( 'Product License Manager' ) ) ){
					continue;
				}
				$registered_license = get_option( $key );

				if( !empty( $registered_license ) ){
					$api_params = array( 
						'verification_requests' => $this->server_key,
						'verification_license' => $registered_license,
					 );     
			        $response   = wp_remote_get( add_query_arg( $api_params, 'https://www.proj-z.com/' ), array(
			            'timeout' => 20,
			            'sslverify' => false
			        ));
			        if ( is_wp_error( $response ) ){
			        	$license_data = array(
			        		'result' => 'error',
			        		'message' => 0
			        	);
			        	$license_data = json_decode(json_encode($license_data), FALSE );
					}else{
						$license_data = json_decode( wp_remote_retrieve_body( $response ) );
					}
					if( $license_data->message !== 'active' ){
						delete_option( $key );
					}
				}
			}
		}
	}
	// PZPLM Order Hooks
	// Number of Domains for License
	function PZPLM_domain_number_callback( $defualt, $productID ){
		$_product 	= wc_get_product( $productID  ) ;
		$num_domain = $defualt;
		//** Get the number of domain purchased
        if( $_product->is_type( 'simple' ) ) { //** For simple product type
            $num_domain  = get_post_meta( $productID, '_num_domain_simple', true );
        } elseif ( $_product->is_type( 'variable' ) ) { //** For Variable product
            $num_domain  = get_post_meta( $item['variation_id'], '_num_domain_variable',  TRUE );
        }
        return $num_domain;
	}
	// License Expiration Date
	function PZPLM_expiry_date_callback( $defualt, $productID ){
		$_product 		= wc_get_product( $productID  );
		$expiry_date 	= $defualt;
		//** Get the number of domain purchased
        if( $_product->is_type( 'simple' ) ) { //** For simple product type
            $_expiry_type_simple  = get_post_meta( $productID,'_expiry_type_simple', TRUE );
		    $_expiry_num_simple   = ( get_post_meta( $productID,'_expiry_num_simple', TRUE ) )  ? get_post_meta($productID,'_expiry_num_simple', TRUE ) : 0 ;
		    if( $_expiry_num_simple ){
		    	$expiry_date = '+'.$_expiry_num_simple.' '.$_expiry_type_simple;
				$expiry_date = date('Y-m-d', strtotime( $expiry_date ) );
		    }
        } elseif ( $_product->is_type( 'variable' ) ) { //** For Variable product
            $_expiry_type_variable  = get_post_meta( $item['variation_id'],'_expiry_type_variable', TRUE );
			$_expiry_num_variable   = ( get_post_meta( $item['variation_id'],'_expiry_num_variable', TRUE ) )  ? get_post_meta($item['variation_id'],'_expiry_num_variable', TRUE ) : 0 ;
			if( $_expiry_num_variable ){
				$expiry_date = '+'.$_expiry_num_variable.' '.$_expiry_type_variable;
				$expiry_date = date('Y-m-d', strtotime( $expiry_date ) );
			}
        }
        return $expiry_date;
	}
}
new PZPLM_Woocommerce_Integration;