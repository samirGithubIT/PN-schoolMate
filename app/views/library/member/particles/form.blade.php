<div class='form-group'>
	{{ Form::label('libraryuser_id', 'User Type', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('libraryuser_id', $libraryuser_lists, NULL, ['class' => 'form-control']) }}
		{{ $errors->first('libraryuser_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('full_name', 'Full Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('full_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter full name']) }}
		{{ $errors->first('full_name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('date_of_birth', 'Date Of Birth', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('date_of_birth', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter date of birth']) }}
		{{ $errors->first('date_of_birth', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('contact_no', 'Contact No', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('contact_no', NULL, ['class' => 'form-control', 'placeholder' => 'Enter contact no']) }}
		{{ $errors->first('contact_no', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('gender', 'Gender', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10 checkbox-group'>
		<p>
			{{ Form::radio('gender', 1, true, ['class' => 'form-control']) }} Male
		</p>
		
		<p>
			{{ Form::radio('gender', 2, false, ['class' => 'form-control']) }} Female
		</p>
		
		{{ $errors->first('gender', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($libmember->id))
	{{ Form::hidden('id', $libmember->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->