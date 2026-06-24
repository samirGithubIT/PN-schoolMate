@extends('studentfee.layouts.default')

@section('content')
	<div class='pnl pnl-white'>
		<h3>Payment Summary</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Payment Info</th>
				<th>Total Paid Student</th>
				<th>Total Paid Amount</th>
			</tr>
			<tr>
				<td><b>Academic Year:</b> {{ $paysliplists[0]->academic_year}} <b>Class:</b> {{ $paysliplists[0]->classe->name }}</td>
				<td>{{ $totalstudent }}</td>
				<td>{{ $paytotalfees }}</td>
			</tr>
		</table>
	</div>
		
	<div class='pnl pnl-white'>
		<h3>Payslip List</h3>
		<table class='table table-bordered'>
			<tr>
				<th>Student ID</th>
				<th>Class Roll</th>
				<th>Student Name</th>
				<th>Payslip Name</th>
				<th>Academic Year</th>
				<th>Class</th>
				<th>Department</th>
				<th>Section</th>
				<th>Shift</th>
				<th>Amount</th>
				<th>Status</th>
				<th>Payment Cash</th>
			</tr>	

			@foreach($paysliplists as $paysliplist)
				<?php 
					$academic_infos = AcademicInfo::whereAcademic_year($paysliplist->academic_year)
																				->whereStudent_id($paysliplist->student_id )										
																				->get();
				?>
				<tr>
					<td>{{ $paysliplist->student_id }}</td>
					<td>{{ $academic_infos[0]->roll }}</td>
					<td style="text-align: left;">{{ $paysliplist->student->name }}</td>
					<td style="text-align: left;">{{ $paysliplist->payslip_name }}</td>
					<td>{{ $paysliplist->academic_year }}</td>
					<td>{{ $paysliplist->classe->name }}</td>
					<td>{{ $paysliplist->department->name }}</td>
					<td>{{ $paysliplist->section->name }}</td>
					<td>{{ $paysliplist->shift->name }}</td>
					<td>{{ $paysliplist->total_amount }}</td>
					<td>{{ $paysliplist->status }}</td>
					@if ($paysliplist->status == 'Paid')
						<td>Paid</td>
					@elseif ($paysliplist->status == 'pending')
					<td>
						{{ Form::open(['method' => 'post', 'route' => ['studentfee.payslip_generate.paymentcash', $paysliplist->id]]) }}
							
							{{ Form::submit('Payment', ['class' => 'btn btn-primary']) }}

						{{ Form::close() }}
					</td>
					@endif
				</tr>
			@endforeach
		</table>
	</div> <!-- end panel -->

@stop