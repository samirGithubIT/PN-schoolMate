@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Daily Attendance Entry Form - CSV</h4>
    </div>

    {{ Form::open(['route' => 'attendance.dailypresent.csv_store', 'method' => 'post', 'files' => true]) }}

    	@include('attendance.dailyAttendance.particles.form-csv')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop