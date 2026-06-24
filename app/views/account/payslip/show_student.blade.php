@extends('account.layouts.default')
@section('content')
	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('account.payslip.student.download', $payslip->id) }}" class='btn btn-primary pull-right'><i class='fa fa-download'></i> Download</a>
		</p>
		{{-- <h5 style="text-align: right;color: green;">Showing {{$category_all->getFrom()}} to  {{$category_all->getTo()}} of {{$category_all->getTotal()}}</h5> --}}
        <p style="text-align: center;">{{$payslip->name}} Details</p>
        <table class='table table-bordered'>
			<tr>
				<th>SL</th>
				<th>Roll</th>
				<th>Name</th>
				{{-- <th>Photo</th> --}}
				<th>Academic Year</th>
				<th>Class</th>
				@if($payslip->payslip_type==1)
				<th>Paid Exam</th>
				@elseif($payslip->payslip_type==2)
				<th>Paid Month</th>
				@elseif($payslip->payslip_type==3)
				<th>Paid Year</th>
				@endif
				<th>Paid Amount</th>
				{{-- <th>Unpaid</th> --}}
			</tr>
			<?php
			$i=1;
			$total=0;	
			?>
			@foreach($account_student_fees as $account_student_fee)
				<tr>
					<td>{{$i++}}</td>
					<td>{{$account_student_fee->academicInfo->roll}}</td>
					<td style="text-align:left">{{ $account_student_fee->studentName->name }}</td>
					<td style="text-align:left">{{ $payslip->academic_year }}</td>
					{{-- <td>
						@if(isset($account_student_fee->studentName->photo))
							<img src="{{$account_student_fee->studentName->photo}}" width="60px">
						@endif
                    </td> --}}
					<td>{{ $account_student_fee->academicInfo->classe->name }}</td>
					<td>
                        <?php
                            $paid_total_amount=AccountStudentFee::where('student_id',$account_student_fee->student_id)
							->where('payslip_id',$payslip->id)
							->where('status',1)
                            ->sum('receive_amount');
                            $paid_months=AccountStudentFee::where('student_id',$account_student_fee->student_id)
							->where('payslip_id',$payslip->id)
							->where('status',1)
                            ->get();
						?>
						
						@if($payslip->payslip_type==1)
							@foreach($paid_months as $paid_month)
							
								<button type="type">{{$paid_month->examName->name}}</button>
							@endforeach
						@elseif($payslip->payslip_type==2)
							@foreach($paid_months as $paid_month)
							
								<button type="type">{{$paid_month->monthName->name}}</button>
							@endforeach
						@elseif($payslip->payslip_type==3)
							<button type="type">{{$payslip->academic_year}}</button>
						@endif
                    </td>
                    <td>{{$paid_total_amount}}</td>
					<?php $total+=$paid_total_amount?>
					{{-- <td>{{ $account_student_fee->total-$paid_total_amount}}</td> --}}
				</tr>
			@endforeach
			<tr>
				<td colspan="6">Total</td>
				<td>{{$total}}</td>
			</tr>
		</table>	

    </div>

        {{ HTML::script('js/jquery.min.js') }}
		{{ HTML::script('js/bootstrap.min.js') }}
		{{ HTML::script('js/bootstrap-datepicker.min.js') }}
		{{ HTML::script('js/app.js') }}
@stop