@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

	    {{ Form::open(['route' => ['student.updatemedical.update', $academic_year, $classe_id, $department_id, $section_id], 'method' => 'put', 'class' => 'form-update']) }}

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
							<th style='width: 7%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
							</th>
							<th style='width: 7%'>Roll</th>
							<th>Student Name</th>
							<th>Height</th>
							<th>Weight</th>
							<th>Eye Color</th>
							<th>Blood Group</th>
							<th>Special Disease</th>
						</tr>

						@foreach($academic_infos as $academic_info)

							<?php
								$student_id = $academic_info->student_id;
								$medical_id = MedicalInfo::whereStudent_id($student_id)->pluck('id');
							?>

							@if(isset($medical_id))
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>	
									<td>{{ Form::text('height-' . $academic_info->id, $academic_info->student->medicalinfo->height, ['class' => 'form-control', 'placeholder' => 'Height']) }}</td>	
									<td>{{ Form::text('weight-' . $academic_info->id, $academic_info->student->medicalinfo->weight, ['class' => 'form-control', 'placeholder' => 'Weight']) }}</td>
									<td>{{ Form::text('eyecolor-' . $academic_info->id, $academic_info->student->medicalinfo->eye_color, ['class' => 'form-control', 'placeholder' => 'Eye color']) }}</td>
									<td>{{ Form::text('bloodgroup-' . $academic_info->id, $academic_info->student->medicalinfo->blood_group, ['class' => 'form-control', 'placeholder' => 'Blood group']) }}</td>	
									<td>{{ Form::text('specialdisease-' . $academic_info->id, $academic_info->student->medicalinfo->special_disease, ['class' => 'form-control', 'placeholder' => 'Special disease']) }}</td>
								</tr>
							@else
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>	
									<td>{{ Form::text('height-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Height']) }}</td>	
									<td>{{ Form::text('weight-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Weight']) }}</td>
									<td>{{ Form::text('eyecolor-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Eye color']) }}</td>
									<td>{{ Form::text('bloodgroup-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Blood group']) }}</td>	
									<td>{{ Form::text('specialdisease-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Special disease']) }}</td>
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