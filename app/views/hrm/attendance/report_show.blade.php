@extends('hrm.layouts.default')

@section('sidemenu')
	@include('hrm.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
            <h4 class="panel-title">Report Show</h4>
        </div>

		<div style="background-color:#ddd;padding:8px;">
		{{ Form::open(['route' => 'hrm.attendance.search.show', 'method' => 'post', 'class'=>'']) }}
        <div class="row">
            <div class='col-md-5'>
                {{ Form::label('date', 'From Date', ['class' => 'col-sm-5 align-r']) }}

                <div class='col-sm-7'>
                    {{ Form::text('from_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
                    {{ $errors->first('date', '<i>:message</i>') }}
                </div>
            </div> <!-- end form-group -->
            <div class='col-md-5'>
                {{ Form::label('date', 'To Date', ['class' => 'col-sm-5 align-r']) }}

                <div class='col-sm-7'>
                    {{ Form::text('to_date', NULL, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
                    {{ $errors->first('date', '<i>:message</i>') }}
                </div>
            </div> <!-- end form-group -->

            <div class='col-md-2'>
                    {{ Form::submit('Search', ['class' => 'btn btn-primary']) }}
            </div> <!-- end form-group -->
        </div>
    	{{ Form::close() }}
        </div>
        <hr>
        <div style="">
            <p class="pull-left">Date: {{$from_date}} To {{$to_date}} </p>
            <div class="pull-right">
            	{{ Form::open(['route' => 'hrm.attendance.report.download', 'method' => 'post', 'class'=>'']) }}
                {{ Form::hidden('from_date', $from_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}
                {{ Form::hidden('to_date', $to_date, ['class' => 'form-control datepicker', 'placeholder' => 'Enter Attendance Date']) }}

                {{ Form::submit('Download', ['class' => 'btn btn-primary']) }}
                {{ Form::close() }}
            </div>
            
        </div>
        <br>
        <br>
        <?php 
        $i=1;
        ?>
		<table class="table table-bordered">
			<tbody>
				<tr>
					<th>SL</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Total</th>
					<th>Present</th>
					<th>Absence</th>
				</tr>
				@if(isset($results))
				@foreach ($results as $result)
				
				<tr class="">
					<td>{{$i++}}</td>
					<td>{{$result->empName->full_name}}</td>
					<td>{{$result->empName->designationName->name}}</td>
					<td>{{$day_count}}</td>
					<td>{{$result->total}}</td>
					<td>{{$day_count-$result->total}}</td>
				</tr>

				@endforeach
				@endif

			</tbody>
		</table>
	</div> <!-- end pnl -->
@stop