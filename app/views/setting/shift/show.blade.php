@extends('setting.layouts.default')

@section('content')

	@include('setting.shift.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Shift Id</th>			
				<th>Shift</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $shift->id) }}">
				<td>{{ $shift->id }}</td>
				<td>{{ $shift->name }}</td>					
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop