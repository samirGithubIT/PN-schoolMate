@extends('studentfee.layouts.default')

@section('content')
	
	<div class='form-group'>
		<div class='col-sm-12'>
			<div class='pnl pnl-white'>
				<h3>Student Info</h3>
				<table class='table table-bordered'>
					<tr>
						<th>Year</th>
						<th>Student ID</th>
						<th>Student Name</th>
						<th>Class</th>
						<th>Section</th>
						<th>Shift</th>
						<th>Class Roll</th>
					</tr>
					<tr>
						<td>{{ $academic_infos[0]->academic_year }}</td>
						<td>{{ $academic_infos[0]->student_id }}</td>
						<td>{{ $academic_infos[0]->student->name }}</td>
						<td>{{ $academic_infos[0]->classe->name }}</td>
						<td>{{ $academic_infos[0]->section->name }}</td>
						<td>{{ $academic_infos[0]->shift->name }}</td>
						<td>{{ $academic_infos[0]->roll }}</td>
					</tr>
				</table>
			</div>
		</div>
	</div> <!-- end form-group -->

	<div class='pnl pnl-white'>
		{{ Form::open(['route' => 'studentfee.directpayment.store', 'method' => 'post']) }}
		<div class='form-group'>
			<div class='col-sm-12'>
				<table class='table table-bordered'>
					<tr>
						<th>ID</th>
						<th>Payment Type</th>
						<th>Amount</th>
					</tr>

					@if(count($paybills) > 0 )
						@foreach($paybills as $paybill)
							<tr>
								<td>{{ $paybill->id }}</td>
								<td style="text-align: left;">{{ $paybill->title }}</td>
								<td style="width: 15%">{{ Form::text('total_amount'.'-'.$paybill->id, $paybill->total_amount, ['class' => 'form-control', 'placeholder' => 'Amount']) }}</td>
							</tr>
						@endforeach
					@else
						@foreach($paymenttypes as $paymenttype)
							<tr>
								<td>{{ $paymenttype->id }}</td>
								<td style="text-align: left;">{{ $paymenttype->title }}</td>
								<td style="width: 15%">{{ Form::text('total_amount'.'-'.$paymenttype->id, NULL, ['class' => 'form-control', 'placeholder' => 'Amount']) }}</td>
							</tr>
						@endforeach
					@endif
				</table>
			</div>
		</div>
		
		<div class='form-group'>
			<div class='col-sm-12 text-center'>
				{{ Form::submit('Save & Download Slip', ['class' => 'btn custom btn-primary']) }}
			</div>	
		</div> <!-- end form-group -->

		{{ Form::close() }}
	</div>

@stop