@extends('studentfee.layouts.default')

@section('content')
	<p>
		<a href="{{ URL::route('studentfee.reportall.download', $showreports[0]->student_id) }}" class='btn btn-primary'><i class='fa fa-download'></i>  Statement Download</a>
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
				<th>Payslip Name</th>
				<th>Total Amount</th>
				<th>End Date</th>
				<th>Status</th>
				<th>Payment Date</th>
			</tr>

			@foreach($showreports as $showreport)
				<tr>
					<td style="text-align: left;">{{ $showreport->payslip_name }}</td>
					<td>{{ $showreport->total_amount }}</td>
					<td>{{ $showreport->close_date }}</td>
					<td>{{ $showreport->status }}</td>
					<td>
						@if($showreport->status == 'pending')
							Due
						@elseif($showreport->status == 'Paid')
							{{ $showreport->payment_date }}
						@endif
					</td>
				</tr>
			@endforeach
			<tr>
				<td><strong>Total Paid Amount</strong></td>
				<td><strong>{{ $totalpaid }}</strong></td>
				<td><strong>Total Due Amount</strong></td>
				<td><strong>{{ $totaldue }}</strong></td>
			</tr>
		</table>
		
	</div> <!-- end panel --> 

@stop