<div class='form-group'>
	{{ Form::label('name', 'Parent Subject Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter parent subject name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('short_name', 'Short Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('short_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter parent subject short name']) }}
		{{ $errors->first('short_name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($parent_subject->id))
	{{ Form::hidden('id', $parent_subject->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>