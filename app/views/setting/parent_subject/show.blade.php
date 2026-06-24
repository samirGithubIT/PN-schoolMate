@extends('setting.layouts.default')

@section('content')

	@include('setting.subject.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Parent Subject Id</th>			
				<th>Parent Subject</th>
				<th>Short Name</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $parent_subject->id) }}">
				<td>{{ $parent_subject->id }}</td>
				<td>{{ $parent_subject->name }}</td>
				<td>{{ $parent_subject->short_name }}</td>									
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop