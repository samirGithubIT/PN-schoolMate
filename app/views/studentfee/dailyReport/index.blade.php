@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Daily Payment Report</h4>
    </div>

    {{ Form::open(['route' => 'studentfee.dailyreport.search', 'method' => 'post']) }}
			
			<div class='form-group'>
				{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('academic_year', $year_lists, NULL, ['class' => 'form-control','onchange'=>'', 'required']) }}
					{{ $errors->first('academic_year', '<i>:message</i>') }}
				</div>
			</div>

    	<div class='form-group'>
				{{ Form::label('classe_id', 'Class', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'required']) }}
					{{ $errors->first('classe_id', '<i>:message</i>') }}
				</div>
			</div>

    	<div class='form-group'>
				{{ Form::label('from_date', 'Form Date', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('from_date', NULL, ['class' => 'form-control datepicker']) }}
					{{ $errors->first('from_date', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('to_date', 'To Date', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('to_date', NULL, ['class' => 'form-control datepicker']) }}
					{{ $errors->first('to_date', '<i>:message</i>') }}
				</div>
			</div>

			<div class='form-group'>
				<div class='col-sm-12' style='text-align: center'>
					{{ Form::submit('Submit', ['class' => 'btn btn-primary custom']) }}
				</div>	
			</div>

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop