@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employee Attendance</h4>
        </div>

		<p>
			<a href="{{ URL::route('hrm.attendance.search') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Attendance</a>				
			<a href="{{ URL::route('hrm.attendance.report.search') }}" class="btn btn-primary"><i class="fa fa-file"></i> Report</a>				
		</p> 
        <?php 
        $i=1;
        ?>
		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL</th>
					<th>Date</th>
					<th>Present</th>
					<th>Absence</th>
					<th>Edit</th>
					<th>Delete</th>
				</tr>
				@if(isset($attendances))
				@foreach ($attendances as $attendance)
				
				<tr class="">
					<td>{{$i++}}</td>
					<td>{{$attendance->date}}</td>
                    <td>
						<?php
               				$present_count=HRMEmpAttendanceDetail::where('hrm_emp_attendance_id',$attendance->id)->count();
               			 ?>
							{{$present_count}}
					</td>
                    <td>
					{{$employee_count-$present_count}}
					</td>
					<td><a href="{{ URL::route('hrm.attendance.edit', $attendance->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.attendance.destroy', $attendance->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $attendance->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

				@endforeach
				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop