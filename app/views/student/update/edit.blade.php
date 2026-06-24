@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

	    {{ Form::open(['route' => ['student.updatebasic.update', $academic_year, $classe_id, $department_id, $section_id], 'method' => 'put']) }}

	    	{{ Form::hidden('academic_year', $academic_year) }}
	    	{{ Form::hidden('classe_id', $classe_id) }}
	    	{{ Form::hidden('department_id', $department_id) }}
	    	{{ Form::hidden('section_id', $section_id) }}	    		    		    	

			<div class='form-group'>
				<div class='col-sm-12'>

					<table class='table table-bordered null-odd-even input-mark'>

						<caption>
							Academic Year <span>{{ $academic_year }}</span> 
							Class <span>{{ Classe::whereId($classe_id)->pluck('name') }}</span> 
							Department <span>{{ Department::whereId($department_id)->pluck('name') }}</span> 
							Section <span>{{ Section::whereId($section_id)->pluck('name') }}</span> 
						</caption>

						<tr>
							<th style='width: 5.9%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
							</th>
							<th style='width: 5.9%'>Roll</th>
							<th>Name</th>
							<th>Student ID</th>
							<th>Page No.</th>
							<th>Gender</th>
							<th>Birthdate</th>
							<th>Religion</th>
							<th>Mobile</th>
							<th>Email</th>
						</tr>

						@foreach($academic_infos as $academic_info)

							<?php
								$student_id = $academic_info->student_id;
								$student = Student::find($student_id);
							?>

							@if(isset($student))
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td>{{ Form::text('studentname-' . $academic_info->id, $academic_info->student->name, ['class' => 'form-control', 'placeholder' => 'Enter name']) }}</td>	
									<td>{{ Form::text('studentno-' . $academic_info->id, $academic_info->student->student_no, ['class' => 'form-control', 'placeholder' => 'Enter student ID']) }}</td>	
									<td>{{ Form::text('ledgerno-' . $academic_info->id, $academic_info->student->ledgerno, ['class' => 'form-control', 'placeholder' => 'Enter Ledger Page No']) }}</td>	
									<td>{{ Form::select('gender-' . $academic_info->id, $gender_lists, $academic_info->student->gender, ['class' => 'form-control']) }}</td>							
									<td>{{ Form::text('birthdate-' . $academic_info->id, $academic_info->student->date_of_birth, ['class' => 'form-control datepicker', 'placeholder' => 'Enter birthdate']) }}</td>
									<td>{{ Form::select('religion-' . $academic_info->id, $religion_lists, $academic_info->student->religion, ['class' => 'form-control']) }}</td>
									<td>{{ Form::text('mobile-' . $academic_info->id, $academic_info->student->mobile, ['class' => 'form-control', 'placeholder' => 'Enter mobile no']) }}</td>	
									<td>{{ Form::text('email-' . $academic_info->id, $academic_info->student->email, ['class' => 'form-control', 'placeholder' => 'Enter email']) }}</td>								
								</tr>
							@else
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td>{{ Form::text('studentname-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Enter name']) }}</td>	
									<td>{{ Form::text('studentno-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Enter ID']) }}</td>	
									<td>{{ Form::text('ledgerno-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Enter Ledger Page No']) }}</td>	
									<td>{{ Form::select('gender-' . $academic_info->id, $gender_lists, NULL, ['class' => 'form-control']) }}</td>							
									<td>{{ Form::text('birthdate-' . $academic_info->id, NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter birthdate']) }}</td>
									<td>{{ Form::select('religion-' . $academic_info->id, $religion_lists, NULL, ['class' => 'form-control']) }}</td>
									<td>{{ Form::text('mobile-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Enter mobile no']) }}</td>	
									<td>{{ Form::text('email-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Enter email']) }}</td>								
								</tr>
							@endif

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

	</div> <!-- end panel -->

@stop