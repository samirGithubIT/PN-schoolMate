<?php

	$current_route = Route::getCurrentRoute()->getName();
	$admission_active = '';
	if(strpos($current_route, 'admission') !== false) {
		$admission_active = 'active';
	}

?>



<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('student.admission.index') }}" class="{{ $admission_active }}"><i class='fa fa-hourglass-2'></i>Admission</a></li>
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-edit'></i>Update</a></li>
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-arrow-up'></i>Promotion</a></li>		
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-ellipsis-v'></i>Migration</a></li>
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-tasks'></i>Report</a></li>
		<li><a href="{{ URL::route('student.admission.index') }}" class=""><i class='fa fa-credit-card'></i>ID Card</a></li>
	</ul>
</div> <!-- end side-nav -->