<div class='form-group'>
	{{ Form::label('password', 'New Passowrd', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Enter new password']) }}
		{{ $errors->first('password', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('password_confirmation', 'Passowrd Confirmation', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::password('password_confirmation', ['class' => 'form-control', 'placeholder' => 'Confirm new password']) }}
		{{ $errors->first('password_confirmation', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($user->id))
	{{ Form::hidden('id', $user->id) }}
@endif	  

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>  