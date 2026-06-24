@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>
		<div class="panel-heading">
      <h4 class="panel-title">Direct Student Payment Form</h4>
    </div>

    {{ Form::open(['route' => 'studentfee.directpayment.create', 'method' => 'post']) }}

    	@include('studentfee.directPayment.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop