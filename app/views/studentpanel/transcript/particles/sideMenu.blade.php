<?php

	$current_route = Route::getCurrentRoute()->getName();

	$transcript_active = '';
	if(strpos($current_route, 'transcript') !== false) {
		$transcript_active = 'active';
	}

?>



<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('transcript.create') }}" class="{{ $transcript_active }}"><i class='fa fa-list-alt'></i>Transcript</a></li>
	</ul>
</div> <!-- end side-nav -->