@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Add New Designation</h4>
        </div>

		{{ Form::open(['route' => 'hrm.designation.store', 'method' => 'post']) }}

    	<div class='form-group'>
			{{ Form::label('name', 'Title', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Designation Title']) }}
				{{ $errors->first('name', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			{{ Form::label('display_name', 'Display Title', ['class' => 'col-sm-2 align-r']) }}

			<div class='col-sm-10'>
				{{ Form::text('display_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Designation Display Title']) }}
				{{ $errors->first('display_name', '<i>:message</i>') }}
			</div>
		</div> <!-- end form-group -->

		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
				{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
			</div>
		</div> <!-- end form-group -->

    	{{ Form::close() }}    
	</div> <!-- end pnl -->
@stop