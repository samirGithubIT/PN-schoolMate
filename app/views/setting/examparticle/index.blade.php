@extends('setting.layouts.default')

@section('content')

	@include('setting.examparticle.particles.subMenu')

	<div class='pnl pnl-white'>

		<p>
			<a href="{{ URL::route('setting.examparticle.create') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Add New Exam Particle</a>
		</p>

		<table class='table table-bordered'>

			<tr>
				<th>Exam Particle Name</th>			
				<th>Short Name</th>
				<th>Total</th>		
				<th>Pass</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

			@foreach($xmparticles as $xmparticle)

				<tr class="{{ Esm::updatedRow('id', $xmparticle->id) }}">
					<td>{{ $xmparticle->name }}</td>		
					<td>{{ $xmparticle->short_name }}</td>
					<td>{{ $xmparticle->total }}</td>
					<td>{{ $xmparticle->pass }}</td>
					<td><a href="{{ URL::route('setting.examparticle.edit', $xmparticle->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['route' => ['setting.examparticle.destroy', $xmparticle->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $xmparticle->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>	

			@endforeach

		</table>

		<div>
			<nav>
				{{ $xmparticles->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop