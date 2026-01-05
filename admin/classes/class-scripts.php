<?php
class PZPLM_Woocommerce_Integration_Script{
	function __construct(){
		add_action( 'wp_enqueue_scripts', array( $this, 'frontend_script' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_script' ) );
	}
	function frontend_script(){
		$subscription_redirection = '#';

		if ( !empty( get_option('subscription_redirection') ) ){
            $subscription_redirection = get_the_permalink( get_option('subscription_redirection') );
        }

		//** Styles
		wp_enqueue_style( 'pzplm-woocommerce-integration-style', PZPLM_WOOCOMMERCE_INTEGRATION_URL . '/assets/css/pzplm-woocommerce-integration-style.css', array(), PZPLM_WOOCOMMERCE_INTEGRATION_VERSION );
		//** Scripts
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'pzplm-woocommerce-integration-script', PZPLM_WOOCOMMERCE_INTEGRATION_URL . '/assets/js/pzplm-woocommerce-integration-script.js', array('jquery'), PZPLM_WOOCOMMERCE_INTEGRATION_VERSION, true );
		// Localize the script with new data
		$translation_array = array(
		    'ajaxurl' 			=> admin_url( 'admin-ajax.php' ),
		    'wooNavigation' 	=> '<li class="woocommerce-MyAccount-navigation-link woocommerce-MyAccount-navigation-link--subscription"><a href="'.$subscription_redirection.'">'. __('My Subscription', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ) .'</a></li>',
		);
		wp_localize_script( 'pzplm-woocommerce-integration-script', 'PZPLMAjaxHandler', $translation_array );
	}
	function admin_script(){
		$screen = get_current_screen();

		//** Styles
		if( $screen->id == 'admin_page_pzplm-license-activate' ){
			wp_enqueue_style( 'pzplm-woointeg-license-style', PZPLM_WOOCOMMERCE_INTEGRATION_URL . '/admin/assets/css/admin.css' );
		}
		//
		//** Scripts
		wp_enqueue_script( 'jquery' );
		
		if( $screen->post_type == "product" || $screen->id == 'admin_page_pzplm-license-activate' ){		
			//** Scripts		
			wp_enqueue_script( 'jquery-repeater-script', PZPLM_WOOCOMMERCE_INTEGRATION_URL . '/admin/assets/js/jquery.repeater.min.js', array('jquery'), PZPLM_WOOCOMMERCE_INTEGRATION_VERSION, true );
			wp_enqueue_script( 'pzplm-woocommerce-integration-script', PZPLM_WOOCOMMERCE_INTEGRATION_URL . '/admin/assets/js/admin-script.js', array('jquery'), PZPLM_WOOCOMMERCE_INTEGRATION_VERSION, true );
			$translation_array = array(
			    'deleteMessage' 	=> __('Are you sure you want to delete this?', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
			    'deactivateLabel' 	=> __('Deactivate', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
				'activateLabel' 	=> __('Activate', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
				'deactivateMessage' => __('Are you sure you want to deactivate license?', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ),
				'ajaxurl' 			=> admin_url( 'admin-ajax.php' ),
			);
			wp_localize_script( 'pzplm-woocommerce-integration-script', 'PZPLMAjaxHandler', $translation_array );
		}		
	}
}
new PZPLM_Woocommerce_Integration_Script;