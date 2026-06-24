@extends('setting.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Current Status</th>			
				<th>Action</th>
			</tr>

			<tr>
				<td>
					@if($school->studentpanel == 1)
						<h3 class='title-type-b'>Student panel is <span class='green'>opened</span></h3>
					@else
						<h3 class='title-type-b'>Student panel is <span class='red'>closed</span></h3>
					@endif
				</td>
				<td>
					@if($school->studentpanel == 1)
						{{ Form::open(['route' => ['setting.studentpanel.status', $school->id], 'method' => 'put', 'class' => 'inline']) }}
							{{ Form::hidden('studentpanel', 0) }}
							{{ Form::hidden('id', $school->id) }}
							{{ Form::submit('Closed', ['class' => 'btn btn-danger type-b']) }}
						{{ Form::close() }}
					@else
						{{ Form::open(['route' => ['setting.studentpanel.status', $school->id], 'method' => 'put', 'class' => 'inline']) }}
							{{ Form::hidden('studentpanel', 1) }}
							{{ Form::hidden('id', $school->id) }}
							{{ Form::submit('Open', ['class' => 'btn btn-success type-b']) }}
						{{ Form::close() }}							
					@endif
				</td>	
			</tr>

		</table>

	</div> <!-- end panel -->

@stop