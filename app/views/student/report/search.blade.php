@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class='search-filter'>
			{{ Form::open(['route' => 'student.report.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, Session::get('report_search_academic_year'), ['class' => 'form-control']) }}

				{{ Form::select('classe_id', $class_lists, Session::get('report_search_classe_id'), ['class' => 'form-control']) }}

				{{ Form::select('department_id', $department_lists, Session::get('report_search_department_id'), ['class' => 'form-control']) }}

				{{ Form::select('section_id', $section_lists, Session::get('report_search_section_id'), ['class' => 'form-control']) }}

				{{ Form::select('shift_id', $shift_lists, Session::get('report_search_shift_id'), ['class' => 'form-control']) }}		

				{{ Form::text('roll', Session::get('report_search_roll'), ['class' => 'form-control', 'placeholder' => 'Enter roll no']) }}

				{{ Form::submit('Search Report', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->				

		<table class='table table-bordered'>

			<tr>
				<th>Academic Year</th>	
				<th>Student Id</th>							
				<th>Student Name</th>
				<th>Class</th>	
				<th>Department</th>			
				<th>Shift</th>	
				<th>Section</th>	
				<th>Roll</th>
			</tr>

			@foreach($academic_infos as $academic_info)
				<tr class="{{ Esm::updatedRow('id', $academic_info->id) }}">
					<td>{{ $academic_info->academic_year }}</td>
					<td>{{ $academic_info->student_id }}</td>					
					<td style='text-align: left'>
						@if(isset($academic_info->student->name))
							{{ $academic_info->student->name }}
						@endif	
					</td>
					<td>{{ $academic_info->classe->name }}</td>	
					<td>{{ $academic_info->department->name }}</td>									
					<td>{{ $academic_info->shift->name }}</td>	
					<td>{{ $academic_info->section->name }}</td>	
					<td>{{ $academic_info->roll }}</td>
				</tr>
			@endforeach

		</table>
		
		<div style="margin-top: 10px;">	
			<a href="{{ URL::route('student.report.createReport') }}" class='btn btn-primary pull-right'><i class='fa fa-download'></i> Generate Report(exl)</a>	
		</div>

		<div class="text-center">
			<nav>
				{{ $academic_infos->links() }}
			</nav>
		</div>			

	</div> <!-- end panel -->

@stop