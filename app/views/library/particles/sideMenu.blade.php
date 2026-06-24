<?php

	$current_route = Route::getCurrentRoute()->getName();

	$material_active = '';
	if(strpos($current_route, 'material') !== false) {
		$material_active = 'active';
	}

	$libmember_active = '';
	if(strpos($current_route, 'member') !== false) {
		$libmember_active = 'active';
	}	

	$libcirculation_active = '';
	if(strpos($current_route, 'circulation') !== false) {
		$libcirculation_active = 'active';
	}	

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('library.material.index') }}" class="{{ $material_active }}"><i class='fa fa-book'></i>Library Material</a></li>
		<li><a href="{{ URL::route('library.member.index') }}" class="{{ $libmember_active }}"><i class='fa fa-group'></i>Library Members</a></li>
		<li><a href="{{ URL::route('library.circulation.index') }}" class="{{ $libcirculation_active }}"><i class='fa fa-recycle'></i>Circulation</a></li>
		<li><a href=""><i class='fa fa-th'></i>Report</a></li>
	</ul>
</div> <!-- end side-nav -->