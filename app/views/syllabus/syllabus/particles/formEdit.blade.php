<div class='form-group'>
	{{ Form::label('start_date', 'Start Date:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('start_date', NULL, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('start_date', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('end_date', 'Close Date:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('end_date', NULL, ['class' => 'form-control datepicker']) }}
		{{ $errors->first('end_date', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('syllabus_title', 'Syllabus Title:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::text('syllabus_title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter Syllabus Title']) }}
		{{ $errors->first('syllabus_title', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	{{ Form::label('syllabus_description', 'Syllabus Description:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::textarea('syllabus_description', NULL, ['class' => 'form-control', 'rows' => 5, 'cols' => 20, 'placeholder' => 'Enter Syllabus Description']) }}
		{{ $errors->first('syllabus_description', '<i>:message</i>') }}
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
	{{ Form::label('attachments', 'Attachments:', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::file('attachments', NULL, ['class' => 'form-control']) }}
		{{ $errors->first('attachments', '<i>:message</i>') }}
	</div>
	<div class='col-sm-offset-2 col-sm-10'>
		<p class='para-type-a'>You can upload doc, docx, pdf, zip, jpeg, jpg, png file format only.</p>
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> {{-- end form-group --}}