<div class='form-group'>
	{{ Form::label('name', 'Shift Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter shift name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($shift->id))
	{{ Form::hidden('id', $shift->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>