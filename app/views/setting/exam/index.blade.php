@extends('setting.layouts.default')

@section('content')

	@include('setting.exam.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.exam.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Exam</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Exam Id</th>			
				<th>Exam</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($exams as $exam)

				<tr class="{{ Esm::updatedRow('id', $exam->id) }}">
					<td>{{ $exam->id }}</td>
					<td>{{ $exam->name }}</td>					
					<td><a href="{{ URL::route('setting.exam.edit', $exam->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.exam.destroy', $exam->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $exam->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $exams->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop