@extends('studentpanel.payfees.layouts.default')

@section('sidemenu')
	@include('studentpanel.payfees.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>
		<table class='table table-bordered'>
			<h3>Payment Details</h3>
			<tr>
				<th>Payslip Name</th>
				<th style="width: 10%">Academic Year</th>
				<th style="width: 6%">Class</th>	
				<th style="width: 8%">Department</th>			
				<th style="width: 5%">Section</th>	
				<th style="width: 5%">Shift</th>	
				<th>Subject</th>
				<th>Amount</th>
				<th>Status</th>
				<th>Start Date</th>
				<th>End Date</th>
			</tr>

			@foreach($paymentstatus as $pstatus)
				<tr class="{{ Esm::updatedRow('id', $pstatus->id) }}">
					<td style="text-align: left;">{{ $pstatus->payslip_name }}</td>
					<td>{{ $pstatus->academic_year }}</td>
					<td>{{ $pstatus->classe->name }}</td>
					<td>{{ $pstatus->department->name }}</td>
					<td>{{ $pstatus->section->name }}</td>
					<td>{{ $pstatus->shift->name }}</td>
					{{-- <td>{{ $pstatus->subject->name }}</td> --}}
					<td>
						@if ($pstatus->subject_id == 0)
              None
            @elseif ($pstatus->subject_id >= 1)
              {{ $pstatus->subject->name }}
            @endif
					</td>
					<td>{{ $pstatus->total_amount }}</td>
					<td>{{ $pstatus->status }}</td>
					<td>{{ $pstatus->start_date }}</td>
					<td>{{ $pstatus->close_date }}</td>
				</tr>
			@endforeach

		</table>

		<div>
			<nav>
				{{-- {{ $paymentstatus->links() }} --}}
			</nav>
		</div>	

	</div> <!-- end panel -->

@stop