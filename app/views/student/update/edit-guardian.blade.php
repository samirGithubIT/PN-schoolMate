@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

	    {{ Form::open(['route' => ['student.updateguardian.update', $academic_year, $classe_id, $department_id, $section_id], 'method' => 'put', 'class' => 'form-update']) }}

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
							<th>Father Name</th>
							<th>Mother Name</th>
							<th>Guardian Name</th>
							<th>Guardian Mobile</th>
							<th>Father Occuption</th>
							<th>Mother Occuption</th>
							<th>Guardian Occuption</th>
							<th>Father Mobile</th>
							<th>Mother Mobile</th>							
							<th>Guardian Email</th>
							<th>Guardian Income(per year)</th>
							<th>Guardian Relation</th>
						</tr>

						@foreach($academic_infos as $academic_info)

							<?php
								$student_id = $academic_info->student_id;
								$guardian_id = Guardian::whereStudent_id($student_id)->pluck('id');
							?>

							@if(isset($guardian_id))
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>	
									<td>{{ Form::text('fathername-' . $academic_info->id, $academic_info->student->guardian->father_name, ['class' => 'form-control', 'placeholder' => 'Father name']) }}</td>	
									<td>{{ Form::text('mothername-' . $academic_info->id, $academic_info->student->guardian->mother_name, ['class' => 'form-control', 'placeholder' => 'Mother name']) }}</td>
									<td>{{ Form::text('guardianname-' . $academic_info->id, $academic_info->student->guardian->guardian_name, ['class' => 'form-control', 'placeholder' => 'Guardian name']) }}</td>
									<td>{{ Form::text('guardianmobile-' . $academic_info->id, $academic_info->student->guardian->guardian_mobile, ['class' => 'form-control', 'placeholder' => 'Guardian mobile']) }}</td>
									<td>{{ Form::text('fatheroccupation-' . $academic_info->id, $academic_info->student->guardian->father_occupation, ['class' => 'form-control', 'placeholder' => 'Father occupation']) }}</td>	
									<td>{{ Form::text('motheroccupation-' . $academic_info->id, $academic_info->student->guardian->mother_occupation, ['class' => 'form-control', 'placeholder' => 'Mother occupation']) }}</td>
									<td>{{ Form::text('guardianoccupation-' . $academic_info->id, $academic_info->student->guardian->guardian_occupation, ['class' => 'form-control', 'placeholder' => 'Guardian occupation']) }}</td>	
									<td>{{ Form::text('fathermobile-' . $academic_info->id, $academic_info->student->guardian->father_mobile, ['class' => 'form-control', 'placeholder' => 'Father mobile']) }}</td>	
									<td>{{ Form::text('mothermobile-' . $academic_info->id, $academic_info->student->guardian->mother_mobile, ['class' => 'form-control', 'placeholder' => 'Mother mobile']) }}</td>
									<td>{{ Form::text('guardianemail-' . $academic_info->id, $academic_info->student->guardian->guardian_email, ['class' => 'form-control', 'placeholder' => 'Guardian email']) }}</td>	
									<td>{{ Form::text('guardianincome-' . $academic_info->id, $academic_info->student->guardian->guardian_income, ['class' => 'form-control', 'placeholder' => 'Guardian income']) }}</td>
									<td>{{ Form::text('relation-' . $academic_info->id, $academic_info->student->guardian->relation, ['class' => 'form-control', 'placeholder' => 'Guardian relation']) }}</td>																								
								</tr>
							@else
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>
									<td>{{ Form::text('fathername-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Father name']) }}</td>	
									<td>{{ Form::text('mothername-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Mother name']) }}</td>
									<td>{{ Form::text('guardianname-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian name']) }}</td>
									<td>{{ Form::text('guardianmobile-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian mobile']) }}</td>
									<td>{{ Form::text('fatheroccupation-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Father occupation']) }}</td>	
									<td>{{ Form::text('motheroccupation-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Mother occupation']) }}</td>
									<td>{{ Form::text('guardianoccupation-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian occupation']) }}</td>	
									<td>{{ Form::text('fathermobile-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Father mobile']) }}</td>	
									<td>{{ Form::text('mothermobile-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Mother mobile']) }}</td>
									<td>{{ Form::text('guardianemail-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian email']) }}</td>	
									<td>{{ Form::text('guardianincome-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian income']) }}</td>
									<td>{{ Form::text('relation-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Guardian relation']) }}</td>							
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