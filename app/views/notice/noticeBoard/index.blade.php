@extends('notice.layouts.default')

@section('content')

	<div class='pnl pnl-white'>		
		<p>
			<a href="{{ URL::route('notice.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Create Notice</a>
		</p>

		<table class='table table-bordered'>
			<tr>
				<th>Notice ID</th>
				<th>Notice Title</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th style="width: 5%">Shift</th>
				<th>Edit</th>
				<th>Delete</th>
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
					<td><a href="{{ URL::route('notice.edit', $notice->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['notice.destroy', $notice->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $notice->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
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