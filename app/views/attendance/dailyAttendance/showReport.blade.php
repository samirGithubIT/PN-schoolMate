@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<h3><b>Student Attendance Information</b></h3>
		<table class='table table-bordered'>
			<tr>
				<th>Month</th>
				<th>Total Day</th>
				<th>Total Present</th>
				<th>Total Absent</th>
			</tr>
			<?php 
				$grandTotalDay = 0;
				$presentTotal = 0;
				$absentTotal = 0;
			?>
			@foreach($showreports as $showreport)
			<tr>
				<td>{{ $showreport->entry_month }}</td>
				<td>{{ $showreport->TotalDay }}</td>
				<td>{{ $showreport->TotalPresent }}</td>
				<td>{{ $showreport->TotalAbsent }}</td>
			</tr>
			<?php $grandTotalDay = $grandTotalDay + $showreport->TotalDay; 
				$presentTotal = $presentTotal + $showreport->TotalPresent;
				$absentTotal = $absentTotal + $showreport->TotalAbsent;
			?>
			@endforeach
			<tr>
				<td><b>Total School Day</b></td>
				<td><b>{{ $grandTotalDay }}</b></td>
				<td><b>{{ $presentTotal }}</b></td>
				<td><b>{{ $absentTotal }}</b></td>
			</tr>
		</table>
	</div>

	<div class='pnl pnl-white'>
		<h3>Student Informaion</h3>
		<table class='table table-bordered'>
			<tr>
				<td width="20%"><b>Academic Year</b></td>
				<td style="text-align: left;">{{ $academic_info->academic_year }}</td>
			</tr>
			<tr>
				<td><b>Student ID</b></td>
				<td style="text-align: left;">{{ $academic_info->student_id }}</td>
			</tr>
			<tr>
				<td><b>Student Name</b></td>
				<td style="text-align: left;">{{ $academic_info->student->name }}</td>
			</tr>
			<tr>
				<td><b>Roll</b></td>
				<td style="text-align: left;">{{ $academic_info->roll }}</td>
			</tr>
			<tr>
				<td><b>Class</b></td>
				<td style="text-align: left;">{{ $academic_info->classe->name }}</td>
			</tr>
			<tr>
				<td><b>Department</b></td>
				<td style="text-align: left;">{{ $academic_info->department->name }}</td>
			</tr>
			<tr>
				<td><b>Section</b></td>
				<td style="text-align: left;">{{ $academic_info->section->name }}</td>
			</tr>
			<tr>
				<td><b>Shift</b></td>
				<td style="text-align: left;">{{ $academic_info->shift->name }}</td>
			</tr>
		</table>
	</div>

@stop