@extends('setting.layouts.default')

@section('content')

	@include('setting.pass_percentage.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.pass_percentage.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Passing Percentage Value</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Class</th>
				<th>Pass Name</th>
				<th>Passing percentage Value</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($pass_percentages as $pass_percentage)

				<tr class="{{ Esm::updatedRow('id', $pass_percentage->id) }}">
					<td style='text-align: left'>{{ $pass_percentage->classe->name }}</td>
					<td>{{ $pass_percentage->name }}</td>	
					<td>{{ $pass_percentage->percentage_pass_val . '%' }}</td>									
					<td><a href="{{ URL::route('setting.pass_percentage.edit', $pass_percentage->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.pass_percentage.destroy', $pass_percentage->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $pass_percentage->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $pass_percentages->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop