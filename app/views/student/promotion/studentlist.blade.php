@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Student Promotion Form</h4>
        </div>

	    {{ Form::open(['route' => ['student.promotion.store', $academic_year, $classe_id, $department_id, $section_id], 'method' => 'post']) }}

	    	{{ Form::hidden('academic_year', $academic_year) }}
	    	{{ Form::hidden('classe_id', $classe_id) }}
	    	{{ Form::hidden('department_id', $department_id) }}
	    	{{ Form::hidden('section_id', $section_id) }}

	    	<div class='form-group'>
    			<table class='table table-bordered null-odd-even'>

    				<caption>
    					Academic Year <span>{{ $academic_year }}</span>
    					Class <span>{{ Classe::whereId($classe_id)->pluck('name') }}</span>
    					Department <span>{{ Department::whereId($department_id)->pluck('name') }}</span>
    					Section <span>{{ Section::whereId($section_id)->pluck('name') }}</span>
    				</caption>

					<tr>
						<th rowspan='2'>
							<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
						</th>					
						<th rowspan='2'>Roll</th>
						<th rowspan='2'>Name</th>
						<th colspan='7'>Promotion To</th>
					</tr>

					<tr>
						<th style='width: 14.5%'>Academic Year<br>{{ Form::select('academicyear', $academic_years_list, NULL, ['class' => 'form-control', 'id' => 'academicyear']) }}</th>
						<th style='width: 9.5%'>Class<br>{{ Form::select('class', $class_lists, NULL, ['class' => 'form-control', 'id' => 'class']) }}</th>
						<th style='width: 13.5%'>Department<br>{{ Form::select('department', $department_lists, NULL, ['class' => 'form-control', 'id' => 'department']) }}</th>
						<th style='width: 9.5%'>Shift<br>{{ Form::select('shift', $shift_lists, NULL, ['class' => 'form-control', 'id' => 'shift']) }}</th>
						<th style='width: 10.5%'>Section<br>{{ Form::select('section', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section']) }}</th>
						<th style='width: 7%'>Roll</th>
						<th style='width: 15%'>Fourth Subject<br>{{ Form::select('fourthsubject', $fourth_subject_lists, NULL, ['class' => 'form-control', 'id' => 'fourthsubject']) }}</th>
					</tr>

					@foreach($academic_infos as $academic_info)
						<tr>
							<td>{{ Form::checkbox('academicinfo[]', $academic_info->id, true, ['class' => 'action-type-a']) }}</td>
							<td>{{ $academic_info->roll }}</td>
							<td style='text-align: left'>{{ $academic_info->student->name }}</td>								
							<td>{{ Form::select('academicyear-' . $academic_info->id, $academic_years_list, NULL, ['class' => 'form-control academicyear']) }}</td>
							<td>{{ Form::select('class-' . $academic_info->id, $class_lists, NULL, ['class' => 'form-control class']) }}</td>
							<td>{{ Form::select('department-' . $academic_info->id, $department_lists, NULL, ['class' => 'form-control department']) }}</td>
							<td>{{ Form::select('shift-' . $academic_info->id, $shift_lists, NULL, ['class' => 'form-control shift']) }}</td>
							<td>{{ Form::select('section-' . $academic_info->id, $section_lists, NULL, ['class' => 'form-control section']) }}</td>							
							<td>{{ Form::text('roll-' . $academic_info->id, NULL, ['class' => 'form-control']) }}</td>
							<td>{{ Form::select('fourthsubject-' . $academic_info->id, $fourth_subject_lists, NULL, ['class' => 'form-control fourthsubject']) }}</td>							
						</tr>
					@endforeach

    			</table>
	    	</div> <!-- end form-group -->

	    	<div class='form-group'>
    			{{ Form::submit('Promotion', ['class' => 'btn btn-primary']) }}
	    	</div> <!-- end form-group -->

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop