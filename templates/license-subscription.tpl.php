<!--[if !IE]><!-->
<style>

/* 
Max width before this PARTICULAR table gets nasty
This query will take effect for any screen smaller than 760px
and also iPads specifically.
*/
@media 
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

	/* Force table to not be like tables anymore */
	table.license-info-table, 
	table.license-info-table thead, 
	table.license-info-table tbody, 
	table.license-info-table th, 
	table.license-info-table td, 
	table.license-info-table tr { 
		display: block; 
		overflow: hidden;
	}
	
	/* Hide table headers (but not display: none;, for accessibility) */
	table.license-info-table thead tr { 
		position: absolute;
		top: -9999px;
		left: -9999px;
	}
	
	table.license-info-table tr { border: 1px solid #ccc; }
	
	table.license-info-table td.product_name,
	table.license-info-table td.license_key,
	table.license-info-table td.allowed_domains,
	table.license-info-table td.license_status,
	table.license-info-table td.date_expiry{ 
		/* Behave  like a "row" */
		border: none;
		border-bottom: 1px solid #eee; 
		position: relative;
		padding-left: 50% !important;
	}
	table.license-info-table tbody td.domain, 
	table.license-info-table tbody td.action {
	    width: 50%;
	    display: inline-block;
	    float: left;
	}
	table.license-info-table td:before { 
		/* Now like a table header */
		position: absolute;
		/* Top/left values mimic padding */
		top: 6px;
		left: 6px;
		width: 45%; 
		padding-right: 10px; 
		white-space: nowrap;
	}
	
	/*
	Label the data
	*/
	table.license-info-table td.product_name:before { content: "<?php _e('Product name', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>"; }
	table.license-info-table td.license_key:before { content: "<?php _e('License key', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>"; }
	table.license-info-table td.allowed_domains:before { content: "<?php _e('Max. allowed domains', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>"; }
	table.license-info-table td.license_status:before { content: "<?php _e('License status', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>"; }
	table.license-info-table td.date_expiry:before { content: "<?php _e('Expiry date', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?>"; }
}

/* Smartphones (portrait and landscape) ----------- */
@media only screen
and (min-device-width : 320px)
and (max-device-width : 480px) {
	body { 
		padding: 0; 
		margin: 0; 
		width: 320px; }
	}

/* iPads (portrait and landscape) ----------- */
@media only screen and (min-device-width: 768px) and (max-device-width: 1024px) {
	body { 
		width: 495px; 
	}
}

</style>
<!--<![endif]-->
<h2><?php _e('License keys', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></h2>
<div id="wptf-license-wrapper">
	<?php if( !empty( $user_license ) ): ?>
	<ul id="wptf-license-container">
		<?php foreach ( $user_license as $license ): ?>
		<?php $registered_domains = $this->get_license_registered_domain( $license->id ); ?>
		<li id="license-<?php echo $license->license_key; ?>" class="license-section">
			<div class="license-info">
				<table id="license-info-<?php echo $license->license_key; ?>" class="license-info-table">
					<thead>
						<tr>
							<th><?php _e('Product name', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
							<th><?php _e('License key', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
							<th><?php _e('Max. allowed domains', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
							<th><?php _e('License status', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
							<th><?php _e('Expiry date', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="product_name"><?php echo $license->product_name; ?></td>
							<td class="license_key"><?php echo $license->license_key; ?></td>
							<td class="allowed_domains"><?php echo $license->max_allowed_domains; ?></td>
							<td class="license_status"><?php echo $license->license_status; ?></td>
							<td class="date_expiry">
								<?php
									if( $license->license_status == 'expired' && !empty( get_option('product_renewal') ) ){
										$product_renewals = maybe_unserialize( get_post_meta( get_option('product_renewal'), '_license_renew', true ) );
										if( !empty( $product_renewals ) ){
											$_products_list = array_map( function( $array ){
												return trim( strtolower( $array['product'] ) );
											}, $product_renewals );
											$product_renewals = array_filter( $_products_list );
											if( !empty( $_products_list ) && in_array( trim( strtolower($license->product_name) ), $product_renewals ) ){
												?><a rel="nofollow" href="<?php echo wc_get_checkout_url(); ?>?add-to-cart=<?php echo get_option('product_renewal'); ?>&license=<?php echo $license->license_key; ?>&prd=<?php echo $license->product_name; ?>" class="button PZPLM-button"><?php _e('Renew', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></a><?php 
											}else{
												echo $license->date_expiry; 
											}
										}else{
											echo $license->date_expiry; 
										}
									}else{
										echo $license->date_expiry; 
									}
								 
								 ?>
							</td>
						</tr>											
						<?php if( !empty( $registered_domains ) ): ?>
							<?php foreach ( $registered_domains as $domain ):?>	
								<tr id="domain-<?php echo $domain->id; ?>">								
									<td colspan="4" class="domain"><?php echo $domain->registered_domain; ?></td>
									<td class="action"><button id="button-<?php echo $domain->id; ?>" class="button wptf-button deactivate" data-id="<?php echo $domain->id; ?>"><?php _e('Deactivate', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></button></td>	
								</tr>							
							<?php endforeach; ?>						
						<?php else: ?>
							<tr>
								<td colspan="5"><?php _e('No registered domain for this license.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></td>
							</tr>
						<?php endif; ?>						
					</tbody>
				</table>
			</div>
		</li>
		<?php endforeach; ?>
	</ul>
	<?php else: ?>
	<p class="wptf-notification message"><?php _e('No registered License found.', PZPLM_WOOCOMMERCE_INTEGRATION_TEXT_DOMAIN ); ?></p>
	<?php endif; ?>
</div>