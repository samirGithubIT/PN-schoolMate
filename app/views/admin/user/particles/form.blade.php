<div class='form-group'>
	{{ Form::label('school_id', 'School', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		@if(isset($user))
			<?php $school_id = $user->school->id; ?>
		@else
			<?php $school_id = NULL; ?>
		@endif
		{{ Form::select('school_id', $school_lists, $school_id, ['class' => 'form-control']) }}
		{{ $errors->first('school_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('name', 'Username', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter username']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('role_id', 'Role', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		@if(isset($assigned_role))
			{{ Form::select('role_id', $roles_list, $assigned_role->role_id, ['class' => 'form-control']) }}
		@else
			{{ Form::select('role_id', $roles_list, NULL, ['class' => 'form-control']) }}
		@endif
	</div>
</div> <!-- end form-group -->

@if(!isset($user->id))

	<div class='form-group'>
		{{ Form::label('password', 'Password', ['class' => 'col-sm-2 align-r']) }}

		<div class='col-sm-10'>
			{{ Form::password('password', ['class' => 'form-control']) }}
			{{ $errors->first('password', '<i>:message</i>') }}
		</div>
	</div> <!-- end form-group -->

	<div class='form-group'>
		{{ Form::label('password_confirmation', 'Password Confirmation', ['class' => 'col-sm-2 align-r']) }}

		<div class='col-sm-10'>
			{{ Form::password('password_confirmation', ['class' => 'form-control']) }}
			{{ $errors->first('password_confirmation', '<i>:message</i>') }}
		</div>
	</div> <!-- end form-group -->

@endif	

@if(isset($user->id))
	{{ Form::hidden('id', $user->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->