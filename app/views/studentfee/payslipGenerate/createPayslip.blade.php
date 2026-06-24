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
	</div>

	<div class='pnl pnl-white'>
		{{ Form::open(['route' => 'studentfee.payslip.download', $academic_infos[0]->student_id, 'method' => 'post']) }}
		{{ Form::hidden('student_id', $academic_infos[0]->student_id) }}
		<div class='form-group'>
			<div class='col-sm-12'>
				<table class='table table-bordered'>
					<tr>
						<th>Payment Type</th>
						<th>Amount</th>
						<th>Payment Date</th>
					</tr>
					@foreach($paybills as $paybill)
						<tr>
							<td style="text-align: left;">{{ $paybill->payslip_name }} ({{ $paymonth }})</td>
							<td>{{ $paybill->total_amount }}</td>
							<td>{{ $paybill->payment_date }}</td>
						</tr>
					@endforeach
				</table>
			</div>
		</div>
		
		<div class='form-group'>
			<div class='col-sm-12 text-center'>
				{{ Form::submit('Download Slip', ['class' => 'btn btn-primary']) }}
			</div>	
		</div> <!-- end form-group -->

		{{ Form::close() }}
	</div>

@stop