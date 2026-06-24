@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employee Attendance Create</h4>
        </div>
        <?php 
        $i=1;
        ?>
		<table class="table table-bordered">
            <caption>
                Date: <span>{{ $date }}</span> 
            </caption>
			<tbody>
				<tr>
					<th>SL</th>
					<th>
                    <i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>
                    </th>
					<th>Name</th>
					<th>Designation</th>
					<th>In Time</th>
					<th>Out Time</th>
				</tr>
				@if(isset($employees))
				{{ Form::open(['route' => 'hrm.attendance.store', 'method' => 'post']) }}
				{{ Form::hidden('date', $date) }}

				@foreach ($employees as $employee)
				
				<tr class="">
					<td>{{$i++}}</td>
					<td>{{ Form::checkbox('employees[]', $employee->id, true, ['class' => 'action-type-a']) }}</td>
                    <td>{{$employee->full_name}}</td>
                    <td>{{$employee->designationName->name}}</td>
                    <td>{{ Form::text('in_time_'.$employee->id, NULL, ['class' => 'form-control']) }}</td>
                    <td>{{ Form::text('out_time_'.$employee->id, NULL, ['class' => 'form-control']) }}</td>
				</tr>

				@endforeach
				<tr>
					<td colspan="6">
						{{ Form::submit('Save', ['class' => 'btn custom btn-primary']) }}

					</td>
				</tr>
	    		{{ Form::close() }}

				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop