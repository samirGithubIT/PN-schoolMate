@extends('syllabus.layouts.default')

@section('content')

	<div class='pnl pnl-white'>		
		<p>
			<a href="{{ URL::route('syllabus.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Create Syllabus</a>
		</p>

		<table class='table table-bordered'>
			<tr>
				<th>Syllabus ID</th>
				<th>Syllabus Title</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th style="width: 5%">Shift</th>
				<th>Download</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($syllabuses as $syllabus)
			
				<tr class="{{ Esm::updatedRow('id', $syllabus->id) }}">
					<td>{{ $syllabus->id }}</td>
					<td style="text-align: left;">{{ $syllabus->syllabus_title }}</td>
					<td>{{ $syllabus->academic_year }}</td>
					<td>{{ $syllabus->classe->name }}</td>
					<td>{{ $syllabus->department->name }}</td>
					<td>{{ $syllabus->section->name }}</td>
					<td>{{ $syllabus->shift->name }}</td>
					<td><a href="{{asset('/upload/syllabus/'.$syllabus->attachments)}}" download><i class="fa fa-download"></i></a></td>
					<td><a href="{{ URL::route('syllabus.edit', $syllabus->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['syllabus.destroy', $syllabus->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $syllabus->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>
			@endforeach
		</table>

		<div>
			<nav>
				{{ $syllabuses->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop