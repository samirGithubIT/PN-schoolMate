<?php
 
	$current_route = Route::getCurrentRoute()->getName();

	$smstemplate_active = '';
	if(strpos($current_route, 'smstemplate') !== false) {
		$smstemplate_active = 'active';
	}

	$phonebook_active = '';
	if(strpos($current_route, 'phonebook') !== false) {
		$phonebook_active = 'active';
	}	

	$sendsms_active = '';
	if(strpos($current_route, 'sendsms') !== false) {
		$sendsms_active = 'active';
	}		

	$balance_active = '';
	if(strpos($current_route, 'balance') !== false) {
		$balance_active = 'active';
	}		

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('messaging.smstemplate.index') }}" class="{{ $smstemplate_active }}"><i class='fa fa-newspaper-o'></i>SMS Template</a></li>	
		<li><a href="{{ URL::route('messaging.phonebook.index') }}" class="{{ $phonebook_active }}"><i class='fa fa-tty'></i>Phone Book</a></li>
		<li><a href="{{ URL::route('messaging.sendsms_guardian.index') }}" class="{{ $sendsms_active }}"><i class='fa fa-signal'></i>Send SMS</a></li>
		<li><a href="{{ URL::route('messaging.balance') }}" class="{{ $balance_active }}"><i class='fa fa-balance-scale'></i>Balance Status</a></li>		
		<li><a href="" class=""><i class='fa fa-tasks'></i>Report</a></li>	
	</ul>
</div> <!-- end side-nav -->