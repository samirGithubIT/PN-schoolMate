@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Leave</h4>
        </div>

		<p>
			<a href="{{ URL::route('hrm.leave-type.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Leave Type</a>				
			<a href="{{ URL::route('hrm.leave.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Leave Entry</a>
			<a href="{{ URL::route('hrm.leave.show') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Leave Report</a>				
		</p> 
		
		@if(isset($leaves))
		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL. No.</th>
					<th>Employee Info</th>
					<th>Contacts</th>
					<th>Leave Type</th>
					<th>From - To</th>
					<th>In Days</th>
					<th>Edit</th>
					<th>Delete</th>
				</tr>
				<?php $i = 1; ?>
				@foreach ($leaves as $item)
				
				<tr class="">
					<td>{{$i}}</td>
					<?php $employee = HRMEmployee::where('id', $item->employee_id)->first(); ?>
					<td style="text-align: left;">
					{{$employee->full_name}}<br />
					{{HRMDesignation::where('id', $employee->designation)->pluck('display_name')}}, 
					{{HRMDepartment::where('id', $employee->department)->pluck('display_name')}}
					</td>
					<td style="text-align: left;">Personal: {{$item->personal_mobile}}<br />
					Emergency: {{$item->mobile_emergency}}<br />
					Official: {{$item->mobile_official}}</td>
					<td>{{HRMLeaveType::where('id', $item->leave_type)->pluck('name')}}</td>
					<td>From: {{$item->start_date}} To: {{$item->end_date}}</td>
					<td>{{$item->in_days}}</td>
					<td><a href="{{ URL::route('hrm.leave.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.leave.destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $item->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>
				<?php $i++; ?>
				@endforeach

			</tbody>
		</table>
		@endif
	</div> <!-- end pnl -->
@stop