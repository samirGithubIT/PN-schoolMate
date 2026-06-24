@extends('exam.layouts.default')

@section('content')
	<div class='pnl pnl-white'>
	<?php
		if(isset($section->id)) :
			$section_id = $section->id;
		else :
			$section_id = '';
		endif;

		$class_percentage_rule = 33;
		$percentage_pass_value = PassPercentageValue::whereClasse_id($class->id)->pluck('percentage_pass_val');
		if(isset($percentage_pass_value)) :
			$class_percentage_rule = $percentage_pass_value;
		endif;

		if($exam_id != 0) :
			$exam_name = Exam::whereId($exam_id)->pluck('name');
		endif;	

		if($exam_id == 0) :
			$exam_name = 'Overall';
		endif;		
	?>
	<div class="panel-heading">
		<h4 class="panel-title">Tabulation Generate Form ( {{  $exam_name . ' Exam - ' . $academic_year }} )</h4>
	</div>

	{{-- {{ Form::open(['route' => 'pdf.tabulation', 'method' => 'post', 'target' => '_blank']) }} --}}
	{{ Form::open(['route' => 'tabulation.pdf', 'method' => 'post', 'target' => '_blank']) }}

		{{ Form::hidden('academic_year', $academic_year) }}
		{{ Form::hidden('exam_id', $exam->id) }}
		{{ Form::hidden('classe_id', $class->id) }}
		{{ Form::hidden('department_id', $department->id) }}
		{{ Form::hidden('section_id', $section_id) }}
		{{ Form::hidden('result_type', $result_type)}}

		<div class='form-group'>
	    		{{ Form::label('students_list', 'Students List', ['class' => 'col-sm-2 align-r']) }}

	    		<div class='col-sm-10'>
	    			<table class='table table-bordered null-odd-even'>

						<tr>
							<th style='width: 13%'>
								<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check'/>
							</th>
							<th>Roll</th>
							<th>Name</th>		
							<th>Section</th>	
							<th>Department</th>																		
							<th>Class</th>
						</tr>

						@foreach($academic_infos as $academic_info)
							<tr>
								<td>{{ Form::checkbox('academic_info_ids[]', $academic_info->id, false, ['class' => 'action-type-a']) }}</td>							
								<td>{{ $academic_info->roll }}</td>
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
	    			{{ Form::submit('Download PDF', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	{{ Form::close() }}

	
</div>
@stop