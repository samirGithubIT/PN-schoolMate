<?php
 
	$current_route = Route::getCurrentRoute()->getName();

	$title_dept = '';
	if(strpos($current_route, 'hrm.department.index') !== false) {
		$title_dept = 'active';
	}

	$title_desig = '';
	if(strpos($current_route, 'hrm.designation.index') !== false) {
		$title_desig = 'active';
	}
	$employee_attendance = '';
	if(strpos($current_route, 'hrm.attendance.index') !== false) {
		$employee_attendance = 'active';
	}

	$title_employee = '';
	if(strpos($current_route, 'hrm.employee.index') !== false) {
		$title_employee = 'active';
	}

	$title_salary = '';
	if(strpos($current_route, 'hrm.salary.index') !== false) {
		$title_salary = 'active';
	}

	$title_leave = '';
	if(strpos($current_route, 'hrm.leave.index') !== false) {
		$title_leave = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li>
			<a href="{{ URL::route('hrm.department.index') }}" class="{{ $title_dept }}"><i class="fa fa-university" aria-hidden="true"></i>Department</a>
		</li>
		<li>
			<a href="{{ URL::route('hrm.designation.index') }}" class="{{ $title_desig }}"><i class="fa fa-briefcase" aria-hidden="true"></i>Designation</a>
		</li>
		<li>
			<a href="{{ URL::route('hrm.employee.index') }}" class="{{ $title_employee }}"><i class="fa fa-user-plus" aria-hidden="true"></i>Employee Info</a>
		</li>
		<li>
			<a href="{{ URL::route('hrm.attendance.index') }}" class="{{ $employee_attendance }}"><i class="fa fa-user-plus" aria-hidden="true"></i>Employee Attendance</a>
		</li>
		<li>
			<a href="{{ URL::route('hrm.salary.index') }}" class="{{ $title_salary }}"><i class="fa fa-money" aria-hidden="true"></i>Generate Salary</a>
		</li>
		<li>
			<a href="{{ URL::route('hrm.leave.index') }}" class="{{ $title_leave }}"><i class="fa fa-rocket" aria-hidden="true"></i>Leave</a>
		</li>
	</ul>
</div> <!-- end side-nav -->