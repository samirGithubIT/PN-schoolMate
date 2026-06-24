@extends('setting.layouts.default')

@section('content')

	@include('setting.department.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.department.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Department</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Department Id</th>			
				<th>Department</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($departments as $department)

				<tr class="{{ Esm::updatedRow('id', $department->id) }}">
					<td>{{ $department->id }}</td>
					<td>{{ $department->name }}</td>					
					<td><a href="{{ URL::route('setting.department.edit', $department->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.department.destroy', $department->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $department->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $departments->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop