@extends('setting.layouts.default')

@section('content')

	@include('setting.department.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Department Id</th>			
				<th>Department</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $department->id) }}">
				<td>{{ $department->id }}</td>
				<td>{{ $department->name }}</td>					
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop