<?php
 
	$current_route = Route::getCurrentRoute()->getName();

	$mark_active = '';
	if(strpos($current_route, 'mark') !== false) {
		$mark_active = 'active';
	}	

	$tabulation_active = '';
	if(strpos($current_route, 'tabulation') !== false) {
		$tabulation_active = 'active';
	}	

	$transcript_active = '';
	if(strpos($current_route, 'transcript') !== false) {
		$transcript_active = 'active';
	}		

	$meritlist_active = '';
	if(strpos($current_route, 'meritlist') !== false) {
		$meritlist_active = 'active';
	}			

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('exam.mark.index') }}" class="{{ $mark_active }}"><i class='fa fa-calculator'></i>Exam Marks</a></li>	
		<li><a href="{{ URL::route('exam.tabulation.create') }}" class="{{ $tabulation_active }}"><i class='fa fa-newspaper-o'></i>Tabulation Sheet</a></li>	
		<li><a href="{{ URL::route('exam.transcript.create') }}" class="{{ $transcript_active }}"><i class='fa fa-file-text-o'></i>Transcript</a></li>	
		<li><a href="{{ URL::route('exam.meritlist.index') }}" class="{{ $meritlist_active }}"><i class='fa fa-sort-numeric-asc'></i>Merit List</a></li>		
	</ul>
</div> <!-- end side-nav -->