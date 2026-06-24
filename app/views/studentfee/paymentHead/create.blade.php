@extends('studentfee.layouts.default')

@section('content')

	<div class='pnl pnl-white'>

		<div class="panel-heading">
      <h4 class="panel-title">Create Payment Head</h4>
    </div>

    {{ Form::open(['route' => 'studentfee.paymenthead.store', 'method' => 'post']) }}

    	@include('studentfee.paymentHead.particles.form')

    {{ Form::close() }}        

	</div> <!-- end pnl -->

@stop