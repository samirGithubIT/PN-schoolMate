@extends('studentfee.payslipGenerate.default')

@section('content')

	<div class='pnl pnl-white'>

		<?php 
			$class_name = Classe::whereId($classe_id)->pluck('name'); 
			$department_name = Department::whereId($department_id)->pluck('name') == NULL ? 'None' : Department::whereId($department_id)->pluck('name');
			$section_name = Section::whereId($section_id)->pluck('name') == NULL ? 'None' : Section::whereId($section_id)->pluck('name');
			$shift_name = Shift::whereId($shift_id)->pluck('name') == NULL ? 'None' : Shift::whereId($shift_id)->pluck('name');
			$payment_name = PaymentType::whereId($payment_id)->pluck('title');
		?>	

    {{ Form::open(['route' => 'studentfee.payslipgenerate.store', 'method' => 'post']) }}

    {{ Form::hidden('academic_year', $academic_year) }}
		{{ Form::hidden('classe_id', $classe_id) }}
		{{ Form::hidden('department_id', $department_id) }}
		{{ Form::hidden('section_id', $section_id) }}
		{{ Form::hidden('shift_id', $shift_id) }}
		{{ Form::hidden('title', $payment_id) }}

		<div class='form-group'>
			<div class='col-sm-12'>
				<table class='table table-bordered'>

					<caption>
						Academic Year <span>{{ $academic_year }}</span>
						Class <span>{{ $class_name }}</span>
						Department <span>{{ $department_name }}</span>
						Section <span>{{ $section_name }}</span>
						Shift <span>{{ $shift_name }}</span>
						Payment Type <span>{{ $payment_name }}</span>
					</caption>

					<div class='form-group'>
						{{ Form::label('payslip_name', 'Payslip Name', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::text('payslip_name', NULL, ['class' => 'form-control payslipgenerate', 'placeholder' => 'Enter payslip name']) }}
							{{ $errors->first('payslip_name', '<i>:message</i>') }}
						</div>
					</div> <!-- end form-group -->

					<div class='form-group'>
						{{ Form::label('from_month', 'Payment Month', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::select('from_month', $formonth_lists, NULL, ['class' => 'form-control igoreElm payslipgenerate', 'placeholder' => 'Enter payslip name']) }}
							{{ $errors->first('from_month', '<i>:message</i>') }}
						</div>
					</div>
					
					<div class='form-group'>
						{{ Form::label('start_date', 'Start Date', ['class' => 'col-sm-2 align-r']) }}
						<div class='col-sm-10'>
							{{ Form::text('start_date', $start_date, ['class' => 'form-control datepicker payslipgenerate']) }}
							{{ $errors->first('start_date', '<i>:message</i>') }}
						</div>
					</div> <!-- end form-group -->
				
					<div class='form-group'>
						{{ Form::label('close_date', 'Close Date', ['class' => 'col-sm-2 align-r']) }}

						<div class='col-sm-10'>
							{{ Form::text('close_date', $close_date, ['class' => 'form-control datepicker payslipgenerate']) }}
							{{ $errors->first('close_date', '<i>:message</i>') }}
						</div>
					</div> <!-- end form-group -->					

					<tr> 
						<th style='width: 8%'>								
							<i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
						</th>
						<th style='width: 8%'>ID</th>
						<th>Payment Head</th>						
						<th style='width: 15%'>Amount</th>
					</tr>

					@foreach($paymentheads as $paymenthead)

						<tr>
							<td>{{ Form::checkbox('payment_head_id[]' . $paymenthead->id, $paymenthead->id, true, ['class' => 'action-type-a']) }}</td>
							<td>{{ $paymenthead->id }}</td>
							<td style='text-align: left'>{{ $paymenthead->payment_head_title }}</td>
							{{ Form::hidden('payment_head_id2[]', $paymenthead->id) }}
							<td>{{ Form::text('total_amount'.'-'.$paymenthead->id, NULL, ['class' => 'form-control', 'placeholder' => 'Amount']) }}</td>
						</tr>

					@endforeach

				</table>
			</div>
		</div> <!-- end form-group -->	

		<div class='form-group'>
			<div class='col-sm-12' style='text-align: center'>
				{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}
			</div>	
		</div> <!-- end form-group -->

    {{ Form::close() }}       

	</div> <!-- end pnl -->

@stop