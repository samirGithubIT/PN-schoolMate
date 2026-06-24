@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<?php 
			$class_name = Classe::whereId($classe_id)->pluck('name');
		?>	

    {{ Form::open(['route' => 'attendance.biometric.store', 'method' => 'post']) }}

    	{{ Form::hidden('academic_year', $academic_year) }}
			{{ Form::hidden('classe_id', $classe_id) }}

			<div class='form-group'>
				<div class='col-sm-12'>
					<table class='table table-bordered'>
						<caption>
							Academic Year <span>{{ $academic_year }}</span>
							Class <span>{{ $class_name }}</span>
						</caption>

						<tr> 
							<th style='width: 10%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
							</th>
							<th style='width: 10%'>Student ID</th>
							<th style='width: 10%'>Class Roll</th>
							<th>Student Name</th>
							<th>Biometrics Id</th>
							<th>Mobile No</th>
						</tr>

						@foreach($academic_infos as $academic_info)
							<tr>
								<td>{{ Form::checkbox('academicinfo[]' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
								<td>{{ $academic_info->student_id }}</td>
								<td>{{ $academic_info->roll }}</td>
								<td style="text-align: left;">{{ $academic_info->student->name }}</td>
								{{ Form::hidden('attendences[]', $academic_info->id) }}
								<td>{{ Form::text('biometrics_id'.'-'.$academic_info->student_id, $academic_info->biometrics_id, ['class' => 'form-control']) }}</td>
								<td>{{ Form::text('mobileno'.'-'.$academic_info->student_id, $academic_info->mobileno, ['class' => 'form-control']) }}</td>
							</tr>
						@endforeach

					</table>
				</div>
			</div> <!-- end form-group -->

			<div class='form-group'>
				<div class='col-sm-12 text-center'>
					{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}
				</div>	
			</div> <!-- end form-group -->

	    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop