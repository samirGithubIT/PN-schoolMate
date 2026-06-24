<?php

	$current_route = Route::getCurrentRoute()->getName();

	$video_active = '';
	if(strpos($current_route, 'video') !== false) {
		$video_active = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('student.elearning.index') }}" class="{{ $video_active }}"><i class='fa fa-list-alt'></i>E-Learning</a></li>
	</ul>
</div> <!-- end side-nav -->