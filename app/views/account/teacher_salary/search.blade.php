@extends('account.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Account Salary Generate Form</h4>
        </div>

		
		<div class="container-fluid" style="margin-top:30px; background-color:#f3f3f3;padding:20px 20px">
			<div class="row">
				<div class="col-md-12">
					{{ Form::open(['route' => 'account.account_teacher_salary.store', 'method' => 'post', 'class' => 'form-inline form-type-a']) }}
					{{ Form::hidden('date', $date, ['class' => 'form-control']) }}
					{{ Form::hidden('year', $year, ['class' => 'form-control']) }}
					{{ Form::hidden('month', $month, ['class' => 'form-control']) }}
					{{ Form::hidden('teacher_salary_id', $teacher_salary_id, ['class' => 'form-control']) }}
					{{ Form::hidden('particulars', $particulars, ['class' => 'form-control']) }}
					
					<table class="table table-striped">
					@foreach ($teacher_salary_details as $teacher_salary_detail)
					<?php
						$teacher_payroll_salary=SalaryGenerateDetail::where('emp_id',$teacher_salary_detail->emp_id)->where('salary_generate_id',$teacher_salary_detail->salary_generate_id)->sum('amount');
					?>
					<tr>
						<td>
							{{ Form::checkbox('emp[]', $teacher_salary_detail->emp_id, true,['class' => 'check-box','readonly'=>true])}}
						</td>
						<td style="text-align:left;">{{$teacher_salary_detail->empName->full_name}}</td>
						<td style="text-align:right;">
							{{ Form::text('amount_'.$teacher_salary_detail->emp_id, $teacher_payroll_salary, ['class' => 'form-control text-right','readonly'=>true]) }}
						</td>
					</tr>
						
					@endforeach
					
					
					</table>
					<div class='form-group'>
						<div class='pull-right'>
							{{ Form::submit('Save', ['class' => 'btn btn-primary']) }}
						</div>
					</div> <!-- end form-group -->   

					{{ Form::close() }}

				</div>
			</div>       
		</div>

	</div> <!-- end pnl -->
	
@stop
