@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

	    {{ Form::open(['route' => ['student.updateaddress.update', $academic_year, $classe_id, $department_id, $section_id], 'method' => 'put', 'class' => 'form-update']) }}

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
							<th>Village</th>
							<th>Post Office</th>
							<th>Postal Code</th>
							<th>Thana</th>
							<th>District</th>
							<th>Division</th>
							<th>Country</th>
						</tr>

						@foreach($academic_infos as $academic_info)

							<?php
								$student_id = $academic_info->student_id;
								$address_id = AddressInfo::whereStudent_id($student_id)->pluck('id');
							?>

							@if(isset($address_id))
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>	
									<td>{{ Form::text('village-' . $academic_info->id, $academic_info->student->addressinfo->village, ['class' => 'form-control', 'placeholder' => 'Village']) }}</td>	
									<td>{{ Form::text('postoffice-' . $academic_info->id, $academic_info->student->addressinfo->post_office, ['class' => 'form-control', 'placeholder' => 'Post office']) }}</td>
									<td>{{ Form::text('postalcode-' . $academic_info->id, $academic_info->student->addressinfo->postal_code, ['class' => 'form-control', 'placeholder' => 'Postal code']) }}</td>
									<td>{{ Form::text('thana-' . $academic_info->id, $academic_info->student->addressinfo->thana, ['class' => 'form-control', 'placeholder' => 'Thana']) }}</td>	
									<td>{{ Form::text('district-' . $academic_info->id, $academic_info->student->addressinfo->district, ['class' => 'form-control', 'placeholder' => 'District']) }}</td>
									<td>{{ Form::text('division-' . $academic_info->id, $academic_info->student->addressinfo->division, ['class' => 'form-control', 'placeholder' => 'Division']) }}</td>	
									<td>{{ Form::text('country-' . $academic_info->id, $academic_info->student->addressinfo->country, ['class' => 'form-control', 'placeholder' => 'Country']) }}</td>	
								</tr>
							@else
								<tr>
									<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
									<td>{{ $academic_info->roll }}</td>
									<td style='text-align: left;'>{{ $academic_info->student->name }}</td>	
									<td>{{ Form::text('village-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Village']) }}</td>	
									<td>{{ Form::text('postoffice-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Post office']) }}</td>
									<td>{{ Form::text('postalcode-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Postal code']) }}</td>
									<td>{{ Form::text('thana-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Thana']) }}</td>	
									<td>{{ Form::text('district-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'District']) }}</td>
									<td>{{ Form::text('division-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Division']) }}</td>	
									<td>{{ Form::text('country-' . $academic_info->id, NULL, ['class' => 'form-control', 'placeholder' => 'Country']) }}</td>	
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