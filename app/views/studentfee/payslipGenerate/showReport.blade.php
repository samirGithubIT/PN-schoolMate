@extends('studentfee.layouts.default')

@section('content')
	<p>
		<a href="{{ URL::route('studentfee.paymentreport.download', $showreports[0]->student_id) }}" class='btn btn-primary'><i class='fa fa-download'></i>  Statement Download</a>
	</p>
	<div class='pnl pnl-white'>
		<h3>Student Info</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Student ID</th>
				<th>Student Name</th>
				<th>Class</th>
				<th>Section</th>
				<th>Year</th>
				<th>Class Roll</th>
			</tr>
			<tr>
				<td>{{ $academic_info->student_id }}</td>
				<td>{{ $academic_info->student->name }}</td>
				<td>{{ $academic_info->classe->name }}</td>
				<td>{{ $academic_info->section->name }}</td>
				<td>{{ $academic_info->academic_year }}</td>
				<td>{{ $academic_info->roll }}</td>
			</tr>
		</table>
	</div>
		
	<div class='pnl pnl-white'>
		<h3>Payment List</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Payment Type</th>
				<th>Month</th>
				<th>Date</th>
				<th>Amount</th>				
			</tr>	

			@foreach($showreports as $showreport)				
				<tr>
					<td style="text-align: left;">{{ $showreport->payslip_name }}</td>
					<td style="text-align: left;">{{ $showreport->pay_month }}</td>
					<td>{{ $showreport->payment_date }}</td>
					<td>{{ $showreport->amount }}</td>
				</tr>
			@endforeach
			<tr>
				<td colspan="2"><strong>Total Amount</strong></td>
				<td colspan="2"><strong>{{ $totalpayment }}</strong></td>
			</tr>
		</table>
		
	</div> <!-- end panel --> 

@stop