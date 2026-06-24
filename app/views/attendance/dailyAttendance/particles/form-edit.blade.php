<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, $academic_info->academic_year, ['class' => 'form-control']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('class', 'Class', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, $academic_info->classe_id, ['class' => 'form-control', 'id' => 'classe_id']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('department_id', 'Department', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('department_id', $department_lists, $academic_info->department_id, ['class' => 'form-control', 'id' => 'department_content']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('shift_id', 'Shift', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('shift_id', $shift_lists, $academic_info->shift_id, ['class' => 'form-control', 'id' => 'shift_content']) }}
		{{ $errors->first('shift_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    

<div class='form-group'>
	{{ Form::label('section_id', 'Section', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('section_id', $section_lists, $academic_info->section_id, ['class' => 'form-control', 'id' => 'section_content']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	 

<div class='form-group'>
	{{ Form::label('roll', 'Student Roll', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('roll', NULL, ['class' => 'form-control', 'placeholder' => 'Enter student roll no']) }}
		{{ $errors->first('roll', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	 

<div class='form-group'>
	{{ Form::label('name', 'Student Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', $academic_info->student->name, ['class' => 'form-control', 'placeholder' => 'Enter student name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->  

<div class="form-group">
	{{ Form::label('subject_id', 'Fourth Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('subject_id', $optional_subject_lists, $fourth_subject_id, ['class' => 'form-control', 'id' => 'fourth_subject']) }}
		{{ $errors->first('subject_id', '<i>:message</i>') }}
	</div>
</div>

{{ Form::hidden('id', $academic_info->id) }}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->