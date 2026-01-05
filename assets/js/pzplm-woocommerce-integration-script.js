jQuery(document).ready(function($){
	$('.deactivate').on('click', function(e){
		e.preventDefault();
		var parentID = $(this).parent().parent().attr('id');
		var domainID = $(this).attr('data-id');
		var userConfirmation = confirm('Are you sure you want to remove this domain?');
		if(userConfirmation){
			$.ajax({
				type:"POST",
				data:{
					action		: 'remove_domain',	
					domainID	: domainID,
				},
				url : PZPLMAjaxHandler.ajaxurl,
				beforeSend:function(){
					//** Proccessing
					$('body').append('<div class="PZPLM-loading">Loading...</div>');
				},
				success:function(data){
					if(data){
						$( '#'+parentID ).remove( );
					}else{
						alert('Something went wrong, Pease reload and try again');
						$( '#'+parentID ).css( {"color":"#900"} );
					}
					$('body .PZPLM-loading').remove();
				}
			});
		}
	});
	$('.woocommerce .woocommerce-MyAccount-navigation ul li:eq(4)').after(PZPLMAjaxHandler.wooNavigation);
});