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
		{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control', 'id' => 'dept_content']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('section_id', 'Section', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ FOrm::select('section_id', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section_content']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div> 
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('exam_id', 'Exam', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('exam_id', $exam_lists, NULL, ['class' => 'form-control', 'id' => 'exam_content']) }}
		{{ $errors->first('exam_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('type', 'Tabulation Sheet Type', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		{{-- <p>
			{{ Form::radio('type', 1) }} Mark Based
		</p>

		<p>
			{{ Form::radio('type', 3) }} GPA Based
		</p> --}}	

		<p>
			{{ Form::radio('type', 5) }} Both
		</p>		    			    			
	</div>

	<div class='col-sm-offset-2 col-sm-10'>
		{{ $errors->first('type', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Process', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->