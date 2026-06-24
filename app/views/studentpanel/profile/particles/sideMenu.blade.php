<?php

	$current_route = Route::getCurrentRoute()->getName();

	$profile_active = '';
	if(strpos($current_route, 'student') !== false) {
		$profile_active = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('student.profile') }}" class="{{ $profile_active }}"><i class='fa fa-list-alt'></i>Profile Details</a></li>
	</ul>
</div> <!-- end side-nav -->