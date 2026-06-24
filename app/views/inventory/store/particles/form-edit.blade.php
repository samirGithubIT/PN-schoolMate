<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', $store_result->name, ['class' => 'form-control']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group --> 