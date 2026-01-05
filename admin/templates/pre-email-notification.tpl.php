<?php
$message .= '<div style="background-color: #eee;padding: 60px 0px;">';
	$message .= '<div style="width:800px; margin:0 auto; padding:20px">';
		$message .= '<div style="background-color: #31b2ed; padding:30px 20px; text-align: center;">';
			$message .= '<h1>'.get_bloginfo( 'name' ).'</h1>';
		$message .= '</div>';
		$message .= '<div style="background-color: #ffffff; padding:30px 20px;">';
			$message .= '<h2 style="text-align: center;">License Notification</h2>';
			$message .= '<p style="font-size: 1.2em;">Dear '.$fullname.'</p>';
			$message .= '<p style="font-size: 1.2em;">We are sorry to inform you that your license key '.$license_key.' under product '.$product.' will expire on '.$date_expiry.'.</p>';
			$message .= '<p style="margin-top:60px; font-size: 1.2em; text-align:left;">Sincerely yours,</p>';
			$message .= '<p style="font-size:1.2em; text-align:left;">'.get_bloginfo( 'name' ).'</p>';
		$message .= '</div>';
		$message .= '<div style="background-color: #31b2ed; padding:10px 20px; text-align: center; border-top:1px solid #000;">';
			$message .= '<p style="font-size: .8em;">Email: '.get_option( 'admin_email' ).' - Web: <a href="'.get_option( 'siteurl' ).'">'.get_bloginfo( 'name' ).'</a></p>';
			$message .= '<p style="font-size:.8em;margin:.8em 0px">This message is intended solely for the use of the individual or organisation to whom it is addressed. It may contain privileged or confidential information. If you have received this message in error, please notify the originator immediately. If you are not the intended recipient, you should not use, copy, alter or disclose the contents of this message. All information or opinions expressed in this message and/or any attachments are those of the author and are not necessarily those of WPlicense Manager or its affiliates. WPlicense Manager accepts no responsibility for loss or damage arising from its use, including damage from virus.</p>';
		$message .= '</div>';
	$message .= '</div>';
$message .= '</div>';

