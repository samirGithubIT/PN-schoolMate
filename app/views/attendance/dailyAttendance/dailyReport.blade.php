@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Daily Student Attendance Report Form</h4>
    </div>

    {{ Form::open(['route' => 'attendance.dailyreport.show']) }}

    	@include('attendance.dailyAttendance.particles.form-dailyreport')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop