@extends('setting.layouts.default')

@section('content')

	@include('setting.parent_subject.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.parent_subject.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Parent Subject</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Parent Subject Id</th>			
				<th>Parent Subject</th>
				<th>Short Name</th>				
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($parent_subjects as $parent_subject)

				<tr class="{{ Esm::updatedRow('id', $parent_subject->id) }}">
					<td>{{ $parent_subject->id }}</td>
					<td>{{ $parent_subject->name }}</td>	
					<td>{{ $parent_subject->short_name }}</td>									
					<td><a href="{{ URL::route('setting.parent_subject.edit', $parent_subject->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.parent_subject.destroy', $parent_subject->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $parent_subject->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $parent_subjects->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop