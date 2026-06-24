<div class='form-group'>
	{{ Form::label('payslip_titles_id', 'Payment Info', ['class' => 'col-sm-2 align-r']) }}
	<div class='col-sm-10'>
		{{ Form::select('payslip_titles_id', $payment_lists, NULL, ['class' => 'form-control', 'required']) }}
		{{ $errors->first('payslip_titles_id', '<i>:message</i>') }}
	</div>
</div> {{-- end form-group --}}

<div class='form-group'>
	<div class='col-sm-offset-2 col-sm-10'>
		{{ Form::submit('Next', ['class' => 'btn btn-primary']) }}
	</div>
</div> {{-- end form-group --}}