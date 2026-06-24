<?php

	$current_route = Route::getCurrentRoute()->getName();

	$class_active = '';
	if(strpos($current_route, 'class') !== false || strpos($current_route, 'department') !== false) {
		$class_active = 'active';
	}

	$section_active = '';
	if(strpos($current_route, 'section') !== false) {
		$section_active = 'active';
	}	

	$shift_active = '';
	if(strpos($current_route, 'shift') !== false) {
		$shift_active = 'active';
	}		

	$subject_active = '';
	if(strpos($current_route, 'subject') !== false) {
		$subject_active = 'active';
	}	

	$subject_permission_active = '';
	if(strpos($current_route, 'subPermission') !== false) {
		$subject_permission_active = 'active';
	}	

	$exam_active = '';
	if(strpos($current_route, 'exam') !== false || strpos($current_route, 'pass_percentage') !== false) {
		$exam_active = 'active';
	}
	
	$idtemplate_active = '';
	if(strpos($current_route, 'idtemplate') !== false) {
		$idtemplate_active = 'active';
	}

	$grade_system_active = '';
	if(strpos($current_route, 'grade_system') !== false) {
		$grade_system_active = 'active';
	}	

	$publish_result_active = '';
	if(strpos($current_route, 'result') !== false) {
		$publish_result_active = 'active';
	}	

	$studentpanel_active = '';
	if(strpos($current_route, 'studentpanel') !== false) {
		$studentpanel_active = 'active';
	}		

?>



<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('setting.class.index') }}" class="{{ $class_active }}"><i class='fa fa-th-large'></i>Class Setup</a></li>
		<li><a href="{{ URL::route('setting.section.index') }}" class="{{ $section_active }}"><i class='fa fa-cubes'></i>Section Setup</a></li>	
		<li><a href="{{ URL::route('setting.shift.index') }}" class="{{ $shift_active }}"><i class='fa fa-exchange'></i>Shift Setup</a></li>			
		<li><a href="{{ URL::route('setting.subject.index') }}" class="{{ $subject_active }}"><i class='fa fa-book'></i>Subject Setup</a></li>		
		<li><a href="{{ URL::route('setting.subPermission.index') }}" class="{{ $subject_permission_active }}"><i class='fa fa-key'></i>Subject Permission</a></li>		
		<li><a href="{{ URL::route('setting.exam.index') }}" class="{{ $exam_active }}"><i class='fa fa-list'></i>Exam Setup</a></li>
		<li><a href="{{ URL::route('setting.idtemplate.index') }}" class="{{ $idtemplate_active }}"><i class='fa fa-credit-card'></i>ID Card Template</a></li>
		<li><a href="{{ URL::route('setting.grade_system.index') }}" class="{{ $grade_system_active }}"><i class='fa fa-sort-alpha-asc'></i>Letter Grade Setup</a></li>		
		<li><a href="{{ URL::route('setting.publish_result.index') }}" class="{{ $publish_result_active }}"><i class='fa fa-newspaper-o'></i>Publish Result</a></li>		
		<li><a href="{{ URL::route('setting.studentpanel.index') }}" class="{{ $studentpanel_active }}"><i class='fa fa-toggle-on'></i>Student Panel</a></li>	
	</ul>
</div> <!-- end side-nav -->