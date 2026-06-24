@extends('studentpanel.payfees.layouts.default')

@section('sidemenu')
	@include('studentpanel.payfees.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>			

    {{ Form::open(['route' => 'studentfees.submitayfees.store', 'method' => 'post']) }}

			{{ Form::hidden('student_id',  $payslip_bill[0]->student_id) }}
			{{ Form::hidden('payslip_titles_id', $payslip_bill[0]->payslip_titles_id) }}
			{{ Form::hidden('total_amount', $payslip_bill[0]->total_amount) }}
			{{ Form::hidden('scl_code', $payslip_bill[0]->scl_code) }}

			<div class="alert alert-info text-center">
				<h2 style="color:green;">After payment using TeleCash click submit button</h2><br>
				{{ Form::submit('Submit', ['class' => 'btn custom btn-primary']) }}
			</div><br>
    {{ Form::close() }}

		<div class="alert alert-warning text-center">
      <h4>অনুগ্রহ করে ৩, ৪ এবং ৫ নম্বর ধাপ খুবই সতর্কতার সাথে সফলভাবে সম্পন্ন করুন। অন্যথায় আপনার ভুলের জন্য কর্তৃপক্ষ দায়ী থাকবে না।</h4>
    </div><br>

    <h3 style="color:green;padding-left:30px;text-decoration:underline;">টাকা পরিশোধের নিয়মাবলীঃ</h3>
    <ul style="font-size:16px;">
      <ol>
        <li>Total Amount <b>{{ $payslip_bill[0]->total_amount }} Taka</b></li>
	      <li>Payment Type <strong>{{ $payslip_bill[0]->payslip_titles_id }}</strong></li>
	      <li>Institution Code <strong>{{ $payslip_bill[0]->scl_code }}</strong></li> 
	      <li>Payment Slip name <strong>{{ $payslip_bill[0]->payslip_name }}</strong></li>
	      <li>Student ID <strong>{{ $payslip_bill[0]->student_id }}</strong></li>
	    </ol>
    </ul>
	</div> <!-- end pnl -->

@stop