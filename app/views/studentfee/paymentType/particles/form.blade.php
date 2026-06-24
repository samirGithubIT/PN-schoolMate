<div class='form-group'>
	{{ Form::label('title', 'Payment Type', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter payment type']) }}
		{{ $errors->first('title', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('description', 'Description', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::textarea('description', NULL, ['class' => 'form-control', 'placeholder' => 'Enter payment type description']) }}
		{{ $errors->first('description', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($studentfee->id))
	{{ Form::hidden('id', $studentfee->id) }}	
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->