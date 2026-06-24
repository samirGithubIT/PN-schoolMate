@extends('studentpanel.layouts.default')

@section('sidemenu')
	@include('studentpanel.book.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
		<table class='table table-bordered'>
			<tr>
				<th>Book ID</th>
				<th>Book Title</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th style="width: 5%">Shift</th>
				<th>Download</th>
			</tr>

			@foreach($books as $book)
			
				<tr class="{{ Esm::updatedRow('id', $book->id) }}">
					<td>{{ $book->id }}</td>
					<td style="text-align: left;">{{$book->book_description}}</td>
					<td>{{ $book->academic_year }}</td>
					<td>{{ $book->classe->name }}</td>
					<td>{{ $book->department->name }}</td>
					<td>{{ $book->section->name }}</td>
					<td>{{ $book->shift->name }}</td>
					<td><a href="{{asset('/upload/books/'.$book->attachments)}}" download><i class="fa fa-download"></i></a></td>

				</tr>
			@endforeach
		</table>

		<div>
			<nav>
				{{ $books->links() }}
			</nav>
		</div>

	</div> <!-- end panel -->

@stop