		{{ Form::text('particulars', NULL, ['class' => 'form-control','placeholder'=>'particulars','required'=>'required']) }}
		{{ Form::select('year',$year_array, NULL, ['class' => 'form-control','required'=>'required']) }}

		{{ Form::select('month',$month_array, NULL, ['class' => 'form-control','required'=>'required']) }}

		{{-- {{ Form::text('date', NULL, ['class' => 'form-control date','placeholder'=>'Payment date','required'=>'required']) }} --}}
		<input type="date" name="date" class="form-control" placeholder="Payment date" required />
		{{ Form::submit('Search', ['class' => 'btn btn-default']) }}

