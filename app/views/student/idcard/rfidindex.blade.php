@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Student RF ID Card Download Form</h4>
    </div>

    {{ Form::open(['route' => 'student.rfidcard.rfidcardlist', 'method' => 'post']) }}

    	@include('student.idcard.particles.form')

    {{ Form::close() }}

	</div> <!-- end pnl -->

@stop