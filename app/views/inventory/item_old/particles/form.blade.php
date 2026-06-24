<div class='form-group'>
	{{ Form::label('name', 'Item Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter inventory item name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('shortname', 'Short Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('shortname', NULL, ['class' => 'form-control', 'placeholder' => 'Enter inventory item short name']) }}
		{{ $errors->first('shortname', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($inventory->id))
	{{ Form::hidden('id', $inventory->id) }}
@endif

<div class='col-sm-offset-2 col-sm-10'>
	{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
</div>