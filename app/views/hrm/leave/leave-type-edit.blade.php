@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Leave Type</h4>
        </div>

		{{ Form::open(['route' => ['hrm.leave-type.update', $leave_type->id], 'method' => 'post']) }}

    	<div class='form-group'>
			{{ Form::label('name', 'Title', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('name', $leave_type->name, ['class' => 'form-control', 'placeholder' => 'Enter Leave Type']) }}
				{{ $errors->first('name', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			{{ Form::label('days', 'Days for Leave', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::number('days', $leave_type->days, ['class' => 'form-control', 'placeholder' => 'Days for Leave']) }}
				{{ $errors->first('days', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		{{ Form::hidden('id', $leave_type->id) }}

		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
				{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
			</div>
		</div> <!-- end form-group -->

    	{{ Form::close() }}    
	</div> <!-- end pnl -->
@stop