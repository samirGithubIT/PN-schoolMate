@extends('studentfee.layouts.default')

@section('content')
	<div class='pnl pnl-white'>
		<h3>Payment Summary</h3>
		<table class='table table-bordered'>
			<thead>
				<tr>
					<th>Payment Info</th>
					<th>Total Paid Student</th>
					<th>Total Paid Amount</th>
					<th>Start Date</th>
					<th>End Date</th>
				</tr>
			</thead>
			<tr>
				<td><b>Academic Year:</b> {{ $paysliplists[0]->academic_year}} <b>Class:</b> {{ $paysliplists[0]->classe->name }}</td>
				<td>{{ $totalstudent }}</td>
				<td>{{ $paytotalfees }}</td>
				<td>{{ date('j-M-Y', strtotime($paysliplists[0]->start_date)) }}</td>
				<td>{{ date('j-M-Y', strtotime($paysliplists[0]->close_date)) }}</td>
			</tr>
		</table>
	</div>
		
	<div class='pnl pnl-white'>
		<h3>Payslip List</h3>
		<table id='datatable' class='table table-bordered'>
			<thead>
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
					<th>Edit</th>
					<th>Payslip</th>
				</tr>
			</thead>
			@foreach($paysliplists as $paysliplist)
				<?php 
					$academic_infos = AcademicInfo::whereAcademic_year($paysliplist->academic_year)
																				->whereStudent_id($paysliplist->student_id )										
																				->get();
																				
					$fee_amount = '';
					if($paysliplist->late_fees != 0) {
						$grandTotal = $paysliplist->total_amount + $paysliplist->late_fees;
						$fee_amount =  $grandTotal.'<br>[with late fee '.$paysliplist->late_fees.']';
					} else {
						$fee_amount = $paysliplist->total_amount;
					}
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
					<td>{{ $fee_amount }}</td>
					<td>{{ $paysliplist->status }}</td>					
					@if ($paysliplist->status == 'pending')
						<td><a href="{{ URL::route('studentfee.payslip_generate.editbill', $paysliplist->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>
					@else
						<td>--</td>
					@endif
					
					@if ($paysliplist->status == 'Paid')
					<td>
		        {{ Form::open(['route' => 'payslip.download', 'method' => 'post']) }}					
							{{ Form::hidden('student_id',  $paysliplist->student_id) }}
							{{ Form::hidden('payslip_titles_id', $paysliplist->payslip_titles_id) }}
							{{ Form::hidden('total_amount', $paysliplist->total_amount) }}
							{{ Form::hidden('scl_code', $paysliplist->scl_code) }}							
							{{ Form::submit('Download', ['class' => 'btn btn-success']) }}
						{{ Form::close() }}
	        </td>
					@elseif ($paysliplist->status == 'pending')
					<td>
						{{-- {{ Form::open(['method' => 'post', 'route' => ['studentfee.payslip_generate.paymentcash', $paysliplist->id]]) }}
							{{ Form::submit('Payment', ['class' => 'btn btn-primary']) }}
						{{ Form::close() }} --}}
					</td>                         
					@endif                       
				</tr>
			@endforeach
		</table>
	</div> <!-- end panel -->

@stop