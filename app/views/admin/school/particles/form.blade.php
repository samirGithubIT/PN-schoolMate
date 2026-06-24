<div class='form-group'>
	{{ Form::label('name', 'School Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter school name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('address', 'Address', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('address', NULL, ['class' => 'form-control', 'placeholder' => 'Enter school address']) }}
		{{ $errors->first('address', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('website', 'Website', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('website', NULL, ['class' => 'form-control', 'placeholder' => 'Enter website address']) }}
		{{ $errors->first('website', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('logo', 'School Logo', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::file('logo') }}
		{{ $errors->first('logo', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('highest_post', 'Highest Post', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('highest_post', NULL, ['class' => 'form-control', 'placeholder' => 'Enter highest post']) }}
		{{ $errors->first('highest_post', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('signature', 'Signature', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::file('signature') }}
		{{ $errors->first('signature', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('phone', 'Phone No', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('phone', NULL, ['class' => 'form-control', 'placeholder' => 'Enter school phone no']) }}
		{{ $errors->first('phone', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('database', 'Database', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('database', NULL, ['class' => 'form-control', 'placeholder' => 'Enter school database name']) }}
		{{ $errors->first('database', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('studentpanel_password', 'Student Panel Password', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('studentpanel_password', NULL, ['class' => 'form-control', 'placeholder' => 'Enter student panel password']) }}
		{{ $errors->first('studentpanel_password', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('sms_username', 'SMS Username', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('sms_username', NULL, ['class' => 'form-control', 'placeholder' => 'Enter sms username']) }}
		{{ $errors->first('sms_username', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('sms_password', 'SMS Password', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('sms_password', NULL, ['class' => 'form-control', 'placeholder' => 'Enter sms password']) }}
		{{ $errors->first('sms_password', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($school->id))
	{{ Form::hidden('id', $school->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->