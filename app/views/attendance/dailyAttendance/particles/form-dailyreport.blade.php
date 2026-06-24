<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->   

<div class='form-group'>
	{{ Form::label('classe_id', 'Class', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'id' => 'classe_id']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('from_date', 'From Date', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('from_date', NULL, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('from_date', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('to_date', 'To Date', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('to_date', NULL, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('to_date', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
	</div>
</div>