@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Member Id</th>
				<th>Member Type</th>
				<th>Accession No</th>
				<th>Call No</th>
				<th>ISBN</th>
				<th>Title</th>
				<th>Issue Date</th>
				<th>Return Date</th>
				<th>Status</th>
			</tr>

			<tr class="{{ Study::updatedRow('id', $libcirculation->id) }}">
				<td>{{ $libcirculation->libmember_id }}</td>
				<td>{{ $libcirculation->libmember->libraryuser->user_type }}</td>
				<td>{{ $libcirculation->maccession->accession_no }}</td>
				<td>{{ $libcirculation->maccession->material->call_no }}</td>
				<td>{{ $libcirculation->maccession->material->isbn }}</td>
				<td>{{ $libcirculation->maccession->material->title }}</td>
				<td>{{ $libcirculation->issue_date }}</td>
				<td>{{ $libcirculation->return_date }}</td>
				<td>
					@if($libcirculation->status == 1)
						Issued
					@endif

					@if($libcirculation->status == 2)
						Returned
					@endif						
				</td>
			</tr>

		</table> <!-- end table -->

	</div> <!-- end pnl pnl-white -->

@stop