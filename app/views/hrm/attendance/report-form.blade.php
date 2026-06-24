@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Search Report</h4>
        </div>

        {{ Form::open(['route' => 'hrm.attendance.search.show', 'method' => 'post']) }}

    	<div class='form-group'>
			{{ Form::label('date', 'From Date', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('from_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
				{{ $errors->first('date', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->
    	<div class='form-group'>
			{{ Form::label('date', 'To Date', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('to_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
				{{ $errors->first('date', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
				{{ Form::submit('Search', ['class' => 'btn btn-primary']) }}
			</div>
		</div> <!-- end form-group -->

    	{{ Form::close() }}

		
	</div> <!-- end pnl -->
@stop