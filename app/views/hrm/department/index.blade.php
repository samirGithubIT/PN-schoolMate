@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Department</h4>
        </div>

		<p>
			<a href="{{ URL::route('hrm.department.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add Department</a>				
		</p> 

		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>Department Name</th>
					<th>Edit</th>
					<th>Delete</th>
				</tr>
				@if(isset($depts))
				@foreach ($depts as $item)
				
				<tr class="">
					<td>{{$item->display_name}}</td>
					<td><a href="{{ URL::route('hrm.department.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.department.destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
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