@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class='panel-heading'>
      <h4 class="panel-title">Payslip Download Form</h4>
    </div>

    {{ Form::open(['route' => 'studentfee.payslip.create', 'method' => 'post']) }}

    	<div class='form-group'>
				{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control','onchange'=>'', 'required']) }}
					{{ $errors->first('academic_year', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('classe_id', 'Class', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'id' => 'class_id', 'required']) }}
					{{ $errors->first('classe_id', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('department_id', 'Department', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control', 'id' => 'deptContent', 'required']) }}
					{{ $errors->first('department_id', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('section_id', 'Section', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('section_id', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section_content', 'required']) }}
					{{ $errors->first('section_id', '<i>:message</i>') }}
				</div> 
			</div>
			<div class='form-group'>
				{{ Form::label('shift_id', 'Shift', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('shift_id', $shift_lists, NULL, ['class' => 'form-control', 'id' => 'shift_content', 'required']) }}
					{{ $errors->first('shift_id', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('roll', 'Roll', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('roll', NULL, ['class' => 'form-control', 'placeholder' => 'Enter roll no']) }}
					{{ $errors->first('roll', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('start_date', 'From Date', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('start_date', NULL, ['class' => 'form-control datepicker']) }}
					{{ $errors->first('start_date', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('end_date', 'To Date', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('end_date', NULL, ['class' => 'form-control datepicker']) }}
					{{ $errors->first('end_date', '<i>:message</i>') }}
				</div>
			</div>

			<div class='form-group'>
				<div class='col-sm-offset-2 col-sm-10'>
					{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
				</div>
			</div>

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop