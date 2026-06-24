<div class='form-group'>
	{{ Form::label('classe_id', 'Class', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::select('classe_id', $class_lists, NULL, ['class' => 'form-control', 'placeholder' => 'Enter pass name']) }}
		{{ $errors->first('classe_id', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('name', 'Pass Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter pass name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('percentage_pass_val', 'Passing value (%)', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('percentage_pass_val', NULL, ['class' => 'form-control', 'placeholder' => 'Enter passing percentage value']) }}
		{{ $errors->first('percentage_pass_val', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($pass_percentage->id))
	{{ Form::hidden('id', $pass_percentage->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div>