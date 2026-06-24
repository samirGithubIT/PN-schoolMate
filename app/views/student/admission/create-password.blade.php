@extends('student.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Set Student Password Form</h4>
    </div>

	    {{ Form::open(['route' => 'student.admission.updatepassword', 'method' => 'post']) }}

	    	@include('student.admission.particles.form-password')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop