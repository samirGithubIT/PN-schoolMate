@extends('studentfee.payslipGenerate.default')

@section('content')

	<div class='pnl pnl-white'>

		{{ Form::model($psamount, ['route' => ['studentfee.payslip_generate.update', $psamount->id], 'method' => 'put']) }}

		<div class='form-group'>
			<div class='col-sm-12'>
				<table class='table table-bordered'>
					
					<div class='form-group'>
						{{ Form::label('from_month', 'Payment Month', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::select('from_month', $formonth_lists, NULL, ['class' => 'form-control']) }}
							{{ $errors->first('from_month', '<i>:message</i>') }}
						</div>
					</div>
					<div class='form-group'>
						{{ Form::label('start_date', 'Start Date', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::text('start_date', $psamount->start_date, ['class' => 'form-control datepicker payslipgenerate']) }}
							{{ $errors->first('start_date', '<i>:message</i>') }}
						</div>
					</div> {{-- end form-group --}}
				
					<div class='form-group'>
						{{ Form::label('close_date', 'Close Date', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::text('close_date', $psamount->close_date, ['class' => 'form-control datepicker payslipgenerate']) }}
							{{ $errors->first('close_date', '<i>:message</i>') }}
						</div>
					</div> {{-- end form-group --}}

					<tr> 
						<th style='width: 8%'>								
							<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAllPayslip(this)' name='toggleCheck' id='toggle-check' checked/>
						</th>
						<th style='width: 8%'>ID</th>
						<th>Payment Head</th>						
						<th style='width: 15%'>Amount</th>
					</tr>

					@foreach($paymentheads as $paymenthead)
					<?php
					$checked = '';
					if(isset($paymenthead->id)) :
						// check having the paymenthead particle in the payslip head
						$has_particle = PayslipHead::wherePayslip_title_id($psamount->id)->wherePayment_heads_id($paymenthead->id)->count();									
						if($has_particle > 0) :
							$checked = 'checked';
							$the_particle = PayslipHead::wherePayslip_title_id($psamount->id)->wherePayment_heads_id($paymenthead->id)->first();
						endif;
					endif;
					?>

					@if($checked == 'checked')	
						<tr>
							<td>{{ Form::checkbox('payment_head_id[]' . $paymenthead->id, $paymenthead->id, true, ['class' => 'action-type-a']) }}</td>
							<td>{{ $paymenthead->id }}</td>
							<?php $phtitle = PaymentHead::where('id', $the_particle->payment_heads_id)->pluck('payment_head_title'); ?>
							<td style='text-align: left'>{{ $phtitle }}</td>
							{{ Form::hidden('payment_head_id2[]', $paymenthead->id) }}
							<td>{{ Form::text('total_amount'.'-'.$paymenthead->id, $the_particle->head_amount, ['class' => 'form-control', 'placeholder' => 'Amount']) }}</td>
						</tr>
					@endif

					@if($checked == '')
						<tr>
							<td>{{ Form::checkbox('payment_head_id[]' . $paymenthead->id, $paymenthead->id, NULL, ['class' => 'action-type-a']) }}</td>
							<td>{{ $paymenthead->id }}</td>
							<td style='text-align: left'>{{ $paymenthead->payment_head_title }}</td>
							{{ Form::hidden('payment_head_id2[]', $paymenthead->id ) }}
							<td>{{ Form::text('total_amount'.'-'.$paymenthead->id, NULL, ['class' => 'form-control', 'readonly' => true, 'placeholder' => 'Amount']) }}</td>
						</tr>
					@endif
					@endforeach					
				</table>
			</div>
		</div> {{-- end form-group --}}

		{{-- {{ Form::hidden('id', $psamount->id) }} --}}

		<div class='form-group'>
			<div class='col-sm-12' style='text-align: center'>
				{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}
			</div>	
		</div> {{-- end form-group --}}

    {{ Form::close() }}       

	</div> {{-- end pnl --}}

@stop