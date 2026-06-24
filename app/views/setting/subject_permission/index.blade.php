@extends('setting.layouts.default')

@section('content')
	<div class='pnl pnl-white'>
		<table class='table table-bordered'>

			<tr>
				<th>User Id</th>			
				<th>User Name</th>
				<th>Edit</th>
			</tr>

			@foreach($users as $user)
				<tr class="{{ Esm::updatedRow('id', $user->id) }}">
					<td>{{ $user->id }}</td>
					<td style='text-align: left'>{{ $user->name }}</td>							
					<td><a href="{{ URL::route('setting.subPermission.edit', $user->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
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