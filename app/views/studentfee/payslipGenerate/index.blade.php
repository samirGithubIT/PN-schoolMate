@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		
		<p>
			<a href="{{ URL::route('studentfee.payslipgenerate.form') }}" class='btn btn-primary'><i class='fa fa-plus'></i> Payslip Generate</a>
			<a href="{{ URL::route('studentfee.payslip.index') }}" class='btn btn-primary'><i class='fa fa-download'></i> Payslip Download</a>
		</p>

		<table class='table table-bordered'>
			<tr>
				<th>Payslip Name</th>
				<th>Payment Type</th>
				<th style="width: 10%">Academic Year</th>
				<th style="width: 6%">Class</th>
				<th style="width: 8%">Department</th>
				<th style="width: 5%">Section</th>
				<th style="width: 5%">Shift</th>
				<th>Amount</th>
				<th>Edit</th>
				<th>Generate Bill</th>
				<th>View</th>
				<th>Payment Rules</th>
			</tr>

			@foreach($paysliptitles as $paysliptitle)
			
				<tr class="{{ Esm::updatedRow('id', $paysliptitle->id) }}">
					<td style="text-align: left;">{{ $paysliptitle->paymenttype->title }}</td>
					<td style="text-align: left;">{{ $paysliptitle->payslip_name }}</td>
					<td>{{ $paysliptitle->academic_year }}</td>
					<td>{{ $paysliptitle->classe->name }}</td>
					<td>
						@if ($paysliptitle->department_id == 0)
              None
            @elseif ($paysliptitle->department_id >= 1)
              {{ $paysliptitle->department->name }}
            @endif
					</td>
					<td>
						@if ($paysliptitle->section_id == 0)
              None
            @elseif ($paysliptitle->section_id >= 1)
              {{ $paysliptitle->section->name }}
            @endif
					</td>
					<td>
						@if ($paysliptitle->shift_id == 0)
              None
            @elseif ($paysliptitle->shift_id >= 1)
              {{ $paysliptitle->shift->name }}
            @endif
					</td>
					<td>{{ $paysliptitle->total_amount }}</td>
					<td><a href="{{ URL::route('studentfee.payslip_generate.edit', $paysliptitle->id) }}" class='edt'><i class='fa fa-pencil'></i></a></td>	
					<td>
						{{ Form::open(['method' => 'post', 'route' => ['studentfee.payslip_generate.bill', $paysliptitle->id]]) }}
							
							{{ Form::submit('Generate', ['class' => 'btn btn-primary']) }}

						{{ Form::close() }}
					</td>
					<td><a href="{{ URL::route('studentfee.payslip.show', $paysliptitle->id) }}" class='edt'><i class='fa fa-external-link'></i></a>
					</td>
					<td><a href="{{ URL::route('studentfee.paymentrules.viewrules', $paysliptitle->id) }}" class='edt'><i class='fa fa-eye-slash'></i></a></td>
				</tr>
			@endforeach

		</table>

		<div>
			<nav>
				{{ $paysliptitles->links() }}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop