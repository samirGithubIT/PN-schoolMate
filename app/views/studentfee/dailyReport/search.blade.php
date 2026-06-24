@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<h3 class="text-center">Daily Payment Report</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Student Name</th>
				<th>Student ID</th>
				<th style="width: 5%">Roll</th>
				<th>Payslip Name</th>
				<th>Total Amount</th>
				<th>Payment Date</th>
			</tr>

			@foreach($dailyreports as $dailyreport)
				<tr>
					<td>{{ $academic_year }}</td>
					<td>{{ $dailyreport->classe->name }}</td>
					<td style="text-align: left;">{{ $dailyreport->student->name }}</td>
					<td>{{ $dailyreport->student_id }}</td>
					<td>{{ $dailyreport->roll }}</td>
					<td style="text-align: left;">{{ $dailyreport->payslip_name }}</td>
					<td>{{ $dailyreport->total_amount }}</td>
					<td>{{ date('j-M-Y', strtotime($dailyreport->payment_date)) }}</td>
				</tr>
			@endforeach
			<tr>
				<td colspan="2"><strong>Total Paid Student</strong></td>
				<td><strong>{{ $paid_student }}</strong></td>
				<td colspan="3"><strong>Total Amount</strong></td>
				<td><strong>{{ $total }}</strong></td>
				<td>
					{{ Form::open(['method' => 'post', 'route' => ['studentfee.dailyreport.download']]) }}
						{{ Form::submit('Download', ['class' => 'btn btn-primary custom']) }}
					{{ Form::close() }}
				</td>
			</tr>
		</table>
	</div> <!-- end panel -->

@stop