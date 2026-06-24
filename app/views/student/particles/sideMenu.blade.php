<?php

	$current_route = Route::getCurrentRoute()->getName();

	$admission_active = '';
	if(strpos($current_route, 'admission') !== false) {
		$admission_active = 'active';
	}

	$fourthsubject_active = '';
	if(strpos($current_route, 'fourthsubject') !== false) {
		$fourthsubject_active = 'active';
	}	

	$classreset_active = '';
	if(strpos($current_route, 'classreset') !== false) {
		$classreset_active = 'active';
	}	

	$update_active = '';
	if(strpos($current_route, 'update') !== false) {
		$update_active = 'active';
	}		

	$idcard_active = '';
	if(strpos($current_route, 'idcard') !== false) {
		$idcard_active = 'active';
	}	

	$admitcard_active = '';
	if(strpos($current_route, 'admitcard') !== false) {
		$admitcard_active = 'active';
	}

	$seatplan_active = '';
	if(strpos($current_route, 'seatplan') !== false) {
		$seatplan_active = 'active';
	}
	
	$testimonial_active = '';
	if(strpos($current_route, 'testimonial') !== false) {
		$testimonial_active = 'active';
	}

	$report_active = '';
	if(strpos($current_route, 'report') !== false) {
		$report_active = 'active';
	}

	$promotion_active = '';
	if(strpos($current_route, 'promotion') !== false) {
		$promotion_active = 'active';
	}		

?>



<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('student.admission.index') }}" class="{{ $admission_active }}"><i class='fa fa-hourglass-2'></i>Admission</a></li>
		<li><a href="{{ URL::route('student.updatebasic.index') }}" class="{{ $update_active }}"><i class='fa fa-edit'></i>Update</a></li>		
		<li><a href="{{ URL::route('student.fourthsubject.index') }}" class="{{ $fourthsubject_active }}"><i class='fa fa-foursquare'></i>Fourth Subject Assign</a></li>	
		<li><a href="{{ URL::route('student.promotion.index') }}" class="{{ $promotion_active }}"><i class='fa fa-arrow-up'></i>Promotion</a></li>	
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-paper-plane-o'></i>Migration</a></li>
		<li><a href="{{ URL::route('student.classreset.index') }}" class="{{ $classreset_active }}"><i class='fa fa-repeat'></i>Class Reset</a></li>
		<li><a href="{{ URL::route('student.idcard.index') }}" class="{{ $idcard_active }}"><i class='fa fa-credit-card'></i>ID Card</a></li>
		<li><a href="{{ URL::route('student.seatplan.index') }}" class="{{ $seatplan_active }}"><i class="fa fa-circle-o" aria-hidden="true"></i>Seat Plan</a></li>
		<li><a href="{{ URL::route('student.admitcard.index') }}" class="{{ $admitcard_active }}"><i class='fa fa-credit-card'></i>Admit Card</a></li>
		<li><a href="{{ URL::route('student.testimonial.index') }}" class="{{ $testimonial_active }}"><i class='fa fa-credit-card'></i>Testimonial</a></li>
		<li><a href="{{ URL::route('student.report.index') }}" class="{{ $report_active }}"><i class='fa fa-tasks'></i>Report</a></li>
	</ul>
</div> <!-- end side-nav -->