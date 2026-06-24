@extends('studentpanel.payfees.layouts.default')

@section('sidemenu')
	@include('studentpanel.payfees.particles.sideMenu')
@stop

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Student Payment Info</h4>
    </div>

	    {{ Form::open(['route' => 'studentfees.submitpayment', 'method' => 'post']) }}

	    	@include('studentpanel.payfees.particles.form')

	    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop