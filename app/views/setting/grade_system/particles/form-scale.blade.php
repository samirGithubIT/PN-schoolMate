<div class='form-group'>
	{{ Form::label('gradesystem_id', 'Grade System Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('', $grade_system->name, ['class' => 'form-control', 'readonly' => true]) }}
		{{ Form::hidden('gradesystem_id', $grade_system->id) }}
		{{ $errors->first('gradesystem_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('letter_grade', 'Letter Grade', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('letter_grade', NULL, ['class' => 'form-control', 'placeholder' => 'Enter letter grade']) }}
		{{ $errors->first('letter_grade', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('grade_number', 'Grade Number (%)', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('grade_number', NULL, ['class' => 'form-control', 'placeholder' => 'Enter grade number']) }}
		{{ $errors->first('grade_number', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('point', 'Point', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('point', NULL, ['class' => 'form-control', 'placeholder' => 'Enter point']) }}
		{{ $errors->first('point', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('range_low', 'Range Low', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('range_low', NULL, ['class' => 'form-control', 'placeholder' => 'Enter range low']) }}
		{{ $errors->first('range_low', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('range_high', 'Range High', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('range_high', NULL, ['class' => 'form-control', 'placeholder' => 'Enter range high']) }}
		{{ $errors->first('range_high', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    

<div class='form-group'>
	{{ Form::label('gpa_low', 'GPA Low', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('gpa_low', NULL, ['class' => 'form-control', 'placeholder' => 'Enter gpa low']) }}
		{{ $errors->first('gpa_low', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('gpa_high', 'GPA High', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('gpa_high', NULL, ['class' => 'form-control', 'placeholder' => 'Enter gpa high']) }}
		{{ $errors->first('gpa_high', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	  

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->	  