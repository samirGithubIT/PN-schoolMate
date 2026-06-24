<div class='form-group'>
	{{ Form::label('student_id', 'Student ID', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('student_id', $academic_info->student_id, ['class' => 'form-control', 'disabled' => 'disabled'])}}
		{{ Form::hidden('student_id', $academic_info->student_id) }}
		{{ $errors->first('student_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('name', 'Student Name', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('name', $academic_info->student->name, ['class' => 'form-control', 'disabled' => 'disabled'])}}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('password', 'Password', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('password', NULL, ['class' => 'form-control', 'placeholder' => 'Enter student password']) }}
		{{ $errors->first('password', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>