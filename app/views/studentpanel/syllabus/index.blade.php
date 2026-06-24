@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.syllabus.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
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