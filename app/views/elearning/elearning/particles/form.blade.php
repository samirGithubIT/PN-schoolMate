<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('classe_id', 'Class:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'id' => 'classe_id']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('department_id', 'Department:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control', 'id' => 'department_content']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('section_id', 'Section:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ FOrm::select('section_id', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section_content']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div> 
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('shift_id', 'Shift:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('shift_id', $shift_lists, NULL, ['class' => 'form-control', 'id' => 'shift_content']) }}
		{{ $errors->first('shift_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}



<div class='form-group'>
	{{ Form::label('video_title', 'Video Title:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('video_title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Video Title']) }}
		{{ $errors->first('video_title', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('video_description', 'Video Description:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::textarea('video_description', NULL, ['class' => 'form-control', 'rows' => 5, 'cols' => 20, 'placeholder' => 'Enter Video Description']) }}
		{{ $errors->first('video_description', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('status', 'Status:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('status', $status_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('status', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}


<div class='form-group'>
	{{ Form::label('link', 'Video Link:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('link', NULL, ['class' => 'form-control','placeholder' => 'Enter Video Link']) }}
		{{ $errors->first('link', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}


<div class='form-group'>
	{{ Form::label('attachments', 'Attachments:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::file('attachments', NULL, ['class' => 'form-control']) }}
		{{ $errors->first('attachments', '<i>:message</i>') }}
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		<p class='para-type-a'>You can upload mp4 file format only.</p>
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> {{-- end form-group --}}