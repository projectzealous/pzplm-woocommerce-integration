<?php
if(!defined('ABSPATH')){
    exit; //Exit if accessed directly
}
/************************************/
/*** Woocommerce integration ***/
/************************************/
/*
*  Woocommerce Query
*/
function PZPLM_custom_pre_get_posts_query( $q ) {
    $tax_query = (array) $q->get( 'tax_query' );
    $tax_query[] = array(
           'taxonomy' => 'product_type',
            'field' => 'slug',
            'terms' => array( 'license_renewal'), 
            'operator' => 'NOT IN'
    );
    $q->set( 'tax_query', $tax_query );
}
add_action( 'woocommerce_product_query', 'PZPLM_custom_pre_get_posts_query' );
/* 
* Woocommerce Product Tabs
*/

add_filter( 'woocommerce_product_data_tabs', 'PZPLM_hide_product_data_tabs' );
function PZPLM_hide_product_data_tabs( $tabs ) {
    $tabs[ 'shipping' ][ 'class' ]       = 'hide_if_license_renewal';
    $tabs[ 'linked_product' ][ 'class' ]  = 'hide_if_license_renewal';
    $tabs[ 'attribute' ][ 'class' ]       = 'hide_if_license_renewal';
    $tabs[ 'advanced' ][ 'class' ]        = 'hide_if_license_renewal';
    $tabs[ 'inventory' ][ 'class' ]        = 'show_if_simple show_if_variable show_if_grouped show_if_external show_if_license_renewal';
    return $tabs;
}
add_action( 'woocommerce_product_options_general_product_data', 'PZPLM_custom_general_fields' );
function PZPLM_custom_general_fields(){
    global $woocommerce, $post;
    $_num_domain_simple   = ( get_post_meta( $post->ID, '_num_domain_simple', true ) ) ? get_post_meta( $post->ID, '_num_domain_simple', true ) : 1 ;
    $_expiry_type_simple  = get_post_meta( $post->ID,'_expiry_type_simple', TRUE );
    $_expiry_num_simple   = ( get_post_meta( $post->ID,'_expiry_num_simple', TRUE ) )  ? get_post_meta( $post->ID,'_expiry_num_simple', TRUE ) : 0 ;
    ?>
    <div class="options_group show_if_downloadable" style="display: block;">
        <div class="form-field num_domain">
            <p class="form-field _num_domain_simple_field">
                <label for="_num_domain_simple"><?php _e( 'Number of Domain', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label>
                <input type="number" class="short" style="" name="_num_domain_simple" id="_num_domain_simple" value="<?php echo $_num_domain_simple; ?>" step="1" min="0">
            </p>
        </div>
        <div class="form-field expiry_num">
            <p class="form-field _expiry_num_simple_field">
                <label for="_expiry_num_simple"><?php _e( 'Expiration', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label>
                <input type="number" name="_expiry_num_simple" id="_expiry_num_simple" value="<?php echo $_expiry_num_simple; ?>" min="0">
                <select id="_expiry_type_simple" name="_expiry_type_simple">
                    <option value="day" <?php selected( $_expiry_type_simple, 'day' ); ?>><?php _e('Day(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="week" <?php selected( $_expiry_type_simple, 'week' ); ?>><?php _e('Week(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="month" <?php selected( $_expiry_type_simple, 'month' ); ?>><?php _e('Month(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="year" <?php selected( $_expiry_type_simple, 'year' ); ?>><?php _e('Year(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                </select>
            </p>
            <p class="description"><?php _e('Note: 0 for no expiration', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
        </div>
    </div>
    <div class="options_group license_renewal_group show_if_license_renewal" style="display: block;">
        <p class="description"><?php _e('Note: Add dummy price of 1, this will be override with the Product Price table below.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
        <?php $_license_renew = maybe_unserialize( get_post_meta( $post->ID, '_license_renew', true ) ); ?>
        <table id="license-renewal-table"> 
            <thead>
                <tr>
                    <th><?php _e( 'Product Name', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
                    <th><?php _e( 'Renewal Price ('.get_woocommerce_currency_symbol().')', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
                    <th><?php _e( 'Delete', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
                </tr>
            </thead>
            <tbody data-repeater-list="_license_renew">
                <?php if( !empty( $_license_renew  ) ): ?>
                    <?php foreach ( $_license_renew as $product_renew ): ?>
                        <tr data-repeater-item>
                            <td><input type="text" name="product" value="<?php echo $product_renew['product'] ?>" /></td>
                            <td><input type="text" name="price" class="wc_input_price" value="<?php echo $product_renew['price'] ?>" /></td>
                            <td><button type="button" class="button button-secondary" data-repeater-delete ><span class="dashicons dashicons-trash"></span></button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr data-repeater-item>
                        <td><input type="text" name="product" /></td>
                        <td><input type="text" name="price" /></td>
                        <td><button type="button" class="button button-secondary" data-repeater-delete ><span class="dashicons dashicons-trash"></span></button></td>
                    </tr>
                <?php endif; ?>       
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">
                        <button type="button" class="button primary" data-repeater-create ><?php _e( 'Add Renewable Product', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></button>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php
}
add_action( 'woocommerce_product_after_variable_attributes', 'PZPLM_domain_variation_settings_fields', 10, 3 );
function PZPLM_domain_variation_settings_fields( $loop, $variation_data, $variation ){
    $num_domain_variable    = ( get_post_meta( $variation->ID, '_num_domain_variable', true ) ) ? get_post_meta( $variation->ID, '_num_domain_variable', true ) : 1 ;
    $_expiry_type_variable  = get_post_meta( $variation->ID,'_expiry_type_variable', TRUE );
    $_expiry_num_variable   = ( get_post_meta( $variation->ID,'_expiry_num_variable', TRUE ) )  ? get_post_meta( $variation->ID,'_expiry_num_variable', TRUE ) : 0 ;
    ?>
    <div class="options_group show_if_variation_downloadable" style="display: block;">
        <div class="form-field num_domain_variable">
            <p class="form-field _num_domain_variable_field">
                <label for="_num_domain_variable"><?php _e( 'Number of Domain', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label>
                <input type="number" class="short" style="" name="_num_domain_variable[<?php echo $variation->ID; ?>]" id="_num_domain_variable" value="<?php echo $num_domain_variable; ?>" step="1" min="0">
            </p>
        </div>
        <div class="form-field expiry_num_variable">
            <p class="form-field _expiry_num_variable_field">
                <label for="_expiry_num_variable"><?php _e( 'Expiration', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label>
                <input type="number" name="_expiry_num_variable" id="_expiry_num_variable" value="<?php echo $_expiry_num_variable; ?>" min="0">
                <select id="_expiry_type_variable" name="_expiry_type_variable">
                    <option value="day" <?php selected( $_expiry_type_variable, 'day' ); ?>><?php _e('Day(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="week" <?php selected( $_expiry_type_variable, 'week' ); ?>><?php _e('Week(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="month" <?php selected( $_expiry_type_variable, 'month' ); ?>><?php _e('Month(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                    <option value="year" <?php selected( $_expiry_type_variable, 'year' ); ?>><?php _e('Year(s)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
                </select>
            </p>
            <p class="description"><?php _e('Note: 0 for no expiration', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
        </div>
    </div>
    <?php
}
//** Save product custom data
add_action( 'woocommerce_process_product_meta', 'PZPLM_license_woo_save_product_data' );
function PZPLM_license_woo_save_product_data( $post_id ){

    if( isset( $_POST['_num_domain_simple'] ) ){
        $_num_domain_simple = $_POST['_num_domain_simple'];
        update_post_meta( $post_id, '_num_domain_simple', esc_attr( $_num_domain_simple ) );
    }
    if( isset( $_POST['_expiry_num_simple'] ) ){
        $_expiry_num_simple = $_POST['_expiry_num_simple'];
        update_post_meta( $post_id, '_expiry_num_simple', esc_attr( $_expiry_num_simple ) );
    }
    if( isset( $_POST['_expiry_type_simple'] ) ){
        $_expiry_type_simple = $_POST['_expiry_type_simple'];
        update_post_meta( $post_id, '_expiry_type_simple', esc_attr( $_expiry_type_simple ) );
    }
    if( isset( $_POST['_license_renew'] ) ){
        $excluded_file = $_POST['_license_renew'];
        update_post_meta( $post_id, '_license_renew', serialize( $excluded_file ) );
    }else{
        update_post_meta( $post_id, '_license_renew', serialize( array() ) );
    }
}
// Save Variation Settings
add_action( 'woocommerce_save_product_variation', 'save_variation_settings_fields', 10, 2 );
function save_variation_settings_fields( $post_id ) {
    $_num_domain_variable = $_POST['_num_domain_variable'][ $post_id ];
    if( ! empty( $_num_domain_variable ) ) {
        update_post_meta( $post_id, '_num_domain_variable', esc_attr( $_num_domain_variable ) );
    }
    if( isset( $_POST['_expiry_num_variable'] ) ){
        $_expiry_num_variable = $_POST['_expiry_num_variable'];
        update_post_meta( $post_id, '_expiry_num_variable', esc_attr( $_expiry_num_variable ) );
    }
    if( isset( $_POST['_expiry_type_variable'] ) ){
        $_expiry_type_variable = $_POST['_expiry_type_variable'];
        update_post_meta( $post_id, '_expiry_type_variable', esc_attr( $_expiry_type_variable ) );
    }
}
/*  
*   Registered plugin textdomain for localization
*/
add_action( 'plugins_loaded', 'PZPLM_license_manager_load_textdomain' );
function PZPLM_license_manager_load_textdomain() {
    load_plugin_textdomain( 'wp-license-manager', false, '/wp-license-manager/languages' );
}
/**
 * Register the "License Renewal" product type after init
 */
/*function PZPLM_register_license_renewal_product_type() {
    class WC_Product_License_Renewal extends WC_Product {
        public function __construct( $product ) {
            $this->product_type = 'license_renewal';
            parent::__construct( $product );
        }
    }
}*/
add_action( 'plugins_loaded', 'PZPLM_register_license_renewal_product_type' );
function PZPLM_add_license_renewal_product( $types ){
    $types[ 'license_renewal' ] = __( 'License Renewal' );
    return $types;
}
add_filter( 'product_type_selector', 'PZPLM_add_license_renewal_product' );
function PZPLM_product_data_custom_js() {
    if ( 'product' != get_post_type() ) :
        return;
    endif;
    ?><script type='text/javascript'>
        jQuery( document ).ready( function($) {
            $( '.options_group.pricing' ).addClass( 'show_if_license_renewal' ).show();
            $( '#inventory_product_data .options_group:nth-child(2)' ).addClass( 'show_if_license_renewal' ).show();
            $( '#inventory_product_data ._sold_individually_field' ).addClass( 'show_if_license_renewal' ).show();
        });
    </script><?php
}
add_action( 'admin_footer', 'PZPLM_product_data_custom_js' );
function PZPLM_api_listener_retrieve_license_callback( $result, $key, $product ) {
    global $wpdb;
    $pzplm_manager_keys = $wpdb->prefix . "pzplm_manager_keys";
    $result = $wpdb->prepare("SELECT * FROM `".$pzplm_manager_keys."` WHERE license_key = %s AND product_name = %s ", $key, $product );
    return $result;
}

add_filter( 'PZPLM_api_listener_retrieve_license', 'PZPLM_api_listener_retrieve_license_callback', 10, 3 ); 