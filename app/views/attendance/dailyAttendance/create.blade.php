@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class='form-group'>
  		<div class='col-sm-12'>
			<p class='para-type-b'>
				<span>Instructions:</span><br/>
				i) If a student is <span>present</span> then check the box.<br />
				ii) If a student was <span>adsent</span> then uncheck the box.<br />
				iii) If you don't want to send SMS to Guardian then select <span>Not Send SMS</span>.
			</p>
  		</div>
  	</div>

		<?php 
			$class_name = Classe::whereId($classe_id)->pluck('name'); 
			$department_name = Department::whereId($department_id)->pluck('name');
			$section_name = Section::whereId($section_id)->pluck('name');
			$shift_name = Shift::whereId($shift_id)->pluck('name');
		?>	

    {{ Form::open(['route' => 'attendance.dailypresent.store', 'method' => 'post']) }}

    	{{ Form::hidden('academic_year', $academic_year) }}
			{{ Form::hidden('classe_id', $classe_id) }}
			{{ Form::hidden('department_id', $department_id) }}
			{{ Form::hidden('section_id', $section_id) }}
			{{ Form::hidden('shift_id', $shift_id) }}

			<div class='form-group'>
				<div class='col-sm-12'>
					<table class='table table-bordered'>

						<caption>
							Academic Year <span>{{ $academic_year }}</span> 
							Class <span>{{ $class_name }}</span> 
							Department <span>{{ $department_name }}</span> 
							Section <span>{{ $section_name }}</span> 
							Shift <span>{{ $shift_name }}</span> 
						</caption>

						<div class='form-group'>
							{{ Form::label('created_date', 'Date', ['class' => 'col-sm-2 align-r']) }}
							<div class='col-sm-10'>
								{{ Form::text('created_date', NULL, ['class' => 'form-control datepicker payslipgenerate', 'required']) }}
								{{ $errors->first('created_date', '<i>:message</i>') }}
							</div>
						</div> <!-- end form-group -->

						<div class='form-group'>
							{{ Form::label('sms_status', 'Sent SMS:', ['class' => 'col-sm-2 align-r']) }}
							<div class='col-sm-10'>
								{{ Form::select('sms_status', $smslists, NULL, ['class' => 'form-control igoreElm']) }}
								{{ $errors->first('sms_status', '<i>:message</i>') }}
							</div>
						</div> <!-- end form-group -->

						<tr> 
							<th style='width: 10%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
							</th>
							<th style='width: 10%'>Student ID</th>
							<th style='width: 10%'>Class Roll</th>
							<th>Student Name</th>
							<th>In Time</th>
							<th>Out Time</th>
						</tr>

						@foreach($academic_infos as $academic_info)
							<tr>
								<td>{{ Form::checkbox('academicinfo[]', $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
								{{ Form::hidden('attendent_id'.'-'.$academic_info->id, $academic_info->id) }}
								<td>{{ $academic_info->student_id }}</td>
								<td>{{ $academic_info->roll }}</td>
								<td style="text-align: left;">{{ $academic_info->student->name }}</td>
								{{ Form::hidden('attendences[]', $academic_info->id) }}
								<td>{{ Form::text('present_time'.'-'.$academic_info->id, NULL, ['class' => 'form-control']) }}</td>
								<td>{{ Form::text('out_time'.'-'.$academic_info->id, NULL, ['class' => 'form-control']) }}</td>
							</tr>
						@endforeach

					</table>
				</div>
			</div> <!-- end form-group -->

			<div class='form-group'>
				<div class='col-sm-12' style='text-align: center'>
					{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}
				</div>	
			</div> <!-- end form-group -->

	    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop