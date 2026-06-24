@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Fee Collection Search Form</h4>
        </div>

		<div class='search-filter'>
			{{ Form::open(['route' => 'account.account_fee_collection.store', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

				@include('account.fee_collection.particles.form') 	    	

			{{ Form::close() }}
		</div> 
		<div class="container-fluid" style="margin-top:30px; background-color:#f3f3f3;padding:20px 20px">
			<div class="row">
				<div class="col-md-4">
					<div class="student-image" style="width:150px; margin: 0 auto">
                        {{-- <img src="{{asset('upload/logo/logo.jpg')}}" width="100px"  height="auto" /> --}}
                        <img src="{{$student->student->photo->photo}}" width="100px"  height="auto" />
					</div>
					<div class="student-info" style="width:100%;margin-top:10px;">
						<table class="table table-striped" width=100%>
							<tr>
								<td>Name</td>
								<td>:</td>
								<td>{{$student->student->name}}</td>
							</tr>
							<tr>
								<td>Roll</td>
								<td>:</td>
								<td>{{$student->roll}}</td>
							</tr>
							<tr>
								<td>Class</td>
								<td>:</td>
								<td>{{$student->classe->name}}</td>
							</tr>
						</table>

					</div>
				</div>
				<div class="col-md-4">
					<h5 class="text-center">Payslip Name: {{$payslip->name}}</h5>
					{{ Form::open(['route' => 'account.account_fee_collection.store', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}

					{{ Form::hidden('payslip_id', $payslip_id, ['class' => 'form-control']) }}
					{{ Form::hidden('payslip_type', $payslip->payslip_type, ['class' => 'form-control']) }}
					{{ Form::hidden('academic_year', $academic_year, ['class' => 'form-control']) }}
					{{ Form::hidden('student_id', $student->student_id, ['class' => 'form-control']) }}
					{{ Form::hidden('classe_id', $student->classe_id, ['class' => 'form-control']) }}
					{{ Form::hidden('department', $student->department_id, ['class' => 'form-control']) }}
					{{ Form::hidden('roll', $student->roll, ['class' => 'form-control']) }}
					
					<table class="table table-striped">
					<?php
					$paySlipDetailTotal=0;
					?>
					@foreach ($payslip_details as $payslip_detail)
					
					<tr>
						<td>
							{{ Form::checkbox('sector[]', $payslip_detail->account_sector_id, true,['class' => 'check-box'])}}
						</td>
						<td style="text-align:left;">{{$payslip_detail->payslipName->name}}</td>
						<td style="text-align:right;">
							{{ Form::text('amount_'.$payslip_detail->account_sector_id, $payslip_detail->amount, ['class' => 'form-control text-right coa-amount','id'=>'amount_'.$payslip_detail->account_sector_id]) }}
						</td>
						<?php
						$paySlipDetailTotal+=$payslip_detail->amount;
						?>
					</tr>
						
					@endforeach
					{{-- <tr>
						<td>
						</td>
						<td style="text-align:left;">Late Fee</td>
						<td style="text-align:right">
							{{ Form::text('lateFee', null, ['class' => 'form-control text-right','id'=>'lateFee']) }}
						</td>
					</tr> --}}
					<tr>
						<td colspan="2"><b>Total</b></td>
						<td style="text-align:right">
							{{ Form::hidden('total-hidden', $paySlipDetailTotal, ['class' => 'form-control text-right','readonly'=>true,'id'=>'total-hidden']) }}
							{{ Form::text('total', $paySlipDetailTotal, ['class' => 'form-control text-right','readonly'=>true,'id'=>'total']) }}
						</td>
					</tr>
					<tr>
						<td colspan="2">Comments</td>
						<td>
							{{ Form::textarea('comment', null, ['class' => 'form-control','cols'=>20,'rows'=>'1']) }}

						</td>
					</tr>
					</table>
					

				</div>

				<div class="col-md-4">
					
					@if($payslip->payslip_type==1)
					<h5 class="text-center">Exams</h5>
					@elseif($payslip->payslip_type==2)
					<h5 class="text-center">Months</h5>
					@elseif($payslip->payslip_type==3)
					<h5 class="text-center">Year</h5>
					@endif
					
					<table class="table table-striped">

						@foreach ($student_month as $month)
							<tr>
								<td>
									@if($month->status==0)
										@if($payslip->payslip_type==1)
										{{ Form::checkbox('months[]', $month->exam, false) }}
										@elseif($payslip->payslip_type==2)
										{{ Form::checkbox('months[]',$month->month, false) }}
										@elseif($payslip->payslip_type==3)
										{{ Form::checkbox('months[]', $month->academic_year, false) }}
										@endif

									@else 
									<i class="fa fa-check text-success"></i>
									@endif
									
								</td>
								<td align="left">
									@if($payslip->payslip_type==1)
									<button type="button">{{$month->examName->name}}</button>
									@elseif($payslip->payslip_type==2)
									<button type="button">{{$month->monthName->name}}</button>
									@elseif($payslip->payslip_type==3)
									<button type="button">{{$month->academic_year}}</button>
									@endif
								</td>
							</tr>
						@endforeach
					</table>
					
				</div>
				
			</div>   
			
			<div class='row'>
				<br>
				<div class="col-md-12">
					<div class="pull-right">
						{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
					</div>
				</div>
			</div> <!-- end form-group --> 
		</div>

		 

		{{ Form::close() }}

	</div> <!-- end pnl -->
	
@stop
