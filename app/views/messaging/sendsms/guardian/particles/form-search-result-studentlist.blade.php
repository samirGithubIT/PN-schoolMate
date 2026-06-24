{{ Form::select('academic_year', $year_lists, $academic_year, ['class' => 'form-control']) }}
{{ Form::select('class_id', $class_lists, $classe_id, ['class' => 'form-control', 'id' => 'classe_id']) }}
{{ Form::select('department_id', $department_lists, $department_id, ['class' => 'form-control', 'id' => 'department_content']) }}
{{ Form::select('section_id', $section_lists, $section_id, ['class' => 'form-control', 'id' => 'section_content']) }}
{{ Form::select('exam_id', $exam_lists, $exam_lists, ['class' => 'form-control', 'id' => 'exam_content']) }}
{{ Form::submit('Search', ['class' => 'btn btn-default', 'name' => 'search-studentlist']) }}