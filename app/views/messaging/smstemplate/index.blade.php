@extends('messaging.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('messaging.smstemplate.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add SMS Template</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th style='width: 5%'>Id</th>
				<th style='width: 15%'>Title</th>	
				<th>SMS Template Description</th>
				<th>Characters</th> 
				<th style='width: 9%'>SMS Count</th>									
				<th style='width: 5%'>Edit</th>
				<th style='width: 5%'>Delete</th>
			</tr>

			@foreach($smstemplates as $smstemplate)

				<tr class="{{ Esm::updatedRow('id', $smstemplate->id) }}">
					<td>{{ $smstemplate->id }}</td>
					<td class='align-l'>{{ $smstemplate->title }}</td>	
					<td class='align-l'>{{ $smstemplate->content }}</td>
					<td>{{ strlen($smstemplate->content) }}</td>
					<td>{{ ceil(strlen($smstemplate->content)/160) }}</td>						
					<td><a href="{{ URL::route('messaging.smstemplate.edit', $smstemplate->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['messaging.smstemplate.destroy', $smstemplate->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $smstemplate->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $smstemplates->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop