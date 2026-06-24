@extends('book.layouts.default')

@section('content')

	<div class='pnl pnl-white'>		
		<p>
			<a href="{{ URL::route('book.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Create Book</a>
		</p>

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
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($books as $book)
			
				<tr class="{{ Esm::updatedRow('id', $book->id) }}">
					<td>{{ $book->id }}</td>
					<td style="text-align: left;">{{ $book->book_title }}</td>
					<td>{{ $book->academic_year }}</td>
					<td>{{ $book->classe->name }}</td>
					<td>{{ $book->department->name }}</td>
					<td>{{ $book->section->name }}</td>
					<td>{{ $book->shift->name }}</td>
					<td><a href="{{asset('/upload/books/'.$book->attachments)}}" download><i class="fa fa-download"></i></a></td>
					<td><a href="{{ URL::route('book.edit', $book->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					<td>
						{{ Form::open(['route' => ['book.destroy', $book->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $book->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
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