@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employees</h4>
        </div>

		<p>
			<a href="{{ URL::route('hrm.employee.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add Employee</a>				
		</p> 

		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL. No.</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Department</th>
					<th>Contacts</th>
					<th>View</th>
					<th>HRM Payrolls</th>
					<th>Edit</th>
					<th>Delete</th>
				</tr>
				<?php $i = 1; ?>
				@if(isset($employees))
				@foreach ($employees as $item)
				
				<tr class="">
					<td>{{$i}}</td>
					<td>{{$item->full_name}}</td>
					<?php $desig = HRMDesignation::where('id', $item->designation)->pluck('display_name'); ?>
					<td>{{$desig}}</td>
					<?php $dept = HRMDepartment::where('id', $item->department)->pluck('display_name'); ?>
					<td>{{$dept}}</td>
					<td>{{$item->personal_mobile}}<br />{{$item->mobile}}</td>
					<td><a href="{{ URL::route('hrm.employee.show', $item->id) }}" class="edt"><i class="fa fa-eye"></i></a></td>	
					<td><a href="{{ URL::route('hrm.employee.payroll.create', $item->id) }}" class="edt"><i class="fa fa-plug"></i></a></td>	
					<td><a href="{{ URL::route('hrm.employee.edit', $item->id) }}" class="edt"><i class="fa fa-pencil"></i></a></td>	
					<td>
						{{ Form::open(['route' => ['hrm.employee.destroy', $item->id], 'method' => 'delete', 'class' => 'delete']) }}
							{{ Form::hidden('id', $item->id) }}
							<button type='submit' class='del'><i class='fa fa-trash'></i></button>
						{{ Form::close() }}
					</td>
				</tr>
				<?php $i++; ?>
				@endforeach
				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop