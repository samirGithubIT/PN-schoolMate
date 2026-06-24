<?php

	$current_route = Route::getCurrentRoute()->getName();

	$syllabus_active = '';
	if(strpos($current_route, 'book') !== false) {
		$syllabus_active = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('student.book.index') }}" class="{{ $syllabus_active }}"><i class='fa fa-list-alt'></i>Books</a></li>
	</ul>
</div> <!-- end side-nav -->