<div class='form-group'>
	{{ Form::label('academic_year', 'Academic Year *', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('academic_year', $academic_years_list, NULL, ['class' => 'form-control', 'required']) }}
		{{ $errors->first('academic_year', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('classe_id', 'Class *', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'id' => 'class_id', 'required']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('department_id', 'Department', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('department_id', $department_lists, NULL, ['class' => 'form-control', 'id' => 'deptContent', 'required']) }}
		{{ $errors->first('department_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('section_id', 'Section', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ FOrm::select('section_id', $section_lists, NULL, ['class' => 'form-control', 'id' => 'section_content', 'required']) }}
		{{ $errors->first('section_id', '<i>:message</i>') }}
	</div> 
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('shift_id', 'Shift', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('shift_id', $shift_lists, NULL, ['class' => 'form-control', 'id' => 'shift_content', 'required']) }}
		{{ $errors->first('shift_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('payment_types_id', 'Payment Type *', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ FOrm::select('payment_types_id', $payment_lists, NULL, ['class' => 'form-control', 'id' => 'section_content', 'required']) }}
		{{ $errors->first('payment_types_id', '<i>:message</i>') }}
	</div> 
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('subject', 'Subject', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('subject_id', $subject_lists, NULL, ['class' => 'form-control', 'id' => 'subject_content']) }}
		{{ $errors->first('subject_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
	</div>
</div> {{-- end form-group --}}