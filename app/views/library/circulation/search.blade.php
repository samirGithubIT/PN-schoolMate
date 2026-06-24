@extends('library.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('library.circulation.check') }}" class='btn btn-primary'><i class='fa fa-recycle'></i> Circulation</a>
		</p>

		<div class='search-filter'>
			{{ Form::open(['route' => 'library.circulation.search', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				{{ Form::select('status', $book_status_lists, $status, ['class' => 'form-control m-left-0']) }}

				{{ Form::text('libmember_id', $libmember_id, ['class' => 'form-control', 'placeholder' => 'Enter member id no']) }}

				{{ Form::text('accession_no', $accession_no, ['class' => 'form-control', 'placeholder' => 'Enter accession no']) }}

				{{ Form::text('call_no', $call_no, ['class' => 'form-control', 'placeholder'	=> 'Enter call no']) }}

				{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

			{{ Form::close() }}
		</div> <!-- end serach-filter -->			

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
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($libcirculations as $libcirculation)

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
					<td><a href="{{ URL::route('library.circulation.edit', $libcirculation->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['library.circulation.destroy', $libcirculation->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $libcirculation->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

			@endforeach

		</table> <!-- end table -->

		<div>
			<nav>
				{{ $libcirculations->links() }}
			</nav>
		</div>	

	</div> <!-- end pnl pnl-white -->

@stop