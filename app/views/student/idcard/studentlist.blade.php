<?php
	$photo_path = '/img/default-photo.png';
?>

@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">ID Card Download Form</h4>
        </div>

	    {{ Form::open(['route' => 'pdf.idcard.student', 'method' => 'post']) }}

	    	{{ Form::hidden('academic_year', $academic_year) }}
	    	{{ Form::hidden('classe_id', $classe_id) }}
	    	{{ Form::hidden('department_id', $department_id) }}
	    	{{ Form::hidden('section_id', $section_id) }}

	    	<div class='form-group'>
	    		{{ Form::label('students_list', 'Students List', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			<table class='table table-bordered null-odd-even'>

						<tr>
							<th style='width: 13%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check'/>
							</th>
							<th>Roll</th>
							<th style='width: 50px'>Photo</th>							
							<th>Name</th>
							<th>Section</th>	
							<th>Department</th>																		
							<th>Class</th>
						</tr>

						@foreach($academic_infos as $academic_info)
							<tr>
								<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, false, ['class' => 'action-type-a']) }}</td>							
								<td>{{ $academic_info->roll }}</td>
								<td>
									<?php
										if(isset($academic_info->student->photo->photo)) :
											$photo_path = $academic_info->student->photo->photo;	
										endif;
									?>	
									<img src="{{ $photo_path }}" class='img-type-c'/>
								</td>								
								<td style='text-align: left'>{{ $academic_info->student->name }}</td>								
								<td>{{ Section::whereId($academic_info->section_id)->pluck('name') }}</td>								
								<td>{{ Department::whereId($academic_info->department_id)->pluck('name') }}</td>
								<td>{{ Classe::whereId($academic_info->classe_id)->pluck('name') }}</td>
							</tr>
						@endforeach

	    			</table>
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
	    			{{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop