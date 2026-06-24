@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Employee Attendance Edit</h4>
        </div>
        <?php 
        $i=1;
        ?>
		{{ Form::open(['route' => ['hrm.attendance.update',$attendance->id], 'method' => 'post']) }}
        <div class='form-group'>
            {{ Form::label('date', 'Date', ['class' => 'col-sm-2 align-r']) }}

            <div class='col-sm-10'>
                {{ Form::text('date', $attendance->date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
                {{ $errors->first('date', '<i>:message</i>') }}
            </div>
		</div> <!-- end form-group -->
        <br><br>
		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL</th>
					<th>
                    All
                    {{--  <i class='i-type-a'>ALL</i> <br/> <input type='checkbox' onchange='checkAll(this)' name='toggleCheck' id='toggle-check' checked/>  --}}
                    </th>
					<th>Name</th>
					<th>Designation</th>
					<th>In Time</th>
					<th>Out Time</th>
				</tr>

				@foreach ($employees as $employee)
                <?php
                $present_emp=HRMEmpAttendanceDetail::where('hrm_emp_attendance_id',$attendance->id)->where('hrm_employee_id',$employee->id)->first();
                ?>
                    
                    @if(isset($present_emp)) 
                        <tr class="">
                            <td>{{$i++}}</td>
                            <td>{{ Form::checkbox('employees[]', $present_emp->hrm_employee_id, true, ['class' => 'action-type-a']) }}</td>
                            <td>{{$employee->full_name}}</td>
                            <td>{{$employee->designationName->name}}</td>
                            <td>{{ Form::text('in_time_'.$present_emp->hrm_employee_id, $present_emp->in_time, ['class' => 'form-control']) }}</td>
                            <td>{{ Form::text('out_time_'.$present_emp->hrm_employee_id, $present_emp->out_time, ['class' => 'form-control']) }}</td>
                        </tr>

                    @else
                        <tr class="">
                            <td>{{$i++}}</td>
                            <td>{{ Form::checkbox('employees[]', $employee->id, false, ['class' => 'action-type-a']) }}</td>
                            <td>{{$employee->full_name}}</td>
                            <td>{{$employee->designationName->name}}</td>
                            <td>{{ Form::text('in_time_'.$employee->id, NULL, ['class' => 'form-control']) }}</td>
                            <td>{{ Form::text('out_time_'.$employee->id, NULL, ['class' => 'form-control']) }}</td>
                        </tr>
                    @endif


				@endforeach
				<tr>
					<td colspan="6">
						{{ Form::submit('Update', ['class' => 'btn custom btn-primary']) }}
					</td>
				</tr>


			</tbody>
		</table>
	    		{{ Form::close() }}
	</div> <!-- end pnl -->
@stop