@extends('studentfee.layouts.default')

@section('content')
	
	<div class='pnl pnl-white'>
			
	    <h3 style="text-align: center;">
	    	<big style="color: green;">আপনার পেমেন্ট প্রক্রিয়া সফলভাবে সম্পন্ন হয়েছে ।</big> <br><br> <big>নিচের লিংক থেকে কনফার্মেশন স্লিপ ডাউনলোড করতে পারেন ।</big> <br><br>
	    	<p>
				<a href="{{ URL::route('studentfee.directpayment.download', [$paybills[0]->student_id,$paybills[0]->academic_year,$paybills[0]->payment_date] ) }}" class='btn custom btn-primary'><i class='fa fa-download'></i>  Download Statement</a>
			</p>
		</h3>

	</div> <!-- end pnl -->

@stop