@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Username</th>			
				<th>School</th>
				<th>Role</th>
				<th>Status</th>	
			</tr>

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
			</tr>

		</table>

	</div> <!-- end panel -->

@stop