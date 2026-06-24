@extends('student.admitcard.default')

@section('content')

	<div class='pnl pnl-white'>
		<?php
			if($exam_id != 0) :
				$exam_name = Exam::whereId($exam_id)->pluck('name');
			endif;	

			if($exam_id == 0) :
				$exam_name = 'Overall';
			endif;			
		?>

		<div class="panel-heading">
            <h4 class="panel-title">Admit Card Generate Form ( {{  $exam_name . ' Exam - ' . $academic_year }} )</h4>
        </div>

	    {{ Form::open(['route' => 'pdf.admit.generate', 'method' => 'post']) }}

	    	{{ Form::hidden('academic_year', $academic_year) }}
	    	{{ Form::hidden('classe_id', $classe_id) }}
	    	{{ Form::hidden('department_id', $department_id) }}
	    	@if(isset($section_id))
	    		{{ Form::hidden('section_id', $section_id) }}
	    	@else
	    		{{ Form::hidden('section_id', '') }}
	    	@endif
	    	{{ Form::hidden('exam_id', $exam_id) }}



	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
					<p class='para-type-b'>
						<span>Instructions:</span><br/>
						i)  You can download maximum <span>10 students</span> Admit Card at a time.
					</p>
	    		</div>
	    	</div>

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
							<th>Exam Name</th>
						</tr>

						@foreach($academic_infos as $academic_info)
							<tr>
								<td>{{ Form::checkbox('academicinfo-' . $academic_info->id, $academic_info->id, false, ['class' => 'action-type-a']) }}</td>							
								<td>{{ $academic_info->roll }}</td>
								<td style='text-align: left'>{{ $academic_info->student->name }}</td>								
								<td>{{ Section::whereId($academic_info->section_id)->pluck('name') }}</td>								
								<td>{{ Department::whereId($academic_info->department_id)->pluck('name') }}</td>
								<td>{{ Classe::whereId($academic_info->classe_id)->pluck('name') }}</td>
								<td>{{ Exam::whereId($exam_id)->pluck('name') }}</td>
							</tr>
						@endforeach

	    			</table>
	    		</div>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
	    		<div class='col-sm-offset-2 col-sm-10'>
	    			{{ Form::submit('Generate', ['class' => 'btn btn-primary']) }}
	    		</div>
	    	</div> <!-- end form-group -->

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop