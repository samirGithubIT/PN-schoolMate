<?php

	$current_route = Route::getCurrentRoute()->getName();

	$notice_active = '';
	if(strpos($current_route, 'notice') !== false) {
		$notice_active = 'active';
	}	

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('notice.index') }}" class="{{ $notice_active }}"><i class='fa fa-file-text-o'></i>Notice Board</a></li>
	</ul>
</div> <!-- end side-nav -->