@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<p>
			<a href="{{ URL::route('attendance.dailypresent.csv') }}" class='btn btn-primary'><i class='fa fa-upload'></i> Daily Attendance - (CSV)</a>
		</p>
		<div class="panel-heading">
      <h4 class="panel-title">Daily Attendance Entry Form - (Manual)</h4>
    </div>

    {{ Form::open(['route' => 'attendance.dailypresent.form', 'method' => 'post']) }}

    	@include('attendance.dailyAttendance.particles.form')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop