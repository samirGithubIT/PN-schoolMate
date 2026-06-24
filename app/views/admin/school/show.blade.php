@extends('admin.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>School Logo</th>
				<th>Name</th>
				<th>Address</th>
				<th>Website</th>				
				<th>Highest Post</th>
				<th>Signature</th>
				<th>Phone No</th>						
				<th>Database</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $school->id) }}">
				<td>
					@if(isset($school->logo) && $school->logo != '') 
						<img src="{{ $school->logo }}" alt="{{ $school->name }}" class='img-type-a'/>
					@endif
				</td>
				<td>{{ $school->name }}</td>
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
			</tr>

		</table>

	</div> <!-- end panel -->

@stop