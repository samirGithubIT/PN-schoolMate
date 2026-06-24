<div class='form-group'>
	{{ Form::label('name', 'Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> 

<div class='form-group'>
	{{ Form::label('last_log_label', 'Last Log', ['class' => 'col-sm-2 align-r','id'=>'serial_label']) }}

	<div class='col-sm-10'>
		{{ Form::radio('last_log', '1') }}Yes
        {{ Form::radio('last_log', '0', true) }} No
	</div>
</div>



<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->   