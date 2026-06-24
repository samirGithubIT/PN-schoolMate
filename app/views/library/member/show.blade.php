@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th style='width: 7%'>ID</th>
				<th>Name</th>
				<th>User Type</th>
				<th>Contact No</th>
			</tr>

			<tr class="{{ Study::updatedRow('id', $libmember->id) }}">
				<td>{{ $libmember->id }}</td>
				<td>{{ $libmember->full_name }}</td>
				<td>{{ $libmember->libraryuser->user_type }}</td>
				<td>{{ $libmember->contact_no }}</td>
			</tr>

		</table> <!-- end table -->

	</div> <!-- end pnl pnl-white -->

@stop