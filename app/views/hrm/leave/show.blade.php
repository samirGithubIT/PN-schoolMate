@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Leave Report</h4>
        </div>

				<div class='search-filter'>
			<form class="form-horizontal form-type-a" action="{{route('hrm.leave.show')}}" method="get">
			<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<div class="form-group">
                  <div class="col-md-1 col-sm-1 col-xs-12" style="text-align: right">
                  	Start:
                  </div>

                  <div class="col-md-2 col-sm-2 col-xs-12">
                    <input type="date" class="form-control" name="start_date" required="required" placeholder="Enter Date">
                  </div>

                  <div class="col-md-1 col-sm-1 col-xs-12" style="text-align: right">
                  	End:
                  </div>

                  <div class="col-md-2 col-sm-2 col-xs-12">
                    <input type="date" class="form-control" name="end_date" required="required" placeholder="Enter Date">
                  </div>

                  <div class="col-md-2 col-sm-2 col-xs-12">
		            <button type="submit" class="btn btn-primary">Generate Report</button>
		          </div>
                </div>
			

			</form>
		</div> <!-- end serach-filter -->
		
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
				</tr>
				<?php $i++; ?>
				@endforeach

			</tbody>
		</table>
		@endif
	</div> <!-- end pnl -->
@stop