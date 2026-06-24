@extends('attendance.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Biometric Info Insert Form</h4>
    </div>

    {{ Form::open(['route' => 'attendance.biometric.form', 'method' => 'post']) }}

    	@include('attendance.biometric.particles.form')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop