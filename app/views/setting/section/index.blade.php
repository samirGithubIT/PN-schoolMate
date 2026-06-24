@extends('setting.layouts.default')

@section('content')

	@include('setting.section.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.section.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Section</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Section Id</th>			
				<th>Section</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($sections as $section)

				<tr class="{{ Esm::updatedRow('id', $section->id) }}">
					<td>{{ $section->id }}</td>
					<td>{{ $section->name }}</td>					
					<td><a href="{{ URL::route('setting.section.edit', $section->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.section.destroy', $section->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $section->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $sections->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop