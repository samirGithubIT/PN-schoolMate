@extends('studentfee.payslipGenerate.default')

@section('content')

	<div class='pnl pnl-white'>
		<h2 class="text-center">Update Payment</h2>

		{{ Form::model($updatebills, ['route' => ['studentfee.singlebill.update', $updatebills->id], 'method' => 'put']) }}

			<?php 
			$academic_infos = AcademicInfo::whereAcademic_year($updatebills->academic_year)
																		->whereStudent_id($updatebills->student_id )										
																		->get();
			?>
			
			<div class='form-group'>
				{{ Form::label('student_id', 'Student ID', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('student_id', $updatebills->student_id, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('roll', 'Class Roll', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('roll', $academic_infos[0]->roll, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('academic_year', 'Academic Year', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('academic_year', $updatebills->academic_year, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('name', 'Student Name', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('name', $updatebills->student->name, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('payslip_name', 'Payslip Name', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('payslip_name', $updatebills->payslip_name, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('classe', 'Class Name', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('classe', $updatebills->classe->name, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('departments', 'Department Name', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('departments', $updatebills->department->name, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('sections', 'Department Name', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('sections', $updatebills->section->name, ['class' => 'form-control', 'disabled' => 'disabled']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('total_amount', 'Total Amount', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('total_amount', $updatebills->total_amount, ['class' => 'form-control']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('late_fees', 'Late Fee', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::text('late_fees', NULL, ['class' => 'form-control']) }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('fee_type', 'Payment Type', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('fee_type', $feetype_lists, NULL, ['class' => 'form-control']) }}
					{{ $errors->first('fee_type', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('from_month', 'From Month', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('from_month', $formonth_lists, NULL, ['class' => 'form-control']) }}
					{{ $errors->first('from_month', '<i>:message</i>') }}
				</div>
			</div>
			<div class='form-group'>
				{{ Form::label('to_month', 'To Month', ['class' => 'col-sm-2 align-r']) }}
				<div class='col-sm-10'>
					{{ Form::select('to_month', $tomonth_lists, NULL, ['class' => 'form-control']) }}
					{{ $errors->first('to_month', '<i>:message</i>') }}
				</div>
			</div>

			<div class='form-group'>
				<div class='col-sm-12' style='text-align: center'>
					{{ Form::submit('Update', ['class' => 'btn btn-primary']) }}
				</div>
			</div>
    {{ Form::close() }}
	</div> <!-- end pnl -->
@stop