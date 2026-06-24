<div class='form-group'>
	{{ Form::label('payment_head_title', 'Payment Head', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::text('payment_head_title', NULL, ['class' => 'form-control', 'placeholder' => 'Enter payment head']) }}
		{{ $errors->first('payment_head_title', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

<div class='form-group'>
	{{ Form::label('payment_description', 'Description', ['class' => 'col-sm-2 align-r']) }}

	<div class='col-sm-10'>
		{{ Form::textarea('payment_description', NULL, ['class' => 'form-control', 'placeholder' => 'Enter payment head description']) }}
		{{ $errors->first('payment_description', '<i>:message</i>') }}
	</div>
</div> <!-- end form-group -->

@if(isset($paymenthead->id))
	{{ Form::hidden('id', $paymenthead->id) }}	
@endif

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
	</div>
</div> <!-- end form-group -->