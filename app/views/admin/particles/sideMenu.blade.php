<?php

	$current_route = Route::getCurrentRoute()->getName();

	$school_active = '';
	if(strpos($current_route, 'school') !== false || strpos($current_route, 'home') !== false) {
		$school_active = 'active';
	}	

	$user_active = '';
	if(strpos($current_route, 'user') !== false) {
		$user_active = 'active';
	}

	$role_active = '';
	if(strpos($current_route, 'role') !== false || strpos($current_route, 'permission') !== false) {
		$role_active = 'active';
	}		

?>



<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('admin.school.index') }}" class="{{ $school_active }}"><i class='fa fa-institution'></i>School Management</a></li>
		<li><a href="{{ URL::route('admin.role.index') }}" class="{{ $role_active }}"><i class='fa fa-calculator'></i>Role Management</a></li>		
		<li><a href="{{ URL::route('admin.user.index') }}" class="{{ $user_active }}"><i class='fa fa-users'></i>User Management</a></li>
	</ul>
</div> <!-- end side-nav -->