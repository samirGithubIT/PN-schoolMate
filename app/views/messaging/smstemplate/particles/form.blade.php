<div class='form-group'>
	{{ Form::label('title', 'Title', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter sms template title']) }}
		{{ $errors->first('title', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('content', 'Content', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::textarea('content', NULL, ['class' => 'form-control', 'placeholder' => 'Enter sms template content']) }}
		{{ $errors->first('content', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($smstemplate->id))
	{{ Form::hidden('id', $smstemplate->id) }}	
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->