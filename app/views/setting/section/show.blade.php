@extends('setting.layouts.default')

@section('content')

	@include('setting.section.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Section Id</th>			
				<th>Section</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $section->id) }}">
				<td>{{ $section->id }}</td>
				<td>{{ $section->name }}</td>					
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop