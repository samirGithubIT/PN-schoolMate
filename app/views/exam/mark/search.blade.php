@extends('exam.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('exam.mark.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Input Exam Mark</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'exam.mark.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, $academic_year, ['class' => 'form-control']) }}

				{{ Form::select('classe_id', $class_lists, $classe_id, ['class' => 'form-control']) }}

				{{ Form::select('department_id', $department_lists, $department_id, ['class' => 'form-control']) }}

				{{ Form::select('section_id', $section_lists, $section_id, ['class' => 'form-control']) }}

				{{ Form::select('exam_id', $exam_lists, $exam_id, ['class' => 'form-control']) }}	

				{{ Form::select('subject_id', $subject_lists, $subject_id, ['class' => 'form-control']) }}			

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->			

		<table class='table table-bordered'>

			<tr>
				<th>Academic Year</th>			
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th>Exam</th>
				<th>Subject</th>
				<th>Total Student</th>
				<th>View</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($config_marks as $config_mark)

				<tr class="{{ Esm::updatedRow('id', $config_mark->id) }}">
					<td>{{ $config_mark->academic_year }}</td>
					<td>{{ $config_mark->classe->name }}</td>
					<td>{{ $config_mark->department->name }}</td>
					<td>{{ $config_mark->section->name }}</td>
					<td>{{ $config_mark->exam->name }}</td>
					<td style='text-align: left'>{{ $config_mark->subject->name }}</td>
					<td>
						<?php
							$total_student = Mark::whereConfigmark_id($config_mark->id)->distinct('academicinfo_id')->count('academicinfo_id');
						?>
						{{ $total_student }}
					</td>
					<td><a href="{{ URL::route('exam.mark.show', $config_mark->id) }}" class='edt'><i class='fa fa-external-link'></i></a></td>					
					<td><a href="{{ URL::route('exam.mark.edit', $config_mark->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['exam.mark.destroy', $config_mark->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $config_mark->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $config_marks->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop