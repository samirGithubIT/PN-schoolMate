@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.notice.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
		<table class='table table-bordered'>
			<tr>
				<th>Notice ID</th>
				<th>Notice Title</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th style="width: 5%">Shift</th>
				<th>View</th>
			</tr>

			@foreach($notices as $notice)
			
				<tr class="{{ Esm::updatedRow('id', $notice->id) }}">
					<td>{{ $notice->id }}</td>
					<td style="text-align: left;">{{ $notice->notice_title }}</td>
					<td>{{ $notice->academic_year }}</td>
					<td>{{ $notice->classe->name }}</td>
					<td>{{ $notice->department->name }}</td>
					<td>{{ $notice->section->name }}</td>
					<td>{{ $notice->shift->name }}</td>
					<td><a href="{{ URL::route('student.notice.view', $notice->id) }}" class='edt'><i class='fa fa-external-link'></i></a>
					</td>
				</tr>
			@endforeach
		</table>

		<div>
			<nav>
				{{ $notices->links() }}
			</nav>
		</div>

	</div> <!-- end panel -->

@stop