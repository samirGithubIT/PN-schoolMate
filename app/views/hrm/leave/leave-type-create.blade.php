@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Leave Type</h4>
        </div>

		{{ Form::open(['route' => 'hrm.leave-type.store', 'method' => 'post']) }}

    	<div class='form-group'>
			{{ Form::label('name', 'Title', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Leave Type']) }}
				{{ $errors->first('name', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			{{ Form::label('days', 'Days for Leave', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::number('days', NULL, ['class' => 'form-control', 'placeholder' => 'Days for Leave']) }}
				{{ $errors->first('days', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
				{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
			</div>
		</div> <!-- end form-group -->

    	{{ Form::close() }}    
	</div> <!-- end pnl -->

	@if(isset($leave_types))
	  <div class='pnl pnl-white'>

	    <div class="panel-heading">
	            <h4 class="panel-title">All Leave Types</h4>
	        </div>

	        <table class='table table-bordered'>

			<tr>
				<th>Sl. No.</th>	
				<th>Leave Type Name</th>		
				<th>Leave Days</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>

	        <?php $i = 1; ?>
	        @foreach($leave_types as $item)
				<tr>
					<td>{{$i}}</td>
					<td>{{ $item->name}}</td>					
					<td>{{ $item->days}}</td>
					<td><a href="{{ URL::route('hrm.leave-type.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.leave-type.destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
			              {{ Form::hidden('id', $item->id) }}
			              <button type='submit' class='del'><i class='fa fa-trash'></i></button>
			            {{ Form::close() }}
					</td>
				</tr>
			<?php $i++; ?>
			@endforeach
		</table>
	  </div> <!-- end pnl -->
	  @endif
@stop