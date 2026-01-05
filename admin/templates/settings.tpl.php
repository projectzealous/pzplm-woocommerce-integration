<div class="wrap">
	<h1 class="wp-heading-inline">PZPLM Woocommerce Integration Settings</h1>
	<div id="poststuff">
		<div id="post-body">
			<form method="POST" action="options.php">
				<?php settings_fields( 'PZPLM_woointeg_group' ); ?>
				<?php do_settings_sections( 'PZPLM_woointeg_group' ); ?>
				<div class="postbox">
		            <h3 class="hndle"><label for="title"><?php _e( 'License CRON', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label></h3>
		            <div class="inside">
		                <table class="form-table">
		                    <tr valign="top">
		                        <th scope="row"><?php _e( 'Select CRON recurrence', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
		                        <td>
		                        	<select name="cron_recurrence">
		                        		<option value=""><?php _e( '--Select recurrence--', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
		                        		<option value="hourly" <?php selected( $cron_recurrence, 'hourly' ); ?>><?php _e( 'Hourly', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
		                        		<option value="twicedaily" <?php selected( $cron_recurrence, 'twicedaily' ); ?>><?php _e( 'Twice Daily', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
		                        		<option value="daily" <?php selected( $cron_recurrence, 'daily' ); ?>><?php _e( 'Daily', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option>
		                        	</select>
		                        	<p class="description"><?php _e( 'This setting will set the license status into pending when the license expiration date is reached. Default is Daily.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
		                        </td>
		                    </tr>
		                    <tr valign="top">
		                        <th scope="row"><?php _e( 'Number of days to send Email Notification', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
		                        <td>
		                        	<input type="number" name="day_before_notification" value="<?php echo $day_before_notification; ?>" size="6" min="1"/>
		                        	<p class="description"><?php _e( 'Number of day before sending email notification that the purchase License is about to Expired (Note: default is 5 days)', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
		                        </td>
		                    </tr>
		                </table>
		            </div>
		        </div> <!-- .postbox -->
		        <div class="postbox">
		            <h3 class="hndle"><label for="title"><?php _e( 'Woocommerce Integration Settings', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></label></h3>
		            <div class="inside">
		                <table class="form-table">
		                    <tr valign="top">
		                        <th scope="row"><?php _e( 'My Subscription Woocommerce Account Navigation Redirection', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
		                        <td>
		                            <select name="subscription_redirection" required=""> 
		                             <option value=""><?php echo esc_attr( __( 'Select page' ) ); ?></option> 
		                             <?php 
		                              $pages = get_pages();
		                              foreach ( $pages as $page ) {
		                                ?><option value="<?php echo $page->ID; ?>" <?php selected( $subscription_redirection, $page->ID ); ?>><?php echo $page->post_title; ?></option>'<?php
		                              }
		                             ?>
		                            </select> <span class="description"><?php _e('Add this shortcode [PZPLM-woo-subscription] for your Subscription page.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></span>
		                        </td>			              
		                    </tr>
		                    <tr>
		                    	<th><?php _e( 'Set product renewal', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
		                        <td>
		                        <?php
		                        	$license_query = new WP_Query( $license_args );
									if ( $license_query->have_posts() ) :
										?><select name="product_renewal" required=""><?php
										?><option><?php _e( 'Select Product', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></option><?
										while ( $license_query->have_posts() ) : $license_query->the_post();
											?><option value="<?php echo get_the_ID(); ?>" <?php selected( $product_renewal, get_the_ID() ); ?>><?php echo get_the_title(); ?></option><?
										endwhile;
										?></select><?php
									else:
										?><p class="warning"><?php _e( 'Need to create product with product type "License Renewal" to be able to user the License Renewal functionality', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p><?php
									endif;
									wp_reset_postdata();
		                        ?>
		                        <td>
		                    </tr>
		                </table>
		            </div>
		        </div> <!-- .postbox -->
		        <input class="button button-primary" type="submit" name="submit" value="<?php _e( 'Save Settings', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>" />
			</form>
		</div> <!-- #post-body -->
	</div> <!-- #poststuff -->
</div>