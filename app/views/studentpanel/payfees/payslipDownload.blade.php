@extends('studentpanel.payfees.layouts.default')

@section('sidemenu')
	@include('studentpanel.payfees.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

    {{ Form::open(['route' => 'payslip.download', 'method' => 'post']) }}
			
			{{ Form::hidden('student_id',  $student_id) }}
			{{ Form::hidden('payslip_titles_id', $payslip_titles_id) }}
			{{ Form::hidden('total_amount', $total_amount) }}
			{{ Form::hidden('scl_code', $scl_code) }}
			
	    <h3 style="text-align: center;">
	    	<big style="color: green;">আপনার পেমেন্ট প্রক্রিয়া সফলভাবে সম্পন্ন হয়েছে ।</big> <br><br> <big>নিচের লিংক থেকে কনফার্মেশন স্লিপ ডাউনলোড করতে পারেন ।</big> <br><br>
		   	{{ Form::submit('Download Confirmation Slip', ['class' => 'btn custom btn-primary']) }}
			</h3>

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop