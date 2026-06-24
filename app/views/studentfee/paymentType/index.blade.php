@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		
		<p>
			<a href="{{ URL::route('studentfee.paymentitle.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add Student Fee Title</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th style="width: 7%">Id</th>
				<th>Payment Type</th>	
				<th>Description</th>
				<th style="width: 10%">Edit</th>
				{{-- <th style="width: 5%">View</th>
				<th style='width: 9%'>SMS Count</th>
				<th style="width: 5%">Delete</th> --}}
			</tr>

			@foreach($studentfees as $studentfee)

				<tr class="{{ Esm::updatedRow('id', $studentfee->id) }}">
					<td>{{ $studentfee->id }}</td>
					<td class='align-l'>{{ $studentfee->title }}</td>	
					<td class='align-l'>{{ substr($studentfee->description, 0, 100) }}{{ strlen($studentfee->description) > 100 ? '.....' : '' }}</td>
					<td><a href="{{ URL::route('studentfee.paymentitle.edit', $studentfee->id) }}" class='edt'><i class='fa fa-pencil-square-o'></i></a></td>
					{{-- <td>{{ strlen($studentfee->content) }}</td>
					<td><a href="{{ URL::route('studentfee.studentsfee.show', $studentfee->id) }}" class='edt'><i class='fa fa-external-link'></i></a></td>
					<td>
						{{ Form::open(['route' => ['studentfee.studentsfee.destroy', $studentfee->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $studentfee->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td> --}}
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $studentfees->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop