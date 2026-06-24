@extends('studentfee.layouts.default')

@section('content')

	{{-- @include('setting.class.particles.subMenu') --}}

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Id</th>			
				<th>Title</th>
				<th>Description</th>				
			</tr>

			<tr class="{{ Esm::updatedRow('id', $studentfee->id) }}">
				<td>{{ $studentfee->id }}</td>
				<td>{{ $studentfee->title }}</td>					
				<td>{{ $studentfee->description }}</td>																								
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop