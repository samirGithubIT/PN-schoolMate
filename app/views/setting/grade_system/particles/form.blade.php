<div class='form-group'>
	{{ Form::label('name', 'Grade System Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter grade system name']) }}
		{{ $errors->first('name', '<i>:message</i>')}}
	</div>
</div> <!-- end form-group -->

@if(isset($grade_system->id))
	{{ Form::hidden('id', $grade_system->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->