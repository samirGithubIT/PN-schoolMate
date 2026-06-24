@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
			<div class='form-group'>
				<div class='col-sm-12'>
					<h3 class="text-center"><b>Daily Student Attendance Report</b></h3>
					<table class='table table-bordered null-odd-even input-mark'>
						<tr>
							<th>Academic Year</th>
							<th>Student Name</th>
							<th>Class Roll</th>
							<th>Class</th>
						    <th>Department</th>			
			            	<th>Section</th>	
							<th>Check In </th>
							<th>Check Out </th>
							<th>Present/Absent</th>
							<th>SMS Status</th>
							<th>Date</th>
						</tr>

						@foreach($attendance_infos as $attendance_info)							
							<tr>
								<td>{{ $attendance_info->academic_year }}</td>
								<td style="text-align: left;">{{ $attendance_info->student_name }}</td>
								<td>{{ $attendance_info->class_roll }}</td>
								<td>{{ $attendance_info->classe->name }}</td>
								<td>{{ $attendance_info->department->name }}</td>
								<td>{{ $attendance_info->section->name }}</td>
								<td>{{ $attendance_info->present_time }}<?php if($attendance_info->is_present == 2){ echo "(LATE)"; } ?></td>
								<td>{{ $attendance_info->out_time }}</td>
								<td>
				          @if($attendance_info->is_present == 0) 
				            Absent
				          @elseif($attendance_info->is_present == 2) 
				            Present(Late)
				          @else
				            Present
				          @endif
				        </td>
				        <td>
				          @if($attendance_info->sms_status == 0) 
				            Not Send
				          @else
				            Send
				          @endif
				        </td>
					      <td>{{ date('j-M-Y', strtotime($attendance_info->attendance_date)) }}</td>
							</tr>
						@endforeach
						<tr>
							<td colspan="2"><b>Total Present</b></td>
							<td><b>{{ $attendance_info_status_present }}</b></td>
							<td colspan="2"><b>Total Absent</b></td>
							<td><b>{{ $attendance_info_status_absent }}</b></td>
							<td><b>Total Late</b></td>
							<td><b>{{ $attendance_info_status_late }}</b></td>
							<td colspan="2"><b>Total SMS Send</b></td>
							<td><b>{{ $attendance_info_status_sendsms }}</b></td>
						</tr>
						<tr>
							<td colspan="10"><b>Download Report</b></td>
							<td>
								{{ Form::open(['method' => 'post', 'route' => ['attendance.dailyreport.download']]) }}

									{{ Form::hidden('academic_year',$academic_year) }}
									{{ Form::hidden('classe_id',$classe_id) }}
									{{ Form::hidden('from_date',$from_date) }}
									{{ Form::hidden('to_date',$to_date) }}

									{{ Form::submit('Download', ['class' => 'btn btn-primary custom']) }}
								{{ Form::close() }}
							</td>
						</tr>
					</table>
				</div>
			</div> <!-- end form-group -->
	</div> <!-- end pnl -->

@stop