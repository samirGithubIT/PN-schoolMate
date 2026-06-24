@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('admin.user.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New User</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'admin.user.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}
				{{ Form::text('name', $name, ['class' => 'form-control', 'placeholder' => 'Enter username']) }}
				{{ Form::select('school_id', $school_lists, $school_id, ['class' => 'form-control']) }}
				{{ Form::select('status', $status_lists, $status, ['class' => 'form-control']) }}
				{{ Form::select('role_id', $role_lists, $role_id, ['class' => 'form-control']) }}
				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}
			{{ Form::close() }}
		</div> <!-- end search-filter -->

		<table class='table table-bordered'>

			<tr>
				<th>Username</th>			
				<th>School</th>
				<th>Role</th>
				<th>Status</th>	
				<th>Action</th>	
				<th>Edit</th>
				<th>Delete</th>
				<th style='width: 100px'>Reset Pass.</th>
			</tr>

			@foreach($users as $user)

				<tr class="{{ Esm::updatedRow('id', $user->id) }}">
					<td>{{ $user->name }}</td>
					<td>{{ $user->school->name }}</td>
					<td>
						@if(isset($user->assignedrole->role->name))
							{{ link_to_route('admin.role.show', $user->assignedrole->role->name, $user->assignedrole->role->id) }}
						@else
							None
						@endif
					</td>
					<td>{{ Esm::userStatus($user->status) }}</td>
					<td>
						@if($user->status == 0)
							{{ Form::open(['route' => ['admin.user.status', $user->id], 'method' => 'put', 'class' => 'inline']) }}
								{{ Form::hidden('status', 1) }}
								{{ Form::hidden('id', $user->id) }}
								{{ Form::submit('Active', ['class' => 'btn btn-success type-b']) }}
							{{ Form::close() }}
						@endif

						@if($user->status == 1)
							{{ Form::open(['route' => ['admin.user.status', $user->id], 'method' => 'put', 'class' => 'inline']) }}
								{{ Form::hidden('status', 0) }}
								{{ Form::hidden('id', $user->id) }}
								{{ Form::submit('Inactive', ['class' => 'btn btn-danger type-b']) }}
							{{ Form::close() }}
						@endif
					</td>
					<td><a href="{{ URL::route('admin.user.edit', $user->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['admin.user.destroy', $user->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $user->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
					<td><a href="{{ URL::route('admin.user.reset', $user->id) }}" class='action-type-a'><i class='fa fa-key'></i></a></td>
				</tr>

			@endforeach

		</table>

		<div>
			<nav>
				{{ $users->links() }}
			</nav>
		</div>			

	</div> <!-- end panel -->

@stop