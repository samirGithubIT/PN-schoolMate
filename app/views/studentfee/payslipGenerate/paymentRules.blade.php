@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<h2 style="color:green;padding-left:30px;text-decoration:underline;"><strong> Class: {{ $payslbill->classe->name }}</strong> টাকা পরিশোধের নিয়মাবলীঃ</h2>
    <ul style="font-size:16px;">
      <ol>
        <li>Go > Telecash payment> Education Payment System</li>
	      <li>Type Institution code: <strong>{{ $payslbill->scl_code }}</strong></li>
	      <li>Type Student ID: "Type your student id" </li> 
	      <li>Type Payment Type <strong>{{ $paysliplists[0]->id }}</strong></li>
	      <li>Type From Month  <strong>{{ date('m', strtotime($paysliplists[0]->start_date)) }}</strong></li>
	      <li>Type From Year : <strong>{{ date('Y', strtotime($paysliplists[0]->start_date)) }}</strong></li>
	      <li>Type To Month: <strong>{{ date('m', strtotime("+1 months", strtotime($paysliplists[0]->close_date)) ) }}</strong></li>
	      <li>Type To Year: <strong>{{ date('Y', strtotime($paysliplists[0]->close_date)) }}</strong></li>
	      <li>Type amount: <strong>{{ $paysliplists[0]->total_amount }}</strong></li>
	      <li>Type your Own Telecash secret password and send.</li>
	      <li>Payment Successfully Completed</li>
	    </ol>
    </ul>
	</div> <!-- end pnl --> 

@stop