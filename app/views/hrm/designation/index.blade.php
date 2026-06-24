@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Designation</h4>
        </div>

		<p>
			<a href="{{ URL::route('hrm.designation.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add Designation</a>				
		</p> 

		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>Designation Title</th>
					<th>Edit</th>
					<th>Delete</th>
				</tr>
				@if(isset($designations))
				@foreach ($designations as $item)
				
				<tr class="">
					<td>{{$item->display_name}}</td>
					<td><a href="{{ URL::route('hrm.designation.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.designation.destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $item->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>

				@endforeach
				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop