@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('library.member.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Member</a>
			<a href="{{ URL::route('library.member.create') }}" class='btn btn-primary'><i class='fa fa-upload'></i> Upload Members From CSV</a>			
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'library.member.search', 'method' => 'post', 'class' => 'form-inline']) }}

				{{ Form::text('member_id', $member_id, ['class' => 'form-control', 'placeholder' => 'Enter member id']) }}

				{{ Form::text('full_name', $full_name, ['class' => 'form-control', 'placeholder' => 'Enter member name']) }}

				{{ Form::select('libraryuser_id', $libraryuser_lists, $libraryuser_id, ['class' => 'form-control']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->		

		<table class='table table-bordered'>

			<tr>
				<th style='width: 7%'>ID</th>
				<th>Name</th>
				<th>User Type</th>
				<th>Contact No</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($libmembers as $libmember)

				<tr class="{{ Study::updatedRow('id', $libmember->id) }}">
					<td>{{ $libmember->id }}</td>
					<td>{{ $libmember->full_name }}</td>
					<td>{{ $libmember->libraryuser->user_type }}</td>
					<td>{{ $libmember->contact_no }}</td>
					<td><a href="{{ URL::route('library.member.edit', $libmember->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['library.member.destroy', $libmember->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $libmember->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

			@endforeach

		</table> <!-- end table -->

		<div>
			<nav>
				{{ $libmembers->links() }}
			</nav>
		</div>	

	</div> <!-- end pnl pnl-white -->

@stop