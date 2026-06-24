<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, $current_year, ['class' => 'form-control']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('class', 'Class', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('classe_id', $classes_list, NULL, ['class' => 'form-control', 'id' => 'classe']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('department', 'Department', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('department_id', $departments_list, NULL, ['class' => 'form-control', 'id' => 'department_content']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->	    

<div class='form-group'>
	{{ Form::label('section', 'Section', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('section_id', $sections_list, NULL, ['class' => 'form-control', 'id' => 'section_content']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		

<div class='form-group'>
	{{ Form::label('exam', 'Exam', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('exam_id', $exams_list, NULL, ['class' => 'form-control', 'id' => 'exam_content']) }}
		{{ $errors->first('exam_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		 

<div class='form-group'>
	{{ Form::label('subject', 'Subject', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('subject_id', $subjects_list, NULL, ['class' => 'form-control', 'id' => 'subject_content']) }}
		{{ $errors->first('subject_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->		    	   	    		

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   	