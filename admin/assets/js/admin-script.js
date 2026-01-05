jQuery(document).ready(function($){
    $('#PZPLM-woointeg-list-table').on('click', '.activate', function(e){
		e.preventDefault();
		var parentID 	= $(this).parent().parent().attr('id');
		var baseName 	= $(this).parent().parent().attr('data-basename');
		var license  	= $('#'+parentID+' .wplh_plugin_license input').val();
		var pluginName 	= $('#'+parentID+' .wplh_plugin_name').text();
		console.log(pluginName);
		$.ajax({
			type:"POST",
			data:{
				action		: 'activate_license',
				pluginName 	: pluginName,
				baseName 	: baseName,
				license 	: license	
			},
			url : PZPLMAjaxHandler.ajaxurl,
			beforeSend:function(){
				//** Proccessing
				$('body').append('<div class="wplh-loading">Loading...</div>');
			},
			success:function(response){
				var response =  JSON.parse( response );

				if( response.result == 'success' ){
					$('#wplh-notification').append('<p class="wplh-message wplh-success" >'+ response.message +'</p>');
					$('#'+parentID+' .wplh_plugin_license input').remove();
					$('#'+parentID+' .wplh_plugin_license').html(license);
					$('#'+parentID+' .wplh_plugin_status input').val( PZPLMAjaxHandler.deactivateLabel );
					$('#'+parentID+' .wplh_plugin_status input').removeClass( "activate" ).addClass( "deactivate" );
				}else{
					$('#'+parentID+' .wplh_plugin_license input').val('');
					$('#wplh-notification').append('<p class="wplh-message wplh-error">'+ response.message +'</p>');
				}
				$('body .wplh-loading').remove();
			}
		});
		return;
	});
	$('#PZPLM-woointeg-list-table').on('click', '.deactivate', function(e){
		e.preventDefault();
		var parentID 	= $(this).parent().parent().attr('id');
		var license  	= $('#'+parentID+' .wplh_plugin_license').html();
		var baseName 	= $(this).parent().parent().attr('data-basename');	
		var pluginName 	= $('#'+parentID+' .wplh_plugin_name').html();
		var userConfirm = confirm( PZPLMAjaxHandler.deactivateMessage);
		if( userConfirm ){
			$.ajax({
				type:"POST",
				data:{
					action		: 'deactivate_license',
					license 	: license,
					baseName 	: baseName,	
				},
				url : PZPLMAjaxHandler.ajaxurl,
				beforeSend:function(){
					//** Proccessing
					$('body').append('<div class="wplh-loading">Loading...</div>');
				},
				success:function(response){
					var response =  JSON.parse( response );
					console.log(response);
					
					if( response.result == 'success' ){
						$('#wplh-notification').append('<p class="wplh-message wplh-success" >'+ response.message +'</p>');
						$('#'+parentID+' .wplh_plugin_license').html('<input type="text" size="37" aria-required="true" placeholder="'+$.trim(pluginName)+' license key here">');
						$('#'+parentID+' .wplh_plugin_status input').val(PZPLMAjaxHandler.activateLabel);
						$('#'+parentID+' .wplh_plugin_status input').removeClass( "deactivate" ).addClass( "activate" );
					}else{
						$('#wplh-notification').append('<p class="wplh-message wplh-error">'+ response.message +'</p>');
					}
					$('body .wplh-loading').remove();
					
				}
			});
		}	
		return;
	});
});