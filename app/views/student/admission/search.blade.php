@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('student.admission.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> New Admission</a>
			<a href="{{ URL::route('student.admission.csv') }}" class='btn btn-primary'><i class='fa fa-upload'></i> New Admission(CSV)</a>
			<a href="#" class='btn btn-primary'><i class='fa fa-upload'></i> New Admission(Excel)</a>	
		</p> 

		<div class='search-filter'>
			{{ Form::open(['route' => 'student.admission.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('academic_year', $year_lists, $academic_year, ['class' => 'form-control']) }}

				{{ Form::select('classe_id', $class_lists, $classe_id, ['class' => 'form-control']) }}

				{{ Form::select('department_id', $department_lists, $department_id, ['class' => 'form-control']) }}

				{{ Form::select('section_id', $section_lists, $section_id, ['class' => 'form-control']) }}

				{{ Form::select('shift_id', $shift_lists, $shift_id, ['class' => 'form-control']) }}		

				{{ Form::text('roll', $roll, ['class' => 'form-control', 'placeholder' => 'Enter roll no']) }}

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
				<th>Password</th>			
				<th>Edit</th>
				<th>Delete</th>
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
					<td><a href="{{ URL::route('student.admission.password', $academic_info->id) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>
					<td><a href="{{ URL::route('student.admission.edit', $academic_info->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['student.admission.destroy', $academic_info->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $academic_info->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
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