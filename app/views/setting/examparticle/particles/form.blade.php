<div class='form-group'>
	{{ Form::label('name', 'Exam Particle Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter exam particle name']) }}
		{{ $errors->first('name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('short_name', 'Short Name', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('short_name', NULL, ['class' => 'form-control', 'placeholder' => 'Enter exam particle short name']) }}
		{{ $errors->first('short_name', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('total', 'Total Mark', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('total', NULL, ['class' => 'form-control', 'placeholder' => 'Enter exam particle total mark']) }}
		{{ $errors->first('total', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('pass', 'Pass Mark', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('pass', NULL, ['class' => 'form-control', 'placeholder' => 'Enter exam particle pass mark']) }}
		{{ $errors->first('pass', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($xmparticle->id))
	{{ Form::hidden('id', $xmparticle->id) }}
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->