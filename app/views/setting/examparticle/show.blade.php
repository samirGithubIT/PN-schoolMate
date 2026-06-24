@extends('setting.layouts.default')

@section('content')

	@include('setting.examparticle.particles.subMenu')

	<div class='pnl pnl-white'>

		<table class='table table-bordered'>

			<tr>
				<th>Exam Particle Name</th>			
				<th>Short Name</th>
				<th>Total</th>		
				<th>Pass</th>	
			</tr>

			<tr class="{{ Esm::updatedRow('id', $xmparticle->id) }}">
				<td>{{ $xmparticle->name }}</td>		
				<td>{{ $xmparticle->short_name }}</td>
				<td>{{ $xmparticle->total }}</td>
				<td>{{ $xmparticle->pass }}</td>
			</tr>	

		</table>

	</div> <!-- end panel -->

@stop