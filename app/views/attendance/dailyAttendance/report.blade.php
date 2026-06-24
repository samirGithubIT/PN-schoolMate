@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class='search-filter'>
			{{ Form::open(['route' => 'attendance.report.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::select('section_id', $section_lists, NULL, ['class' => 'form-control']) }}

				{{ Form::select('shift_id', $shift_lists, NULL, ['class' => 'form-control']) }}		

				{{ Form::text('roll', NULL, ['class' => 'form-control', 'placeholder' => 'Enter roll no']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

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
				<th>Fourth Subject</th>
				<th>Report</th>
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
					<td>
						@if(FourthSubject::whereAcademicinfo_id($academic_info->id)->count() > 0)
							{{ Subject::whereId(FourthSubject::whereAcademicinfo_id($academic_info->id)->pluck('subject_id'))->pluck('short_name') }}
						@else
							None
						@endif
					</td>
					<td>
						<a href="{{ URL::route('attendance.report.show', $academic_info->id) }}" class='edt'><i class='fa fa-external-link'></i></a>
					</td>
				</tr>
			@endforeach

		</table>

		<div>
			<nav>
				{{ $academic_infos->links() }}
			</nav>
		</div>			

	</div> <!-- end panel -->

@stop