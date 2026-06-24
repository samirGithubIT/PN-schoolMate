@extends('setting.layouts.default')

@section('content')

	@include('setting.shift.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.shift.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Shift</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Shift Id</th>			
				<th>Shift</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($shifts as $shift)

				<tr class="{{ Esm::updatedRow('id', $shift->id) }}">
					<td>{{ $shift->id }}</td>
					<td>{{ $shift->name }}</td>					
					<td><a href="{{ URL::route('setting.shift.edit', $shift->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.shift.destroy', $shift->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $shift->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $shifts->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop