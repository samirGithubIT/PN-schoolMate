@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('admin.school.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New School</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th rowspan='2'>School Logo</th>
				<th rowspan='2'>Name</th>
				<th rowspan='2'>Address</th>
				<th rowspan='2'>Website</th>				
				<th rowspan='2'>Highest Post</th>
				<th rowspan='2'>Signature</th>
				<th rowspan='2'>Phone No</th>						
				<th rowspan='2'>Database</th>	
				<th colspan='3'>Student Panel</th>
				<th colspan='2'>SMS</th>
				<th rowspan='2'>Edit</th>
				<th rowspan='2'>Delete</th>
			</tr>

			<tr>
				<th>Password</th>
				<th>Status</th>
				<th>Action</th>
				<th>Username</th>
				<th>Password</th>
			</tr>

			@foreach($schools as $school)

				<tr class="{{ Esm::updatedRow('id', $school->id) }}">
					<td>
						@if(isset($school->logo) && $school->logo != '') 
							<img src="{{ $school->logo }}" alt="{{ $school->name }}" class='img-type-a'/>
						@endif
					</td>
					<td class='align-l'>{{ $school->name }}</td>
					<td>{{ $school->address }}</td>
					<td>{{ $school->website }}</td>					
					<td>{{ $school->highest_post }}</td>
					<td>
						@if(isset($school->signature) && $school->signature != '') 
							<img src="{{ $school->signature }}" alt="{{ $school->highest_post }}"  class='img-type-a'/>
						@endif
					</td>
					<td>{{ $school->phone }}</td>
					<td>{{ $school->database }}</td>
					<td>{{ $school->studentpanel_password }}</td>
					@if($school->studentpanel == 1)
						<td>Open</td>
						<td>
							{{ Form::open(['route' => ['admin.school.studentpanel', $school->id], 'method' => 'put', 'class' => 'inline']) }}
								{{ Form::hidden('studentpanel', 0) }}
								{{ Form::hidden('id', $school->id) }}
								{{ Form::submit('Closed', ['class' => 'btn btn-danger type-b']) }}
							{{ Form::close() }}
						</td>
					@else
						<td>Closed</td>
						<td>
							{{ Form::open(['route' => ['admin.school.studentpanel', $school->id], 'method' => 'put', 'class' => 'inline']) }}
								{{ Form::hidden('studentpanel', 1) }}
								{{ Form::hidden('id', $school->id) }}
								{{ Form::submit('Open', ['class' => 'btn btn-success type-b']) }}
							{{ Form::close() }}							
						</td>
					@endif	
					<td>{{ $school->sms_username }}</td>
					<td>{{$school->sms_password }}</td>					
					<td><a href="{{ URL::route('admin.school.edit', $school->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['admin.school.destroy', $school->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $school->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

			@endforeach

		</table>

		<div>
			<nav>
				{{ $schools->links() }}
			</nav>
		</div>			

	</div> <!-- end panel -->

@stop