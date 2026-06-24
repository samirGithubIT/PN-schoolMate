<?php

	$current_route = Route::getCurrentRoute()->getName();

	$biometric_active = '';
	if(strpos($current_route, 'biometric') !== false) {
		$biometric_active = 'active';
	}
	
	$attendance_active = '';
	if(strpos($current_route, 'dailypresent') !== false) {
		$attendance_active = 'active';
	}

	/*$attendancecsv_active = '';
	if(strpos($current_route, 'dailypresent') !== false) {
		$attendancecsv_active = 'active';
	}*/

	$dailyreport_active = '';
	if(strpos($current_route, 'dailyreport') !== false) {
		$dailyreport_active = 'active';
	}

	$attendreport_active = '';
	if(strpos($current_route, 'report') !== false) {
		$attendreport_active = 'active';
	}

	$smstemplate_active = '';
	if(strpos($current_route, 'smscontent') !== false) {
		$smstemplate_active = 'active';
	}

?>

<div id='side-nav' class='col-xs-4 col-sm-3 col-md-3 col-lg-2'>
	<ul class='row nav nav-stacked'>
		<li><a href="{{ URL::route('attendance.biometric.index') }}" class="{{ $biometric_active }}"><i class='fa fa-user-plus'></i>Biometric</a></li>
		<li><a href="{{ URL::route('attendance.dailypresent.index') }}" class="{{ $attendance_active }}"><i class='fa fa-user-plus'></i>Daily Attendance</a></li>
		{{-- <li><a href="{{ URL::route('attendance.dailypresent.csv') }}" class="{{ $attendancecsv_active }}"><i class='fa fa-user-plus'></i>Daily Attendance(CSV)</a></li> --}}
		<li><a href="{{ URL::route('attendance.dailyreport.form') }}" class="{{ $dailyreport_active }}"><i class='fa fa-calendar'></i>Daily Report</a></li>
		{{-- <li><a href="{{ URL::route('attendance.report.index') }}" class="{{ $attendreport_active }}"><i class='fa fa-bar-chart'></i>Attendance Report</a></li> --}}
		<li><a href="{{ URL::route('attendance.smscontent.index') }}" class="{{ $smstemplate_active }}"><i class='fa fa-files-o'></i>SMS Template</a></li>
	</ul>
</div> <!-- end side-nav -->