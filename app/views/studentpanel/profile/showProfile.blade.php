@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.profile.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Student Details</h4>
    </div>

		<table class='table table-bordered'>
			<tr>
				<td width="20%"><strong>Academic Year</strong></td>
				<td style="text-align: left;">{{ $academic_info[0]->academic_year }}</td>
			</tr>

			<tr>
					<td><strong>Student ID</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->student_id }}</td>
				</tr>

				<tr>
					<td><strong>Student Name</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->student->name }}</td>
				</tr>

				<tr>
					<td><strong>Roll</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->roll }}</td>
				</tr>

				<tr>
					<td><strong>Class</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->classe->name }}</td>
				</tr>
				<tr>
					<td><strong>Department</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->department->name }}</td>
				</tr>
				<tr>
					<td><strong>Section</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->section->name }}</td>
				</tr>
				<tr>
					<td><strong>Shift</strong></td>
					<td style="text-align: left;">{{ $academic_info[0]->shift->name }}</td>
				</tr>

		</table>

	</div> <!-- end panel -->

@stop