<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('classe_id', 'Class:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'id' => 'classe_id']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('sms_status', 'Sent SMS:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('sms_status', $smslists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('sms_status', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('attendance_date', 'Date:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('attendance_date', NULL, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('attendance_date', '<i>:message</i>') }}
	</div>
</div>

<div class='form-group'>
	{{ Form::label('csv_file', 'CSV File:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::file('csv_file', NULL, ['class' => 'form-control']) }}
		{{ $errors->first('csv_file', '<i>:message</i>') }}
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		<p class='para-type-a'>
			CSV File Format Example: 
			<a href="{{ URL::route('attendance.csv.default') }}">Default Format</a>
		</p>
	</div>
</div> <!-- end form-group -->



<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->