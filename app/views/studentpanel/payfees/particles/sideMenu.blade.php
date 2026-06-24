<?php

	$current_route = Route::getCurrentRoute()->getName();

	$payfees_active = '';
	if(strpos($current_route, 'studentfees') !== false) {
		$payfees_active = 'active';
	}

	$pstatus_active = '';
	if(strpos($current_route, 'student') !== false) {
		$pstatus_active = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('studentfees.paymentinfo') }}" class="{{ $payfees_active }}"><i class='fa fa-hourglass-2'></i>Payment Info</a></li>
		<li><a href="{{ URL::route('student.payment.status') }}" class="{{ $pstatus_active }}"><i class='fa fa-edit'></i>Payment Status</a></li>
	</ul>
</div> <!-- end side-nav -->