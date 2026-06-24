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
	{{ Form::label('department_id', 'Department', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control', 'id' => 'department_content']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('section_id', 'Section', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('section_id', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section_content']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('shift_id', 'Shift', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('shift_id', $shift_lists, NULL, ['class' => 'form-control', 'id' => 'shift_content']) }}
		{{ $errors->first('shift_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('roll', 'Roll', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('roll', NULL, ['class' => 'form-control', 'placeholder' => 'Enter roll no'])}}
		{{ $errors->first('roll', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter student name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('subject_id', 'Fourth Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('subject_id', $fourth_subject_lists, NULL, ['class' => 'form-control', 'id' => 'fourth_subject']) }}
		{{ $errors->first('subject_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>