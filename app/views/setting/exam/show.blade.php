@extends('setting.layouts.default')

@section('content')

	@include('setting.exam.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Exam Id</th>			
				<th>Exam</th>
			</tr>

			<tr class="{{ Esm::updatedRow('id', $exam->id) }}">
				<td>{{ $exam->id }}</td>
				<td>{{ $exam->name }}</td>					
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop